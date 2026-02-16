<?php

namespace App\DTOs;

class ListingData
{
    public function __construct(
        public string $title,
        public string $description,
        public float $price,
        public string $type, // vente, location
        public string $category, // appartement, maison, terrain, local_commercial
        public int $user_id,
        public ?int $surface = null,
        public ?int $rooms = null,
        public ?int $bathrooms = null,
        public string $city = 'Nador',
        public ?string $district = null,
        public ?string $address = null,
        public ?float $latitude = null,
        public ?float $longitude = null,
        public string $status = 'disponible',
        public bool $is_featured = false,
        public array $photos = []
    ) {}

    /**
     * Crée un DTO depuis un tableau
     */
    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'] ?? '',
            price: (float) $data['price'],
            type: $data['type'],
            category: $data['category'],
            user_id: $data['user_id'],
            surface: $data['surface'] ?? null,
            rooms: $data['rooms'] ?? null,
            bathrooms: $data['bathrooms'] ?? null,
            city: $data['city'] ?? 'Nador',
            district: $data['district'] ?? null,
            address: $data['address'] ?? null,
            latitude: isset($data['latitude']) ? (float) $data['latitude'] : null,
            longitude: isset($data['longitude']) ? (float) $data['longitude'] : null,
            status: $data['status'] ?? 'disponible',
            is_featured: $data['is_featured'] ?? false,
            photos: $data['photos'] ?? []
        );
    }

    /**
     * Convertit le DTO en tableau
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'type' => $this->type,
            'category' => $this->category,
            'user_id' => $this->user_id,
            'surface' => $this->surface,
            'rooms' => $this->rooms,
            'bathrooms' => $this->bathrooms,
            'city' => $this->city,
            'district' => $this->district,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'status' => $this->status,
            'is_featured' => $this->is_featured,
            'photos' => $this->photos,
        ];
    }
}
