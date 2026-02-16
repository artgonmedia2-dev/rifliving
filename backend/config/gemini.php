<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Google Gemini API Key
    |--------------------------------------------------------------------------
    | Get your key at: https://aistudio.google.com/apikey
    */
    'api_key' => env('GEMINI_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Model Configuration
    |--------------------------------------------------------------------------
    */
    'model' => env('GEMINI_MODEL', 'gemini-2.0-flash'),

    'temperature' => (float) env('GEMINI_TEMPERATURE', 0.7),

    'max_tokens' => (int) env('GEMINI_MAX_TOKENS', 1024),

    /*
    |--------------------------------------------------------------------------
    | Enable/Disable Gemini AI
    |--------------------------------------------------------------------------
    | When disabled, the chatbot will only use the local knowledge base.
    */
    'enabled' => env('GEMINI_ENABLED', true),
];
