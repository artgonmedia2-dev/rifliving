<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Fetch featured listings
        $featuredListings = Listing::with('owner')
            ->where('is_featured', true)
            ->where('status', 'disponible')
            ->latest()
            ->take(6)
            ->get();

        // If no featured listings, just get the latest ones
        if ($featuredListings->isEmpty()) {
            $featuredListings = Listing::with('owner')
                ->where('status', 'disponible')
                ->latest()
                ->take(6)
                ->get();
        }

        // Platform Stats
        $stats = [
            'listings_count' => Listing::where('status', 'disponible')->count(),
            'semsars_count' => User::where('role', 'semsar')->where('is_verified', true)->count(),
            'cities_count' => Listing::distinct('city')->count() ?: 1,
        ];

        return view('welcome', compact('featuredListings', 'stats'));
    }
}
