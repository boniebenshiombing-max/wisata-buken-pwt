<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') · Wisata Buken</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f1f5f9]">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="flex items-center justify-center px-4 py-10 sm:px-8 lg:px-16">
            <div class="w-full max-w-[400px]">
                <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-[12px] bg-aqua-600 text-white">
                        <x-icon name="leaf" class="h-5 w-5" />
                    </span>
                    <span class="leading-tight">
                        <span class="block font-display text-[17px] font-semibold tracking-tight text-[#203c3f]">Wisata Buken</span>
                        <span class="mt-0.5 block text-[9px] font-semibold uppercase tracking-[0.16em] text-[#738487]">Alam · Air · Istirahat</span>
                    </span>
                </a>

                <div class="mt-10">
                    <x-flash />
                    @yield('content')
                </div>

                <p class="mt-8 text-center text-[12px] text-[#98a7a9]">
                    <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 font-semibold text-aqua-700 hover:underline">
                        <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke reservasi pengunjung
                    </a>
                </p>
            </div>
        </div>

        <div class="relative hidden overflow-hidden bg-[#173e42] p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-aqua-600/20 blur-3xl"></div>
            <div class="absolute -bottom-24 -left-20 h-80 w-80 rounded-full bg-brand-500/20 blur-3xl"></div>

            <a href="{{ route('beranda') }}" class="relative inline-flex items-center gap-2 text-[12px] font-semibold uppercase tracking-[0.16em] text-white/70">
                <x-icon name="sparkles" class="h-4 w-4" /> Selamat datang kembali
            </a>

            <div class="relative max-w-md">
                <p class="text-[30px] font-extrabold leading-[1.2] tracking-tight">
                    Satu tempat untuk kolam, homestay, camping, dan kuliner khas.
                </p>
                <p class="mt-5 text-[14px] leading-relaxed text-white/70">
                    Masuk untuk mengelola reservasi dan jadwal pekerja — atau cek jadwal tugasmu sebagai pekerja.
                </p>
            </div>

            <p class="relative text-[12px] text-white/50">© {{ date('Y') }} Wisata Buken. Proyek kelompok perancangan interaksi.</p>
        </div>
    </div>
</body>
</html>