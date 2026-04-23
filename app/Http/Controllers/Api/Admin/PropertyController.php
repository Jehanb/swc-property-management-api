<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index(): JsonResponse
    {
        $properties = Property::orderByDesc('id')->paginate(15);

        $data = $properties->getCollection()->map(function ($property) {
            return [
                'id' => $property->id,
                'title' => $property->title,
                'slug' => $property->slug,
                'status' => $property->status,
                'property_type' => $property->property_type,
                'price' => $property->price,
                'location_title' => $property->location_title,
                'bedrooms' => $property->bedrooms,
                'bathrooms' => $property->bathrooms,
                'is_active' => $property->is_active,
                'is_featured' => $property->is_featured,
                'created_at' => $property->created_at,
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

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:properties,slug'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:available,sold'],
            'property_type' => ['required', 'string'],
            'price' => ['required', 'numeric'],
            'location_title' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'bedrooms' => ['nullable', 'integer'],
            'bathrooms' => ['nullable', 'integer'],
            'size' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'meta_title' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $featuredImagePath = null;

        if ($request->hasFile('featured_image')) {
            $featuredImagePath = $request->file('featured_image')->store('properties/featured', 'public');
        }

        $property = Property::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? Str::slug($validated['title']),
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'property_type' => $validated['property_type'],
            'price' => $validated['price'],
            'location_title' => $validated['location_title'] ?? null,
            'address' => $validated['address'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'bedrooms' => $validated['bedrooms'] ?? null,
            'bathrooms' => $validated['bathrooms'] ?? null,
            'size' => $validated['size'] ?? null,
            'featured_image' => $featuredImagePath,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_featured' => $validated['is_featured'] ?? false,
            'is_active' => $validated['is_active'] ?? true,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Property created successfully.',
            'data' => [
                'id' => $property->id,
                'title' => $property->title,
                'slug' => $property->slug,
                'price' => $property->price,
                'status' => $property->status,
                'featured_image' => $property->featured_image,
                'featured_image_url' => $property->featured_image
                    ? asset('storage/' . $property->featured_image)
                    : null,
            ],
        ], 201);
    }

    public function show(Property $property): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Property fetched successfully.',
            'data' => [
                'id' => $property->id,
                'title' => $property->title,
                'slug' => $property->slug,
                'description' => $property->description,
                'price' => $property->price,
                'location_title' => $property->location_title,
                'address' => $property->address,
                'featured_image' => $property->featured_image,
                'featured_image_url' => $property->featured_image
                    ? asset('storage/' . $property->featured_image)
                    : null,
            ],
        ]);
    }

    public function update(Request $request, Property $property): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('properties', 'slug')->ignore($property->id),
            ],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:available,sold'],
            'property_type' => ['required', 'string'],
            'price' => ['required', 'numeric'],
            'location_title' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'bedrooms' => ['nullable', 'integer'],
            'bathrooms' => ['nullable', 'integer'],
            'size' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'meta_title' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $featuredImagePath = $property->featured_image;

        if ($request->hasFile('featured_image')) {
            if ($property->featured_image && Storage::disk('public')->exists($property->featured_image)) {
                Storage::disk('public')->delete($property->featured_image);
            }

            $featuredImagePath = $request->file('featured_image')->store('properties/featured', 'public');
        }

        $property->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? Str::slug($validated['title']),
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'property_type' => $validated['property_type'],
            'price' => $validated['price'],
            'location_title' => $validated['location_title'] ?? null,
            'address' => $validated['address'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'bedrooms' => $validated['bedrooms'] ?? null,
            'bathrooms' => $validated['bathrooms'] ?? null,
            'size' => $validated['size'] ?? null,
            'featured_image' => $featuredImagePath,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_featured' => $validated['is_featured'] ?? $property->is_featured,
            'is_active' => $validated['is_active'] ?? $property->is_active,
            'sort_order' => $validated['sort_order'] ?? $property->sort_order,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Property updated successfully.',
            'data' => [
                'id' => $property->id,
                'title' => $property->title,
                'slug' => $property->slug,
                'price' => $property->price,
                'status' => $property->status,
                'featured_image' => $property->featured_image,
                'featured_image_url' => $property->featured_image
                    ? asset('storage/' . $property->featured_image)
                    : null,
            ],
        ]);
    }

    public function destroy(Property $property): JsonResponse
    {
        $property->delete();

        return response()->json([
            'success' => true,
            'message' => 'Property deleted successfully.',
        ]);
    }
}