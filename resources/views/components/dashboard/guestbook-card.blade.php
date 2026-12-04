@props(['wish'])

<div style="background-color: var(--peach-protein);" class="rounded-xl p-5 shadow-sm">
    <div class="flex justify-between items-start gap-2">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-[#5A5B43] text-[#FFFAF2] flex items-center justify-center font-bold text-xs shrink-0">
                {{ $wish->initials }}
            </div>
            <div>
                <h4 class="font-bold text-xs md:text-sm text-[#3C3E2B] leading-snug">{{ $wish->sender }}</h4>
                <p class="text-[11px] text-[#818263]">{{ $wish->time_ago }}</p>
            </div>
        </div>

        {{-- Tombol Pin & Hapus --}}
        <div class="flex items-center gap-2 text-xs text-[#818263]">
            <form action="{{ route('wishes.pin', $wish->id) }}" method="POST">
                @csrf
                <button type="submit" title="Sematkan Ucapan" class="hover:text-[#3C3E2B] transition cursor-pointer">📌</button>
            </form>
            <form action="{{ route('wishes.destroy', $wish->id) }}" method="POST" onsubmit="return confirm('Hapus ucapan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" title="Hapus Ucapan" class="hover:text-[#a64f42] transition cursor-pointer">🗑️</button>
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