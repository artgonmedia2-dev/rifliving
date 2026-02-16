<?php

namespace App\Http\Controllers\Semsar;

use App\Models\Subscription;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;

class SemsarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Vérifier les permissions semsar
     */
    private function checkPermission()
    {
        if (!auth()->check()) {
            abort(403, 'Accès non autorisé');
        }
        
        $user = auth()->user();
        if ($user->role !== 'semsar' && $user->role !== 'admin') {
            abort(403, 'Accès non autorisé. Cette section est réservée aux semsars.');
        }
    }

    /**
     * Réception de leads
     */
    public function leads()
    {
        $this->checkPermission();
        
        $user = auth()->user();
        
        // Vérifier l'accès aux leads selon l'abonnement
        if (!Subscription::canAccessLeads($user->id)) {
            return view('semsar.leads.limited', [
                'message' => 'Votre plan gratuit ne permet pas d\'accéder aux leads. Passez au plan Pro pour accéder à tous les leads et obtenir un badge vérifié.'
            ]);
        }
        
        // Leads = demandes de visite sur les annonces gérées par ce semsar
        $bookings = Booking::whereHas('listing', function($q) use ($user) {
                $q->assignedToSemsar($user->id);
            })
            ->with(['listing.owner', 'listing.semsars', 'client'])
            ->where('status', 'en_attente')
            ->latest()
            ->paginate(20);
        
        return view('semsar.leads.index', compact('bookings'));
    }

    /**
     * Gestion des visites
     */
    public function visits()
    {
        $this->checkPermission();
        
        $userId = auth()->id();
        
        $bookings = Booking::whereHas('listing', function($q) use ($userId) {
                $q->assignedToSemsar($userId);
            })
            ->with(['listing', 'listing.semsars', 'client'])
            ->where('status', 'confirme')
            ->latest()
            ->paginate(20);
        
        return view('semsar.visits.index', compact('bookings'));
    }

    /**
     * Communication avec les clients
     */
    public function messages()
    {
        $this->checkPermission();
        
        // Rediriger vers le système de messagerie existant
        return redirect()->route('chat.index');
    }

    /**
     * Dashboard Semsar
     */
    public function dashboard()
    {
        $this->checkPermission();
        
        $userId = auth()->id();
        
        $totalLeads = Booking::where('status', 'en_attente')
            ->whereHas('listing', function($q) use ($userId) {
                $q->assignedToSemsar($userId);
            })->count();

        $totalVisits = Booking::where('status', 'confirme')
            ->whereHas('listing', function($q) use ($userId) {
                $q->assignedToSemsar($userId);
            })->count();

        $myListings = Listing::whereHas('semsars', function($q) use ($userId) {
                $q->where('users.id', $userId);
            })->count();
        
        return view('semsar.dashboard', compact('totalLeads', 'totalVisits', 'myListings'));
    }
}
