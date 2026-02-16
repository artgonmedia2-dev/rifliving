<?php

namespace App\Services;

use App\Models\User;
use App\Models\Listing;
use App\Models\Booking;
use App\Models\ListingView;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BIAnalyticsService
{
    /**
     * Get the sales funnel data
     */
    public function getSalesFunnel(?string $city = null, ?Carbon $startDate = null, ?Carbon $endDate = null)
    {
        $startDate = $startDate ?? now()->subDays(30);
        $endDate = $endDate ?? now();

        $query = ListingView::query()
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($city) {
            $query->whereHas('listing', fn($q) => $q->where('city', $city));
        }

        $views = $query->count();
        
        // Leads (Bookings)
        $bookingQuery = Booking::whereBetween('created_at', [$startDate, $endDate]);
        if ($city) {
            $bookingQuery->whereHas('listing', fn($q) => $q->where('city', $city));
        }
        $leads = $bookingQuery->count();

        // Conversions (Bookings marked as confirmed or finished)
        // Note: For now we'll treat 'finished' as a successful conversion
        $conversionQuery = clone $bookingQuery;
        $conversions = $conversionQuery->where('status', 'confirmée')->count();

        return [
            'views' => $views,
            'leads' => $leads,
            'conversions' => $conversions,
            'conversion_rate' => $views > 0 ? round(($conversions / $views) * 100, 2) : 0,
            'lead_to_conversion' => $leads > 0 ? round(($conversions / $leads) * 100, 2) : 0,
        ];
    }

    /**
     * Get property performance stats
     */
    public function getPropertyPerformance(int $limit = 5)
    {
        return Listing::withCount(['views', 'bookings'])
            ->orderByDesc('views_count')
            ->take($limit)
            ->get()
            ->map(function ($listing) {
                return [
                    'id' => $listing->id,
                    'title' => $listing->title,
                    'views' => $listing->views_count,
                    'leads' => $listing->bookings_count,
                    'engagement_score' => $listing->views_count > 0 ? round(($listing->bookings_count / $listing->views_count) * 100, 2) : 0,
                ];
            });
    }

    /**
     * Get demand trends (searches by city)
     */
    public function getMarketDemand()
    {
        return ListingView::join('listings', 'listing_views.listing_id', '=', 'listings.id')
            ->select('listings.city', DB::raw('count(*) as count'))
            ->groupBy('listings.city')
            ->orderByDesc('count')
            ->take(5)
            ->get();
    }

    /**
     * Get agent performance rankings
     */
    public function getAgentPerformance()
    {
        return User::where('role', 'semsar')
            ->withCount(['listings', 'bookings'])
            ->orderByDesc('bookings_count')
            ->take(5)
            ->get()
            ->map(function ($agent) {
                return [
                    'name' => $agent->name,
                    'listings' => $agent->listings_count,
                    'total_leads' => $agent->bookings_count,
                    // Simple logic: success rate based on confirmed bookings
                    'success_rate' => $agent->bookings()
                        ->where('status', 'confirmée')
                        ->count() / max(1, $agent->bookings_count) * 100
                ];
            });
    }

    /**
     * Generate actionable insights
     */
    public function getActionableInsights()
    {
        $insights = [];

        // 1. Low performing listings (Lots of views, no leads)
        $lowPerforming = Listing::withCount(['views', 'bookings'])
            ->having('views_count', '>', 50)
            ->having('bookings_count', '=', 0)
            ->take(3)
            ->get();

        foreach ($lowPerforming as $l) {
            $insights[] = [
                'type' => 'warning',
                'title' => 'Engagement faible',
                'message' => "L'annonce '{$l->title}' a plus de {$l->views_count} vues mais aucun contact. Vérifiez le prix ou la qualité des photos.",
                'listing_id' => $l->id
            ];
        }

        // 2. High demand area detection
        $demand = $this->getMarketDemand()->first();
        if ($demand) {
            $insights[] = [
                'type' => 'info',
                'title' => 'Opportunité de marché',
                'message' => "La ville de {$demand->city} connaît actuellement la plus forte demande sur la plateforme.",
            ];
        }

        return $insights;
    }
}
