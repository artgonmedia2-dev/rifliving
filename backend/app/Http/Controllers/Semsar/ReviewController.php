<?php

namespace App\Http\Controllers\Semsar;

use App\Http\Controllers\Controller;
use App\Models\SemsarReview;
use App\Models\User;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Créer un avis sur un semsar
     */
    public function store(Request $request, $semsarId)
    {
        $semsar = User::where('role', 'semsar')
            ->where('is_verified', true)
            ->findOrFail($semsarId);

        $validated = $request->validate([
            'listing_id' => 'nullable|exists:listings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Vérifier que le client n'a pas déjà noté ce semsar pour ce listing
        $existingReview = SemsarReview::where('semsar_id', $semsarId)
            ->where('client_id', auth()->id())
            ->where('listing_id', $validated['listing_id'] ?? null)
            ->first();

        if ($existingReview) {
            return back()->withErrors(['rating' => 'Vous avez déjà noté ce semsar pour cette annonce']);
        }

        SemsarReview::create([
            'semsar_id' => $semsarId,
            'client_id' => auth()->id(),
            'listing_id' => $validated['listing_id'] ?? null,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'is_approved' => false, // En attente de modération admin
        ]);

        return back()->with('success', 'Votre avis a été soumis et sera publié après modération');
    }
}
