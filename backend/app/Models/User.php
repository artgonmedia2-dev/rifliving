<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'cin_number',
        'cin_file_path',
        // SECURITY: 'role', 'is_verified', 'phone_verified_at' etc.
        // are NOT fillable. Set them explicitly in code to prevent
        // privilege escalation via mass assignment.
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'phone_verification_code_expires_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }
    
    // Relationships
    
    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }
    
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'client_id');
    }
    
    public function preferences()
    {
        return $this->hasOne(UserPreference::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(ListingView::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(ListingFavorite::class);
    }

    public function leadIntelligence()
    {
        return $this->hasOne(LeadIntelligence::class);
    }
    
    public function reviews()
    {
        return $this->hasMany(SemsarReview::class, 'semsar_id');
    }
    
    public function givenReviews()
    {
        return $this->hasMany(SemsarReview::class, 'client_id');
    }
    
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
    
    public function activeSubscription($role = null)
    {
        $role = $role ?? $this->role;
        return $this->subscriptions()
            ->where('user_role', $role)
            ->where('status', 'active')
            ->where(function($query) {
                $query->whereNull('ends_at')
                      ->orWhere('ends_at', '>=', now());
            })
            ->latest()
            ->first();
    }
    
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
    
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }
    
    /**
     * Annonces assignées à ce semsar
     */
    public function assignedListings()
    {
        return $this->belongsToMany(Listing::class, 'listing_semsar', 'semsar_id', 'listing_id')
            ->withPivot('assigned_at', 'is_primary')
            ->withTimestamps();
    }
    
    /**
     * Annonces où ce semsar est le principal
     */
    public function primaryListings()
    {
        return $this->belongsToMany(Listing::class, 'listing_semsar', 'semsar_id', 'listing_id')
            ->wherePivot('is_primary', true)
            ->withPivot('assigned_at')
            ->withTimestamps();
    }
    
    /**
     * Agencies this user belongs to.
     */
    public function agencies(): BelongsToMany
    {
        return $this->belongsToMany(Agency::class, 'agency_users')
            ->withPivot('agency_role', 'status')
            ->withTimestamps();
    }

    /**
     * Get this user's current/primary agency membership.
     */
    public function currentAgency()
    {
        return $this->agencies()->wherePivot('status', 'active')->first();
    }

    /**
     * Get this user's role within a specific agency.
     */
    public function agencyRole(?int $agencyId = null): ?string
    {
        $agency = $agencyId
            ? $this->agencies()->where('agencies.id', $agencyId)->first()
            : $this->currentAgency();

        return $agency?->pivot->agency_role;
    }

    /**
     * Check if user has a specific permission in their current agency.
     */
    public function hasAgencyPermission(string $permission, ?int $agencyId = null): bool
    {
        $membership = AgencyUser::where('user_id', $this->id)
            ->where('status', 'active');

        if ($agencyId) {
            $membership->where('agency_id', $agencyId);
        }

        $record = $membership->first();
        return $record ? $record->hasPermission($permission) : false;
    }
    
    // Helper methods
    
    public function hasVerifiedPhone(): bool
    {
        return !is_null($this->phone_verified_at);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }
}
