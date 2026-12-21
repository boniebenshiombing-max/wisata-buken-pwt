<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') · Wisata Buken</title>
</head>
<body>
    <header>
        <strong>Panel Admin — Wisata Buken</strong>
        <nav>
            <a href="{{ route('admin.pekerjaan.karyawan.index') }}">Data Karyawan</a> |
            <a href="{{ route('admin.pekerjaan.jadwal.index') }}">Jadwal Shift</a>
        </nav>
        <p>
            Masuk sebagai: <strong>{{ auth()->user()->name }}</strong>
            ({{ auth()->user()->roleLabel() }})
        </p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </header>

    <hr>

    @if (session('status'))
        <p><strong>{{ session('status') }}</strong></p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <main>
        @yield('content')
    </main>
</body>
</html>