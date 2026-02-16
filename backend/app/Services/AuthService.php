<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    /**
     * Enregistre un nouvel utilisateur
     *
     * @param array $data
     * @return array ['user' => User, 'token' => string]
     */
    public function register(array $data): array
    {
        // Par défaut le rôle est client si non spécifié
        $data['role'] = $data['role'] ?? 'client';

        // Vérifier si l'email existe déjà
        if ($this->userRepository->emailExists($data['email'])) {
            throw ValidationException::withMessages([
                'email' => ['Cet email est déjà utilisé.'],
            ]);
        }

        // Vérifier si le téléphone existe déjà (si fourni)
        if (!empty($data['phone']) && $this->userRepository->phoneExists($data['phone'])) {
            throw ValidationException::withMessages([
                'phone' => ['Ce numéro de téléphone est déjà utilisé.'],
            ]);
        }

        $user = $this->userRepository->create($data);
        $token = $user->createToken('auth_token')->plainTextToken;
        $refreshToken = $this->generateRefreshToken($user, $data['device_name'] ?? null);

        return [
            'user' => $user,
            'token' => $token,
            'refresh_token' => $refreshToken->token,
        ];
    }

    /**
     * Authentifie un utilisateur
     *
     * @param string $email
     * @param string $password
     * @return array ['user' => User, 'token' => string]
     * @throws ValidationException
     */
    public function login(string $email, string $password): array
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Les identifiants sont incorrects.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        $refreshToken = $this->generateRefreshToken($user, request()->header('X-Device-Name'));

        return [
            'user' => $user,
            'token' => $token,
            'refresh_token' => $refreshToken->token,
        ];
    }

    /**
     * Déconnecte un utilisateur
     *
     * @param User $user
     * @return void
     */
    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    /**
     * Rafraîchit le token avec refresh token
     *
     * @param string $refreshToken
     * @return array ['user' => User, 'token' => string, 'refresh_token' => string]
     * @throws ValidationException
     */
    public function refreshToken(string $refreshToken): array
    {
        $token = \App\Models\RefreshToken::where('token', $refreshToken)->first();

        if (!$token || !$token->isValid()) {
            throw ValidationException::withMessages([
                'refresh_token' => ['Le token de rafraîchissement est invalide ou expiré.'],
            ]);
        }

        $user = $token->user;
        
        // Marquer le token comme utilisé
        $token->markAsUsed();

        // Générer nouveau access token
        $accessToken = $user->createToken('auth_token')->plainTextToken;

        // Générer nouveau refresh token (rotation)
        $newRefreshToken = \App\Models\RefreshToken::generate(
            $user,
            $token->device_name,
            request()->ip(),
            request()->userAgent()
        );

        return [
            'user' => $user,
            'access_token' => $accessToken,
            'refresh_token' => $newRefreshToken->token,
            'token_type' => 'Bearer',
        ];
    }

    /**
     * Génère un refresh token lors de l'inscription/connexion
     *
     * @param User $user
     * @param string|null $deviceName
     * @return \App\Models\RefreshToken
     */
    public function generateRefreshToken(User $user, ?string $deviceName = null): \App\Models\RefreshToken
    {
        return \App\Models\RefreshToken::generate(
            $user,
            $deviceName,
            request()->ip(),
            request()->userAgent()
        );
    }
}
