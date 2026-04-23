<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'status',
        'property_type',
        'price',
        'location_title',
        'address',
        'latitude',
        'longitude',
        'bedrooms',
        'bathrooms',
        'size',
        'featured_image',
        'meta_title',
        'meta_description',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
    public function amenities(): HasMany
    {
        return $this->hasMany(PropertyAmenity::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function features(): HasMany
    {
        return $this->hasMany(PropertyFeature::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function nearbyPlaces(): HasMany
    {
        return $this->hasMany(PropertyNearbyPlace::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(PropertyDetail::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
