<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyUser extends Model
{
    use HasFactory;

    protected $table = 'agency_users';

    protected $fillable = [
        'user_id',
        'agency_id',
        'agency_role',
        'status',
    ];

    // ─── Relationships ────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    // ─── Permission Helpers ───────────────────────────────

    /**
     * Check if user has a specific permission based on agency role.
     */
    public function hasPermission(string $permission): bool
    {
        $matrix = [
            'owner'     => ['manage_team', 'manage_properties', 'view_analytics', 'assign_leads', 'view_commissions', 'manage_settings'],
            'manager'   => ['manage_team', 'manage_properties', 'view_analytics', 'assign_leads', 'view_commissions'],
            'agent'     => ['manage_properties', 'view_commissions'],
            'assistant' => [],
        ];

        return in_array($permission, $matrix[$this->agency_role] ?? []);
    }

    /**
     * Get all permissions for this membership.
     */
    public function permissions(): array
    {
        $matrix = [
            'owner'     => ['manage_team', 'manage_properties', 'view_analytics', 'assign_leads', 'view_commissions', 'manage_settings'],
            'manager'   => ['manage_team', 'manage_properties', 'view_analytics', 'assign_leads', 'view_commissions'],
            'agent'     => ['manage_properties', 'view_commissions'],
            'assistant' => [],
        ];

        return $matrix[$this->agency_role] ?? [];
    }
}
