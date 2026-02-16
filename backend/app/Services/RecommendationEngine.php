<?php

namespace App\Services;

use App\Models\User;
use App\Models\Listing;
use App\Models\RecommendationConfig;
use App\Models\ListingView;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class RecommendationEngine
{
    /**
     * Get personalized recommendations for a user
     */
    public function getRecommendations(User $user, int $limit = 10): Collection
    {
        $cacheKey = "user_recommendations_{$user->id}";

        return Cache::remember($cacheKey, now()->addHours(2), function () use ($user, $limit) {
            $listings = Listing::where('status', 'disponible')
                // Basic filtering to reduce set for scoring (optional optimization)
                ->take(100) 
                ->get();

            return $listings->map(function ($listing) use ($user) {
                $listing->match_score = $this->calculateMatchScore($user, $listing);
                return $listing;
            })
            ->sortByDesc('match_score')
            ->take($limit)
            ->values();
        });
    }

    /**
     * Get similar listings for a specific property
     */
    public function getSimilarListings(Listing $listing, int $limit = 5): Collection
    {
        return Listing::where('status', 'disponible')
            ->where('id', '!=', $listing->id)
            ->where(function ($query) use ($listing) {
                $query->where('city', $listing->city)
                      ->orWhere('category', $listing->category);
            })
            ->take(50)
            ->get()
            ->map(function ($l) use ($listing) {
                // Simplified content-based similarity
                $score = 0;
                if ($l->city === $listing->city) $score += 40;
                if ($l->category === $listing->category) $score += 30;
                if ($l->type === $listing->type) $score += 10;
                
                // Price proximity (within 20%)
                $priceDiff = abs($l->price - $listing->price);
                if ($priceDiff < ($listing->price * 0.2)) $score += 20;

                $l->match_score = $score;
                return $l;
            })
            ->sortByDesc('match_score')
            ->take($limit)
            ->values();
    }

    /**
     * Core Scoring Algorithm
     */
    public function calculateMatchScore(User $user, Listing $listing): float
    {
        $weights = [
            'price' => RecommendationConfig::getValue('weight_price', 0.35),
            'location' => RecommendationConfig::getValue('weight_location', 0.25),
            'category' => RecommendationConfig::getValue('weight_category', 0.15),
            'behavior' => RecommendationConfig::getValue('weight_behavior', 0.15),
            'recency' => RecommendationConfig::getValue('weight_recency', 0.10),
        ];

        $score = 0;
        $prefs = $user->preferences; // Assuming User.php has a relationship to UserPreference

        // 1. Price Similarity
        if ($prefs && $prefs->max_price > 0) {
            $midBudget = ($prefs->min_price + $prefs->max_price) / 2;
            $priceDiff = abs($listing->price - $midBudget);
            $priceScore = max(0, 1 - ($priceDiff / $midBudget));
            $score += $priceScore * $weights['price'];
        }

        // 2. Location Match
        if ($prefs && $prefs->preferred_city) {
            $locationScore = (strtolower($listing->city) === strtolower($prefs->preferred_city)) ? 1 : 0;
            $score += $locationScore * $weights['location'];
        }

        // 3. Category Match
        if ($prefs && $prefs->preferred_category) {
            $categoryScore = ($listing->category === $prefs->preferred_category) ? 1 : 0;
            $score += $categoryScore * $weights['category'];
        }

        // 4. Behavioral Score (Implicit)
        // Check if user has viewed properties in the same category or city recently
        $recentCategories = ListingView::where('user_id', $user->id)
            ->join('listings', 'listing_views.listing_id', '=', 'listings.id')
            ->orderBy('listing_views.created_at', 'desc')
            ->take(20)
            ->pluck('category')
            ->unique();
            
        if ($recentCategories->contains($listing->category)) {
            $score += 0.5 * $weights['behavior']; // Half weight if category matches behavior
        }

        // 5. Recency Boost
        $daysOld = $listing->created_at->diffInDays(now());
        $recencyScore = max(0, 1 - ($daysOld / 30)); // Boost for listings < 30 days old
        $score += $recencyScore * $weights['recency'];

        return round($score * 100, 2); // Return 0-100 score
    }
}
