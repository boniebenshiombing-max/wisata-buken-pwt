<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PekerjaResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PekerjaController extends Controller
{
    /**
     * Menampilkan semua data pekerja.
     */
    public function index()
    {
        $pekerja = User::where('role', User::ROLE_PEKERJA)
            ->withCount('schedules')
            ->orderBy('name')
            ->paginate(10);

        return PekerjaResource::collection($pekerja);
    }

    /**
     * Menampilkan detail satu pekerja.
     */
    public function show(string $id)
    {
        $pekerja = User::where('role', User::ROLE_PEKERJA)
            ->withCount('schedules')
            ->findOrFail($id);

        return new PekerjaResource($pekerja);
    }

    /**
     * Menambahkan akun pekerja.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $pekerja = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'role' => User::ROLE_PEKERJA,
            'is_active' => true,
            'password' => Hash::make($data['password']),
        ]);

        return (new PekerjaResource($pekerja))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Mengubah data pekerja.
     */
    public function update(Request $request, string $id)
    {
        $pekerja = User::where('role', User::ROLE_PEKERJA)
            ->findOrFail($id);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($pekerja->id),
            ],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'address' => ['sometimes', 'nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'password' => ['sometimes', 'nullable', 'confirmed', Password::min(8)],
        ]);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $pekerja->update($data);

        return new PekerjaResource($pekerja->loadCount('schedules'));
    }

    /**
     * Menghapus akun pekerja.
     */
    public function destroy(string $id)
    {
        $pekerja = User::where('role', User::ROLE_PEKERJA)
            ->findOrFail($id);

        $pekerja->delete();

        return response()->json([
            'success' => true,
            'message' => 'Akun pekerja berhasil dihapus.',
        ]);
    }
}

