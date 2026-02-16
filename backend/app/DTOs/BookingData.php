<?php

namespace App\DTOs;

class BookingData
{
    public function __construct(
        public int $listing_id,
        public int $client_id,
        public \DateTime $requested_date,
        public ?string $message = null,
        public string $status = 'en_attente'
    ) {}

    /**
     * Crée un DTO depuis un tableau
     */
    public static function fromArray(array $data): self
    {
        return new self(
            listing_id: $data['listing_id'],
            client_id: $data['client_id'],
            requested_date: is_string($data['requested_date']) 
                ? new \DateTime($data['requested_date']) 
                : $data['requested_date'],
            message: $data['message'] ?? null,
            status: $data['status'] ?? 'en_attente'
        );
    }

    /**
     * Convertit le DTO en tableau
     */
    public function toArray(): array
    {
        return [
            'listing_id' => $this->listing_id,
            'client_id' => $this->client_id,
            'requested_date' => $this->requested_date->format('Y-m-d H:i:s'),
            'message' => $this->message,
            'status' => $this->status,
        ];
    }
}
