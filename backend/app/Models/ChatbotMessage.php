<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotMessage extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender',
        'content',
        'intent_matched',
        'confidence',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'confidence' => 'float',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(ChatbotConversation::class, 'conversation_id');
    }

    public function scopeFromUser($query)
    {
        return $query->where('sender', 'user');
    }

    public function scopeFromBot($query)
    {
        return $query->where('sender', 'bot');
    }
}
