@props(['rsvps', 'totalTanggapan'])

<div style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <p style="font-family: 'Plus Jakarta Sans', sans-serif;" class="text-[11px] tracking-widest uppercase font-bold text-[#818263]">LIVE STREAM RSVP</p>
    <h2 style="font-family: 'Inknut Antiqua', serif;" class="text-lg md:text-xl font-bold text-[#3C3E2B] mt-0.5 mb-4">Konfirmasi RSVP Terkini</h2>

    <div class="bg-white rounded-xl overflow-hidden shadow-sm border border-[#EFEAE0]">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr style="background-color: var(--peach-protein);" class="text-[#6E6F52] text-[11px] uppercase tracking-wider">
                    <th class="py-3.5 px-4 font-bold">Tamu</th>
                    <th class="py-3.5 px-4 font-bold">Status</th>
                    <th class="py-3.5 px-4 font-bold text-right">Pax</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3EFE6] text-xs">
                @forelse($rsvps as $rsvp)
                <tr class="hover:bg-[#FFFAF2] transition">
                    <td class="py-3.5 px-4">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs shrink-0 {{ $rsvp->status === 'hadir' ? 'bg-[#DCD4C1] text-[#3C3E2B]' : 'bg-[#EFD7CF] text-[#9E4F43]' }}">
                                {{ $rsvp->initial }}
                            </span>
                            <div>
                                <p class="font-bold text-xs text-[#3C3E2B] leading-snug">{{ $rsvp->name }}</p>
                                <p class="text-[11px] text-[#818263] mt-0.5">{{ $rsvp->relation }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-3.5 px-4">
                        @if($rsvp->status === 'hadir')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#EEF2E3] text-[#4E6B2A]">
                                ✓ Hadir
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#F8E2DC] text-[#A64F42]">
                                ⊗ Berhalangan
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-right font-bold text-xs text-[#3C3E2B]">
                        {{ $rsvp->pax }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="py-6 px-4 text-center text-xs text-[#6E6F52]">
                        Belum ada konfirmasi RSVP masuk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-between items-center mt-3 text-[11px] text-[#818263]">
        <span>Menampilkan {{ count($rsvps) }} dari {{ $totalTanggapan }} tanggapan</span>
        @if(request()->boolean('all_rsvps'))
        <a href="{{ route('dashboard') }}" class="font-bold text-[#3C3E2B] hover:underline">Tampilkan Lebih Sedikit ↑</a>
        @else
        <a href="{{ route('dashboard', ['all_rsvps' => 1]) }}" class="font-bold text-[#3C3E2B] hover:underline">Lihat Semua Tamu →</a>
        @endif
    </div>
</div>