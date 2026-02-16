<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\ListingRepository;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function __construct(
        private ListingRepository $listingRepository
    ) {}

    public function index()
    {
        // Utiliser une méthode du repository ou créer une méthode getAll
        $listings = \App\Models\Listing::with('owner')
            ->latest()
            ->paginate(20);
        
        return view('admin.listings.index', compact('listings'));
    }
    
    public function show($id)
    {
        $listing = $this->listingRepository->findById($id);
        
        if (!$listing) {
            abort(404, 'Annonce non trouvée');
        }
        
        return view('admin.listings.show', compact('listing'));
    }
    
    public function destroy($id)
    {
        $this->listingRepository->delete($id);
        
        return redirect()->route('admin.listings.index')->with('success', 'Annonce supprimée avec succès');
    }
    
    public function toggleFeatured($id)
    {
        $this->listingRepository->toggleFeatured($id);
        
        return redirect()->back()->with('success', 'Statut de vedette modifié');
    }
}
