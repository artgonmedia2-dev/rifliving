<?php

namespace App\DTOs;

class UserData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $role = 'client',
        public ?string $phone = null,
        public ?string $cin_number = null,
        public ?string $cin_file_path = null,
        public bool $is_verified = false
    ) {}

    /**
     * Crée un DTO depuis un tableau
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            email: $data['email'],
            password: $data['password'],
            role: $data['role'] ?? 'client',
            phone: $data['phone'] ?? null,
            cin_number: $data['cin_number'] ?? null,
            cin_file_path: $data['cin_file_path'] ?? null,
            is_verified: $data['is_verified'] ?? false
        );
    }

    /**
     * Convertit le DTO en tableau (sans password)
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'phone' => $this->phone,
            'cin_number' => $this->cin_number,
            'cin_file_path' => $this->cin_file_path,
            'is_verified' => $this->is_verified,
        ];
    }
}
