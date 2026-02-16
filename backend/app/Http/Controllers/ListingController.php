<?php

namespace App\Http\Controllers;

use Exception;
use Log;
use App\Models\Listing;
use App\Repositories\ListingRepository;
use App\Http\Requests\Listing\StoreListingRequest;
use App\Http\Requests\Listing\UpdateListingRequest;
use App\Http\Resources\ListingResource;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    use \App\Traits\ApiResponses;

    public function __construct(
        private ListingRepository $listingRepository
    ) {}

    public function index(Request $request)
    {
        // Préparer les filtres
        $filters = $request->only([
            'city', 'category', 'type', 'district', 
            'max_price', 'min_price', 'is_featured', 'search'
        ]);
        
        if ($request->has('is_featured')) {
            $filters['is_featured'] = $request->boolean('is_featured');
        }
        
        $filters['sort_by'] = $request->get('sort_by', 'created_at');
        $filters['sort_order'] = $request->get('sort_order', 'desc');

        // Cache pour listings populaires (sans filtres complexes)
        $cacheKey = 'listings.index.' . md5(json_encode($filters));
        $listings = \Cache::remember($cacheKey, 300, function () use ($filters) {
            return $this->listingRepository->getActiveListings($filters, 20);
        });

        return $this->success(ListingResource::collection($listings));
    }

    public function show($id)
    {
        $listing = $this->listingRepository->findById($id);
        
        if (!$listing) {
            return $this->error('Annonce non trouvée', 404);
        }
        
        return $this->success(new ListingResource($listing));
    }

    public function store(StoreListingRequest $request)
    {
        try {
            $user = $request->user();
            
            if (!in_array($user->role, ['semsar', 'proprietaire', 'admin'])) {
                return $this->error('Vous n\'avez pas les droits pour créer une annonce', 403);
            }

            if ($user->role === 'semsar' && !$user->is_verified) {
                return $this->error('Votre compte semsar doit être vérifié avant de créer des annonces', 403);
            }

            $validated = $request->validated();
            
            // Check Agency Property Limit
            $agency = \App\Models\Agency::whereHas('members', function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('agency_users.status', 'active');
            })->first();

            if ($agency && $agency->hasReachedPropertyLimit()) {
                return $this->error("La limite de propriétés pour votre agence ($agency->max_properties) a été atteinte.", 403);
            }

            $photoPaths = [];
            
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('listings', 'public');
                    $photoPaths[] = asset('storage/' . $path);
                }
            }

            $data = $validated;
            $data['photos'] = $photoPaths;
            $data['user_id'] = $user->id;
            $data['status'] = 'disponible';

            // Traiter les images en arrière-plan
            foreach ($photoPaths as $photoPath) {
                $relativePath = str_replace(asset('storage/'), '', $photoPath);
                \App\Jobs\ProcessImageUpload::dispatch(
                    $relativePath,
                    'listings',
                    1200,
                    800,
                    true // Créer thumbnail
                );
            }

            $listing = $this->listingRepository->create($data);
            
            // Invalider le cache
            \Cache::forget('listings.index.*');
            \Cache::forget('listings.featured.*');
            \Cache::forget('listings.recent.*');
            \Cache::forget('listings.popular.*');

            return $this->success(new ListingResource($listing->load('owner')), 'Annonce créée avec succès', 201);
        } catch (Exception $e) {
            Log::error('Listing Store Error: ' . $e->getMessage());
            return $this->error('Une erreur est survenue lors de la création de l\'annonce.', 500);
        }
    }

    public function update(UpdateListingRequest $request, $id)
    {
        try {
            // Vérifier que l'annonce existe et que l'utilisateur est propriétaire
            $listing = Listing::findOrFail($id);
            
            // Utiliser Policy pour vérification de propriété
            $this->authorize('update', $listing);
            $validated = $request->validated();
            
            $data = $validated;
            
            if ($request->hasFile('photos')) {
                $photoPaths = [];
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('listings', 'public');
                    $photoPaths[] = asset('storage/' . $path);
                }
                $data['photos'] = $photoPaths;
            }

            $this->listingRepository->update($id, $data);
            $listing->refresh();

            // Broadcast real-time sync
            event(new \App\Events\Sync\ListingStateUpdated($listing, 'update'));

            return $this->success(new ListingResource($listing->load('owner')), 'Annonce mise à jour');
        } catch (Exception $e) {
            Log::error('Listing Update Error: ' . $e->getMessage());
            return $this->error('Une erreur est survenue lors de la mise à jour de l\'annonce.', 500);
        }
    }
    
    public function destroy(Request $request, $id) {
        try {
            // Vérifier que l'annonce existe et que l'utilisateur est propriétaire
            $listing = Listing::findOrFail($id);
            
            // Utiliser Policy pour vérification de propriété
            $this->authorize('delete', $listing);
            $this->listingRepository->delete($id);

            // Broadcast real-time deletion
            event(new \App\Events\Sync\ListingStateUpdated($listing, 'delete'));

            return $this->success(null, 'Annonce supprimée');
        } catch (Exception $e) {
            Log::error('Listing Delete Error: ' . $e->getMessage());
            return $this->error('Une erreur est survenue lors de la suppression de l\'annonce.', 500);
        }
    }

    public function myListings(Request $request)
    {
        $listings = $this->listingRepository->getByUserId($request->user()->id);
        return $this->success(ListingResource::collection($listings));
    }
}
