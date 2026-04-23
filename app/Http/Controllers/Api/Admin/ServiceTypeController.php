<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceTypeController extends Controller
{
    public function index(): JsonResponse
    {
        $serviceTypes = ServiceType::orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $data = $serviceTypes->map(function ($serviceType) {
            return [
                'id' => $serviceType->id,
                'title' => $serviceType->title,
                'slug' => $serviceType->slug,
                'description' => $serviceType->description,
                'image' => $serviceType->image,
                'meta_title' => $serviceType->meta_title,
                'meta_description' => $serviceType->meta_description,
                'sort_order' => $serviceType->sort_order,
                'is_active' => $serviceType->is_active,
                'created_at' => $serviceType->created_at,
                'updated_at' => $serviceType->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Service types fetched successfully.',
            'data' => $data,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:service_types,slug'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $serviceType = ServiceType::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? Str::slug($validated['title']),
            'description' => $validated['description'] ?? null,
            'image' => $validated['image'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Service type created successfully.',
            'data' => [
                'id' => $serviceType->id,
                'title' => $serviceType->title,
                'slug' => $serviceType->slug,
                'description' => $serviceType->description,
                'image' => $serviceType->image,
                'meta_title' => $serviceType->meta_title,
                'meta_description' => $serviceType->meta_description,
                'sort_order' => $serviceType->sort_order,
                'is_active' => $serviceType->is_active,
            ],
        ], 201);
    }

    public function show(ServiceType $serviceType): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Service type fetched successfully.',
            'data' => [
                'id' => $serviceType->id,
                'title' => $serviceType->title,
                'slug' => $serviceType->slug,
                'description' => $serviceType->description,
                'image' => $serviceType->image,
                'meta_title' => $serviceType->meta_title,
                'meta_description' => $serviceType->meta_description,
                'sort_order' => $serviceType->sort_order,
                'is_active' => $serviceType->is_active,
            ],
        ]);
    }

    public function update(Request $request, ServiceType $serviceType): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('service_types', 'slug')->ignore($serviceType->id),
            ],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $serviceType->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? Str::slug($validated['title']),
            'description' => $validated['description'] ?? null,
            'image' => $validated['image'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $serviceType->sort_order,
            'is_active' => $validated['is_active'] ?? $serviceType->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Service type updated successfully.',
            'data' => [
                'id' => $serviceType->id,
                'title' => $serviceType->title,
                'slug' => $serviceType->slug,
                'description' => $serviceType->description,
                'image' => $serviceType->image,
                'meta_title' => $serviceType->meta_title,
                'meta_description' => $serviceType->meta_description,
                'sort_order' => $serviceType->sort_order,
                'is_active' => $serviceType->is_active,
            ],
        ]);
    }

    public function destroy(ServiceType $serviceType): JsonResponse
    {
        $serviceType->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service type deleted successfully.',
        ]);
    }
}