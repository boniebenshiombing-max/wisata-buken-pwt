<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PromoResource;
use App\Models\Promo;

class PromoApiController extends Controller
{
    public function index()
    {
        $promos = Promo::query()
            ->active()
            ->latest('id')
            ->get();

        return PromoResource::collection($promos)
            ->additional(['success' => true]);
    }

    public function show(int $id)
    {
        $promo = Promo::query()
            ->active()
            ->findOrFail($id);

        return (new PromoResource($promo))
            ->additional(['success' => true]);
    }

    public function adminIndex()
    {
        $promos = Promo::query()
            ->orderBy('sort_order')
            ->latest('id')
            ->get();

        return PromoResource::collection($promos)
            ->additional(['success' => true]);
    }
}
