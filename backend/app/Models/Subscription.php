<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_type',
        'user_role',
        'starts_at',
        'ends_at',
        'status',
        'price',
        'payment_method',
        'payment_reference',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
        'payment_date' => 'datetime',
        'price' => 'decimal:2',
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Vérifier si l'abonnement est actif
     */
    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        // Si pas de date de fin, l'abonnement est permanent
        if (!$this->ends_at) {
            return true;
        }

        return Carbon::now()->lte($this->ends_at);
    }

    /**
     * Vérifier si c'est un plan premium/pro
     */
    public function isPremium(): bool
    {
        return in_array($this->plan_type, ['premium', 'pro']);
    }

    /**
     * Obtenir le plan actif d'un utilisateur
     */
    public static function getActiveSubscription($userId, $userRole): ?self
    {
        return self::where('user_id', $userId)
            ->where('user_role', $userRole)
            ->where('status', 'active')
            ->where(function($query) {
                $query->whereNull('ends_at')
                      ->orWhere('ends_at', '>=', Carbon::now());
            })
            ->latest()
            ->first();
    }

    /**
     * Vérifier si un utilisateur peut créer plus d'annonces
     */
    public static function canCreateListing($userId): bool
    {
        $subscription = self::getActiveSubscription($userId, 'proprietaire');
        
        // Si pas d'abonnement ou gratuit, limite à 1 annonce
        if (!$subscription || $subscription->plan_type === 'gratuit') {
            $listingCount = Listing::where('user_id', $userId)->count();
            return $listingCount < 1;
        }
        
        // Premium = illimité
        return true;
    }

    /**
     * Vérifier si un semsar peut accéder aux leads
     */
    public static function canAccessLeads($userId): bool
    {
        $user = User::find($userId);
        
        // Les admins ont toujours accès
        if ($user && $user->role === 'admin') {
            return true;
        }
        
        $subscription = self::getActiveSubscription($userId, 'semsar');
        
        // Si pas d'abonnement ou gratuit, accès limité
        if (!$subscription || $subscription->plan_type === 'gratuit') {
            return false; // Accès limité pour les gratuits
        }
        
        // Pro = accès illimité
        return true;
    }
}
