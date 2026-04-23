<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceType;
use Illuminate\Http\JsonResponse;

class ServiceTypeController extends Controller
{

    // Gets all Service types and their respective services
    public function index(): JsonResponse
    {
        $serviceTypes = ServiceType::where('is_active', true)
            ->with('services')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $data = $serviceTypes->map(function ($type) {
            return [
                'id' => $type->id,
                'title' => $type->title,
                'slug' => $type->slug,
                'description' => $type->description,
                'image' => $type->image ? asset('storage/' . $type->image) : null,
                'meta' => [
                    'title' => $type->meta_title ?: $type->title,
                    'description' => $type->meta_description ?: $type->description,
                ],
                'services' => $type->services->map(function ($service) {
                    return [
                        'id' => $service->id,
                        'title' => $service->title,
                        'slug' => $service->slug,
                        'description' => $service->description,
                        'icon' => $service->icon,
                        'image' => $service->image ? asset('storage/' . $service->image) : null,
                        'meta' => [
                            'title' => $service->meta_title ?: $service->title,
                            'description' => $service->meta_description ?: $service->description,
                        ],
                    ];
                }),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Service types fetched successfully.',
            'data' => $data,
        ]);
    }

    // Gets a single service type and its services
    public function show(ServiceType $serviceType): JsonResponse
    {
        // Preventing inactive service type to be shown
        abort_unless($serviceType->is_active, 404);

        $serviceType->load('services');

        $data = [
            'id' => $serviceType->id,
            'title' => $serviceType->title,
            'slug' => $serviceType->slug,
            'description' => $serviceType->description,
            'image' => $serviceType->image ? asset('storage/' . $serviceType->image) : null,
            'meta' => [
                'title' => $serviceType->meta_title ?: $serviceType->title,
                'description' => $serviceType->meta_description ?: $serviceType->description,
            ],
            'services' => $serviceType->services->map(function ($service) {
                return [
                    'id' => $service->id,
                    'title' => $service->title,
                    'slug' => $service->slug,
                    'description' => $service->description,
                    'icon' => $service->icon,
                    'image' => $service->image ? asset('storage/' . $service->image) : null,
                    'meta' => [
                        'title' => $service->meta_title ?: $service->title,
                        'description' => $service->meta_description ?: $service->description,
                    ],
                ];
            }),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Service type fetched successfully.',
            'data' => $data,
        ]);
    }

    
}
