<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyAmenity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyAmenityController extends Controller
{
    public function index(Property $property): JsonResponse
    {
        $amenities = $property->amenities()->get();

        $data = $amenities->map(function ($amenity) {
            return [
                'id' => $amenity->id,
                'property_id' => $amenity->property_id,
                'name' => $amenity->name,
                'sort_order' => $amenity->sort_order,
                'created_at' => $amenity->created_at,
                'updated_at' => $amenity->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Property amenities fetched successfully.',
            'data' => $data,
        ]);
    }

    public function store(Request $request, Property $property): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $amenity = $property->amenities()->create([
            'name' => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Property amenity created successfully.',
            'data' => [
                'id' => $amenity->id,
                'property_id' => $amenity->property_id,
                'name' => $amenity->name,
                'sort_order' => $amenity->sort_order,
            ],
        ], 201);
    }

    public function update(Request $request, Property $property, PropertyAmenity $propertyAmenity): JsonResponse
    {
        if ($propertyAmenity->property_id !== $property->id) {
            return response()->json([
                'success' => false,
                'message' => 'The selected amenity does not belong to this property.',
            ], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $propertyAmenity->update([
            'name' => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? $propertyAmenity->sort_order,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Property amenity updated successfully.',
            'data' => [
                'id' => $propertyAmenity->id,
                'property_id' => $propertyAmenity->property_id,
                'name' => $propertyAmenity->name,
                'sort_order' => $propertyAmenity->sort_order,
            ],
        ]);
    }

    public function destroy(Property $property, PropertyAmenity $propertyAmenity): JsonResponse
    {
        if ($propertyAmenity->property_id !== $property->id) {
            return response()->json([
                'success' => false,
                'message' => 'The selected amenity does not belong to this property.',
            ], 404);
        }

        $propertyAmenity->delete();

        return response()->json([
            'success' => true,
            'message' => 'Property amenity deleted successfully.',
        ]);
    }
}