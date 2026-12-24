@extends('layouts.admin')

@section('title', $employee->exists ? 'Ubah Karyawan' : 'Tambah Karyawan')

@section('content')
    <h1>{{ $employee->exists ? 'Ubah Karyawan' : 'Tambah Karyawan' }}</h1>

    <p><a href="{{ route('admin.pekerjaan.karyawan.index') }}">&laquo; Kembali ke daftar</a></p>

    
<form action="{{ $employee->exists
        ? route('admin.pekerjaan.karyawan.update', $employee)
        : route('admin.pekerjaan.karyawan.store') }}"
      method="POST" class="employee-form">
    @csrf
    @if ($employee->exists)
        @method('PUT')
    @endif

    <div class="employee-form-grid">
        <div class="form-field">
            <label for="name">Nama</label>
            <input id="name" type="text" name="name"
                value="{{ old('name', $employee->name) }}" required>
        </div>

        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email"
                value="{{ old('email', $employee->email) }}" required>
        </div>

        <div class="form-field">
            <label for="phone">No. HP</label>
            <input id="phone" type="text" name="phone"
                value="{{ old('phone', $employee->phone) }}">
        </div>

        <div class="form-field">
            <label for="address">Alamat</label>
            <input id="address" type="text" name="address"
                value="{{ old('address', $employee->address) }}">
        </div>

        <div class="form-field">
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="pekerja" @selected(old('role', $employee->role) === 'pekerja')>Pekerja</option>
                <option value="admin" @selected(old('role', $employee->role) === 'admin')>Admin</option>
            </select>
        </div>

        <div class="form-field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password"
                @if (! $employee->exists) required @endif>
            <small>
                @if ($employee->exists)
                    Kosongkan jika tidak ingin mengganti password.
                @else
                    Minimal 8 karakter.
                @endif
            </small>
        </div>

        <div class="form-field">
            <label for="password_confirmation">Ulangi Password</label>
            <input id="password_confirmation" type="password"
                name="password_confirmation"
                @if (! $employee->exists) required @endif>
        </div>
    </div>

    <div class="form-footer">
        <label class="active-checkbox">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1"
                @checked(old('is_active', $employee->is_active))>
            Akun aktif (bisa login)
        </label>

        <button type="submit">
            {{ $employee->exists ? 'Simpan Perubahan' : 'Buat Akun' }}
        </button>
    </div>
</form>

@endsection