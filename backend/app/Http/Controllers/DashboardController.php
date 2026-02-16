<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Listing;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private const CACHE_TTL = 300; // 5 minutes
    private const MONTHS_TO_DISPLAY = 6;

    /**
     * Afficher le tableau de bord admin
     */
    public function index()
    {
        $stats = $this->getCachedStats();
        $chartData = $this->getChartData();
        $recentActivity = $this->getRecentActivity();
        $additionalStats = $this->getAdditionalStats();

        return view('admin.dashboard', array_merge(
            $stats,
            $chartData,
            $recentActivity,
            $additionalStats
        ));
    }

    /**
     * Récupère les statistiques avec cache
     */
    private function getCachedStats(): array
    {
        return Cache::remember('dashboard.stats', self::CACHE_TTL, function () {
            return [
                'totalUsers' => User::count(),
                'totalClients' => User::where('role', 'client')->count(),
                'totalSemsars' => User::where('role', 'semsar')->count(),
                'totalProprietaires' => User::where('role', 'proprietaire')->count(),
                'totalAdmins' => User::where('role', 'admin')->count(),
                'semsarsPending' => User::where('role', 'semsar')
                    ->where('is_verified', false)
                    ->count(),
                'totalListings' => Listing::count(),
                'activeListings' => Listing::where('status', 'disponible')->count(),
                'reservedListings' => Listing::where('status', 'reserve')->count(),
                'soldListings' => Listing::where('status', 'vendu')->count(),
                'rentedListings' => Listing::where('status', 'loue')->count(),
                'featuredListings' => Listing::where('is_featured', true)->count(),
                'totalBookings' => Booking::count(),
                'pendingBookings' => Booking::where('status', 'en_attente')->count(),
                'confirmedBookings' => Booking::where('status', 'confirme')->count(),
                'cancelledBookings' => Booking::where('status', 'annule')->count(),
            ];
        });
    }

    /**
     * Récupère les données pour les graphiques
     */
    private function getChartData(): array
    {
        return Cache::remember('dashboard.charts', self::CACHE_TTL, function () {
            $months = $this->generateMonthKeys();
            
            // Requête optimisée avec une seule requête SQL par type (database-agnostic)
            $driver = DB::getDriverName();
            
            if ($driver === 'mysql') {
                $monthFormat = "DATE_FORMAT(created_at, '%Y-%m')";
            } elseif ($driver === 'pgsql') {
                $monthFormat = "TO_CHAR(created_at, 'YYYY-MM')";
            } else {
                // SQLite fallback
                $monthFormat = "strftime('%Y-%m', created_at)";
            }
            
            $listingsData = Listing::select(
                DB::raw("{$monthFormat} as month"),
                DB::raw('COUNT(*) as total')
            )
                ->where('created_at', '>=', now()->subMonths(self::MONTHS_TO_DISPLAY))
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();

            $bookingsData = Booking::select(
                DB::raw("{$monthFormat} as month"),
                DB::raw('COUNT(*) as total')
            )
                ->where('created_at', '>=', now()->subMonths(self::MONTHS_TO_DISPLAY))
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();

            // Fusionner avec mois par défaut
            $listingsData = array_merge($months, $listingsData);
            $bookingsData = array_merge($months, $bookingsData);
            ksort($listingsData);
            ksort($bookingsData);

            // Préparer labels et données
            $chartLabels = [];
            $chartListingsData = [];
            $chartBookingsData = [];

            foreach ($listingsData as $month => $count) {
                try {
                    $chartLabels[] = Carbon::createFromFormat('Y-m', $month)
                        ->locale('fr')
                        ->format('M Y');
                    $chartListingsData[] = $count;
                } catch (\Exception $e) {
                    $chartLabels[] = $month;
                    $chartListingsData[] = $count;
                }
            }

            foreach ($bookingsData as $month => $count) {
                $chartBookingsData[] = $count;
            }

            // S'assurer que les tableaux ont la même longueur
            $maxLength = max(count($chartLabels), count($chartListingsData), count($chartBookingsData));
            $chartLabels = array_pad($chartLabels, $maxLength, '');
            $chartListingsData = array_pad($chartListingsData, $maxLength, 0);
            $chartBookingsData = array_pad($chartBookingsData, $maxLength, 0);

            return [
                'chartLabels' => $chartLabels,
                'chartListingsData' => $chartListingsData,
                'chartBookingsData' => $chartBookingsData,
            ];
        });
    }

    /**
     * Récupère l'activité récente
     */
    private function getRecentActivity(): array
    {
        return [
            'recentListings' => Listing::select('id', 'title', 'user_id', 'created_at')
                ->with(['owner:id,name'])
                ->latest()
                ->limit(5)
                ->get(),
            'recentBookings' => Booking::select('id', 'listing_id', 'client_id', 'status', 'requested_date', 'created_at')
                ->with(['listing:id,title', 'client:id,name'])
                ->latest()
                ->limit(5)
                ->get(),
            'pendingSemsars' => User::select('id', 'name', 'email', 'created_at')
                ->where('role', 'semsar')
                ->where('is_verified', false)
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Récupère les statistiques additionnelles
     */
    private function getAdditionalStats(): array
    {
        return Cache::remember('dashboard.additional_stats', self::CACHE_TTL, function () {
            // Statistiques par Type
            $listingsByType = Listing::select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->get()
                ->pluck('total', 'type');
            
            $listingsByCategory = Listing::select('category', DB::raw('count(*) as total'))
                ->groupBy('category')
                ->get()
                ->pluck('total', 'category');
            
            $listingsByCity = Listing::select('city', DB::raw('count(*) as total'))
                ->groupBy('city')
                ->orderByDesc('total')
                ->limit(5)
                ->get()
                ->pluck('total', 'city');
            
            // Revenus (si applicable)
            $totalRevenue = Listing::whereIn('status', ['vendu', 'loue'])
                ->sum('price');

            // Données pour le calendrier (réservations des 30 prochains jours)
            $upcomingBookings = Booking::with(['listing:id,title', 'client:id,name'])
                ->where('requested_date', '>=', now())
                ->where('requested_date', '<=', now()->addDays(30))
                ->orderBy('requested_date')
                ->get()
                ->map(function ($booking) {
                    // Vérifier que requested_date est bien un objet Carbon
                    if (!$booking->requested_date instanceof Carbon) {
                        $startDate = Carbon::parse($booking->requested_date);
                    } else {
                        $startDate = $booking->requested_date->copy();
                    }
                    
                    return [
                        'id' => $booking->id,
                        'title' => ($booking->listing && $booking->listing->title) 
                            ? $booking->listing->title 
                            : 'Annonce #' . $booking->listing_id,
                        'start' => $startDate->format('Y-m-d H:i:s'),
                        'end' => $startDate->copy()->addHours(1)->format('Y-m-d H:i:s'),
                        'status' => $booking->status,
                        'client' => ($booking->client && $booking->client->name) 
                            ? $booking->client->name 
                            : 'N/A',
                        'color' => $booking->status === 'confirme' 
                            ? '#10b981' 
                            : ($booking->status === 'en_attente' ? '#f59e0b' : '#ef4444'),
                    ];
                });

            return [
                'listingsByType' => $listingsByType,
                'listingsByCategory' => $listingsByCategory,
                'listingsByCity' => $listingsByCity,
                'totalRevenue' => $totalRevenue,
                'upcomingBookings' => $upcomingBookings,
            ];
        });
    }

    /**
     * Génère les clés de mois pour les graphiques
     */
    private function generateMonthKeys(): array
    {
        $months = [];
        for ($i = self::MONTHS_TO_DISPLAY - 1; $i >= 0; $i--) {
            $monthKey = now()->subMonths($i)->format('Y-m');
            $months[$monthKey] = 0;
        }
        return $months;
    }
}
