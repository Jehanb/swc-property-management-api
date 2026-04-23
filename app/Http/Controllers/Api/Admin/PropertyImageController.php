<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyImageController extends Controller
{
    public function index(Property $property): JsonResponse
    {
        $images = $property->images()->get();

        $data = $images->map(function ($image) {
            return [
                'id' => $image->id,
                'property_id' => $image->property_id,
                'image' => $image->image,
                'image_url' => asset('storage/' . $image->image),
                'sort_order' => $image->sort_order,
                'created_at' => $image->created_at,
                'updated_at' => $image->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Property images fetched successfully.',
            'data' => $data,
        ]);
    }

    public function store(Request $request, Property $property): JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $path = $request->file('image')->store('properties/gallery', 'public');

        $propertyImage = $property->images()->create([
            'image' => $path,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);


        return response()->json([
            'success' => true,
            'message' => 'Property image created successfully.',
            'data' => [
                'id' => $propertyImage->id,
                'property_id' => $propertyImage->property_id,
                'image' => $propertyImage->image,
                'image_url' => asset('storage/' . $propertyImage->image),
                'sort_order' => $propertyImage->sort_order,
            ],
        ], 201);
    }

    public function update(Request $request, Property $property, PropertyImage $propertyImage): JsonResponse
    {
        if ($propertyImage->property_id !== $property->id) {
            return response()->json([
                'success' => false,
                'message' => 'The selected image does not belong to this property.',
            ], 404);
        }

        $validated = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image')) {
            if ($propertyImage->image && Storage::disk('public')->exists($propertyImage->image)) {
                Storage::disk('public')->delete($propertyImage->image);
            }

            $propertyImage->image = $request->file('image')->store('properties/gallery', 'public');
        }

        if (array_key_exists('sort_order', $validated)) {
            $propertyImage->sort_order = $validated['sort_order'];
        }

        $propertyImage->save();


        return response()->json([
            'success' => true,
            'message' => 'Property image updated successfully.',
            'data' => [
                'id' => $propertyImage->id,
                'property_id' => $propertyImage->property_id,
                'image' => $propertyImage->image,
                'image_url' => asset('storage/' . $propertyImage->image),
                'sort_order' => $propertyImage->sort_order,
            ],
        ]);
    }

    public function destroy(Property $property, PropertyImage $propertyImage): JsonResponse
    {
        if ($propertyImage->property_id !== $property->id) {
            return response()->json([
                'success' => false,
                'message' => 'The selected image does not belong to this property.',
            ], 404);
        }

        if ($propertyImage->image && Storage::disk('public')->exists($propertyImage->image)) {
            Storage::disk('public')->delete($propertyImage->image);
        }

        $propertyImage->delete();

        return response()->json([
            'success' => true,
            'message' => 'Property image deleted successfully.',
        ]);
    }
}