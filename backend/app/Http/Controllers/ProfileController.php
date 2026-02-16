<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserPreference;
use App\Models\Listing;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher le profil de l'utilisateur
     */
    public function show()
    {
        $user = auth()->user();
        $preferences = UserPreference::where('user_id', $user->id)->first();
        
        return view('profile.show', compact('user', 'preferences'));
    }

    /**
     * Mettre à jour les informations personnelles
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|unique:users,phone,' . $user->id,
            'current_password' => 'nullable|required_with:password',
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        // Vérifier le mot de passe actuel si changement demandé
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect']);
            }
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        unset($validated['current_password']);
        $user->update($validated);

        return redirect()->route('profile.show')->with('success', 'Profil mis à jour avec succès');
    }

    /**
     * Upload CIN pour Semsar
     */
    public function uploadCin(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role !== 'semsar') {
            abort(403, 'Cette fonctionnalité est réservée aux semsars');
        }

        $validated = $request->validate([
            'cin_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'cin_number' => 'required|string|max:255',
        ]);

        // Supprimer l'ancien fichier si existe
        if ($user->cin_file_path && Storage::exists($user->cin_file_path)) {
            Storage::delete($user->cin_file_path);
        }

        // Stocker le nouveau fichier
        $path = $request->file('cin_file')->store('cin_files', 'public');

        $user->update([
            'cin_file_path' => $path,
            'cin_number' => $validated['cin_number'],
            'is_verified' => false, // Réinitialiser la vérification
        ]);

        return redirect()->route('profile.show')->with('success', 'Document CIN uploadé avec succès. En attente de validation par l\'administrateur.');
    }

    /**
     * Mettre à jour les préférences de recherche (Client)
     */
    public function showPreferences()
    {
        $user = auth()->user();
        
        if ($user->role !== 'client') {
            abort(403, 'Cette fonctionnalité est réservée aux clients');
        }

        $preferences = $user->preferences;
        
        return view('profile.preferences', compact('preferences'));
    }

    public function updatePreferences(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role !== 'client') {
            abort(403, 'Cette fonctionnalité est réservée aux clients');
        }

        $validated = $request->validate([
            'preferred_city' => 'nullable|string|max:255',
            'preferred_type' => 'nullable|in:vente,location',
            'preferred_category' => 'nullable|in:appartement,maison,terrain,local_commercial',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0|gte:min_price',
            'min_surface' => 'nullable|integer|min:0',
            'max_surface' => 'nullable|integer|min:0|gte:min_surface',
            'min_rooms' => 'nullable|integer|min:0',
            'max_rooms' => 'nullable|integer|min:0|gte:min_rooms',
            'email_notifications' => 'nullable|boolean',
            'sms_notifications' => 'nullable|boolean',
        ]);

        UserPreference::updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return redirect()->route('profile.show')->with('success', 'Préférences mises à jour avec succès');
    }

    /**
     * Historique des demandes (Propriétaire)
     */
    public function requestHistory()
    {
        $user = auth()->user();
        
        if (!in_array($user->role, ['proprietaire', 'admin'])) {
            abort(403, 'Accès non autorisé');
        }

        $bookings = Booking::whereHas('listing', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with(['listing', 'client'])
            ->latest()
            ->paginate(20);

        return view('profile.request-history', compact('bookings'));
    }

    /**
     * Historique des visites (Client)
     */
    public function visitHistory()
    {
        $user = auth()->user();
        
        if ($user->role !== 'client') {
            abort(403, 'Accès non autorisé');
        }

        $bookings = Booking::where('client_id', $user->id)
            ->with(['listing.owner'])
            ->latest()
            ->paginate(20);

        return view('profile.visit-history', compact('bookings'));
    }

    /**
     * Profil public Semsar
     */
    public function publicProfile($id)
    {
        $semsar = User::where('role', 'semsar')
            ->where('is_verified', true)
            ->with(['reviews' => function($q) {
                $q->where('is_approved', true)->latest();
            }])
            ->findOrFail($id);

        $averageRating = $semsar->reviews()->where('is_approved', true)->avg('rating');
        $totalReviews = $semsar->reviews()->where('is_approved', true)->count();

        return view('profile.semsar-public', compact('semsar', 'averageRating', 'totalReviews'));
    }
}
