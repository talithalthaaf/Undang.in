
<section class="py-12 px-4" id="rsvp">
    <div class="max-w-2xl mx-auto">

        <!-- Judul formulir -->
        <div class="text-center mb-8">
            <h2 class="text-2xl md:text-3xl font-serif text-[#818263]">
                Konfirmasi Kehadiran dan Doa Restu
            </h2>

            <p class="text-gray-500 mt-2">
                Merupakan suatu kehormatan bagi kami apabila Anda
                berkenan hadir dan memberikan doa restu.
            </p>
        </div>

        <!-- Formulir RSVP dan Guestbook -->
        <form
            action="{{ route('rsvp.store', ['weddingId' => $weddingId]) }}"
            method="POST"
            class="bg-[#FFFAF2] p-6 md:p-8 rounded-xl shadow-sm space-y-5"
        >
            @csrf

            <!-- Nama Tamu -->
            <div>
                <label for="nama_tamu"
                    class="block text-sm font-medium text-[#818263] mb-2">
                    Nama Tamu Undangan
                </label>

                <input
                    type="text"
                    id="nama_tamu"
                    name="nama_tamu"
                    value="{{ old('nama_tamu') }}"
                    placeholder="Masukkan nama lengkap"
                    maxlength="100"
                    required
                    class="w-full border border-[#DCD4C1] rounded-lg p-3
                    focus:outline-none focus:ring-2 focus:ring-[#818263]"
                >

                @error('nama_tamu')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Kehadiran -->
            <div>
                <label class="block text-sm font-medium text-[#818263] mb-2">
                    Konfirmasi Kehadiran
                </label>

                <div class="flex gap-4">
                    <label class="flex items-center gap-2">
                        <input
                            type="radio"
                            name="status_kehadiran"
                            value="hadir"
                            {{ old('status_kehadiran') === 'hadir' ? 'checked' : '' }}
                            required
                        >
                        <span>Hadir</span>
                    </label>

                    <label class="flex items-center gap-2">
                        <input
                            type="radio"
                            name="status_kehadiran"
                            value="tidak_hadir"
                            {{ old('status_kehadiran') === 'tidak_hadir' ? 'checked' : '' }}
                        >
                        <span>Tidak Hadir</span>
                    </label>
                </div>

                @error('status_kehadiran')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jumlah Orang -->
            <div>
                <label for="jumlah_tamu"
                    class="block text-sm font-medium text-[#818263] mb-2">
                    Jumlah Orang yang Hadir (Termasuk Anda)
                </label>

                <input
                    type="number"
                    id="jumlah_tamu"
                    name="jumlah_tamu"
                    value="{{ old('jumlah_tamu') }}"
                    min="1"
                    max="255"
                    placeholder="Contoh: 3"
                    class="w-full border border-[#DCD4C1] rounded-lg p-3
                    focus:outline-none focus:ring-2 focus:ring-[#818263]"
                >

                <p class="text-xs text-gray-500 mt-1">
                    Jika hadir bersama 2 orang lainnya, isi 3 orang.
                    Jika tidak hadir, kolom ini boleh dikosongkan.
                </p>

                @error('jumlah_tamu')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Ucapan -->
            <div>
                <label for="ucapan"
                    class="block text-sm font-medium text-[#818263] mb-2">
                    Ucapan dan Doa Restu
                </label>

                <textarea
                    id="ucapan"
                    name="ucapan"
                    rows="4"
                    maxlength="1000"
                    placeholder="Tuliskan ucapan dan doa untuk kedua mempelai..."
                    required
                    class="w-full border border-[#DCD4C1] rounded-lg p-3
                    focus:outline-none focus:ring-2 focus:ring-[#818263]"
                >{{ old('ucapan') }}</textarea>

                @error('ucapan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Kirim -->
            <div class="text-center pt-2">
                <button
                    type="submit"
                    class="bg-[#818263] hover:bg-[#6e7053] text-white
                    font-medium px-8 py-3 rounded-lg transition"
                >
                    Kirim Konfirmasi & Doa
                </button>
            </div>

        </form>
    </div>
</section>
