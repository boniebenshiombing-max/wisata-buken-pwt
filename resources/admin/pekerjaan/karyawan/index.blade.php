@extends('layouts.admin')

@section('title', 'Data Karyawan')

@section('content')
    <h1>Data Karyawan</h1>

    <p>
        <a href="{{ route('admin.pekerjaan.karyawan.create') }}">+ Tambah pekerja</a>
        |
        <a href="{{ route('admin.pekerjaan.jadwal.index') }}">Kelola jadwal shift</a>
    </p>

    <form action="{{ route('admin.pekerjaan.karyawan.index') }}" method="GET">
        <label for="q">Cari</label>
        <input id="q" type="text" name="q" value="{{ $filters['q'] }}" placeholder="nama / email / no. HP">

        <label for="role">Role</label>
        <select id="role" name="role">
            <option value="">Semua</option>
            <option value="pekerja" @selected($filters['role'] === 'pekerja')>Pekerja</option>
            <option value="admin" @selected($filters['role'] === 'admin')>Admin</option>
        </select>

        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">Semua</option>
            <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
        </select>

        <button type="submit">Filter</button>
        <a href="{{ route('admin.pekerjaan.karyawan.index') }}">Reset</a>
    </form>

    <p>Total: {{ $employees->total() }} akun</p>

    @if ($employees->isEmpty())
        <p>Belum ada data karyawan.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Jumlah shift</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->phone ?: '-' }}</td>
                        <td>{{ $employee->roleLabel() }}</td>
                        <td>{{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td>{{ $employee->schedules_count }}</td>
                        <td>
                            <a href="{{ route('admin.pekerjaan.karyawan.show', $employee) }}">Detail</a> |
                            <a href="{{ route('admin.pekerjaan.karyawan.edit', $employee) }}">Ubah</a> |

                            <form action="{{ route('admin.pekerjaan.karyawan.status', $employee) }}" method="POST" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit">{{ $employee->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                            |

                            <form action="{{ route('admin.pekerjaan.karyawan.destroy', $employee) }}" method="POST" style="display:inline"
                                  onsubmit="return confirm('Hapus akun {{ $employee->name }}? Jadwalnya ikut terhapus.')">
                                @csrf
                                @method('DELETE')
                               <button type="submit"
                                class="btn-delete"
                                style="background: #e53945 !important; color: white !important;">
                                Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $employees->links() }}
    @endif
@endsection