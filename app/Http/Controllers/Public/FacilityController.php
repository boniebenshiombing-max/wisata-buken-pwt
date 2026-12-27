<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Promo;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('public.facilities.index', [
            'facilities' => Facility::query()
                ->active()
                ->orderBy('name')
                ->get(),
            'promos' => Promo::query()
                ->active()
                ->latest('id')
                ->get(),
        ]);
    }

    public function show(Facility $facility): View
    {
        abort_unless($facility->is_active, 404);

        $others = Facility::query()
            ->active()
            ->where('id', '!=', $facility->id)
            ->orderBy('name')
            ->limit(3)
            ->get();

        return view('public.facilities.show', [
            'facility' => $facility,
            'others' => $others,
        ]);
    }
}
