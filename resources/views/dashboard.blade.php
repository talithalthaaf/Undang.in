@extends('layouts.app')

@section('title', 'Dashboard Mempelai - Undang.in')

@section('content')
    <div style="font-family: 'Plus Jakarta Sans', sans-serif;">
        {{-- Hero Banner Mempelai --}}
        <section style="background-color: var(--oat-latte);" class="rounded-2xl p-7 md:p-9 shadow-sm mb-8">
            <p style="font-family: 'Plus Jakarta Sans', sans-serif;" class="text-[11px] tracking-widest uppercase font-bold text-[#818263] mb-1.5">DASHBOARD MEMPELAI</p>
            <h1 style="font-family: 'Inknut Antiqua', serif;" class="text-2xl md:text-4xl font-bold text-[#3C3E2B] mb-3 leading-snug">
                Selamat Datang{{ $wedding->couple_name !== '' ? ', ' . $wedding->couple_name : '' }}!
            </h1>
            <p style="font-family: 'Plus Jakarta Sans', sans-serif;" class="text-xs md:text-sm text-[#6E6F52] leading-relaxed">
                @if($wedding->event_date !== '')
                    Pernikahan Anda dijadwalkan pada <strong class="font-bold text-[#3C3E2B]">{{ $wedding->event_date }}</strong>. Kelola ucapan hangat dari sahabat terkasih.
                @elseif($wedding->has_wedding)
                    Jadwal pernikahan belum diatur. Kelola undangan dan pantau ucapan tamu Anda di sini.
                @else
                    Data undangan belum diisi. Silakan lengkapi detail undangan Anda terlebih dahulu.
                @endif
            </p>
        </section>

        {{-- 4 Kartu Statistik --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <x-dashboard.stat-card title="Konfirmasi" :value="$stats['total_konfirmasi']" subtitle="Total respon RSVP">
                👤
            </x-dashboard.stat-card>

            <x-dashboard.stat-card title="Tamu Hadir" :value="$stats['tamu_hadir']" :subtitle="$stats['persen_hadir'].'% dari total tamu'" color="text-[#3A7D44]">
                ✅
            </x-dashboard.stat-card>

            <x-dashboard.stat-card title="Berhalangan" :value="$stats['berhalangan']" :subtitle="$stats['persen_absen'].'% berhalangan'" color="text-[#B84A3E]">
                ❌
            </x-dashboard.stat-card>

            <x-dashboard.stat-card title="Doa Restu" :value="$stats['total_ucapan']" subtitle="Ucapan dari tamu">
                ❤️
            </x-dashboard.stat-card>
        </section>

        {{-- Rasio Konfirmasi Kehadiran (Progress Bar) --}}
        <section style="font-family: 'Plus Jakarta Sans', sans-serif;" class="mb-10">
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
            <div id="rsvp-container">
                <x-dashboard.rsvp-table :rsvps="$recentRsvps" :totalTanggapan="$stats['total_tanggapan']" />
            </div>

            {{-- Kolom Kanan --}}
            <div>
                <div class="flex justify-between items-end mb-4">
                    <div>
                        <p style="font-family: 'Plus Jakarta Sans', sans-serif;" class="text-[11px] tracking-widest uppercase font-bold text-[#818263]">BUKU TAMU DIGITAL</p>
                        <h2 style="font-family: 'Inknut Antiqua', serif;" class="text-lg md:text-xl font-bold text-[#3C3E2B] mt-0.5">Ucapan Terbaru</h2>
                    </div>
                    <span style="font-family: 'Plus Jakarta Sans', sans-serif;" class="text-lg md:text-xl font-bold text-[#3C3E2B]">{{ $stats['total_pesan'] }} Pesan</span>
                </div>

                <div id="wishes-list" class="space-y-4">
                    @forelse($recentWishes as $wish)
                        <x-dashboard.guestbook-card :wish="$wish" />
                    @empty
                        <div style="background-color: var(--oat-latte); font-family: 'Plus Jakarta Sans', sans-serif;" class="rounded-2xl p-6 text-center text-xs md:text-sm text-[#6E6F52]">
                            Belum ada ucapan dari tamu.
                        </div>
                    @endforelse
                </div>

                @if($stats['total_pesan'] > 2)
                    <div style="font-family: 'Plus Jakarta Sans', sans-serif;" class="text-right mt-3 text-[11px]">
                        <a id="toggle-wishes-link" href="{{ route('dashboard', ['all_wishes' => 1]) }}" class="font-bold text-[#3C3E2B] hover:underline">Lihat Semua Pesan →</a>
                    </div>
                @endif
            </div>
        </section>
    </div>

    <script>
        if (!window.dashboardAjaxLoaded) {
            window.dashboardAjaxLoaded = true;

            document.addEventListener('DOMContentLoaded', () => {
                let showAllRsvps = false;
                let showAllWishes = false;

                async function refreshDashboard() {
                    const url = `/dashboard?all_rsvps=${showAllRsvps ? 1 : 0}&all_wishes=${showAllWishes ? 1 : 0}`;
                    const res = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    if (!res.ok) return;
                    const contentType = res.headers.get('content-type') || '';
                    if (!contentType.includes('application/json')) return;

                    const data = await res.json();
                    document.getElementById('rsvp-container').innerHTML = data.rsvps_html;
                    document.getElementById('wishes-list').innerHTML = data.wishes_html;

                    const wishesLink = document.getElementById('toggle-wishes-link');
                    if (wishesLink) {
                        wishesLink.textContent = showAllWishes ? 'Tampilkan Lebih Sedikit ↑' : 'Lihat Semua Pesan →';
                    }
                }

                // 1. Intercept Pin & Hapus tanpa reload
                document.addEventListener('submit', async (e) => {
                    const form = e.target;
                    if (!form.action.includes('/wishes/')) return;
                    e.preventDefault();

                    if (form.querySelector('input[value="DELETE"]') && !confirm('Hapus ucapan ini?')) return;

                    const actionPath = new URL(form.action).pathname;
                    await fetch(actionPath, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    refreshDashboard();
                });

                // 2. Intercept Tombol "Lihat Semua" tanpa reload
                document.addEventListener('click', (e) => {
                    const link = e.target.closest('a');
                    if (!link) return;

                    if (link.closest('#rsvp-container') && (link.href.includes('all_rsvps') || link.textContent.includes('Lihat Semua Tamu') || link.textContent.includes('Tampilkan Lebih Sedikit'))) {
                        e.preventDefault();
                        showAllRsvps = !showAllRsvps;
                        refreshDashboard();
                    } else if (link.id === 'toggle-wishes-link') {
                        e.preventDefault();
                        showAllWishes = !showAllWishes;
                        refreshDashboard();
                    }
                });

                // 3. Polling otomatis tiap 15 detik
                setInterval(refreshDashboard, 15000);
            });
        }
    </script>
@endsection