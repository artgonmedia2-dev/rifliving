<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    /**
     * Récupère un utilisateur par ID avec relations
     *
     * @param int $id
     * @return User|null
     */
    public function findById(int $id): ?User
    {
        return User::with(['listings', 'bookings', 'preferences'])
            ->find($id);
    }

    /**
     * Récupère un utilisateur par email
     *
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Récupère un utilisateur par téléphone
     *
     * @param string $phone
     * @return User|null
     */
    public function findByPhone(string $phone): ?User
    {
        return User::where('phone', $phone)->first();
    }

    /**
     * Récupère les utilisateurs par rôle
     *
     * @param string $role
     * @return Collection
     */
    public function getByRole(string $role): Collection
    {
        return User::where('role', $role)
            ->latest()
            ->get();
    }

    /**
     * Récupère les semsars vérifiés
     *
     * @param int $limit
     * @return Collection
     */
    public function getVerifiedSemsars(int $limit = 10): Collection
    {
        return User::where('role', 'semsar')
            ->where('is_verified', true)
            ->withCount(['listings', 'reviews'])
            ->orderBy('listings_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Crée un nouvel utilisateur
     *
     * @param array $data
     * @return User
     */
    public function create(array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // Extract non-fillable fields before mass assignment
        $role = $data['role'] ?? 'client';
        $isVerified = $data['is_verified'] ?? false;
        unset($data['role'], $data['is_verified']);

        $user = User::create($data);

        // Set non-fillable fields explicitly (security: prevents mass assignment escalation)
        $user->role = $role;
        $user->is_verified = $isVerified;
        $user->save();

        return $user;
    }

    /**
     * Met à jour un utilisateur
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $user = User::findOrFail($id);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // Handle non-fillable fields explicitly
        if (isset($data['role'])) {
            $user->role = $data['role'];
            unset($data['role']);
        }
        if (isset($data['is_verified'])) {
            $user->is_verified = $data['is_verified'];
            unset($data['is_verified']);
        }

        $user->fill($data);
        return $user->save();
    }

    /**
     * Met à jour le statut de vérification d'un semsar
     *
     * @param int $id
     * @param bool $verified
     * @return bool
     */
    public function updateVerificationStatus(int $id, bool $verified): bool
    {
        $user = User::findOrFail($id);
        return $user->update(['is_verified' => $verified]);
    }

    /**
     * Met à jour le rôle d'un utilisateur
     *
     * @param int $id
     * @param string $role
     * @return bool
     */
    public function updateRole(int $id, string $role): bool
    {
        $user = User::findOrFail($id);
        return $user->update(['role' => $role]);
    }

    /**
     * Supprime un utilisateur
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $user = User::findOrFail($id);
        return $user->delete();
    }

    /**
     * Vérifie si un email existe déjà
     *
     * @param string $email
     * @param int|null $excludeId
     * @return bool
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $query = User::where('email', $email);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Vérifie si un téléphone existe déjà
     *
     * @param string $phone
     * @param int|null $excludeId
     * @return bool
     */
    public function phoneExists(string $phone, ?int $excludeId = null): bool
    {
        if (empty($phone)) {
            return false;
        }

        $query = User::where('phone', $phone);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
