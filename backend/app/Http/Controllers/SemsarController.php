<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Resources\ListingResource;
use Illuminate\Http\Request;

class SemsarController extends Controller
{
    use \App\Traits\ApiResponses;

    /**
     * Liste des Semsars vérifiés (Top Semsars)
     */
    public function index()
    {
        $semsars = User::where('role', 'semsar')
            ->where('is_verified', true)
            ->withCount('listings')
            ->latest()
            ->take(10)
            ->get();

        $semsars->each(function ($semsar) {
            $semsar->rating = 4.5 + (rand(0, 4) / 10);
        });

        return $this->success(UserResource::collection($semsars));
    }

    public function show($id)
    {
        $semsar = User::whereIn('role', ['semsar', 'proprietaire', 'admin'])
            ->withCount('listings')
            ->findOrFail($id);

        $listings = $semsar->listings()
            ->where('status', 'disponible')
            ->latest()
            ->get();

        return $this->success([
            'agent' => new UserResource($semsar),
            'listings' => ListingResource::collection($listings),
        ]);
    }
}
