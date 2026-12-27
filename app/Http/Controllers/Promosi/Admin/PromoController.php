<?php

namespace App\Http\Controllers\Promosi\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PromoRequest;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function index(): View
    {
        return view('admin.promosi.promo.index', [
            'promos' => Promo::query()
                ->orderBy('sort_order')
                ->latest('id')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.promosi.promo.form', [
            'promo' => new Promo(['sort_order' => 0, 'is_active' => true]),
        ]);
    }

    public function store(PromoRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');
        $data['photo'] = $this->storePhoto($request);

        Promo::create($data);

        return redirect()->route('admin.promosi.promo.index')
            ->with('status', 'Promo berhasil ditambahkan.');
    }

    public function edit(Promo $promo): View
    {
        return view('admin.promosi.promo.form', [
            'promo' => $promo,
        ]);
    }

    public function update(PromoRequest $request, Promo $promo): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['photo']);

        if ($photo = $this->storePhoto($request)) {
            $this->deletePhoto($promo->photo);
            $data['photo'] = $photo;
        }

        $promo->update($data);

        return redirect()->route('admin.promosi.promo.index')
            ->with('status', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        $this->deletePhoto($promo->photo);
        $promo->delete();

        return redirect()->route('admin.promosi.promo.index')
            ->with('status', 'Promo berhasil dihapus.');
    }

    private function storePhoto(Request $request): ?string
    {
        return $request->hasFile('photo')
            ? $request->file('photo')->store('promo', 'public')
            : null;
    }

    private function deletePhoto(?string $photo): void
    {
        if ($photo && Storage::disk('public')->exists($photo)) {
            Storage::disk('public')->delete($photo);
        }
    }
}
