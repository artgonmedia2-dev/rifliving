<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RecommendationConfig;
use App\Models\ListingView;
use App\Models\ListingFavorite;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecommendationAdminController extends Controller
{
    public function index()
    {
        $configs = RecommendationConfig::all();
        
        // Basic analytics
        $stats = [
            'total_views' => ListingView::count(),
            'total_favorites' => ListingFavorite::count(),
            'top_properties' => Listing::withCount('views')
                ->orderByDesc('views_count')
                ->take(5)
                ->get(),
            'recent_views_trend' => ListingView::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->take(7)
                ->get(),
        ];

        return view('admin.recommendations.index', compact('configs', 'stats'));
    }

    public function updateWeights(Request $request)
    {
        $request->validate([
            'weights' => 'required|array',
            'weights.*' => 'required|numeric|min:0|max:1',
        ]);

        foreach ($request->weights as $key => $value) {
            RecommendationConfig::where('key', $key)->update(['value' => $value]);
        }

        return redirect()->back()->with('success', 'Poids de recommandation mis à jour avec succès.');
    }
}
