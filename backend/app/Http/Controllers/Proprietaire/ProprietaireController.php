<?php

namespace App\Http\Controllers\Proprietaire;

use App\Notifications\BookingStatusUpdatedNotification;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProprietaireController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Vérifier les permissions propriétaire
     */
    private function checkPermission()
    {
        /** @var \Illuminate\Contracts\Auth\Guard $guard */
        $guard = Auth::guard();
        if (!$guard->check() || !in_array($guard->user()->role, ['proprietaire', 'semsar', 'admin'])) {
            abort(403, 'Accès non autorisé');
        }
    }

    /**
     * Publier des biens immobiliers
     */
    public function createListing()
    {
        $this->checkPermission();
        
        $semsars = User::where('role', 'semsar')
            ->where('is_verified', true)
            ->get();
        
        return view('proprietaire.listings.create', compact('semsars'));
    }

    public function storeListing(Request $request)
    {
        $this->checkPermission();
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:vente,location',
            'category' => 'required|in:appartement,maison,terrain,local_commercial',
            'price' => 'required|numeric|min:0',
            'surface' => 'nullable|integer|min:0',
            'rooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'city' => 'required|string|max:255',
            'district' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'photos' => 'nullable|array',
        ]);

        /** @var \Illuminate\Contracts\Auth\Guard $guard */
        $guard = Auth::guard();
        $validated['user_id'] = $guard->id();
        $validated['status'] = 'disponible';

        $listing = Listing::create($validated);

        return redirect()->route('proprietaire.listings.index')
            ->with('success', 'Annonce créée avec succès');
    }

    /**
     * Gérer ses annonces
     */
    public function myListings()
    {
        $this->checkPermission();
        
        /** @var \Illuminate\Contracts\Auth\Guard $guard */
        $guard = Auth::guard();
        $listings = Listing::where('user_id', $guard->id())
            ->withCount('bookings')
            ->latest()
            ->paginate(20);
        
        return view('proprietaire.listings.index', compact('listings'));
    }

    /**
     * Choisir un semsar
     */
    public function chooseSemsar($listingId)
    {
        $this->checkPermission();
        
        /** @var \Illuminate\Contracts\Auth\Guard $guard */
        $guard = Auth::guard();
        $listing = Listing::where('user_id', $guard->id())->findOrFail($listingId);
        $semsars = User::where('role', 'semsar')
            ->where('is_verified', true)
            ->get();
        
        return view('proprietaire.listings.choose-semsar', compact('listing', 'semsars'));
    }

    public function assignSemsar(Request $request, $listingId)
    {
        $this->checkPermission();
        
        /** @var \Illuminate\Contracts\Auth\Guard $guard */
        $guard = Auth::guard();
        $listing = Listing::where('user_id', $guard->id())->findOrFail($listingId);
        
        $validated = $request->validate([
            'semsar_id' => 'required|exists:users,id',
            'is_primary' => 'nullable|boolean',
        ]);
        
        $semsar = User::where('id', $validated['semsar_id'])
            ->where('role', 'semsar')
            ->where('is_verified', true)
            ->firstOrFail();
        
        // Si c'est le semsar principal, désactiver les autres semsars principaux pour cette annonce
        if ($validated['is_primary'] ?? false) {
            $listing->semsars()->updateExistingPivot(
                $listing->semsars()->pluck('id'),
                ['is_primary' => false]
            );
        }
        
        // Attacher le semsar à l'annonce
        $listing->semsars()->syncWithoutDetaching([
            $semsar->id => [
                'is_primary' => $validated['is_primary'] ?? false,
                'assigned_at' => now(),
            ]
        ]);
        
        // Notifier le semsar
        $notificationService = app(\App\Services\NotificationService::class);
        $notificationService->sendCustomNotification(
            $semsar,
            'Nouvelle annonce assignée',
            "L'annonce \"{$listing->title}\" vous a été assignée.",
            [
                'listing_id' => $listing->id,
                'listing_title' => $listing->title,
            ],
            route('semsar.leads'),
            'Voir les détails'
        );
        
        return redirect()->route('proprietaire.listings.index')
            ->with('success', 'Semsar assigné avec succès');
    }

    /**
     * Recevoir des demandes de visite
     */
    public function myBookings()
    {
        $this->checkPermission();
        
        /** @var \Illuminate\Contracts\Auth\Guard $guard */
        $guard = Auth::guard();
        $userId = $guard->id();
        
        $bookings = Booking::whereHas('listing', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->with(['listing', 'client'])
            ->latest()
            ->paginate(20);
        
        return view('proprietaire.bookings.index', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, $bookingId)
    {
        $this->checkPermission();
        
        /** @var \Illuminate\Contracts\Auth\Guard $guard */
        $guard = Auth::guard();
        $userId = $guard->id();
        
        $booking = Booking::whereHas('listing', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })->findOrFail($bookingId);
        
        $validated = $request->validate([
            'status' => 'required|in:en_attente,confirme,refuse,annule'
        ]);
        
        $oldStatus = $booking->status;
        $booking->update($validated);
        
        // Envoyer une notification au client si le statut a changé
        if ($oldStatus !== $booking->status) {
            $booking->client->notify(new BookingStatusUpdatedNotification($booking, $oldStatus));
        }
        
        return redirect()->back()->with('success', 'Statut de la réservation mis à jour');
    }

    /**
     * Dashboard Propriétaire
     */
    public function dashboard()
    {
        $this->checkPermission();
        
        /** @var \Illuminate\Contracts\Auth\Guard $guard */
        $guard = Auth::guard();
        $userId = $guard->id();
        
        $totalListings = Listing::where('user_id', $userId)->count();
        $activeListings = Listing::where('user_id', $userId)->where('status', 'disponible')->count();
        
        $pendingBookings = Booking::whereHas('listing', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->where('status', 'en_attente')
            ->count();
            
        $confirmedBookings = Booking::whereHas('listing', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->where('status', 'confirme')
            ->count();
            
        $recentBookings = Booking::whereHas('listing', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->with(['listing', 'client'])
            ->latest()
            ->take(5)
            ->get();
            
        return view('proprietaire.dashboard', compact(
            'totalListings', 
            'activeListings', 
            'pendingBookings', 
            'confirmedBookings',
            'recentBookings'
        ));
    }
}
