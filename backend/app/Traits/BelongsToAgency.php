<?php

namespace App\Traits;

use App\Models\Agency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Trait BelongsToAgency
 *
 * Apply to any model that should be scoped by agency_id.
 * Provides:
 *  - agency() relationship
 *  - Global scope: auto-filter by agency_id when tenant context exists
 *  - Auto-set agency_id on creation
 */
trait BelongsToAgency
{
    public static function bootBelongsToAgency(): void
    {
        // Auto-filter queries when a tenant context is active
        static::addGlobalScope('agency', function (Builder $builder) {
            $agencyId = request()->attributes->get('agency_id');
            if ($agencyId) {
                $builder->where($builder->getModel()->getTable() . '.agency_id', $agencyId);
            }
        });

        // Auto-set agency_id when creating a new record
        static::creating(function ($model) {
            if (empty($model->agency_id)) {
                $agencyId = request()->attributes->get('agency_id');
                if ($agencyId) {
                    $model->agency_id = $agencyId;
                }
            }
        });
    }

    /**
     * Get the agency this record belongs to.
     */
    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    /**
     * Scope to filter by a specific agency.
     */
    public function scopeForAgency(Builder $query, int $agencyId): Builder
    {
        return $query->where($this->getTable() . '.agency_id', $agencyId);
    }

    /**
     * Scope to include records with NO agency (global/legacy data).
     */
    public function scopeWithoutAgency(Builder $query): Builder
    {
        return $query->whereNull($this->getTable() . '.agency_id');
    }
}
