<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\RecommendationEngine;
use App\Services\InteractionTracker;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    use ApiResponses;

    public function __construct(
        protected RecommendationEngine $engine,
        protected InteractionTracker $tracker
    ) {}

    /**
     * Get personalized recommendations for the authenticated user
     */
    public function index(Request $request)
    {
        $limit = $request->integer('limit', 10);
        $recommendations = $this->engine->getRecommendations($request->user(), $limit);

        return $this->success($recommendations);
    }

    /**
     * Get similar listings for a specific property
     */
    public function similar(int $id)
    {
        $listing = Listing::findOrFail($id);
        $similar = $this->engine->getSimilarListings($listing);

        return $this->success($similar);
    }

    /**
     * Log a property view
     */
    public function logView(Request $request, int $id)
    {
        $listing = Listing::findOrFail($id);
        $duration = $request->integer('duration');

        $this->tracker->logView($listing, $request->user(), $duration);

        return $this->success(null, 'Vue enregistrée');
    }

    /**
     * Toggle property favorite
     */
    public function toggleFavorite(Request $request, int $id)
    {
        $listing = Listing::findOrFail($id);
        $isFavorite = $this->tracker->toggleFavorite($listing, $request->user());

        return $this->success(['is_favorite' => $isFavorite], $isFavorite ? 'Ajouté aux favoris' : 'Retiré des favoris');
    }

    /**
     * Get trending properties in user's area (Stub logic for MVP)
     */
    public function trending(Request $request)
    {
        $city = $request->user()->preferences?->preferred_city ?? 'Nador';
        
        $trending = Listing::where('status', 'disponible')
            ->where('city', $city)
            ->orderByDesc('is_featured')
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        return $this->success($trending);
    }
}
