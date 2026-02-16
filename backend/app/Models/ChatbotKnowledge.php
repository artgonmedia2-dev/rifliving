<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatbotKnowledge extends Model
{
    protected $table = 'chatbot_knowledge_bases';

    protected $fillable = [
        'intent',
        'category',
        'keywords',
        'question',
        'answer',
        'role_targets',
        'suggested_actions',
        'priority',
        'is_active',
        'hit_count',
    ];

    protected $casts = [
        'keywords' => 'array',
        'role_targets' => 'array',
        'suggested_actions' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Scope: only active entries
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: filter by role
     */
    public function scopeForRole($query, ?string $role)
    {
        return $query->where(function ($q) use ($role) {
            $q->whereNull('role_targets')
              ->orWhereJsonContains('role_targets', $role);
        });
    }

    /**
     * Scope: by category
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Increment the hit counter
     */
    public function recordHit(): void
    {
        $this->increment('hit_count');
    }
}
