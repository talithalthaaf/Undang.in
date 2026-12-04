
<section class="py-10 px-4" id="guestbook">
    <div class="max-w-2xl mx-auto">

        <!-- Judul Guestbook -->
        <div class="text-center mb-8">
            <h2 class="text-2xl md:text-3xl font-serif text-[#818263]">
                Ucapan dan Doa Restu
            </h2>

            <p class="text-gray-500 mt-2">
                Doa dan ucapan hangat dari keluarga serta sahabat.
            </p>
        </div>

        <!-- Daftar Ucapan -->
        <div class="space-y-4">

            @forelse ($ucapanTamu ?? [] as $data)
                <div class="bg-[#FFFAF2] border border-[#DCD4C1]
                    rounded-xl p-5">

                    <h3 class="font-semibold text-[#818263]">
                        {{ $data->nama_tamu }}
                    </h3>

                    <p class="text-gray-700 mt-2 whitespace-pre-line">
                        {{ $data->ucapan }}
                    </p>

                    <p class="text-xs text-gray-400 mt-3">
                        {{ $data->created_at->format('d M Y, H:i') }}
                    </p>

                </div>
            @empty
                <div class="text-center bg-[#FFFAF2] rounded-xl p-6">
                    <p class="text-gray-500">
                        Belum ada ucapan. Jadilah yang pertama
                        memberikan doa untuk kedua mempelai.
                    </p>
                </div>
            @endforelse

        </div>
    </div>
</section>
