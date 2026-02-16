<?php

namespace App\Http\Controllers\Client;

use App\Notifications\BookingCreatedNotification;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Booking;
use App\Models\User;
use App\Repositories\ListingRepository;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct(
        private ListingRepository $listingRepository
    ) {
        $this->middleware('auth');
    }
    
    /**
     * Vérifier les permissions client
     */
    private function checkPermission()
    {
        if (!auth()->check() || !in_array(auth()->user()->role, ['client', 'admin'])) {
            abort(403, 'Accès non autorisé');
        }
    }

    /**
     * Recherche de biens
     */
    public function search(Request $request)
    {
        $this->checkPermission();
        
        // Préparer les filtres
        $filters = $request->only([
            'search', 'city', 'type', 'category', 
            'min_price', 'max_price', 
            'min_surface', 'max_surface',
            'min_rooms', 'max_rooms'
        ]);
        
        // Gérer le tri
        $sort = $request->get('sort', 'latest');
        switch($sort) {
            case 'price_asc':
                $filters['sort_by'] = 'price';
                $filters['sort_order'] = 'asc';
                break;
            case 'price_desc':
                $filters['sort_by'] = 'price';
                $filters['sort_order'] = 'desc';
                break;
            case 'surface_desc':
                $filters['sort_by'] = 'surface';
                $filters['sort_order'] = 'desc';
                break;
            case 'featured':
                $filters['sort_by'] = 'featured';
                break;
            default:
                $filters['sort_by'] = 'created_at';
                $filters['sort_order'] = 'desc';
        }
        
        // Récupérer les annonces via Repository
        $listings = $this->listingRepository->getActiveListings($filters, 20);
        
        // Statistiques pour les filtres (avec cache)
        $stats = $this->listingRepository->getFilterStats();
        
        return view('client.search', compact('listings', 'stats'));
    }

    /**
     * Afficher les détails d'une annonce
     */
    public function show($id)
    {
        $this->checkPermission();
        
        $listing = $this->listingRepository->findById($id);
        
        if (!$listing) {
            abort(404, 'Annonce non trouvée');
        }
        
        return view('client.listings.show', compact('listing'));
    }

    /**
     * Afficher le formulaire de demande de visite
     */
    public function showRequestVisit($listingId)
    {
        $this->checkPermission();
        
        $listing = $this->listingRepository->findById($listingId);
        
        if (!$listing) {
            abort(404, 'Annonce non trouvée');
        }
        
        return view('client.listings.request-visit', compact('listing'));
    }

    /**
     * Demande de visite
     */
    public function requestVisit(Request $request, $listingId)
    {
        $this->checkPermission();
        
        $listing = $this->listingRepository->findById($listingId);
        
        if (!$listing) {
            abort(404, 'Annonce non trouvée');
        }
        
        if ($listing->user_id === auth()->id()) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas réserver votre propre annonce');
        }
        
        $validated = $request->validate([
            'requested_date' => 'required|date|after:today',
            'message' => 'nullable|string|max:1000',
        ]);
        
        $booking = Booking::create([
            'listing_id' => $listingId,
            'client_id' => auth()->id(),
            'requested_date' => $validated['requested_date'],
            'message' => $validated['message'] ?? null,
            'status' => 'en_attente',
        ]);

        // Envoyer une notification au propriétaire
        $listing->owner->notify(new BookingCreatedNotification($booking));

        return redirect()->route('client.my-bookings')
            ->with('success', 'Demande de visite envoyée avec succès');
    }

    /**
     * Mes réservations
     */
    public function myBookings()
    {
        $this->checkPermission();
        
        $bookings = Booking::where('client_id', auth()->id())
            ->with(['listing.owner'])
            ->latest()
            ->paginate(20);
        
        return view('client.bookings.index', compact('bookings'));
    }

    /**
     * Contact avec semsar / propriétaire
     */
    public function contact($listingId)
    {
        $this->checkPermission();
        
        $listing = $this->listingRepository->findById($listingId);
        
        if (!$listing) {
            abort(404, 'Annonce non trouvée');
        }
        
        return view('client.contact', compact('listing'));
    }

    public function sendMessage(Request $request, $listingId)
    {
        $this->checkPermission();
        
        $listing = $this->listingRepository->findById($listingId);
        
        if (!$listing) {
            abort(404, 'Annonce non trouvée');
        }
        
        $validated = $request->validate([
            'message' => 'required|string|max:5000',
        ]);
        
        // Utiliser le ChatController pour envoyer le message
        $chatController = new ChatController();
        $request->merge([
            'receiver_id' => $listing->user_id,
            'listing_id' => $listingId,
        ]);
        
        return $chatController->store($request);
    }
}
