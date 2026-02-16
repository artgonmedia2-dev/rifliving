<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Carbon\Carbon;

class RefreshToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'token',
        'device_name',
        'ip_address',
        'user_agent',
        'expires_at',
        'last_used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_used_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Génère un nouveau token de rafraîchissement
     */
    public static function generate(User $user, ?string $deviceName = null, ?string $ipAddress = null, ?string $userAgent = null): self
    {
        // Supprimer les anciens tokens expirés de l'utilisateur
        static::where('user_id', $user->id)
            ->where('expires_at', '<', now())
            ->delete();

        return static::create([
            'user_id' => $user->id,
            'token' => Str::random(64),
            'device_name' => $deviceName,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'expires_at' => now()->addDays(30), // 30 jours
        ]);
    }

    /**
     * Vérifie si le token est valide
     */
    public function isValid(): bool
    {
        return $this->expires_at->isFuture();
    }

    /**
     * Marque le token comme utilisé
     */
    public function markAsUsed(): void
    {
        $this->update(['last_used_at' => now()]);
    }

    /**
     * Révoke le token
     */
    public function revoke(): void
    {
        $this->delete();
    }

    /**
     * Révoke tous les tokens d'un utilisateur
     */
    public static function revokeAllForUser(int $userId): void
    {
        static::where('user_id', $userId)->delete();
    }
}
