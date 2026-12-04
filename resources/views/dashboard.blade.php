@extends('layouts.app')

@section('title', 'Dashboard Mempelai - Undang.in')

@section('content')
    {{-- Hero Banner Mempelai --}}
    <section style="background-color: var(--oat-latte);" class="rounded-2xl p-7 md:p-9 shadow-sm mb-8">
        <p class="text-[11px] tracking-widest uppercase font-bold text-[#818263] mb-1.5">DASHBOARD MEMPELAI</p>
        <h1 class="text-2xl md:text-4xl font-bold text-[#3C3E2B] mb-3 leading-snug">
            Selamat Datang, {{ $wedding->couple_name }}!
        </h1>
        <p class="text-xs md:text-sm text-[#6E6F52] leading-relaxed">
            Pernikahan Anda dijadwalkan pada <strong class="font-bold text-[#3C3E2B]">{{ $wedding->event_date }}</strong>. Kelola ucapan hangat dari sahabat terkasih.
        </p>
    </section>

    {{-- 4 Kartu Statistik --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <x-dashboard.stat-card title="Konfirmasi" :value="$stats['total_konfirmasi']" subtitle="Total respon RSVP">
            ✉️
        </x-dashboard.stat-card>

        <x-dashboard.stat-card title="Tamu Hadir" :value="$stats['tamu_hadir']" :subtitle="$stats['persen_hadir'].'% dari total tamu'" color="text-[#3A7D44]">
            ✅
        </x-dashboard.stat-card>

        <x-dashboard.stat-card title="Berhalangan" :value="$stats['berhalangan']" :subtitle="$stats['persen_absen'].'% berhalangan'" color="text-[#B84A3E]">
            ⊗
        </x-dashboard.stat-card>

        <x-dashboard.stat-card title="Doa & Momen" :value="$stats['total_ucapan']" subtitle="Ucapan & doa restu">
            ❤️
        </x-dashboard.stat-card>
    </section>

    {{-- Rasio Konfirmasi Kehadiran (Progress Bar) --}}
    <section class="mb-10">
        <div class="flex flex-wrap justify-between items-center gap-2 mb-2.5">
            <div class="flex items-center gap-2 font-bold text-xs md:text-sm text-[#3C3E2B]">
                <span>◔</span>
                <span>Rasio Konfirmasi Kehadiran</span>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-[11px] font-bold">
                <span class="flex items-center gap-1.5 text-[#3A7D44]">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#3A7D44]"></span>
                    {{ $stats['tamu_hadir'] }} Hadir ({{ $stats['total_pax_hadir'] }} Pax)
                </span>
                <span class="flex items-center gap-1.5 text-[#B84A3E]">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#B84A3E]"></span>
                    {{ $stats['berhalangan'] }} Tidak Hadir
                </span>
                <span style="background-color: var(--oat-latte);" class="px-2.5 py-0.5 rounded-full text-[#3C3E2B]">
                    {{ $stats['persen_hadir'] }}% Hadir
                </span>
            </div>
        </div>

        {{-- Bar Hijau & Merah --}}
        <div class="w-full h-3 bg-[#B84A3E] rounded-full overflow-hidden flex">
            <div class="bg-[#3A7D44] h-full transition-all duration-500" style="width: {{ $stats['persen_hadir'] }}%"></div>
        </div>
    </section>

    {{-- Grid Bawah: Live Stream RSVP & Buku Tamu Digital --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        {{-- Kolom Kiri --}}
        <x-dashboard.rsvp-table :rsvps="$recentRsvps" :totalTanggapan="$stats['total_tanggapan']" />

        {{-- Kolom Kanan --}}
        <div>
            <div class="flex justify-between items-end mb-4">
                <div>
                    <p class="text-[11px] tracking-widest uppercase font-bold text-[#818263]">BUKU TAMU DIGITAL</p>
                    <h2 class="text-lg md:text-xl font-bold text-[#3C3E2B] mt-0.5">Ucapan & Foto Terbaru</h2>
                </div>
                <span class="text-lg md:text-xl font-bold text-[#3C3E2B]">{{ $stats['total_pesan'] }} Pesan</span>
            </div>

            <div class="space-y-4">
                @foreach($recentWishes as $wish)
                    <x-dashboard.guestbook-card :wish="$wish" />
                @endforeach
            </div>

            <div class="text-right mt-3 text-[11px]">
                <a href="#" class="font-bold text-[#3C3E2B] hover:underline">Lihat Semua Pesan →</a>
            </div>
        </div>
    </section>
@endsection