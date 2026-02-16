<?php

namespace App\Http\Controllers;

use Exception;
use Log;
use App\Services\AuthService;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    use \App\Traits\ApiResponses;

    public function __construct(
        private AuthService $authService
    ) {}

    public function register(RegisterRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->authService->register($validated);

            return $this->success([
                'access_token' => $result['token'],
                'refresh_token' => $result['refresh_token'],
                'token_type' => 'Bearer',
                'user' => new UserResource($result['user']),
            ], 'Inscription réussie', 201);
        } catch (ValidationException $e) {
            return $this->error($e->getMessage(), 422, $e->errors());
        } catch (Exception $e) {
            Log::error('Registration Error: ' . $e->getMessage());
            return $this->error('Une erreur est survenue lors de l\'inscription.', 500);
        }
    }

    public function login(LoginRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->authService->login($validated['email'], $validated['password']);

            return $this->success([
                'access_token' => $result['token'],
                'refresh_token' => $result['refresh_token'],
                'token_type' => 'Bearer',
                'user' => new UserResource($result['user']),
            ], 'Connexion réussie');
        } catch (ValidationException $e) {
            return $this->error($e->getMessage(), 422, $e->errors());
        } catch (Exception $e) {
            Log::error('Login Error: ' . $e->getMessage());
            return $this->error('Une erreur est survenue lors de la connexion.', 500);
        }
    }

    public function refresh(Request $request)
    {
        try {
            $validated = $request->validate([
                'refresh_token' => 'required|string',
            ]);

            $result = $this->authService->refreshToken($validated['refresh_token']);

            return $this->success([
                'access_token' => $result['access_token'],
                'refresh_token' => $result['refresh_token'],
                'token_type' => 'Bearer',
                'user' => new UserResource($result['user']),
            ], 'Token rafraîchi avec succès');
        } catch (ValidationException $e) {
            return $this->error($e->getMessage(), 422, $e->errors());
        } catch (Exception $e) {
            Log::error('Refresh Token Error: ' . $e->getMessage());
            return $this->error('Erreur lors du rafraîchissement du token.', 401);
        }
    }
    
    public function logout(Request $request) {
        $this->authService->logout($request->user());
        return $this->success(null, 'Déconnecté avec succès');
    }

    public function me(Request $request) {
        return $this->success(new UserResource($request->user()));
    }
}
