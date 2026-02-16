<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecommendationConfig extends Model
{
    protected $fillable = [
        'key', 'value', 'description'
    ];

    protected $casts = [
        'value' => 'float'
    ];

    /**
     * Get a config value by key with a fallback
     */
    public static function getValue(string $key, float $default = 0): float
    {
        return self::where('key', $key)->first()?->value ?? $default;
    }
}
