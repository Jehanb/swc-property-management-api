<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyNearbyPlace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyNearbyPlaceController extends Controller
{
    public function index(Property $property): JsonResponse
    {
        $places = $property->nearbyPlaces()->get();

        $data = $places->map(function ($place) {
            return [
                'id' => $place->id,
                'property_id' => $place->property_id,
                'name' => $place->name,
                'distance' => $place->distance,
                'sort_order' => $place->sort_order,
                'created_at' => $place->created_at,
                'updated_at' => $place->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Property nearby places fetched successfully.',
            'data' => $data,
        ]);
    }

    public function store(Request $request, Property $property): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'distance' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $place = $property->nearbyPlaces()->create([
            'name' => $validated['name'],
            'distance' => $validated['distance'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Property nearby place created successfully.',
            'data' => [
                'id' => $place->id,
                'property_id' => $place->property_id,
                'name' => $place->name,
                'distance' => $place->distance,
                'sort_order' => $place->sort_order,
            ],
        ], 201);
    }

    public function update(Request $request, Property $property, PropertyNearbyPlace $propertyNearbyPlace): JsonResponse
    {
        if ($propertyNearbyPlace->property_id !== $property->id) {
            return response()->json([
                'success' => false,
                'message' => 'The selected nearby place does not belong to this property.',
            ], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'distance' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $propertyNearbyPlace->update([
            'name' => $validated['name'],
            'distance' => $validated['distance'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $propertyNearbyPlace->sort_order,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Property nearby place updated successfully.',
            'data' => [
                'id' => $propertyNearbyPlace->id,
                'property_id' => $propertyNearbyPlace->property_id,
                'name' => $propertyNearbyPlace->name,
                'distance' => $propertyNearbyPlace->distance,
                'sort_order' => $propertyNearbyPlace->sort_order,
            ],
        ]);
    }

    public function destroy(Property $property, PropertyNearbyPlace $propertyNearbyPlace): JsonResponse
    {
        if ($propertyNearbyPlace->property_id !== $property->id) {
            return response()->json([
                'success' => false,
                'message' => 'The selected nearby place does not belong to this property.',
            ], 404);
        }

        $propertyNearbyPlace->delete();

        return response()->json([
            'success' => true,
            'message' => 'Property nearby place deleted successfully.',
        ]);
    }
}