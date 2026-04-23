<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyNearbyPlace extends Model
{
    protected $fillable = [
        'property_id',
        'name',
        'distance',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}