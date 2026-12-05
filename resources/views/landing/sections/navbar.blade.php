
<nav class="w-full bg-[#B5B58E] px-6 py-4 md:px-12 flex items-center justify-between">

    {{-- nama platform --}}
    <a href="/"
        class="font-sans font-normal text-lg text-[#191919]">
        Undang.in
    </a>

    {{-- menu navigasi --}}
    <div class="flex items-center gap-3 md:gap-4">

        {{-- tombol masuk --}}
        <a href="{{ route('login') }}"
            class="inline-flex items-center justify-center font-sans font-normal text-sm md:text-base text-[#191919] border border-[#747451] px-5 md:px-6 py-2 rounded-full hover:bg-[#747451] hover:text-white transition-all duration-300">
            Masuk
        </a>

        {{-- tombol daftar --}}
        <a href="{{ route('register') }}"
            class="inline-flex items-center justify-center font-sans font-normal text-sm md:text-base bg-[#DDB9AA] text-[#191919] px-5 md:px-6 py-2 rounded-full hover:bg-[#CFA899] transition-all duration-300">
            Daftar
        </a>

    </div>

</nav>
