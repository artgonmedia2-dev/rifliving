<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Agency extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'email',
        'phone',
        'address',
        'city',
        'status',
        'subscription_plan',
        'max_agents',
        'max_properties',
    ];

    protected $casts = [
        'max_agents' => 'integer',
        'max_properties' => 'integer',
    ];

    // ─── Relationships ────────────────────────────────────

    /**
     * All users belonging to this agency (via pivot).
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'agency_users')
            ->withPivot('agency_role', 'status')
            ->withTimestamps();
    }

    /**
     * Active members only.
     */
    public function activeMembers(): BelongsToMany
    {
        return $this->members()->wherePivot('status', 'active');
    }

    /**
     * The owner of this agency.
     */
    public function owner(): BelongsToMany
    {
        return $this->members()->wherePivot('agency_role', 'owner');
    }

    /**
     * Listings belonging to this agency.
     */
    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    /**
     * Bookings belonging to this agency.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Messages belonging to this agency.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Lead intelligence records for this agency.
     */
    public function leads(): HasMany
    {
        return $this->hasMany(LeadIntelligence::class);
    }

    // ─── Scopes ───────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ─── Helpers ──────────────────────────────────────────

    /**
     * Check if the agency has reached its agent limit.
     */
    public function hasReachedAgentLimit(): bool
    {
        return $this->activeMembers()->count() >= $this->max_agents;
    }

    /**
     * Check if the agency has reached its property limit.
     */
    public function hasReachedPropertyLimit(): bool
    {
        return $this->listings()->count() >= $this->max_properties;
    }

    /**
     * Check if a user is a member of this agency.
     */
    public function hasMember(User $user): bool
    {
        return $this->members()->where('user_id', $user->id)->exists();
    }

    /**
     * Get the role of a specific user in this agency.
     */
    public function getRoleOf(User $user): ?string
    {
        $pivot = $this->members()->where('user_id', $user->id)->first();
        return $pivot?->pivot->agency_role;
    }
}
