<?php

namespace App\Http\Controllers;

use App\Services\GooglePlacesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NearbyServiceController extends Controller
{
    public function __construct(
        protected GooglePlacesService $placesService
    ) {}

    /**
     * Search nearby smartphone repair centers based on GPS coordinates or manual location query.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'radius' => ['nullable', 'integer', 'min:500', 'max:50000'],
            'brand' => ['nullable', 'string', 'max:50'],
            'query' => ['nullable', 'string', 'max:100'],
        ]);

        $lat = isset($validated['lat']) ? (float) $validated['lat'] : 0.0;
        $lng = isset($validated['lng']) ? (float) $validated['lng'] : 0.0;
        $radius = isset($validated['radius']) ? (int) $validated['radius'] : 5000;
        $brand = $validated['brand'] ?? 'Smartphone';
        $manualLocation = $validated['query'] ?? null;

        $results = $this->placesService->searchNearby($lat, $lng, $radius, $brand, $manualLocation);

        return response()->json($results);
    }
}
