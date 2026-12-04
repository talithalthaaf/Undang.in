<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Undangan - Undang.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Menggunakan Inknut Antiqua untuk Heading & Plus Jakarta Sans untuk body -->
    <link href="https://fonts.googleapis.com/css2?family=Inknut+Antiqua:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8F6F0; }
        .font-serif { font-family: 'Inknut Antiqua', serif; }
        .bg-cream { background-color: #FAF8F3; }
        .bg-olive { background-color: #8B8D6E; }
        .text-olive { color: #6B6D51; }
        .bg-pink-light { background-color: #F2D5D5; }
        .bg-olive-light { background-color: #DFDDD0; }
    </style>
</head>
<body class="min-h-screen">

    <!-- HEADER SEDERHANA -->
    <header class="bg-[#A8B096] px-6 py-4 flex justify-between items-center text-white text-sm font-serif">
        <div class="flex space-x-6">
            <a href="#" class="opacity-80 hover:opacity-100">Dashboard</a>
            <a href="{{ route('wedding.edit') }}" class="font-bold underline underline-offset-4">Edit Undangan</a>
        </div>
        <div class="flex items-center space-x-2 font-sans">
            <span class="w-6 h-6 rounded-full bg-white/30 flex items-center justify-center text-xs font-bold">AD</span>
            <span>{{ Auth::user()->name ?? 'Alya Dhamierea' }}</span>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-10">
        
        <!-- JUDUL UTAMA -->
        <div class="mb-8 text-center md:text-left">
            <h1 class="font-serif text-3xl md:text-4xl font-bold text-[#3D3B35]">Undangan Anda Siap Dibagikan</h1>
            <p class="text-[#7D786E] mt-2 text-sm">Periksa tampilan undangan, lalu bagikan tautannya kepada tamu</p>
        </div>

        <!-- KARTU 1: PREVIEW & RINGKASAN -->
        <div class="bg-[#F2EFE6] rounded-2xl p-6 md:p-10 mb-8 shadow-sm">
            <div class="flex items-center space-x-4 mb-8">
                <!-- Ikon Mata (Preview) -->
                <div class="w-10 h-10 bg-[#E5E1D5] rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#6B6D51]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <div>
                    <h2 class="font-serif text-xl font-bold text-[#3D3B35]">Preview Undangan</h2>
                    <p class="text-xs text-[#7D786E]">Lihat tampilan undangan yang siap dibagikan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                
                <!-- MOCKUP HP -->
                <div class="flex justify-center">
                    <div class="w-[280px] h-[550px] bg-black rounded-[3rem] p-3 shadow-2xl relative">
                        <div class="w-full h-full bg-[#F6E6E8] rounded-[2.5rem] overflow-hidden flex flex-col items-center justify-center text-center p-6 relative">
                            
                            <p class="text-[10px] tracking-widest text-[#7D786E] font-serif">THE WEDDING OF</p>
                            <h3 class="font-serif text-2xl md:text-3xl text-[#3D3B35] mt-2 leading-tight">{{ $wedding->groom_nickname }} <br> & <br> {{ $wedding->bride_nickname }}</h3>
                            <p class="text-[11px] text-[#7D786E] mt-2">{{ \Carbon\Carbon::parse($wedding->akad_date)->translatedFormat('l, d F Y') }}</p>

                            <div class="mt-6 bg-white p-4 rounded-xl shadow-sm w-full">
                                <!-- Ikon Gedung -->
                                <div class="flex justify-center mb-2">
                                    <svg class="w-6 h-6 text-[#8B8D6E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <p class="text-[11px] font-bold text-[#3D3B35] leading-tight">{{ $wedding->akad_venue }}</p>
                                <p class="text-[10px] text-[#7D786E] mt-1">{{ $wedding->akad_address }}</p>
                            </div>

                            <div class="absolute bottom-8 left-0 right-0 flex flex-col items-center">
                                <button class="bg-[#3D3B35] text-white text-xs px-6 py-2 rounded-full mb-2 font-serif">Buka Undangan</button>
                                <p class="text-[9px] text-gray-500">undang.in/{{ $wedding->slug }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RINGKASAN ACARA -->
                <div class="bg-[#DFDDD0] rounded-xl p-6 md:p-8">
                    <span class="inline-block bg-white/50 text-[#6B6D51] text-xs font-semibold px-3 py-1 rounded-full mb-6 font-serif">
                        • Template: {{ $wedding->template === 'whimsical' ? 'Whimsical design' : 'Minimalist design' }}
                    </span>
                    
                    <h3 class="font-serif text-xl md:text-2xl font-bold text-[#3D3B35] mb-4">Ringkasan Acara</h3>
                    
                    <div class="space-y-3 text-sm text-[#4A4A43]">
                        <div class="flex justify-between border-b border-[#C5C2B5] pb-2">
                            <span>Akad Nikah</span>
                            <span class="font-semibold">{{ \Carbon\Carbon::parse($wedding->akad_start_time)->format('H.i') }} WIB</span>
                        </div>
                        <div class="flex justify-between border-b border-[#C5C2B5] pb-2">
                            <span>Resepsi Pernikahan</span>
                            <span class="font-semibold">{{ \Carbon\Carbon::parse($wedding->resepsi_start_time)->format('H.i') }} WIB</span>
                        </div>
                        <div class="flex justify-between border-b border-[#C5C2B5] pb-2">
                            <span>Lokasi Gedung</span>
                            <span class="font-semibold text-right">{{ $wedding->resepsi_venue }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Dresscode</span>
                            <span class="font-semibold">{{ $wedding->dresscode ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="flex space-x-3 mt-8">
                        <a href="{{ route('wedding.edit') }}" class="bg-[#8B8D6E] text-white text-xs px-5 py-2.5 rounded-full hover:bg-[#7A7C5F] transition font-serif">Ubah Template</a>
                        <a href="{{ route('wedding.edit') }}" class="bg-[#8B8D6E] text-white text-xs px-5 py-2.5 rounded-full hover:bg-[#7A7C5F] transition font-serif">Edit Data</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- KARTU 2: TAUTAN UNDANGAN -->
        <div class="bg-[#F2EFE6] rounded-2xl p-6 md:p-10 shadow-sm">
            <div class="flex items-center space-x-4 mb-6">
                <!-- Ikon Tautan -->
                <div class="w-10 h-10 bg-[#E5E1D5] rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#6B6D51]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                </div>
                <div>
                    <h2 class="font-serif text-xl font-bold text-[#3D3B35]">Tautan Undangan Anda</h2>
                    <p class="text-xs text-[#7D786E]">Bagikan tautan ini kepada seluruh kerabat dan calon tamu undangan</p>
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-4 mb-6">
                <input type="text" readonly value="{{ url('/u/' . $wedding->slug) }}" class="w-full bg-white border border-[#DCD5C7] rounded-xl px-4 py-3 text-sm text-[#3D3B35] focus:outline-none">
                <button onclick="copyLink()" class="bg-[#DDB9AA] hover:bg-[#CFA899] text-[#3D3B35] font-semibold text-sm px-8 py-3 rounded-xl transition flex items-center justify-center space-x-2 font-serif">
                    <!-- Ikon Salin -->
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <span>Salin Link</span>
                </button>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="https://wa.me/?text=Halo,%20ini%20link%20undangan%20pernikahan%20{{ $wedding->groom_nickname }}%20%26%20{{ $wedding->bride_nickname }}:%20{{ url('/u/' . $wedding->slug) }}" target="_blank" class="bg-[#25D366] text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-[#1EBE5D] transition flex items-center space-x-2 font-serif">
                    <!-- Ikon WhatsApp -->
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    <span>Bagikan ke WhatsApp</span>
                </a>
                <a href="{{ route('wedding.edit') }}" class="bg-[#8B8D6E] text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-[#7A7C5F] transition flex items-center space-x-2 font-serif">
                    <!-- Ikon Buka/Mata -->
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    <span>Buka Undangan</span>
                </a>
            </div>
        </div>

    </main>

    <!-- SCRIPT UNTUK FITUR COPY LINK -->
    <script>
        function copyLink() {
            var copyText = document.querySelector("input[readonly]");
            copyText.select();
            copyText.setSelectionRange(0, 99999); /* For mobile devices */
            navigator.clipboard.writeText(copyText.value);
            
            // Ubah teks tombol sementara sebagai feedback
            const btn = event.target.closest('button');
            const originalText = btn.innerHTML;
            btn.innerHTML = "<span class='flex items-center gap-2'><svg class='w-4 h-4' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M5 13l4 4L19 7'></path></svg> Tersalin!</span>";
            
            setTimeout(() => {
                btn.innerHTML = originalText;
            }, 2000);
        }
    </script>
</body>
</html>