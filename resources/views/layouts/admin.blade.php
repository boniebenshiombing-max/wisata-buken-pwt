<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin — Wisata Buken')</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="admin-shell min-h-screen bg-[#f7faf9] font-sans text-[#203c3f] antialiased">
    @php
        $user = auth()->user();
        $initial = strtoupper(mb_substr($user->name, 0, 1));
    @endphp

    <div class="flex min-h-screen w-full">
        {{-- Sidebar --}}
        <aside id="admin-sidebar" class="hidden w-[228px] shrink-0 flex-col border-r border-[#e5ecec] bg-white lg:flex">
            <div class="flex h-[72px] items-center gap-2.5 px-5">
                <img src="{{ asset('images/logo-buken.jpg') }}" alt="Logo Wisata Buken" class="h-10 w-10 shrink-0 rounded-lg object-contain">
                <div class="min-w-0 leading-tight">
                    <span class="block truncate text-[14px] font-bold text-[#203c3f]">Wisata Buken</span>
                    <span class="block text-[9px] font-semibold uppercase tracking-[0.12em] text-[#738487]">Ruang Kelola</span>
                </div>
            </div>

            <nav class="flex flex-1 flex-col gap-6 px-3 py-4" aria-label="Navigasi Admin">
                <div class="flex flex-col gap-1">
                    <p class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.1em] text-[#98a7a9]">Reservasi</p>

                    <a href="{{ route('admin.reservasi.index') }}"
                       class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('admin.reservasi.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d] hover:bg-[#f2f6f6] hover:text-[#203c3f]' }}">
                        <x-icon name="calendar" class="size-[18px] shrink-0" />
                        <span>Data reservasi</span>
                    </a>
                </div>

                <div class="flex flex-col gap-1">
                    <p class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.1em] text-[#98a7a9]">Pekerja</p>

                    <a href="{{ route('admin.pekerjaan.karyawan.index') }}"
                       class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('admin.pekerjaan.karyawan.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d] hover:bg-[#f2f6f6] hover:text-[#203c3f]' }}">
                        <x-icon name="users" class="size-[18px] shrink-0" />
                        <span>Data karyawan</span>
                    </a>

                    <a href="{{ route('admin.pekerjaan.jadwal.index') }}"
                       class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('admin.pekerjaan.jadwal.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d] hover:bg-[#f2f6f6] hover:text-[#203c3f]' }}">
                        <x-icon name="clock" class="size-[18px] shrink-0" />
                        <span>Jadwal shift</span>
                    </a>
                </div>

                <div class="flex flex-col gap-1">
                    <p class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.1em] text-[#98a7a9]">Keuangan</p>

                    <a href="{{ route('admin.keuangan.laporan.index') }}"
                       class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('admin.keuangan.laporan.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d] hover:bg-[#f2f6f6] hover:text-[#203c3f]' }}">
                        <x-icon name="chart" class="size-[18px] shrink-0" />
                        <span>Laporan</span>
                    </a>

                    <a href="{{ route('admin.keuangan.transaksi.index') }}"
                       class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('admin.keuangan.transaksi.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d] hover:bg-[#f2f6f6] hover:text-[#203c3f]' }}">
                        <x-icon name="ticket" class="size-[18px] shrink-0" />
                        <span>Transaksi tiket</span>
                    </a>

                    <a href="{{ route('admin.keuangan.pengeluaran.index') }}"
                       class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('admin.keuangan.pengeluaran.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d] hover:bg-[#f2f6f6] hover:text-[#203c3f]' }}">
                        <x-icon name="wallet" class="size-[18px] shrink-0" />
                        <span>Pengeluaran</span>
                    </a>
                </div>
                <div class="flex flex-col gap-1">
                    <p class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.1em] text-[#98a7a9]">Promosi</p>

                    <a href="{{ route('admin.promosi.fasilitas.index') }}"
                       class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('admin.promosi.fasilitas.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d] hover:bg-[#f2f6f6] hover:text-[#203c3f]' }}">
                        <x-icon name="landmark" class="size-[18px] shrink-0" />
                        <span>Fasilitas</span>
                    </a>

                    <a href="{{ route('admin.promosi.promo.index') }}"
                       class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs('admin.promosi.promo.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d] hover:bg-[#f2f6f6] hover:text-[#203c3f]' }}">
                        <x-icon name="sparkles" class="size-[18px] shrink-0" />
                        <span>Promo</span>
                    </a>
                </div>
            </nav>

            <div class="border-t border-[#e5ecec] px-3 py-3">
                <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] font-medium text-[#5b6b6d] transition hover:bg-[#f2f6f6] hover:text-[#203c3f]">
                    <x-icon name="globe" class="size-[17px] shrink-0" />
                    <span>Lihat situs</span>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex w-full cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2 text-left text-[13px] font-medium text-[#e11d48] transition hover:bg-[#fff1f2]">
                        <x-icon name="logout" class="size-[17px] shrink-0" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Kolom kanan --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex h-[72px] items-center justify-between gap-4 border-b border-[#e5ecec] bg-white px-5 sm:px-7">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" id="admin-menu-toggle" class="grid size-9 place-items-center rounded-lg border border-[#e5ecec] text-[#203c3f] lg:hidden" aria-label="Buka menu admin" aria-expanded="false">
                        <x-icon name="menu" class="size-5" />
                    </button>

                    <div class="min-w-0 leading-tight">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#738487]">Panel Pengelola</p>
                        <p class="mt-0.5 truncate text-[13px] font-bold text-[#203c3f]">{{ $user->name }} · {{ $user->roleLabel() }}</p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-3">
                    <a href="{{ route('beranda') }}" class="inline-flex h-9 items-center gap-1.5 rounded-full border border-[#e5ecec] bg-white px-3.5 text-[12px] font-semibold text-[#203c3f] transition hover:bg-[#f2f6f6]">
                        <x-icon name="globe" class="size-3.5 text-[#5b6b6d]" />
                        <span class="hidden sm:inline">Lihat situs</span>
                    </a>

                    <span class="grid size-9 place-items-center rounded-full bg-[#e8f6f8] text-[13px] font-bold text-[#0e9aa7]" aria-label="{{ $user->name }}">
                        {{ $initial }}
                    </span>
                </div>
            </header>

            {{-- Navigasi mobile --}}
            <nav id="admin-mobile-nav" class="hidden border-b border-[#e5ecec] bg-white px-4 py-3 lg:hidden" aria-label="Navigasi Admin Mobile">
                <div class="flex flex-col gap-1 text-[13px]">
                    <a href="{{ route('admin.reservasi.index') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.reservasi.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d]' }}">Data reservasi</a>
                    <a href="{{ route('admin.pekerjaan.karyawan.index') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.pekerjaan.karyawan.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d]' }}">Data karyawan</a>
                    <a href="{{ route('admin.pekerjaan.jadwal.index') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.pekerjaan.jadwal.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d]' }}">Jadwal shift</a>
                    <div class="my-1 border-t border-[#e5ecec] pt-1">
                        <p class="px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.1em] text-[#98a7a9]">Keuangan</p>
                        <a href="{{ route('admin.keuangan.laporan.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.keuangan.laporan.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d]' }}">Laporan</a>
                        <a href="{{ route('admin.keuangan.transaksi.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.keuangan.transaksi.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d]' }}">Transaksi tiket</a>
                        <a href="{{ route('admin.keuangan.pengeluaran.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.keuangan.pengeluaran.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d]' }}">Pengeluaran</a>
                    </div>
                    <div class="my-1 border-t border-[#e5ecec] pt-1">
                        <p class="px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.1em] text-[#98a7a9]">Promosi</p>
                        <a href="{{ route('admin.promosi.fasilitas.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.promosi.fasilitas.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d]' }}">Fasilitas</a>
                        <a href="{{ route('admin.promosi.promo.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.promosi.promo.*') ? 'bg-[#e8f6f8] font-semibold text-[#0e9aa7]' : 'text-[#5b6b6d]' }}">Promo</a>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="mt-1 border-t border-[#e5ecec] pt-1">
                        @csrf
                        <button type="submit" class="w-full rounded-lg px-3 py-2 text-left font-medium text-[#e11d48]">Keluar</button>
                    </form>
                </div>
            </nav>

            {{-- Konten utama --}}
            <main class="flex-1 px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <div class="mx-auto flex w-full max-w-[960px] flex-col gap-6">
                    @if (session('status'))
                        <div class="rounded-xl border border-[#286343]/20 bg-[#ebf5ee] px-4 py-3 text-[13px] font-medium text-[#286343]">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any() && ! request()->routeIs('admin.reservasi.*') && ! request()->routeIs('admin.reservasi-tiket.*'))
                        <div class="rounded-xl border border-[#e74434]/30 bg-[#f1ced6]/40 px-4 py-3 text-[13px] text-[#e74434]">
                            <ul class="list-disc space-y-0.5 pl-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @hasSection('heading')
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <h1 class="text-[26px] font-extrabold leading-tight tracking-tight text-[#203c3f]">@yield('heading')</h1>
                                @hasSection('subheading')
                                    <p class="mt-1 text-[13px] text-[#738487]">@yield('subheading')</p>
                                @endif
                            </div>

                            @hasSection('actions')
                                <div class="flex items-center gap-2">
                                    @yield('actions')
                                </div>
                            @endif
                        </div>
                    @endif

                    @if (request()->routeIs('admin.pekerjaan.*'))
                        <div class="pekerjaan-legacy">
                            @yield('content')
                        </div>
                    @else
                        @yield('content')
                    @endif
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('admin-menu-toggle');
            const nav = document.getElementById('admin-mobile-nav');
            toggle?.addEventListener('click', () => {
                const isOpen = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!isOpen));
                nav?.classList.toggle('hidden', isOpen);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>