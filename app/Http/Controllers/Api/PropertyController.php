<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $properties = Property::where('is_active', true)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                        ->orWhere('location_title', 'like', '%' . $search . '%')
                        ->orWhere('property_type', 'like', '%' . $search . '%');
                });
            })
            ->when($request->filled('status') && $request->status !== 'all', function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('property_type', $request->type);
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(9);

        $data = $properties->getCollection()->map(function ($property) {
            return [
                'id' => $property->id,
                'title' => $property->title,
                'slug' => $property->slug,
                'short_description' => $property->short_description,
                'status' => $property->status,
                'property_type' => $property->property_type,
                'price' => $property->price,
                'location_title' => $property->location_title,
                'bedrooms' => $property->bedrooms,
                'bathrooms' => $property->bathrooms,
                'size' => $property->size,
                'featured_image_url' => $property->featured_image
                    ? asset('storage/' . $property->featured_image)
                    : null,
                'is_featured' => $property->is_featured,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Properties fetched successfully.',
            'data' => $data,
            'meta' => [
                'current_page' => $properties->currentPage(),
                'last_page' => $properties->lastPage(),
                'per_page' => $properties->perPage(),
                'total' => $properties->total(),
            ],
        ]);
    }

    public function show(Property $property): JsonResponse
    {
        abort_unless($property->is_active, 404);

        $property->load(['images', 'amenities', 'features', 'nearbyPlaces', 'details']);

        $data = [
            'id' => $property->id,
            'title' => $property->title,
            'slug' => $property->slug,
            'short_description' => $property->short_description,
            'description' => $property->description,
            'status' => $property->status,
            'property_type' => $property->property_type,
            'price' => $property->price,
            'location_title' => $property->location_title,
            'address' => $property->address,
            'latitude' => $property->latitude,
            'longitude' => $property->longitude,
            'bedrooms' => $property->bedrooms,
            'bathrooms' => $property->bathrooms,
            'size' => $property->size,
            'featured_image_url' => $property->featured_image
                ? asset('storage/' . $property->featured_image)
                : null,
            'meta' => [
                'title' => $property->meta_title ?: $property->title,
                'description' => $property->meta_description ?: $property->short_description,
            ],
            'images' => $property->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'image_url' => asset('storage/' . $image->image),
                    'sort_order' => $image->sort_order,
                ];
            }),
            'features' => $property->features->map(function ($feature) {
                return [
                    'id' => $feature->id,
                    'name' => $feature->name,
                    'value' => $feature->value,
                    'sort_order' => $feature->sort_order,
                ];
            }),
            'amenities' => $property->amenities->map(function ($amenity) {
                return [
                    'id' => $amenity->id,
                    'name' => $amenity->name,
                    'sort_order' => $amenity->sort_order,
                ];
            }),
            'nearby_places' => $property->nearbyPlaces->map(function ($place) {
                return [
                    'id' => $place->id,
                    'name' => $place->name,
                    'distance' => $place->distance,
                    'sort_order' => $place->sort_order,
                ];
            }),
            'details' => $property->details->map(function ($detail) {
                return [
                    'id' => $detail->id,
                    'label' => $detail->label,
                    'value' => $detail->value,
                    'sort_order' => $detail->sort_order,
                ];
            }),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Property fetched successfully.',
            'data' => $data,
        ]);
    }
}