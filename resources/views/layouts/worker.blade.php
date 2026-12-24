
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ruang Pekerja') · Wisata Buken</title>
    <link rel="stylesheet" href="{{ asset('css/worker-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail-jadwal.css') }}">
   @stack('css')
</head>

<body>

    <div class="worker-layout">

        {{-- Sidebar --}}
        <aside class="worker-sidebar">

            <div class="sidebar-brand">
    <img
        src="{{ asset('images/logo-buken.jpg') }}"
        alt="Logo Wisata Buken"
        style="width: 44px; height: 44px; max-width: 44px; object-fit: contain; flex-shrink: 0; display: block;"
    >

    <div>
        <strong>Wisata Buken</strong>
        <span>ALAM • AIR • ISTIRAHAT</span>
    </div>
</div>

            <div class="sidebar-menu">
                <span class="menu-heading">RUANG PEKERJA</span>

                <a href="{{ route('pekerja.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('pekerja.dashboard') ? 'active' : '' }}">
                    <span class="menu-icon">⌂</span>
                    Dashboard
                </a>

                <a href="{{ route('pekerja.jadwal.semua') }}"
                   class="sidebar-link {{ request()->routeIs('pekerja.jadwal.*') ? 'active' : '' }}">
                    <span class="menu-icon">▦</span>
                    Jadwal Kerja
                </a>
            </div>

            <div class="sidebar-message">
                <span>Semangat bekerja!</span>
                <p>Hari yang baik dimulai dari pelayanan yang hangat.</p>
            </div>

            <div class="sidebar-profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->roleLabel() }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button" title="Keluar">
                        ↪
                    </button>
                </form>
            </div>

        </aside>

        {{-- Konten utama --}}
        <main class="worker-main">

            @if (session('status'))
                <div class="layout-status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="layout-errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>

    </div>

    @stack('scripts')
</body>
</html>
