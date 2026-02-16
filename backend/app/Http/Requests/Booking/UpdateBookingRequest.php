<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // L'autorisation est gérée par Policy
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:confirme,annule,termine',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Le statut est requis.',
            'status.in' => 'Le statut doit être: confirme, annule ou termine.',
        ];
    }
}
