<?php

namespace App\Services;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ListingService
{
    /**
     * Traiter et sauvegarder les photos uploadées
     */
    public function processPhotos(Request $request, ?Listing $listing = null): array
    {
        $photos = [];
        
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                if ($photo->isValid()) {
                    $filename = 'listings/' . Str::uuid() . '.' . $photo->getClientOriginalExtension();
                    $path = $photo->storeAs('public', $filename);
                    $photos[] = Storage::url($filename);
                }
            }
        }
        
        // Si des photos existent déjà, les conserver
        if ($listing && $listing->photos) {
            $existingPhotos = is_array($listing->photos) ? $listing->photos : json_decode($listing->photos, true);
            $photos = array_merge($existingPhotos ?? [], $photos);
        }
        
        return $photos;
    }
    
    /**
     * Supprimer les photos
     */
    public function deletePhotos(array $photos): void
    {
        foreach ($photos as $photo) {
            if (str_contains($photo, '/storage/')) {
                $path = str_replace('/storage/', '', parse_url($photo, PHP_URL_PATH));
                Storage::disk('public')->delete($path);
            }
        }
    }
    
    /**
     * Supprimer une photo spécifique
     */
    public function deletePhoto(Listing $listing, string $photoUrl): bool
    {
        $photos = is_array($listing->photos) ? $listing->photos : json_decode($listing->photos, true);
        
        if ($photos && in_array($photoUrl, $photos)) {
            $photos = array_values(array_filter($photos, fn($p) => $p !== $photoUrl));
            $listing->update(['photos' => $photos]);
            
            // Supprimer le fichier
            if (str_contains($photoUrl, '/storage/')) {
                $path = str_replace('/storage/', '', parse_url($photoUrl, PHP_URL_PATH));
                Storage::disk('public')->delete($path);
            }
            
            return true;
        }
        
        return false;
    }
    
    /**
     * Valider les données d'une annonce
     */
    public function validateListingData(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'title' => $isUpdate ? 'sometimes|required|string|max:255' : 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => $isUpdate ? 'sometimes|required|in:vente,location' : 'required|in:vente,location',
            'category' => $isUpdate ? 'sometimes|required|in:appartement,maison,terrain,local_commercial' : 'required|in:appartement,maison,terrain,local_commercial',
            'price' => $isUpdate ? 'sometimes|required|numeric|min:0' : 'required|numeric|min:0',
            'surface' => 'nullable|integer|min:0',
            'rooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'city' => $isUpdate ? 'sometimes|required|string|max:255' : 'required|string|max:255',
            'district' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => $isUpdate ? 'sometimes|required|in:disponible,reserve,vendu,loue' : 'nullable|in:disponible,reserve,vendu,loue',
            'is_featured' => 'nullable|boolean',
            'photos' => 'nullable|array',
            'photos.*' => 'nullable|file|image|mimes:jpeg,jpg,png,webp|max:5120', // 5MB max
        ];
        
        return $request->validate($rules);
    }
}
