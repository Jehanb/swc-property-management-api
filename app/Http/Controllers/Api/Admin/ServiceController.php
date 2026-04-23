<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(): JsonResponse
    {
        $services = Service::with('serviceType')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $data = $services->map(function ($service) {
            return [
                'id' => $service->id,
                'service_type_id' => $service->service_type_id,
                'service_type' => $service->serviceType ? [
                    'id' => $service->serviceType->id,
                    'title' => $service->serviceType->title,
                    'slug' => $service->serviceType->slug,
                ] : null,
                'title' => $service->title,
                'slug' => $service->slug,
                'description' => $service->description,
                'icon' => $service->icon,
                'image' => $service->image,
                'meta_title' => $service->meta_title,
                'meta_description' => $service->meta_description,
                'sort_order' => $service->sort_order,
                'is_active' => $service->is_active,
                'created_at' => $service->created_at,
                'updated_at' => $service->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Services fetched successfully.',
            'data' => $data,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'service_type_id' => ['required', 'exists:service_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:services,slug'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $service = Service::create([
            'service_type_id' => $validated['service_type_id'],
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? Str::slug($validated['title']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'image' => $validated['image'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        $service->load('serviceType');

        return response()->json([
            'success' => true,
            'message' => 'Service created successfully.',
            'data' => [
                'id' => $service->id,
                'service_type_id' => $service->service_type_id,
                'service_type' => $service->serviceType ? [
                    'id' => $service->serviceType->id,
                    'title' => $service->serviceType->title,
                    'slug' => $service->serviceType->slug,
                ] : null,
                'title' => $service->title,
                'slug' => $service->slug,
                'description' => $service->description,
                'icon' => $service->icon,
                'image' => $service->image,
                'meta_title' => $service->meta_title,
                'meta_description' => $service->meta_description,
                'sort_order' => $service->sort_order,
                'is_active' => $service->is_active,
            ],
        ], 201);
    }

    public function show(Service $service): JsonResponse
    {
        $service->load('serviceType');

        return response()->json([
            'success' => true,
            'message' => 'Service fetched successfully.',
            'data' => [
                'id' => $service->id,
                'service_type_id' => $service->service_type_id,
                'service_type' => $service->serviceType ? [
                    'id' => $service->serviceType->id,
                    'title' => $service->serviceType->title,
                    'slug' => $service->serviceType->slug,
                ] : null,
                'title' => $service->title,
                'slug' => $service->slug,
                'description' => $service->description,
                'icon' => $service->icon,
                'image' => $service->image,
                'meta_title' => $service->meta_title,
                'meta_description' => $service->meta_description,
                'sort_order' => $service->sort_order,
                'is_active' => $service->is_active,
            ],
        ]);
    }

    public function update(Request $request, Service $service): JsonResponse
    {
        $validated = $request->validate([
            'service_type_id' => ['required', 'exists:service_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('services', 'slug')->ignore($service->id),
            ],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $service->update([
            'service_type_id' => $validated['service_type_id'],
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? Str::slug($validated['title']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'image' => $validated['image'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $service->sort_order,
            'is_active' => $validated['is_active'] ?? $service->is_active,
        ]);

        $service->load('serviceType');

        return response()->json([
            'success' => true,
            'message' => 'Service updated successfully.',
            'data' => [
                'id' => $service->id,
                'service_type_id' => $service->service_type_id,
                'service_type' => $service->serviceType ? [
                    'id' => $service->serviceType->id,
                    'title' => $service->serviceType->title,
                    'slug' => $service->serviceType->slug,
                ] : null,
                'title' => $service->title,
                'slug' => $service->slug,
                'description' => $service->description,
                'icon' => $service->icon,
                'image' => $service->image,
                'meta_title' => $service->meta_title,
                'meta_description' => $service->meta_description,
                'sort_order' => $service->sort_order,
                'is_active' => $service->is_active,
            ],
        ]);
    }

    public function destroy(Service $service): JsonResponse
    {
        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully.',
        ]);
    }
}