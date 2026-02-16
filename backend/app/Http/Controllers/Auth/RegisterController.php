<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => 'required|in:client,semsar,proprietaire',
            'phone' => 'nullable|string|unique:users',
            'cin_number' => 'required_if:role,semsar|nullable|string',
            'cin_file' => 'required_if:role,semsar|nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'cin_number' => $validated['cin_number'] ?? null,
            'is_verified' => false, // Semsars doivent être vérifiés par admin
        ];

        // Upload CIN si semsar
        if ($request->hasFile('cin_file') && $validated['role'] === 'semsar') {
            $path = $request->file('cin_file')->store('cin_files', 'public');
            $userData['cin_file_path'] = $path;
        }

        $user = User::create($userData);

        // Set role and verification status explicitly (not fillable for security)
        $user->role = $validated['role'];
        $user->is_verified = $userData['is_verified'];
        $user->save();

        // Assigner le rôle Spatie
        $user->assignRole($validated['role']);

        // Envoyer un email de vérification (non-bloquant)
        if ($user->email) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Email verification notification failed: ' . $e->getMessage());
            }
        }

        /** @var \Illuminate\Contracts\Auth\StatefulGuard $guard */
        $guard = Auth::guard();
        $guard->login($user);

        // Rediriger selon le rôle
        return $this->redirectAfterRegistration($user);
    }

    /**
     * Envoyer un SMS de vérification
     */
    protected function sendPhoneVerificationSMS(User $user): void
    {
        // Générer un code de vérification à 6 chiffres
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Stocker le code avec expiration (15 minutes)
        $user->update([
            'phone_verification_code' => Hash::make($code),
            'phone_verification_code_expires_at' => now()->addMinutes(15),
        ]);
        
        // Envoyer le SMS via un service externe (Twilio, Nexmo, etc.)
        // Pour l'instant, on log le code (à remplacer par un vrai service SMS)
        if (config('app.debug')) {
            \Illuminate\Support\Facades\Log::info("Code de vérification SMS pour {$user->phone}: {$code}");
        }
        
        // Exemple avec un service SMS (à configurer dans config/services.php)
        // $smsService = app(\App\Services\SmsService::class);
        // $smsService->send($user->phone, "Votre code de vérification Rifliving est: {$code}");
    }

    protected function redirectAfterRegistration($user)
    {
        return match($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'proprietaire' => redirect()->route('proprietaire.dashboard'),
            'semsar' => redirect()->route('auth.pending'),
            'client' => redirect()->route('client.search'),
            default => redirect('/'),
        };
    }
}
