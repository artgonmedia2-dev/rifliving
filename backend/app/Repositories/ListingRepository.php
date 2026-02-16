<?php

namespace App\Repositories;

use App\Models\Listing;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class ListingRepository
{
    /**
     * Récupère les annonces actives avec filtres
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getActiveListings(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Listing::active()
            ->with(['owner:id,name,phone,role,is_verified']);

        // Appliquer filtres
        if (isset($filters['city'])) {
            $query->where('city', 'like', '%' . $filters['city'] . '%');
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (isset($filters['district'])) {
            $query->where('district', 'like', '%' . $filters['district'] . '%');
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (isset($filters['min_surface'])) {
            $query->where('surface', '>=', $filters['min_surface']);
        }

        if (isset($filters['max_surface'])) {
            $query->where('surface', '<=', $filters['max_surface']);
        }

        if (isset($filters['min_rooms'])) {
            $query->where('rooms', '>=', $filters['min_rooms']);
        }

        if (isset($filters['max_rooms'])) {
            $query->where('rooms', '<=', $filters['max_rooms']);
        }

        if (isset($filters['is_featured'])) {
            $query->where('is_featured', $filters['is_featured']);
        }

        // Recherche par texte
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('city', 'like', '%' . $search . '%')
                  ->orWhere('district', 'like', '%' . $search . '%');
            });
        }

        // Tri
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';

        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'surface_desc':
                $query->orderBy('surface', 'desc');
                break;
            case 'featured':
                $query->orderBy('is_featured', 'desc')->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy($sortBy, $sortOrder);
        }

        return $query->paginate($perPage);
    }

    /**
     * Récupère une annonce par ID avec relations
     *
     * @param int $id
     * @return Listing|null
     */
    public function findById(int $id): ?Listing
    {
        return Listing::with(['owner', 'bookings.client'])
            ->find($id);
    }

    /**
     * Récupère les annonces d'un utilisateur
     *
     * @param int $userId
     * @return Collection
     */
    public function getByUserId(int $userId): Collection
    {
        return Listing::where('user_id', $userId)
            ->with(['owner:id,name'])
            ->latest()
            ->get();
    }

    /**
     * Crée une nouvelle annonce
     *
     * @param array $data
     * @return Listing
     */
    public function create(array $data): Listing
    {
        return Listing::create($data);
    }

    /**
     * Met à jour une annonce
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $listing = Listing::findOrFail($id);
        return $listing->update($data);
    }

    /**
     * Supprime une annonce
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $listing = Listing::findOrFail($id);
        return $listing->delete();
    }

    /**
     * Récupère les statistiques pour les filtres (avec cache)
     *
     * @return array
     */
    public function getFilterStats(): array
    {
        return Cache::remember('listings.filter_stats', 3600, function () {
            return [
                'min_price' => Listing::where('status', 'disponible')->min('price') ?? 0,
                'max_price' => Listing::where('status', 'disponible')->max('price') ?? 10000000,
                'min_surface' => Listing::where('status', 'disponible')->min('surface') ?? 0,
                'max_surface' => Listing::where('status', 'disponible')->max('surface') ?? 1000,
            ];
        });
    }

    /**
     * Récupère les annonces vedettes (avec cache)
     *
     * @param int $limit
     * @return Collection
     */
    public function getFeatured(int $limit = 10): Collection
    {
        return Cache::remember("listings.featured.{$limit}", 600, function () use ($limit) {
            return Listing::where('status', 'disponible')
                ->where('is_featured', true)
                ->with(['owner:id,name,phone,role,is_verified'])
                ->latest()
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Récupère les annonces récentes (avec cache)
     *
     * @param int $limit
     * @return Collection
     */
    public function getRecent(int $limit = 10): Collection
    {
        return Cache::remember("listings.recent.{$limit}", 300, function () use ($limit) {
            return Listing::where('status', 'disponible')
                ->with(['owner:id,name,phone,role,is_verified'])
                ->latest()
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Récupère les annonces populaires (avec cache)
     * Basé sur le nombre de vues/réservations
     *
     * @param int $limit
     * @return Collection
     */
    public function getPopular(int $limit = 10): Collection
    {
        return Cache::remember("listings.popular.{$limit}", 600, function () use ($limit) {
            return Listing::where('status', 'disponible')
                ->withCount('bookings')
                ->with(['owner:id,name,phone,role,is_verified'])
                ->orderBy('bookings_count', 'desc')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Met à jour le statut d'une annonce
     *
     * @param int $id
     * @param string $status
     * @return bool
     */
    public function updateStatus(int $id, string $status): bool
    {
        $listing = Listing::findOrFail($id);
        return $listing->update(['status' => $status]);
    }

    /**
     * Bascule le statut vedette d'une annonce
     *
     * @param int $id
     * @return bool
     */
    public function toggleFeatured(int $id): bool
    {
        $listing = Listing::findOrFail($id);
        return $listing->update(['is_featured' => !$listing->is_featured]);
    }
}
