<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadIntelligence extends Model
{
    protected $table = 'lead_intelligence';

    protected $fillable = [
        'user_id',
        'score',
        'classification',
        'intent_signals',
        'last_scoring_update',
    ];

    protected $casts = [
        'intent_signals' => 'array',
        'last_scoring_update' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
