<?php

namespace App\Services;

use App\Models\User;
use App\Models\Listing;
use App\Models\ListingView;
use App\Models\ListingFavorite;
use App\Models\UserSearch;

class InteractionTracker
{
    public function __construct(
        protected LeadIntelligenceService $leadService
    ) {}

    /**
     * Log a property view
     */
    public function logView(Listing $listing, ?User $user, ?int $duration = null): void
    {
        ListingView::create([
            'user_id' => $user?->id,
            'listing_id' => $listing->id,
            'view_duration' => $duration,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        if ($user) {
            $this->leadService->recordSignal($user, 'property_view', [
                'listing_id' => $listing->id,
                'category' => $listing->category
            ]);
        }
    }

    /**
     * Toggle property favorite
     */
    public function toggleFavorite(Listing $listing, User $user): bool
    {
        $favorite = ListingFavorite::where('user_id', $user->id)
            ->where('listing_id', $listing->id)
            ->first();

        if (!$favorite) {
            $this->leadService->recordSignal($user, 'property_favorite', ['listing_id' => $listing->id]);
        }

        return !$favorite;
    }

    /**
     * Log a search query
     */
    public function logSearch(?User $user, ?string $query, array $filters = [], int $resultsCount = 0): void
    {
        UserSearch::create([
            'user_id' => $user?->id,
            'query' => $query,
            'filters' => $filters,
            'results_count' => $resultsCount,
        ]);

        if ($user) {
            $this->leadService->recordSignal($user, 'search_performed', [
                'query' => $query,
                'filters' => $filters
            ]);
        }
    }
}
