<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyDetailController extends Controller
{
    public function index(Property $property): JsonResponse
    {
        $details = $property->details()->get();

        $data = $details->map(function ($detail) {
            return [
                'id' => $detail->id,
                'property_id' => $detail->property_id,
                'label' => $detail->label,
                'value' => $detail->value,
                'sort_order' => $detail->sort_order,
                'created_at' => $detail->created_at,
                'updated_at' => $detail->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Property details fetched successfully.',
            'data' => $data,
        ]);
    }

    public function store(Request $request, Property $property): JsonResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $detail = $property->details()->create([
            'label' => $validated['label'],
            'value' => $validated['value'],
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Property detail created successfully.',
            'data' => [
                'id' => $detail->id,
                'property_id' => $detail->property_id,
                'label' => $detail->label,
                'value' => $detail->value,
                'sort_order' => $detail->sort_order,
            ],
        ], 201);
    }

    public function update(Request $request, Property $property, PropertyDetail $propertyDetail): JsonResponse
    {
        if ($propertyDetail->property_id !== $property->id) {
            return response()->json([
                'success' => false,
                'message' => 'The selected detail does not belong to this property.',
            ], 404);
        }

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $propertyDetail->update([
            'label' => $validated['label'],
            'value' => $validated['value'],
            'sort_order' => $validated['sort_order'] ?? $propertyDetail->sort_order,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Property detail updated successfully.',
            'data' => [
                'id' => $propertyDetail->id,
                'property_id' => $propertyDetail->property_id,
                'label' => $propertyDetail->label,
                'value' => $propertyDetail->value,
                'sort_order' => $propertyDetail->sort_order,
            ],
        ]);
    }

    public function destroy(Property $property, PropertyDetail $propertyDetail): JsonResponse
    {
        if ($propertyDetail->property_id !== $property->id) {
            return response()->json([
                'success' => false,
                'message' => 'The selected detail does not belong to this property.',
            ], 404);
        }

        $propertyDetail->delete();

        return response()->json([
            'success' => true,
            'message' => 'Property detail deleted successfully.',
        ]);
    }
}