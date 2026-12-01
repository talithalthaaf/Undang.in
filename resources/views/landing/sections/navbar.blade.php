
<nav class="w-full bg-[#B5B58E] px-6 py-4 md:px-12 flex items-center justify-between">

    {{-- nama platform --}}
    <a href="/"
        class="font-sans font-normal text-lg text-[#191919]">
        Undang.in
    </a>

    {{-- menu navigasi --}}
    <div class="flex items-center gap-6 md:gap-8">

        <a href="{{ route('login') }}"
            class="font-sans font-normal text-base text-[#191919] hover:text-white transition-colors duration-300">
            masuk
        </a>

        <a href="{{ route('register') }}"
            class="font-sans font-normal text-base bg-[#8F8E6C] text-[#F7F5EE] px-6 py-1.5 rounded-full hover:bg-[#747451] transition-colors duration-300">
            daftar
        </a>

    </div>
</nav>
