<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Listing;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Vérifier que l'utilisateur est admin
     */
    private function checkAdmin()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès non autorisé. Seuls les administrateurs peuvent accéder à cette page.');
        }
    }

    /**
     * Gestion globale de la plateforme
     */
    public function dashboard()
    {
        return redirect()->route('admin.dashboard');
    }

    /**
     * Validation des semsars
     */
    public function validateSemsars()
    {
        $this->checkAdmin();
        
        $pendingSemsars = User::where('role', 'semsar')
            ->where('is_verified', false)
            ->with('listings')
            ->latest()
            ->paginate(20);
        
        return view('admin.roles.validate-semsars', compact('pendingSemsars'));
    }

    /**
     * Gestion des abonnements
     */
    public function subscriptions()
    {
        $this->checkAdmin();
        return view('admin.roles.subscriptions');
    }

    /**
     * Supervision des contenus
     */
    public function contentSupervision()
    {
        $this->checkAdmin();
        
        $listings = Listing::with(['owner', 'bookings'])
            ->where(function($q) {
                $q->where('status', '!=', 'disponible')
                  ->orWhereHas('owner', function($query) {
                      $query->where('is_verified', false);
                  });
            })
            ->latest()
            ->paginate(20);
        
        return view('admin.roles.content-supervision', compact('listings'));
    }
}
