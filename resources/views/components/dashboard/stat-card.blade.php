@props(['title', 'value', 'subtitle', 'color' => 'text-[#5A5B43]'])

<div style="background-color: var(--oat-latte); font-family: 'Plus Jakarta Sans', sans-serif;" class="rounded-2xl p-5 flex flex-col justify-between shadow-sm">
    <div class="flex justify-between items-start gap-2">
        <span class="text-base font-bold leading-snug {{ $color }}">{{ $title }}</span>
        <div style="background-color: var(--coconut-cream);" class="w-8 h-8 rounded-lg flex items-center justify-center text-xs shrink-0 shadow-2xs">
            {{ $slot }}
        </div>
    </div>
    <div class="mt-3">
        <p class="text-2xl md:text-3xl font-bold {{ $color }}">{{ $value }}</p>
        <p class="text-xs leading-relaxed text-[#6E6F52] mt-1.5">{{ $subtitle }}</p>
    </div>
</div>