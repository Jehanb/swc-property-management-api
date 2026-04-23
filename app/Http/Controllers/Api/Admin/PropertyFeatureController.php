<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyFeature;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyFeatureController extends Controller
{
    public function index(Property $property): JsonResponse
    {
        $features = $property->features()->get();

        $data = $features->map(function ($feature) {
            return [
                'id' => $feature->id,
                'property_id' => $feature->property_id,
                'name' => $feature->name,
                'value' => $feature->value,
                'sort_order' => $feature->sort_order,
                'created_at' => $feature->created_at,
                'updated_at' => $feature->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Property features fetched successfully.',
            'data' => $data,
        ]);
    }

    public function store(Request $request, Property $property): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'value' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $feature = $property->features()->create([
            'name' => $validated['name'],
            'value' => $validated['value'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Property feature created successfully.',
            'data' => [
                'id' => $feature->id,
                'property_id' => $feature->property_id,
                'name' => $feature->name,
                'value' => $feature->value,
                'sort_order' => $feature->sort_order,
            ],
        ], 201);
    }

    public function update(Request $request, Property $property, PropertyFeature $propertyFeature): JsonResponse
    {
        if ($propertyFeature->property_id !== $property->id) {
            return response()->json([
                'success' => false,
                'message' => 'The selected feature does not belong to this property.',
            ], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'value' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $propertyFeature->update([
            'name' => $validated['name'],
            'value' => $validated['value'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $propertyFeature->sort_order,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Property feature updated successfully.',
            'data' => [
                'id' => $propertyFeature->id,
                'property_id' => $propertyFeature->property_id,
                'name' => $propertyFeature->name,
                'value' => $propertyFeature->value,
                'sort_order' => $propertyFeature->sort_order,
            ],
        ]);
    }

    public function destroy(Property $property, PropertyFeature $propertyFeature): JsonResponse
    {
        if ($propertyFeature->property_id !== $property->id) {
            return response()->json([
                'success' => false,
                'message' => 'The selected feature does not belong to this property.',
            ], 404);
        }

        $propertyFeature->delete();

        return response()->json([
            'success' => true,
            'message' => 'Property feature deleted successfully.',
        ]);
    }
}