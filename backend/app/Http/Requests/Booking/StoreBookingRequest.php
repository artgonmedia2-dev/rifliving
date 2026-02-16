<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'listing_id' => 'required|exists:listings,id',
            'requested_date' => 'required|date|after:today',
            'message' => 'nullable|string|max:1000',
        ];
    }
}
