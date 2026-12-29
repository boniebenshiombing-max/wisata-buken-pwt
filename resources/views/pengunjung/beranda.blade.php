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
        ['label' => 'FAVORIT', 'nama' => 'Paket Keluarga', 'target' => '2 dewasa + 2 anak', 'deskripsi' => 'Satu malam di penginapan Bougenville plus 4 tiket kolam renang dan sarapan keluarga.'],
        ['label' => 'SERU', 'nama' => 'Camping Ceria', 'target' => 'Akhir pekan', 'deskripsi' => 'Sewa area camping sudah termasuk api unggun dan pemandu lokal. Cocok untuk komunitas.'],
    ];
    $kamar = [
        ['nama' => 'Pondok Anggrek', 'harga' => 250000, 'deskripsi' => 'Kamar nyaman dengan kasur queen, kipas angin, dan kamar mandi dalam.', 'foto' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1000&q=85'],
        ['nama' => 'Pondok Cempaka', 'harga' => 400000, 'deskripsi' => 'Kamar deluxe dengan AC, teras pribadi menghadap kebun, dan sarapan pagi.', 'foto' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1000&q=85'],
        ['nama' => 'Pondok Mawar', 'harga' => 650000, 'deskripsi' => 'Unit keluarga dengan dua kamar tidur, ruang tamu, dapur kecil, dan pemandangan kolam.', 'foto' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1000&q=85'],
    ];
@endphp

@section('content')
    <section class="relative isolate flex min-h-[380px] items-center overflow-hidden bg-[#163827] sm:min-h-[480px] lg:min-h-[520px]">
        <img src="{{ asset('images/gambar-login.jpg') }}" alt="Suasana kolam renang Wisata Buken" class="absolute inset-0 -z-20 size-full object-cover object-center">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#092b25]/90 via-[#103c36]/65 to-[#0b2c29]/20"></div>
        <div class="mx-auto w-full max-w-[1280px] px-4 py-12 sm:px-8 sm:py-20">
            <div class="max-w-[610px]">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/20 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.12em] text-white ring-1 ring-white/10 sm:px-4 sm:py-2">
                    <svg viewBox="0 0 24 24" fill="none" class="size-3.5" aria-hidden="true"><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z" fill="currentColor"/><path d="m19 15 .8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15Z" fill="currentColor"/></svg>
                    Liburan seru di Banyumas
                </span>
                <h1 class="mt-5 max-w-[590px] font-display text-[30px] font-extrabold leading-[1.15] tracking-[-0.04em] text-white drop-shadow-sm sm:mt-6 sm:text-[42px] sm:leading-[1.12] lg:text-[52px]">Selamat Datang di Wisata Buken</h1>
                <p class="mt-3 max-w-[530px] text-[14px] leading-6 text-white/90 sm:mt-4 sm:text-[15px] sm:leading-7 md:text-[16px]">Nikmati pengalaman rekreasi bersama keluarga dengan beragam fasilitas menarik.</p>
                <a href="#fasilitas" class="mt-6 inline-flex items-center gap-3 rounded-full bg-[#286343] px-5 py-2.5 text-[12px] font-bold text-white shadow-lg transition hover:bg-[#1f5136] sm:mt-7 sm:px-6 sm:py-3">
                    Jelajahi Sekarang <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    <section id="fasilitas" class="scroll-mt-20 bg-white py-10 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-8">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3 sm:mb-7 sm:gap-4">
                <div>
                    <h2 class="font-display text-[22px] font-extrabold tracking-tight text-[#286343] sm:text-[27px] lg:text-[30px]">Jelajahi Fasilitas Kami</h2>
                    <p class="mt-1.5 text-[13px] text-[#738487] sm:mt-2">Temukan tempat favorit untuk liburan keluarga.</p>
                </div>
                <a href="#reservasi" class="inline-flex items-center gap-2 text-[12px] font-semibold text-[#0e9aa7] hover:text-[#286343]">Lihat semua fasilitas <span aria-hidden="true">→</span></a>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 sm:gap-5 xl:grid-cols-4">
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

    <section class="bg-[#eaf3e8] py-6 sm:py-7">
        <div class="mx-auto grid max-w-[1280px] grid-cols-1 gap-4 px-4 sm:grid-cols-3 sm:gap-5 sm:px-8">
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

    <section class="bg-white py-10 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-8">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3 sm:mb-6 sm:gap-4">
                <div><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#0e9aa7]">Penawaran</p><h2 class="mt-1.5 font-display text-[22px] font-extrabold tracking-tight text-[#203c3f] sm:mt-2 sm:text-[27px] lg:text-[30px]">Promo sedang berjalan</h2></div>
                <p class="max-w-[370px] text-[11px] text-[#738487]">Penawaran terbaru dari pengelola Wisata Buken untuk liburanmu.</p>
            </div>
            <div class="grid gap-4 md:grid-cols-3">
                @foreach ($promo as $item)
                    <article class="relative overflow-hidden rounded-2xl border border-[#e7eeea] bg-white p-4 shadow-[0_8px_24px_-20px_rgba(32,60,63,.4)] sm:p-5">
                        <span class="absolute -right-8 -top-10 size-24 rounded-full bg-[#effafa]"></span>
                        <div class="relative">
                            <span class="inline-flex rounded-full bg-[#f7d92e] px-2.5 py-1 text-[9px] font-extrabold text-[#203c3f]">{{ $item['label'] }}</span>
                            <h3 class="mt-3.5 text-[16px] font-extrabold sm:mt-4">{{ $item['nama'] }}</h3>
                            <p class="mt-1 text-[11px] font-semibold text-[#0e9aa7]">{{ $item['target'] }}</p>
                            <p class="mt-2 min-h-[48px] text-[12px] leading-5 text-[#738487] sm:min-h-[58px]">{{ $item['deskripsi'] }}</p>
                            <span class="mt-3 inline-flex rounded-full bg-[#f1f8f3] px-3 py-1.5 text-[9px] font-semibold text-[#286343]">Berlaku s.d. 14 Jan 2027</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="reservasi" class="scroll-mt-20 bg-[#f7faf8] py-10 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-8">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3 sm:mb-7 sm:gap-4">
                <div><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#0e9aa7]">Menginap</p><h2 class="mt-1.5 font-display text-[22px] font-extrabold tracking-tight text-[#203c3f] sm:mt-2 sm:text-[27px] lg:text-[30px]">Penginapan</h2><p class="mt-1.5 text-[13px] text-[#738487] sm:mt-2">Reservasi online, bayar di tempat saat check-in.</p></div>
                <a href="{{ route('pengunjung.reservasi.homestay') }}" class="inline-flex items-center gap-2 rounded-full border border-[#dce6e1] bg-white px-4 py-2 text-[11px] font-semibold hover:border-[#16b8c4] sm:py-2.5">Reservasi saya <span aria-hidden="true">→</span></a>
            </div>
            <div class="grid gap-4 sm:gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($kamar as $item)
                    @php($roomSlug = \Illuminate\Support\Str::slug($item['nama']))
                    <article data-home-card class="overflow-hidden rounded-2xl bg-white shadow-[0_10px_28px_-20px_rgba(32,60,63,.45)] ring-1 ring-[#e9efec]">
                        <div class="relative">
                            <img src="{{ $item['foto'] }}" alt="{{ $item['nama'] }}" loading="lazy" class="h-[190px] w-full object-cover">
                            <span class="absolute bottom-3 right-3 rounded-full bg-[#286343] px-2.5 py-1.5 text-[10px] font-bold text-white sm:bottom-4 sm:right-4 sm:px-3 sm:py-2">Rp {{ number_format($item['harga'], 0, ',', '.') }} /malam</span>
                        </div>
                        <div class="p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2"><h3 class="text-[16px] font-extrabold">{{ $item['nama'] }}</h3><span class="shrink-0 rounded-full px-2.5 py-1 text-[9px] font-semibold {{ ($kamarTersedia[$roomSlug] ?? false) ? 'bg-[#f1f8f3] text-[#286343]' : 'bg-[#fff1f0] text-[#c24138]' }}">{{ ($kamarTersedia[$roomSlug] ?? false) ? 'Tersedia' : 'Sedang terisi' }}</span></div>
                            <p class="mt-2 min-h-[40px] text-[12px] leading-5 text-[#738487]">{{ $item['deskripsi'] }}</p>
                            <div class="mt-4 flex items-center justify-between border-t border-[#edf1ef] pt-3">
                                @if ($kamarTersedia[$roomSlug] ?? false)
                                    <span></span>
                                    <a href="{{ route('pengunjung.reservasi.homestay', ['kamar' => $roomSlug]) }}" class="rounded-full bg-[#16b8c4] px-4 py-2 text-[11px] font-bold text-white transition hover:bg-[#0e9aa7]">Pesan</a>
                                @else
                                    <span class="text-[10px] font-medium text-[#c24138]">Kamar sedang terisi</span>
                                    <button type="button" disabled class="cursor-not-allowed rounded-full bg-[#d1d5db] px-4 py-2 text-[11px] font-bold text-white" title="Kamar sedang terisi">Pesan</button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white px-4 py-10 sm:px-8 sm:py-16">
        <div class="mx-auto grid max-w-[1280px] gap-6 rounded-2xl bg-[#eaf3e8] p-5 sm:gap-8 sm:rounded-[26px] sm:p-10 lg:grid-cols-2 lg:items-center lg:p-12">
            <div>
                <span class="rounded-full bg-white px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#286343]">Tiket kolam</span>
                <h2 class="mt-4 max-w-[390px] font-display text-[22px] font-extrabold leading-tight tracking-tight text-[#203c3f] sm:mt-5 sm:text-[27px] lg:text-[31px]">Tiket dibeli langsung di kasir</h2>
                <p class="mt-2.5 max-w-[450px] text-[13px] leading-6 text-[#738487] sm:mt-3">Reservasi online hanya untuk penginapan. Tiket kolam renang bisa dibeli di kasir saat kamu datang, dengan pembayaran tunai atau QRIS.</p>
                <a href="{{ route('pengunjung.reservasi.tiket') }}" class="mt-5 inline-flex items-center gap-3 rounded-full bg-[#286343] px-5 py-2.5 text-[11px] font-bold text-white transition hover:bg-[#1f5136] sm:py-3">Lihat daftar harga <span aria-hidden="true">→</span></a>
            </div>
            <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 sm:py-4">
                    <div class="flex min-w-0 items-center gap-3"><div class="min-w-0"><h3 class="text-[12px] font-extrabold">Tiket Dewasa</h3><p class="mt-1 text-[10px] text-[#738487]">Untuk pengunjung usia diatas 5 tahun</p></div></div><strong class="shrink-0 text-[13px] text-[#286343] sm:text-[14px]">Rp 20.000</strong>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3.5 sm:py-4">
                    <div class="flex min-w-0 items-center gap-3"><div class="min-w-0"><h3 class="text-[12px] font-extrabold">Tiket Anak</h3><p class="mt-1 text-[10px] text-[#738487]">Untuk anak usia maksimal 5 tahun</p></div></div><strong class="shrink-0 text-[13px] text-[#286343] sm:text-[14px]">Rp 15.000</strong>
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