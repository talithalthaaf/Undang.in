<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Mempelai - Undang.in')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inknut+Antiqua:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --savory-sage: #818263;
            --landing-nav: #B5B58E;
            --avocado-smoothie: #C2C395;
            --blush-beet: #DDBAAE;
            --peach-protein: #EFD7CF;
            --oat-latte: #DCD4C1;
            --honey-oatmilk: #F6EAD4;
            --coconut-cream: #FFFAF2;
            --ink-dark: #191919;
        }

        body {
            margin: 0;
            font-family: 'Inknut Antiqua', serif;
            background-color: var(--coconut-cream);
            color: var(--savory-sage);
        }
    </style>
</head>
<body class="min-h-screen antialiased">
    {{-- Top Navbar (Sisi & jarak tepi disamakan dengan Landing) --}}
    <header>
        <nav class="w-full bg-[#B5B58E] px-6 py-4 md:px-12 flex flex-wrap items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-6 md:gap-8">
                <a href="{{ url('/') }}" class="font-sans font-normal text-lg text-[#191919]">
                    Undang.in
                </a>

                @auth
                <nav class="flex items-center gap-5 md:gap-7 text-xs md:text-sm font-medium text-[#191919]">
                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') ? 'underline underline-offset-4 font-semibold' : 'opacity-80 hover:opacity-100 transition' }}">
                        Dashboard
                    </a>
                    <a href="{{ url('/wedding/edit') }}"
                       class="{{ request()->is('wedding/edit*') ? 'underline underline-offset-4 font-semibold' : 'opacity-80 hover:opacity-100 transition' }}">
                        Edit Undangan
                    </a>
                </nav>
                @endauth
            </div>

            {{-- Kanan: Auth / Dropdown Profil --}}
            @auth
                @php
                    $userName = Auth::user()->name ?? 'Mempelai';
                    $parts = array_values(array_filter(preg_split('/\s+/', trim($userName))));
                    $shortUserName = implode(' ', array_slice($parts, 0, 2));
                    $initials = count($parts) >= 2
                        ? strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1))
                        : strtoupper(mb_substr($userName, 0, 2));
                @endphp
                <div class="relative" id="profileDropdownWrapper">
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

                    <div id="profileDropdownMenu"
                         class="hidden absolute right-0 top-full pt-1.5 w-48 z-50">
                        <div class="rounded-xl shadow-lg border border-[#DCD4C1] py-2" style="background-color: var(--coconut-cream);">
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
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center font-sans font-normal text-sm md:text-base bg-[#FFF4F1] text-[#191919] px-5 md:px-6 py-2 rounded-full hover:bg-[#F2E5E1] transition-all duration-300">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center font-sans font-normal text-sm md:text-base bg-[#DDB9AA] text-[#191919] px-5 md:px-6 py-2 rounded-full hover:bg-[#CFA899] transition-all duration-300">
                        Daftar
                    </a>
                </div>
            @endauth
        </nav>
    </header>

    {{-- Konten Utama --}}
    <main class="max-w-7xl mx-auto px-6 md:px-12 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-[#8F9372] bg-[#EEF2E3] px-4 py-3 text-xs md:text-sm font-medium text-[#3C3E2B]">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl border border-[#C66B5C] bg-[#F8E2DC] px-4 py-3 text-xs md:text-sm font-medium text-[#9E4F43]">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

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
</body>
</html>