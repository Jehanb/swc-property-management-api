<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyInquiry extends Model
{
    protected $fillable = [
        'property_id',
        'full_name',
        'phone',
        'email',
        'message',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
