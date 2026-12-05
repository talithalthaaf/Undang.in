@props(['wish'])

<div style="background-color: var(--peach-protein); font-family: 'Plus Jakarta Sans', sans-serif;" class="rounded-xl p-5 shadow-sm transition {{ !empty($wish->is_pinned) ? 'ring-2 ring-[#5A5B43]' : '' }}">
    <div class="flex justify-between items-start gap-2">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-[#5A5B43] text-[#FFFAF2] flex items-center justify-center font-bold text-xs shrink-0">
                {{ $wish->initials }}
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h4 style="font-family: 'Plus Jakarta Sans', sans-serif;" class="font-bold text-xs md:text-sm text-[#3C3E2B] leading-snug">{{ $wish->sender }}</h4>
                    @if(!empty($wish->is_pinned))
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#5A5B43] text-[#FFFAF2]">📌 Disematkan</span>
                    @endif
                </div>
                <p class="text-[11px] text-[#818263]">{{ $wish->time_ago }}</p>
            </div>
        </div>

        {{-- Tombol Pin & Hapus --}}
        <div class="flex items-center gap-1.5 text-xs text-[#818263]">
            <form action="{{ route('wishes.pin', $wish->id) }}" method="POST">
                @csrf
                <button type="submit"
                        aria-label="{{ !empty($wish->is_pinned) ? 'Lepas sematan ucapan dari ' . $wish->sender : 'Sematkan ucapan dari ' . $wish->sender }}"
                        title="{{ !empty($wish->is_pinned) ? 'Lepas Sematan' : 'Sematkan Ucapan' }}"
                        class="w-9 h-9 rounded-lg flex items-center justify-center transition cursor-pointer hover:bg-[#FFFAF2]/60 {{ !empty($wish->is_pinned) ? 'opacity-100 scale-105' : 'opacity-60 hover:opacity-100' }}">
                    📌
                </button>
            </form>
            <form action="{{ route('wishes.destroy', $wish->id) }}" method="POST" onsubmit="return confirm('Hapus ucapan dari {{ addslashes($wish->sender) }}?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        aria-label="Hapus ucapan dari {{ $wish->sender }}"
                        title="Hapus Ucapan"
                        class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-[#F8E2DC] hover:text-[#a64f42] transition cursor-pointer">
                    🗑️
                </button>
            </form>
        </div>
    </div>

    <p class="text-xs text-[#3C3E2B] mt-3.5 leading-relaxed">
        “{{ $wish->message }}”
    </p>

    @if($wish->photo_url)
        <div class="mt-3.5 flex items-center gap-3">
            <img src="{{ $wish->photo_url }}" alt="Foto kenangan" class="w-14 h-16 object-cover rounded-md border-2 border-[#FFFAF2] shadow-xs">
            <span class="text-[11px] text-[#818263] flex items-center gap-1.5">📷 Foto kenangan lampiran</span>
        </div>
    @endif
</div>