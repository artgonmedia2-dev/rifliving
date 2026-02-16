<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'message' => [
                'required',
                'string',
                'min:1',
                'max:5000',
                function ($attribute, $value, $fail) {
                    // Vérifier contenu suspect (XSS protection)
                    $suspicious = ['<script', 'javascript:', 'onerror=', 'onload=', 'onclick='];
                    foreach ($suspicious as $pattern) {
                        if (stripos($value, $pattern) !== false) {
                            $fail('Le message contient du contenu non autorisé.');
                        }
                    }
                },
            ],
            'listing_id' => [
                'nullable',
                'integer',
                Rule::exists('listings', 'id'),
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
            'message.required' => 'Le message est requis.',
            'message.min' => 'Le message ne peut pas être vide.',
            'message.max' => 'Le message ne peut pas dépasser 5000 caractères.',
            'listing_id.exists' => 'L\'annonce spécifiée n\'existe pas.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Sanitizer le message (supprimer tags HTML)
        if ($this->has('message')) {
            $this->merge([
                'message' => strip_tags($this->message),
            ]);
        }
    }
}
