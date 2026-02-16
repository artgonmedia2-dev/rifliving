<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    use \App\Traits\ApiResponses;

    /**
     * Mettre à jour le profil (API)
     */
    public function update(Request $request)
    {
        $user = $request->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|unique:users,phone,' . $user->id,
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return $this->success(new \App\Http\Resources\UserResource($user), 'Profil mis à jour avec succès');
    }

    /**
     * Upload CIN pour vérification (API)
     */
    public function verifyIdentity(Request $request)
    {
        $user = $request->user();
        
        if (!in_array($user->role, ['semsar', 'proprietaire'])) {
            return $this->error('Cette fonctionnalité est réservée aux semsars et propriétaires', 403);
        }

        $request->validate([
            'cin_file' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'cin_number' => 'required|string|max:255',
        ]);

        // Supprimer l'ancien fichier
        if ($user->cin_file_path && Storage::disk('public')->exists($user->cin_file_path)) {
            Storage::disk('public')->delete($user->cin_file_path);
        }

        // Stocker le nouveau
        $path = $request->file('cin_file')->store('cin_files', 'public');

        $user->update([
            'cin_file_path' => $path,
            'cin_number' => $request->cin_number,
            'is_verified' => false, // reset status
        ]);

        return $this->success(new \App\Http\Resources\UserResource($user), 'Document CIN uploadé avec succès. En attente de validation.');
    }

    /**
     * Gérer les préférences de recherche (API)
     */
    public function updatePreferences(Request $request)
    {
        $user = $request->user();
        
        $validated = $request->validate([
            'preferred_city' => 'nullable|string',
            'preferred_type' => 'nullable|in:vente,location',
            'preferred_category' => 'nullable|string',
            'min_price' => 'nullable|numeric',
            'max_price' => 'nullable|numeric',
            'email_notifications' => 'nullable|boolean',
            'push_notifications' => 'nullable|boolean',
        ]);

        $preferences = UserPreference::updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return $this->success($preferences, 'Préférences mises à jour');
    }

    public function getPreferences(Request $request)
    {
        $preferences = UserPreference::where('user_id', $request->user()->id)->first();
        return $this->success($preferences);
    }
}
