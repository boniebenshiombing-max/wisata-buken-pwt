@extends('layouts.pengunjung-home')

@section('title', 'Wisata Buken — Liburan Seru di Banyumas')

@php
    $fasilitas = [
        ['nama' => 'Kolam Renang Alami', 'deskripsi' => 'Kolam renang dengan air pegunungan yang jernih, dilengkapi area dangkal untuk anak.', 'foto' => 'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=900&q=85'],
        ['nama' => 'Gazebo Keluarga', 'deskripsi' => 'Gazebo nyaman untuk berkumpul bersama keluarga sambil menikmati udara sejuk.', 'foto' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=85'],
        ['nama' => 'Area Camping', 'deskripsi' => 'Lahan camping luas untuk menikmati malam di alam terbuka bersama teman.', 'foto' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=900&q=85'],
        ['nama' => 'Warung Kuliner', 'deskripsi' => 'Nikmati makanan khas Sumbang, minuman hangat, dan camilan untuk keluarga.', 'foto' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=85'],
    ];
    $promo = [
        ['label' => 'HEMAT 20%', 'nama' => 'Promo Weekday', 'target' => 'Senin – Kamis', 'deskripsi' => 'Menginap di hari kerja dapat potongan 20% untuk semua tipe kamar. Berlaku sampai akhir bulan.'],
        ['label' => 'FAVORIT', 'nama' => 'Paket Keluarga', 'target' => '2 dewasa + 2 anak', 'deskripsi' => 'Satu malam di homestay Bougenville plus 4 tiket kolam renang dan sarapan keluarga.'],
        ['label' => 'SERU', 'nama' => 'Camping Ceria', 'target' => 'Akhir pekan', 'deskripsi' => 'Sewa area camping sudah termasuk api unggun dan pemandu lokal. Cocok untuk komunitas.'],
    ];
    $kamar = [
        ['label' => 'STANDAR', 'nama' => 'Kamar Melati', 'harga' => 250000, 'tamu' => 'Maks. 2 tamu', 'unit' => '3 unit', 'deskripsi' => 'Kamar nyaman dengan kasur queen, kipas angin, dan kamar mandi dalam.', 'foto' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1000&q=85'],
        ['label' => 'DELUXE', 'nama' => 'Kamar Anggrek', 'harga' => 400000, 'tamu' => 'Maks. 3 tamu', 'unit' => '2 unit', 'deskripsi' => 'Kamar deluxe dengan AC, teras pribadi menghadap kebun, dan sarapan pagi.', 'foto' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1000&q=85'],
        ['label' => 'FAMILY', 'nama' => 'Homestay Bougenville', 'harga' => 650000, 'tamu' => 'Maks. 5 tamu', 'unit' => '1 unit', 'deskripsi' => 'Unit keluarga dengan dua kamar tidur, ruang tamu, dapur kecil, dan pemandangan kolam.', 'foto' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1000&q=85'],
    ];
@endphp

@section('content')
    <section class="relative isolate flex min-h-[500px] items-center overflow-hidden bg-[#163827] sm:min-h-[520px]">
        <img src="{{ asset('images/gambar-login.jpg') }}" alt="Suasana kolam renang Wisata Buken" class="absolute inset-0 -z-20 size-full object-cover object-center">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#092b25]/90 via-[#103c36]/65 to-[#0b2c29]/20"></div>
        <div class="mx-auto w-full max-w-[1280px] px-5 py-20 sm:px-8">
            <div class="max-w-[610px]">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-[10px] font-extrabold uppercase tracking-[0.12em] text-white ring-1 ring-white/10">
                    <svg viewBox="0 0 24 24" fill="none" class="size-3.5" aria-hidden="true"><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z" fill="currentColor"/><path d="m19 15 .8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15Z" fill="currentColor"/></svg>
                    Liburan seru di Banyumas
                </span>
                <h1 class="mt-6 max-w-[590px] font-display text-[42px] font-extrabold leading-[1.12] tracking-[-0.04em] text-white drop-shadow-sm sm:text-[52px]">Selamat Datang di Wisata Buken</h1>
                <p class="mt-4 max-w-[530px] text-[15px] leading-7 text-white/90 sm:text-[16px]">Nikmati pengalaman rekreasi bersama keluarga dengan beragam fasilitas menarik.</p>
                <a href="#fasilitas" class="mt-7 inline-flex items-center gap-3 rounded-full bg-[#286343] px-6 py-3 text-[12px] font-bold text-white shadow-lg transition hover:bg-[#1f5136]">
                    Jelajahi Sekarang <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    <section id="fasilitas" class="scroll-mt-20 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-[1280px] px-5 sm:px-8">
            <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-[27px] font-extrabold tracking-tight text-[#286343] sm:text-[30px]">Jelajahi Fasilitas Kami</h2>
                    <p class="mt-2 text-[13px] text-[#738487]">Temukan tempat favorit untuk liburan keluarga.</p>
                </div>
                <a href="#reservasi" class="inline-flex items-center gap-2 text-[12px] font-semibold text-[#0e9aa7] hover:text-[#286343]">Lihat semua fasilitas <span aria-hidden="true">→</span></a>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($fasilitas as $item)
                    <article data-home-card class="overflow-hidden rounded-2xl bg-white shadow-[0_8px_25px_-18px_rgba(32,60,63,.35)] ring-1 ring-[#e9efec] transition hover:-translate-y-1 hover:shadow-lg">
                        <img src="{{ $item['foto'] }}" alt="{{ $item['nama'] }} di Wisata Buken" loading="lazy" class="h-[176px] w-full object-cover">
                        <div class="p-4">
                            <h3 class="text-[16px] font-extrabold text-[#203c3f]">{{ $item['nama'] }}</h3>
                            <p class="mt-2 line-clamp-2 min-h-[40px] text-[12px] leading-5 text-[#738487]">{{ $item['deskripsi'] }}</p>
                            <a href="#reservasi" class="mt-3 inline-flex items-center gap-2 text-[11px] font-bold text-[#203c3f] hover:text-[#0e9aa7]">Lihat detail <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-[#eaf3e8] py-7">
        <div class="mx-auto grid max-w-[1280px] gap-5 px-5 sm:grid-cols-3 sm:px-8">
            <div class="flex items-center gap-3.5">
                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white text-[#286343]"><svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.3" stroke="currentColor" stroke-width="1.7"/></svg></span>
                <div><h3 class="text-[12px] font-extrabold">Lokasi Strategis</h3><p class="mt-1 text-[11px] text-[#738487]">Kecamatan Sumbang, Banyumas</p></div>
            </div>
            <div class="flex items-center gap-3.5">
                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white text-[#286343]"><svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                <div><h3 class="text-[12px] font-extrabold">Jam Operasional</h3><p class="mt-1 text-[11px] text-[#738487]">Setiap hari, 08.00–17.00</p></div>
            </div>
            <div class="flex items-center gap-3.5">
                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white text-[#286343]"><svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M3.5 8c2.1 0 2.1-2 4.3-2s2.1 2 4.2 2 2.1-2 4.2-2 2.2 2 4.3 2M3.5 13c2.1 0 2.1-2 4.3-2s2.1 2 4.2 2 2.1-2 4.2-2 2.2 2 4.3 2M3.5 18c2.1 0 2.1-2 4.3-2s2.1 2 4.2 2 2.1-2 4.2-2 2.2 2 4.3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                <div><h3 class="text-[12px] font-extrabold">Fasilitas Lengkap</h3><p class="mt-1 text-[11px] text-[#738487]">Untuk seluruh keluarga</p></div>
            </div>
        </div>
    </section>

    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-[1280px] px-5 sm:px-8">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#0e9aa7]">Penawaran</p><h2 class="mt-2 font-display text-[27px] font-extrabold tracking-tight text-[#203c3f] sm:text-[30px]">Promo sedang berjalan</h2></div>
                <p class="max-w-[370px] text-[11px] text-[#738487]">Penawaran terbaru dari pengelola Wisata Buken untuk liburanmu.</p>
            </div>
            <div class="grid gap-4 md:grid-cols-3">
                @foreach ($promo as $item)
                    <article class="relative overflow-hidden rounded-2xl border border-[#e7eeea] bg-white p-5 shadow-[0_8px_24px_-20px_rgba(32,60,63,.4)]">
                        <span class="absolute -right-8 -top-10 size-24 rounded-full bg-[#effafa]"></span>
                        <div class="relative">
                            <span class="inline-flex rounded-full bg-[#f7d92e] px-2.5 py-1 text-[9px] font-extrabold text-[#203c3f]">{{ $item['label'] }}</span>
                            <h3 class="mt-4 text-[16px] font-extrabold">{{ $item['nama'] }}</h3>
                            <p class="mt-1 text-[11px] font-semibold text-[#0e9aa7]">{{ $item['target'] }}</p>
                            <p class="mt-2 min-h-[58px] text-[12px] leading-5 text-[#738487]">{{ $item['deskripsi'] }}</p>
                            <span class="mt-3 inline-flex rounded-full bg-[#f1f8f3] px-3 py-1.5 text-[9px] font-semibold text-[#286343]">Berlaku s.d. 14 Jan 2027</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="reservasi" class="scroll-mt-20 bg-[#f7faf8] py-16 sm:py-20">
        <div class="mx-auto max-w-[1280px] px-5 sm:px-8">
            <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
                <div><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#0e9aa7]">Menginap</p><h2 class="mt-2 font-display text-[27px] font-extrabold tracking-tight text-[#203c3f] sm:text-[30px]">Penginapan</h2><p class="mt-2 text-[13px] text-[#738487]">Reservasi online, bayar di tempat saat check-in.</p></div>
                <a href="{{ route('pengunjung.reservasi.homestay') }}" class="inline-flex items-center gap-2 rounded-full border border-[#dce6e1] bg-white px-4 py-2.5 text-[11px] font-semibold hover:border-[#16b8c4]">Reservasi saya <span aria-hidden="true">→</span></a>
            </div>
            <div class="grid gap-5 lg:grid-cols-3">
                @foreach ($kamar as $item)
                    <article data-home-card class="overflow-hidden rounded-2xl bg-white shadow-[0_10px_28px_-20px_rgba(32,60,63,.45)] ring-1 ring-[#e9efec]">
                        <div class="relative">
                            <img src="{{ $item['foto'] }}" alt="{{ $item['nama'] }}" loading="lazy" class="h-[190px] w-full object-cover">
                            <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-[9px] font-extrabold tracking-[0.12em] text-[#286343]">{{ $item['label'] }}</span>
                            <span class="absolute bottom-4 right-4 rounded-full bg-[#286343] px-3 py-2 text-[10px] font-bold text-white">Rp {{ number_format($item['harga'], 0, ',', '.') }} /malam</span>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-2"><h3 class="text-[16px] font-extrabold">{{ $item['nama'] }}</h3><span class="rounded-full bg-[#f1f8f3] px-2.5 py-1 text-[9px] font-semibold text-[#286343]">● Tersedia</span></div>
                            <p class="mt-2 min-h-[40px] text-[12px] leading-5 text-[#738487]">{{ $item['deskripsi'] }}</p>
                            <div class="mt-3 flex gap-5 text-[10px] font-medium text-[#5b6b6d]"><span>♙ {{ $item['tamu'] }}</span><span>▱ {{ $item['unit'] }}</span></div>
                            <div class="mt-4 flex items-center justify-between border-t border-[#edf1ef] pt-3">
                                <span class="text-[10px] leading-4 text-[#738487]">Bayar di tempat<br><strong class="font-medium text-[#203c3f]">Tanpa DP online</strong></span>
                                <a href="{{ route('pengunjung.reservasi.homestay') }}" class="rounded-full bg-[#16b8c4] px-4 py-2 text-[11px] font-bold text-white transition hover:bg-[#0e9aa7]">Pesan</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white px-5 py-14 sm:px-8 sm:py-16">
        <div class="mx-auto grid max-w-[1280px] gap-8 rounded-[26px] bg-[#eaf3e8] p-7 sm:p-10 lg:grid-cols-2 lg:items-center lg:p-12">
            <div>
                <span class="rounded-full bg-white px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#286343]">Tiket kolam</span>
                <h2 class="mt-5 max-w-[390px] font-display text-[27px] font-extrabold leading-tight tracking-tight text-[#203c3f] sm:text-[31px]">Tiket dibeli langsung di kasir</h2>
                <p class="mt-3 max-w-[450px] text-[13px] leading-6 text-[#738487]">Reservasi online hanya untuk penginapan. Tiket kolam renang bisa dibeli di kasir saat kamu datang, dengan pembayaran tunai atau QRIS.</p>
                <a href="{{ route('pengunjung.reservasi.tiket') }}" class="mt-5 inline-flex items-center gap-3 rounded-full bg-[#286343] px-5 py-3 text-[11px] font-bold text-white transition hover:bg-[#1f5136]">Lihat daftar harga <span aria-hidden="true">→</span></a>
            </div>
            <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-4">
                    <div class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-xl bg-[#f0fbfc] text-[#0e9aa7]">♧</span><div><h3 class="text-[12px] font-extrabold">Tiket Dewasa</h3><p class="mt-1 text-[10px] text-[#738487]">Berlaku untuk pengunjung usia 13 tahun ke atas.</p></div></div><strong class="shrink-0 text-[14px] text-[#286343]">Rp 20.000</strong>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-4">
                    <div class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-xl bg-[#f0fbfc] text-[#0e9aa7]">♧</span><div><h3 class="text-[12px] font-extrabold">Tiket Anak</h3><p class="mt-1 text-[10px] text-[#738487]">Berlaku untuk anak usia 3–12 tahun.</p></div></div><strong class="shrink-0 text-[14px] text-[#286343]">Rp 15.000</strong>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('home-menu-toggle');
            const mobileMenu = document.getElementById('home-mobile-menu');
            toggle?.addEventListener('click', () => {
                const isOpen = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!isOpen));
                mobileMenu?.classList.toggle('hidden', isOpen);
            });

            const search = document.getElementById('home-search');
            search?.addEventListener('input', () => {
                const term = search.value.trim().toLocaleLowerCase('id');
                document.querySelectorAll('[data-home-card]').forEach((card) => {
                    card.classList.toggle('hidden', !card.textContent.toLocaleLowerCase('id').includes(term));
                });
            });
        });
    </script>
@endpush
