<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRequest extends Model
{
    protected $fillable = [
        'service_type_id',
        'service_id',
        'full_name',
        'phone',
        'email',
        'address',
        'preferred_date',
        'message',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
        ];
    }

    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}