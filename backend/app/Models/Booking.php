<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\BelongsToAgency;

class Booking extends Model
{
    use HasFactory, BelongsToAgency;
    
    protected $fillable = [
        'listing_id',
        'client_id',
        'agency_id',
        'requested_date',
        'status',
        'message',
    ];
    
    protected $casts = [
        'requested_date' => 'datetime',
    ];
    
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }
    
    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
