<?php

namespace App\Http\Controllers\Proprietaire;

use App\Models\Subscription;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Repositories\ListingRepository;
use App\Services\ListingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ListingManagementController extends Controller
{
    protected $listingService;
    
    public function __construct(
        ListingService $listingService,
        private ListingRepository $listingRepository
    ) {
        $this->listingService = $listingService;
        $this->middleware('auth');
    }
    
    /**
     * Vérifier les permissions
     */
    private function checkPermission()
    {
        if (!auth()->check() || !in_array(auth()->user()->role, ['proprietaire', 'semsar', 'admin'])) {
            abort(403, 'Accès non autorisé');
        }
        
        // Vérifier si semsar est vérifié
        if (auth()->user()->role === 'semsar' && !auth()->user()->is_verified) {
            abort(403, 'Votre compte semsar doit être vérifié avant de créer des annonces');
        }
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $this->checkPermission();
        
        return view('proprietaire.listings.create');
    }

    /**
     * Créer une nouvelle annonce
     */
    public function store(Request $request)
    {
        $this->checkPermission();
        
        $user = auth()->user();
        
        // Vérifier la limitation d'abonnement pour les propriétaires
        if ($user->role === 'proprietaire' && !Subscription::canCreateListing($user->id)) {
            return redirect()->back()
                ->withErrors(['error' => 'Vous avez atteint la limite d\'annonces pour le plan gratuit. Passez au plan Premium pour créer des annonces illimitées.'])
                ->withInput();
        }

        $validated = $this->listingService->validateListingData($request);
        
        // Traiter les photos
        $photos = $this->listingService->processPhotos($request);
        $validated['photos'] = $photos;
        
        // Définir les valeurs par défaut
        $validated['user_id'] = $user->id;
        $validated['status'] = $validated['status'] ?? 'disponible';
        
        $listing = $this->listingRepository->create($validated);

        return redirect()->route('proprietaire.listings.index')
            ->with('success', 'Annonce créée avec succès');
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit($id)
    {
        $this->checkPermission();
        
        $listing = Listing::where('user_id', auth()->id())
            ->orWhere(function($q) {
                if (auth()->user()->role === 'admin') {
                    $q->orWhereRaw('1=1');
                }
            })
            ->findOrFail($id);
        
        return view('proprietaire.listings.edit', compact('listing'));
    }

    /**
     * Mettre à jour une annonce
     */
    public function update(Request $request, $id)
    {
        $this->checkPermission();
        
        $listing = Listing::where('user_id', auth()->id())
            ->orWhere(function($q) {
                if (auth()->user()->role === 'admin') {
                    $q->orWhereRaw('1=1');
                }
            })
            ->findOrFail($id);

        $validated = $this->listingService->validateListingData($request, true);
        
        // Traiter les nouvelles photos si uploadées
        if ($request->hasFile('photos')) {
            $newPhotos = $this->listingService->processPhotos($request, $listing);
            $validated['photos'] = $newPhotos;
        }
        
        $this->listingRepository->update($id, $validated);

        return redirect()->route('proprietaire.listings.index')
            ->with('success', 'Annonce mise à jour avec succès');
    }

    /**
     * Supprimer une annonce
     */
    public function destroy($id)
    {
        $this->checkPermission();
        
        $listing = Listing::where('user_id', auth()->id())
            ->orWhere(function($q) {
                if (auth()->user()->role === 'admin') {
                    $q->orWhereRaw('1=1');
                }
            })
            ->findOrFail($id);

        // Supprimer les photos
        if ($listing->photos) {
            $this->listingService->deletePhotos(is_array($listing->photos) ? $listing->photos : json_decode($listing->photos, true));
        }

        $this->listingRepository->delete($id);

        return redirect()->route('proprietaire.listings.index')
            ->with('success', 'Annonce supprimée avec succès');
    }

    /**
     * Supprimer une photo spécifique
     */
    public function deletePhoto($id, Request $request)
    {
        $this->checkPermission();
        
        $listing = Listing::where('user_id', auth()->id())
            ->orWhere(function($q) {
                if (auth()->user()->role === 'admin') {
                    $q->orWhereRaw('1=1');
                }
            })
            ->findOrFail($id);

        $request->validate([
            'photo_url' => 'required|string',
        ]);

        $this->listingService->deletePhoto($listing, $request->photo_url);

        return redirect()->back()->with('success', 'Photo supprimée avec succès');
    }

    /**
     * Changer le statut d'une annonce
     */
    public function updateStatus(Request $request, $id)
    {
        $this->checkPermission();
        
        $listing = Listing::where('user_id', auth()->id())
            ->orWhere(function($q) {
                if (auth()->user()->role === 'admin') {
                    $q->orWhereRaw('1=1');
                }
            })
            ->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:disponible,reserve,vendu,loue',
        ]);

        $this->listingRepository->updateStatus($id, $validated['status']);

        // Si c'est une requête AJAX, retourner JSON
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Statut mis à jour']);
        }

        return redirect()->back()->with('success', 'Statut de l\'annonce mis à jour');
    }
}
