<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FacilityResource;
use App\Models\Facility;

class FacilityApiController extends Controller
{
    public function index()
    {
        $facilities = Facility::query()
            ->active()
            ->orderBy('name')
            ->get();

        return FacilityResource::collection($facilities)
            ->additional(['success' => true]);
    }

    public function show(string $slug)
    {
        $facility = Facility::query()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return (new FacilityResource($facility))
            ->additional(['success' => true]);
    }

    public function adminIndex()
    {
        $facilities = Facility::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return FacilityResource::collection($facilities)
            ->additional(['success' => true]);
    }
}
