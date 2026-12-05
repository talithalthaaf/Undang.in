<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Anda Siap Dibagikan - Undang.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inknut+Antiqua:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body, p, label, input, textarea, select, table, th, td {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #FFF4F1;
            color: #191919;
        }

        h1, h2, h3, button,
        header, nav, header a, header span, header div, header button {
            font-family: 'Inknut Antiqua', serif;
        }

        .card-surface p,
        .card-surface span,
        .card-surface label,
        .card-surface dt,
        .card-surface dd {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .card-surface h2,
        .card-surface h3 {
            font-family: 'Inknut Antiqua', serif;
        }
    </style>
</head>
<body class="min-h-screen pb-24">

    <header>
        <nav class="w-full bg-[#B5B58E] px-6 py-4 md:px-12 flex flex-wrap items-center justify-between gap-4 shadow-sm text-[#191919]">
            <div class="flex items-center gap-6 md:gap-8">
                <a href="{{ url('/') }}" class="font-normal text-lg text-[#191919]">
                    Undang.in
                </a>

                @auth
                    <div class="flex items-center gap-5 md:gap-7 text-xs md:text-sm font-medium text-[#191919]">
                        <a href="{{ route('dashboard') }}"
                           class="{{ request()->routeIs('dashboard') ? 'underline underline-offset-4 font-semibold' : 'opacity-80 hover:opacity-100 transition' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('wedding.edit') }}"
                           class="{{ request()->routeIs('wedding.edit') ? 'underline underline-offset-4 font-semibold' : 'opacity-80 hover:opacity-100 transition' }}">
                            Edit Undangan
                        </a>
                    </div>
                @endauth
            </div>

            @auth
                @php
                    $userName = Auth::user()->name ?? 'Alya Dhamierea';
                    $parts = array_values(array_filter(preg_split('/\s+/', trim($userName))));
                    $shortUserName = implode(' ', array_slice($parts, 0, 2));
                    $initials = count($parts) >= 2
                        ? strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1))
                        : strtoupper(mb_substr($userName, 0, 2));
                @endphp

                <div class="relative flex items-center gap-3" id="profileDropdownWrapper">
                    <button type="button"
                            id="profileDropdownBtn"
                            aria-expanded="false"
                            aria-controls="profileDropdownMenu"
                            class="inline-flex items-center gap-2.5 rounded-full bg-[#FFF4F1] hover:bg-[#F2E5E1] px-3.5 py-1.5 text-xs md:text-sm text-[#191919] transition cursor-pointer">
                        <span class="w-7 h-7 rounded-full bg-[#DDB9AA] flex items-center justify-center text-xs font-bold text-[#191919]">
                            {{ $initials }}
                        </span>
                        <span class="font-medium max-w-[160px] truncate">{{ $shortUserName }}</span>
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div id="profileDropdownMenu" class="hidden absolute right-0 top-full pt-1.5 w-48 z-50">
                        <div class="rounded-xl shadow-lg border border-[#DCD4C1] py-2 bg-[#FFFAF2]">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2.5 text-xs text-[#a64f42] hover:bg-[#EFD7CF]/50 font-semibold cursor-pointer">
                                    Keluar Akun
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-3 md:gap-4">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center text-sm md:text-base bg-[#FFF4F1] text-[#191919] px-5 md:px-6 py-2 rounded-full hover:bg-[#F2E5E1] transition-all duration-300">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center text-sm md:text-base bg-[#DDB9AA] text-[#191919] px-5 md:px-6 py-2 rounded-full hover:bg-[#CFA899] transition-all duration-300">
                        Daftar
                    </a>
                </div>
            @endauth
        </nav>
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('profileDropdownBtn');
            const menu = document.getElementById('profileDropdownMenu');
            const wrapper = document.getElementById('profileDropdownWrapper');

            if (btn && menu && wrapper) {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isHidden = menu.classList.contains('hidden');
                    menu.classList.toggle('hidden', !isHidden);
                    btn.setAttribute('aria-expanded', String(isHidden));
                });

                document.addEventListener('click', function (e) {
                    if (!wrapper.contains(e.target)) {
                        menu.classList.add('hidden');
                        btn.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });
    </script>

    @php
        $templateKey   = strtolower($wedding->template ?? 'whimsical');
        $isWhimsical   = str_contains($templateKey, 'whimsical');
        $screenBg      = $isWhimsical ? '#FFF8F4' : '#F7F3EC';
        $accentColor   = $isWhimsical ? '#521830' : '#4E624D';
        $subTextColor  = $isWhimsical ? '#524347' : '#555E53';
        $cardBg        = $isWhimsical ? '#FDF9F3' : '#FAF7F2';
        $cardBorder    = $isWhimsical ? '#E3B8C0' : '#D6D0C4';
        $templateLabel = $isWhimsical ? 'Whimsical design' : 'Minimalist design';
        $publicUrl     = url('/u/' . $wedding->slug);
    @endphp

    <main class="max-w-4xl mx-auto px-4 sm:px-6 pt-10 space-y-8">
        @if(session('success'))
            <div class="px-4 py-3 rounded-xl bg-[#E4ECE1] border border-[#747451] text-[#2F3B2B] text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div>
            <h1 class="text-3xl md:text-[34px] font-bold text-[#1E1D1B] tracking-tight">
                Undangan Anda Siap Dibagikan
            </h1>
            <p class="text-[13px] text-[#6E6A61] mt-1.5">
                Periksa tampilan undangan, lalu bagikan tautannya kepada tamu
            </p>
        </div>

        <!-- KARTU 1: MOCKUP HP & RINGKASAN ACARA -->
        <div class="bg-[#F2ECE1] rounded-2xl p-6 md:p-10 shadow-sm border border-[#E2DACB]">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">

                <!-- MOCKUP HP -->
                <div class="flex justify-center">
                    <div class="w-[280px] h-[550px] bg-black rounded-[3rem] p-3 shadow-2xl relative">
                        <div class="w-full h-full rounded-[2.5rem] overflow-hidden flex flex-col items-center justify-center text-center p-6 relative transition-colors duration-300"
                             style="background-color: {{ $screenBg }};">

                            <p class="text-[10px] tracking-widest uppercase transition-colors duration-300"
                               style="font-family: 'Inknut Antiqua', serif; color: {{ $subTextColor }};">
                                THE WEDDING OF
                            </p>

                            <h3 class="text-2xl md:text-3xl mt-2 leading-tight transition-colors duration-300"
                                style="color: {{ $accentColor }};">
                                {{ $wedding->groom_nickname }} <br> & <br> {{ $wedding->bride_nickname }}
                            </h3>

                            <p class="text-[11px] mt-2 transition-colors duration-300"
                               style="color: {{ $subTextColor }};">
                                {{ \Carbon\Carbon::parse($wedding->akad_date)->translatedFormat('l, d F Y') }}
                            </p>

                            <div class="mt-6 p-4 rounded-xl shadow-sm border w-full transition-colors duration-300"
                                 style="background-color: {{ $cardBg }}; border-color: {{ $cardBorder }};">
                                <div class="flex justify-center mb-2">
                                    <svg class="w-6 h-6 transition-colors duration-300"
                                         style="color: {{ $accentColor }};"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <p class="text-[11px] font-bold leading-tight transition-colors duration-300"
                                   style="color: {{ $accentColor }};">
                                    {{ $wedding->akad_venue }}
                                </p>
                                <p class="text-[10px] mt-1 transition-colors duration-300"
                                   style="color: {{ $subTextColor }};">
                                    {{ $wedding->akad_address }}
                                </p>
                            </div>

                            <div class="absolute bottom-8 left-0 right-0 flex flex-col items-center">
                                <a href="{{ route('invitation.show', $wedding->slug) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="text-xs px-6 py-2 rounded-full mb-2 transition-colors duration-300 text-white"
                                   style="background-color: {{ $accentColor }}; font-family: 'Inknut Antiqua', serif;">
                                    Buka Undangan
                                </a>
                                <p class="text-[9px]" style="color: {{ $subTextColor }};">
                                    undang.in/{{ $wedding->slug }}
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- RINGKASAN ACARA -->
                <div class="bg-[#E5DEC9] rounded-2xl p-6 md:p-8 border border-[#D8D0B9]">
                    <span class="inline-block bg-[#FAF7F2] text-[#4A4740] text-xs font-medium px-3.5 py-1 rounded-full border border-[#D5CEC0] mb-4">
                        Template: {{ $templateLabel }}
                    </span>

                    <h2 class="text-xl md:text-2xl font-bold text-[#1E1D1B] mb-6">
                        Ringkasan Acara
                    </h2>

                    <dl class="divide-y divide-[#CFC7B2] text-xs md:text-sm">
                        <div class="py-3 flex items-center justify-between gap-4">
                            <dt class="text-[#5A564E]">Akad Nikah</dt>
                            <dd class="font-semibold text-[#1E1D1B] text-right">
                                {{ $wedding->akad_start_time ? \Carbon\Carbon::parse($wedding->akad_start_time)->format('H.i') . ' WIB' : '-' }}
                            </dd>
                        </div>
                        <div class="py-3 flex items-center justify-between gap-4">
                            <dt class="text-[#5A564E]">Resepsi Pernikahan</dt>
                            <dd class="font-semibold text-[#1E1D1B] text-right">
                                {{ $wedding->resepsi_start_time ? \Carbon\Carbon::parse($wedding->resepsi_start_time)->format('H.i') . ' WIB' : '-' }}
                            </dd>
                        </div>
                        <div class="py-3 flex items-center justify-between gap-4">
                            <dt class="text-[#5A564E]">Lokasi Gedung</dt>
                            <dd class="font-semibold text-[#1E1D1B] text-right">
                                {{ $wedding->akad_venue ?? '-' }}
                            </dd>
                        </div>
                        <div class="py-3 flex items-center justify-between gap-4">
                            <dt class="text-[#5A564E]">Dresscode</dt>
                            <dd class="font-semibold text-[#1E1D1B] text-right">
                                {{ $wedding->dresscode ?? '-' }}
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a href="{{ route('wedding.edit') }}#template"
                           class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-[#747451] hover:bg-[#5c5c40] text-white text-xs font-medium transition">
                            Ubah Template
                        </a>
                        <a href="{{ route('wedding.edit') }}"
                           class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-[#747451] hover:bg-[#5c5c40] text-white text-xs font-medium transition">
                            Edit Data
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <!-- KARTU 2: TAUTAN UNDANGAN -->
        <div class="bg-[#F2EFE6] rounded-2xl p-6 md:p-10 shadow-sm border border-[#E2DACB]">
            <div class="flex items-center space-x-4 mb-6">
                <div class="w-10 h-10 bg-[#E5E1D5] rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#6B6D51]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-[#3D3B35]">Tautan Undangan Anda</h2>
                    <p class="text-xs text-[#7D786E]">Bagikan tautan ini kepada seluruh kerabat dan calon tamu undangan</p>
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-4 mb-6">
                <input id="invitationLinkInput" type="text" readonly value="{{ $publicUrl }}" class="w-full bg-white border border-[#DCD5C7] rounded-xl px-4 py-3 text-sm text-[#3D3B35] focus:outline-none">
                <button type="button" onclick="copyLink(this)" class="bg-[#DDB9AA] hover:bg-[#CFA899] text-[#3D3B35] font-semibold text-sm px-8 py-3 rounded-xl transition flex items-center justify-center space-x-2 shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <span>Salin Link</span>
                </button>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="https://wa.me/?text=Halo,%20ini%20link%20undangan%20pernikahan%20{{ $wedding->groom_nickname }}%20%26%20{{ $wedding->bride_nickname }}:%20{{ $publicUrl }}" target="_blank" rel="noopener noreferrer" class="bg-[#25D366] text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-[#1EBE5D] transition flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    <span>Bagikan ke WhatsApp</span>
                </a>
                <a href="{{ route('invitation.show', $wedding->slug) }}" target="_blank" rel="noopener noreferrer" class="bg-[#8B8D6E] text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-[#7A7C5F] transition flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    <span>Buka Undangan</span>
                </a>
            </div>
        </div>

    </main>

    <!-- SCRIPT UNTUK FITUR COPY LINK -->
    <script>
        function copyLink(btn) {
            const copyText = document.getElementById("invitationLinkInput");
            if (!copyText) return;

            copyText.select();
            copyText.setSelectionRange(0, 99999);

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(copyText.value);
            } else {
                document.execCommand("copy");
            }

            if (!btn) return;
            const originalText = btn.innerHTML;
            btn.innerHTML = "<span class='flex items-center gap-2'><svg class='w-4 h-4' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M5 13l4 4L19 7'></path></svg> Tersalin!</span>";

            setTimeout(() => {
                btn.innerHTML = originalText;
            }, 2000);
        }
    </script>
</body>
</html>