<?php

namespace App\Http\Requests\Listing;

use Illuminate\Foundation\Http\FormRequest;

class UpdateListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'type' => 'sometimes|required|in:vente,location',
            'category' => 'sometimes|required|in:appartement,maison,terrain,local_commercial',
            'city' => 'sometimes|required|string|max:255',
            'district' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'surface' => 'nullable|integer|min:0',
            'rooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'sometimes|required|in:disponible,reserve,vendu,loue',
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => [
                'required',
                File::image()
                    ->max(5120) // 5MB
                    ->dimensions('min_width=400,min_height=300')
                    ->mimes('jpeg,jpg,png,webp'),
            ],
        ];
    }
}
