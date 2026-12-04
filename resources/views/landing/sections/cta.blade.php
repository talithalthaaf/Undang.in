<section class="bg-[#FFFAF1] px-6 py-16 md:px-16 lg:px-20 font-['Inknut_Antiqua']">
    <div class="mx-auto max-w-5xl rounded-3xl bg-[#EDD7D2] px-6 py-14 text-center shadow-sm md:px-16 md:py-16">
        
        <h2 class="mx-auto max-w-2xl text-xl font-semibold leading-relaxed text-black md:text-3xl">
            Mulai Buat Undangan Pernikahan<br class="hidden sm:inline">
            Anda Hari Ini - Gratis Coba
        </h2>

        <p class="mx-auto mt-5 max-w-2xl text-xs font-medium leading-relaxed text-black/85 md:text-sm">
            Tanpa komitmen kartu kredit. Eksplorasi beragam fitur premium kami
            dan buat undangan digital yang memukau tamu istimewa Anda.
        </p>

        <div class="mt-9">
            <a href="{{ auth()->check() ? url('/wedding/edit') : url('/register') }}"
               class="inline-flex items-center gap-3 rounded-full bg-[#DDB9AA] px-8 py-3.5 text-xs font-medium text-black transition hover:bg-[#CFA899] md:text-sm">
                Buat Undanganmu
                <span aria-hidden="true">→</span>
            </a>
        </div>

    </div>
</section>