<?php

namespace App\Http\Controllers\Pekerja\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()
            ->whereIn('role', [User::ROLE_PEKERJA, User::ROLE_ADMIN])
            ->withCount('schedules')
            ->orderBy('name');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        if ($request->query('status') === 'aktif') {
            $query->where('is_active', true);
        } elseif ($request->query('status') === 'nonaktif') {
            $query->where('is_active', false);
        }

        return view('admin.pekerjaan.karyawan.index', [
            'employees' => $query->paginate(10)->withQueryString(),
            'filters' => [
                'q' => $request->query('q'),
                'role' => $role,
                'status' => $request->query('status'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.pekerjaan.karyawan.form', [
            'employee' => new User([
                'role' => User::ROLE_PEKERJA,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active'),
            'password' => $data['password'],
        ]);

        return redirect()->route('admin.pekerjaan.karyawan.index')
            ->with('status', 'Akun pekerja berhasil dibuat. Pekerja bisa masuk dengan email & password tersebut.');
    }

    public function show(User $employee): View
    {
        abort_unless(in_array($employee->role, [User::ROLE_PEKERJA, User::ROLE_ADMIN], true), 404);

        return view('admin.pekerjaan.karyawan.show', [
            'employee' => $employee->loadCount('schedules'),
            'schedules' => $employee->schedules()->orderByDesc('date')->orderBy('start_time')->take(14)->get(),
        ]);
    }

    public function edit(User $employee): View
    {
        abort_unless(in_array($employee->role, [User::ROLE_PEKERJA, User::ROLE_ADMIN], true), 404);

        return view('admin.pekerjaan.karyawan.form', [
            'employee' => $employee,
        ]);
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        abort_unless(in_array($employee->role, [User::ROLE_PEKERJA, User::ROLE_ADMIN], true), 404);

        $data = $this->validated($request, $employee);

        $employee->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active'),
        ]);

        if (! blank($data['password'] ?? null)) {
            $employee->password = $data['password'];
        }

        $employee->save();

        return redirect()->route('admin.pekerjaan.karyawan.show', $employee)
            ->with('status', 'Data pekerja berhasil diperbarui.');
    }

    public function toggle(Request $request, User $employee): RedirectResponse
    {
        abort_unless(in_array($employee->role, [User::ROLE_PEKERJA, User::ROLE_ADMIN], true), 404);

        if ($employee->id === $request->user()->id) {
            return back()->withErrors(['employee' => 'Kamu tidak bisa menonaktifkan akunmu sendiri.']);
        }

        $employee->update(['is_active' => ! $employee->is_active]);

        return back()->with('status', $employee->is_active
            ? 'Akun '.$employee->name.' diaktifkan kembali.'
            : 'Akun '.$employee->name.' dinonaktifkan.');
    }

    public function destroy(Request $request, User $employee): RedirectResponse
    {
        abort_unless(in_array($employee->role, [User::ROLE_PEKERJA, User::ROLE_ADMIN], true), 404);

        if ($employee->id === $request->user()->id) {
            return back()->withErrors(['employee' => 'Kamu tidak bisa menghapus akunmu sendiri.']);
        }

        $name = $employee->name;
        $employee->delete();

        return redirect()->route('admin.pekerjaan.karyawan.index')
            ->with('status', 'Akun '.$name.' dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?User $employee = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($employee?->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'role' => ['required', Rule::in([User::ROLE_PEKERJA, User::ROLE_ADMIN])],
            'is_active' => ['nullable', 'boolean'],
            'password' => $employee
                ? ['nullable', 'confirmed', Password::min(8)]
                : ['required', 'confirmed', Password::min(8)],
        ]);
    }
}
