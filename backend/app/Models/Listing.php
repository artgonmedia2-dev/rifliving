<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\BelongsToAgency;

class Listing extends Model
{
    use HasFactory, BelongsToAgency;
    
    protected $fillable = [
        'user_id',
        'agency_id',
        'title',
        'description',
        'type', // vente, location
        'category',
        'price',
        'surface',
        'rooms',
        'bathrooms',
        'city',
        'district',
        'address',
        'latitude',
        'longitude',
        'status',
        'is_featured',
        'photos',
    ];
    
    protected $casts = [
        'photos' => 'array',
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];
    
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(ListingView::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(ListingFavorite::class);
    }
    
    /**
     * Relation avec les semsars assignés à cette annonce
     */
    public function semsars()
    {
        return $this->belongsToMany(User::class, 'listing_semsar', 'listing_id', 'semsar_id')
            ->withPivot('assigned_at', 'is_primary')
            ->withTimestamps();
    }
    
    /**
     * Semsar principal pour cette annonce
     */
    public function primarySemsar()
    {
        return $this->belongsToMany(User::class, 'listing_semsar', 'listing_id', 'semsar_id')
            ->wherePivot('is_primary', true)
            ->withPivot('assigned_at')
            ->withTimestamps();
    }
    
    // Scope for filtering
    public function scopeActive($query)
    {
        return $query->where('status', 'disponible');
    }
    
    /**
     * Scope pour filtrer les annonces assignées à un semsar
     */
    public function scopeAssignedToSemsar($query, $semsarId)
    {
        return $query->whereHas('semsars', function($q) use ($semsarId) {
            $q->where('users.id', $semsarId);
        });
    }
}
