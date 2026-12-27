<?php

namespace App\Http\Controllers\Promosi\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('admin.promosi.fasilitas.index', [
            'facilities' => Facility::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.promosi.fasilitas.form', [
            'facility' => new Facility(['sort_order' => 0, 'is_active' => true]),
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');
        $data['photo'] = $this->storePhoto($request);

        Facility::create($data);

        return redirect()->route('admin.promosi.fasilitas.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.promosi.fasilitas.form', [
            'facility' => $facility,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['photo']);

        if ($photo = $this->storePhoto($request)) {
            $this->deletePhoto($facility->photo);
            $data['photo'] = $photo;
        }

        $facility->update($data);

        return redirect()->route('admin.promosi.fasilitas.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deletePhoto($facility->photo);
        $facility->delete();

        return redirect()->route('admin.promosi.fasilitas.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }

    private function storePhoto(Request $request): ?string
    {
        return $request->hasFile('photo')
            ? $request->file('photo')->store('fasilitas', 'public')
            : null;
    }

    private function deletePhoto(?string $photo): void
    {
        if ($photo && Storage::disk('public')->exists($photo)) {
            Storage::disk('public')->delete($photo);
        }
    }
}
