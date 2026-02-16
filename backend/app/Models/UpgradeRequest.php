<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UpgradeRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'target_plan',
        'user_role',
        'status',
        'payment_method',
        'payment_proof',
        'user_message',
        'admin_notes',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    // ── Relationships ────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    // ── Scopes ────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // ── Helpers ───────────────────────────────────

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function approve(int $adminId, ?string $notes = null): void
    {
        $this->update([
            'status'       => 'approved',
            'processed_by' => $adminId,
            'processed_at' => now(),
            'admin_notes'  => $notes,
        ]);
    }

    public function reject(int $adminId, ?string $notes = null): void
    {
        $this->update([
            'status'       => 'rejected',
            'processed_by' => $adminId,
            'processed_at' => now(),
            'admin_notes'  => $notes,
        ]);
    }

    /**
     * Get the plan config for the target plan
     */
    public function getPlanConfig(): array
    {
        return config("plans.{$this->user_role}.{$this->target_plan}", []);
    }
}
