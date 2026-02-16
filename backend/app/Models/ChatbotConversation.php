<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatbotConversation extends Model
{
    protected $fillable = [
        'user_id',
        'context',
        'status',
        'satisfaction_rating',
        'feedback',
    ];

    protected $casts = [
        'context' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatbotMessage::class, 'conversation_id');
    }

    /**
     * Get or create the active conversation for a user
     */
    public static function getOrCreateActive(int $userId): self
    {
        return self::firstOrCreate(
            ['user_id' => $userId, 'status' => 'active'],
            ['context' => []]
        );
    }

    /**
     * Update the context memory
     */
    public function updateContext(array $data): void
    {
        $current = $this->context ?? [];
        $this->update(['context' => array_merge($current, $data)]);
    }

    public function close(): void
    {
        $this->update(['status' => 'closed']);
    }
}
