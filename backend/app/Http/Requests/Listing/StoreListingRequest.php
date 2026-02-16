<?php

namespace App\Http\Requests\Listing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class StoreListingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['proprietaire', 'semsar', 'admin']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255', 'min:3'],
            'description' => ['required', 'string', 'max:5000', 'min:10'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'type' => ['required', 'in:vente,location'],
            'category' => ['required', 'in:appartement,maison,terrain,local_commercial'],
            'city' => ['required', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'surface' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'rooms' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photos' => ['required', 'array', 'min:1', 'max:10'],
            'photos.*' => [
                'required',
                File::image()
                    ->max(5120) // 5MB
                    ->dimensions('min_width=400,min_height=300')
                    ->mimes('jpeg,jpg,png,webp'),
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Le titre est requis.',
            'title.min' => 'Le titre doit contenir au moins 3 caractères.',
            'description.required' => 'La description est requise.',
            'description.min' => 'La description doit contenir au moins 10 caractères.',
            'price.required' => 'Le prix est requis.',
            'price.min' => 'Le prix doit être positif.',
            'photos.required' => 'Au moins une photo est requise.',
            'photos.min' => 'Au moins une photo est requise.',
            'photos.max' => 'Maximum 10 photos autorisées.',
            'photos.*.image' => 'Les fichiers doivent être des images.',
            'photos.*.mimes' => 'Les images doivent être au format JPEG, PNG ou WebP.',
            'photos.*.max' => 'Chaque image ne peut pas dépasser 5MB.',
            'photos.*.dimensions' => 'Les images doivent faire au moins 400x300 pixels.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Vérifier type MIME réel des fichiers
        if ($this->hasFile('photos')) {
            foreach ($this->file('photos') as $index => $file) {
                $mimeType = $file->getMimeType();
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
                
                if (!in_array($mimeType, $allowedMimes)) {
                    $this->getValidatorInstance()->errors()->add(
                        "photos.{$index}",
                        "Type de fichier non autorisé: {$mimeType}. Formats acceptés: JPEG, PNG, WebP"
                    );
                }
            }
        }
    }
}
