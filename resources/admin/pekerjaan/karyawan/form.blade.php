@extends('layouts.admin')

@section('title', $employee->exists ? 'Ubah Karyawan' : 'Tambah Karyawan')

@section('content')
    <h1>{{ $employee->exists ? 'Ubah Karyawan' : 'Tambah Karyawan' }}</h1>

    <p><a href="{{ route('admin.pekerjaan.karyawan.index') }}">&laquo; Kembali ke daftar</a></p>

    <form action="{{ $employee->exists
            ? route('admin.pekerjaan.karyawan.update', $employee)
            : route('admin.pekerjaan.karyawan.store') }}"
          method="POST">
        @csrf
        @if ($employee->exists)
            @method('PUT')
        @endif

        <p>
            <label for="name">Nama</label><br>
            <input id="name" type="text" name="name" value="{{ old('name', $employee->name) }}" required>
        </p>

        <p>
            <label for="email">Email</label><br>
            <input id="email" type="email" name="email" value="{{ old('email', $employee->email) }}" required>
        </p>

        <p>
            <label for="phone">No. HP</label><br>
            <input id="phone" type="text" name="phone" value="{{ old('phone', $employee->phone) }}">
        </p>

        <p>
            <label for="address">Alamat</label><br>
            <input id="address" type="text" name="address" value="{{ old('address', $employee->address) }}">
        </p>

        <p>
            <label for="role">Role</label><br>
            <select id="role" name="role" required>
                <option value="pekerja" @selected(old('role', $employee->role) === 'pekerja')>Pekerja</option>
                <option value="admin" @selected(old('role', $employee->role) === 'admin')>Admin</option>
            </select>
        </p>

        <p>
            <label>
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $employee->is_active))>
                Akun aktif (bisa login)
            </label>
        </p>

        <p>
            <label for="password">Password</label><br>
            <input id="password" type="password" name="password" @if (! $employee->exists) required @endif>
            <br>
            <small>
                @if ($employee->exists)
                    Kosongkan kalau tidak ingin mengganti password.
                @else
                    Minimal 8 karakter.
                @endif
            </small>
        </p>

        <p>
            <label for="password_confirmation">Ulangi Password</label><br>
            <input id="password_confirmation" type="password" name="password_confirmation" @if (! $employee->exists) required @endif>
        </p>

        <button type="submit">{{ $employee->exists ? 'Simpan Perubahan' : 'Buat Akun' }}</button>
    </form>
@endsection