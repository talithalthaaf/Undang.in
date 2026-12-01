<style>
    @import url('https://fonts.googleapis.com/css2?family=Gwendolyn:wght@400;700&family=Inknut+Antiqua:wght@400;500;600;700&display=swap');
</style>

<section class="bg-[#FFFAF1] px-6 py-16 md:px-16 lg:px-20">
    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 md:grid-cols-2">

        <div class="space-y-7">

            <h1 class="font-['Gwendolyn'] text-7xl font-bold leading-[0.85] text-black md:text-8xl lg:text-9xl">
                Selamat<br>
                Datang
            </h1>

            <p class="max-w-xl font-['Inknut_Antiqua'] text-sm font-medium leading-relaxed text-black md:text-base">
                Buat undangan pernikahan digital impianmu
                dan permudah momen pernikahanmu.
            </p>

            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-3 rounded-full bg-[#DDB9AA] px-7 py-3 font-['Inknut_Antiqua'] text-sm font-medium text-black transition hover:bg-[#CFA899]">
                 Buat Undanganmu
                 <span aria-hidden="true">→</span>
            </a>
            
        </div>

        <div class="flex justify-center md:justify-end">
            <div class="flex aspect-square w-full max-w-sm items-center justify-center rounded-sm bg-[#D9D9D9] md:max-w-md">

                <span class="font-['Inknut_Antiqua'] text-sm text-gray-500">
                    Area Gambar
                </span>

            </div>
        </div>

    </div>
</section>