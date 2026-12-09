<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transport extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'pricing_type',
        'price',
        'trip_id',
    ];
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}
