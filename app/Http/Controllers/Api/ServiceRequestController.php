<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ServiceRequestController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'service_type_id' => ['required', 'exists:service_types,id'],
            'service_id' => ['nullable', 'exists:services,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'preferred_date' => ['nullable', 'date'],
            'message' => ['nullable', 'string'],
        ]);

        if (! empty($validated['service_id'])) {
            $service = Service::where('id', $validated['service_id'])
                ->where('service_type_id', $validated['service_type_id'])
                ->where('is_active', true)
                ->first();

            if (! $service) {
                throw ValidationException::withMessages([
                    'service_id' => ['The selected service does not belong to the selected service type.'],
                ]);
            }
        }

        $serviceRequest = ServiceRequest::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Service request submitted successfully.',
            'data' => [
                'id' => $serviceRequest->id,
            ],
        ], 201);
    }
}