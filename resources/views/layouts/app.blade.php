<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Mempelai - Undang.in')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Font utama Undang.in --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inknut+Antiqua:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --savory-sage: #818263;
            --avocado-smoothie: #C2C395;
            --blush-beet: #DDBAAE;
            --peach-protein: #EFD7CF;
            --oat-latte: #DCD4C1;
            --honey-oatmilk: #F6EAD4;
            --coconut-cream: #FFFAF2;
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
    {{-- Top Navbar --}}
    <header style="background-color: var(--avocado-smoothie);" class="px-6 md:px-12 py-4 shadow-sm">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <nav class="flex items-center gap-8 text-sm md:text-base font-semibold text-[#3C3E2B]">
                <a href="{{ route('dashboard') }}" class="border-b-2 border-[#3C3E2B] pb-0.5">Dashboard</a>
                <a href="{{ url('/wedding/edit') }}" class="opacity-75 hover:opacity-100 transition">Edit Undangan</a>
            </nav>

            {{-- Dropdown Profil User --}}
            <div class="relative group">
                <button type="button" class="flex items-center gap-3 focus:outline-none text-[#3C3E2B]">
                    <div class="w-8 h-8 rounded-full bg-[#DCD4C1] flex items-center justify-center text-xs font-bold text-[#3C3E2B]">
                        {{ strtoupper(substr(Auth::user()->name ?? 'AH', 0, 2)) }}
                    </div>
                    <span class="text-sm md:text-base font-semibold">{{ Auth::user()->name ?? 'Alvianto Hery S.' }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                {{-- Menu Dropdown --}}
                <div class="hidden group-hover:block absolute right-0 mt-2 w-48 rounded-xl shadow-lg border border-[#DCD4C1] py-2 z-50" style="background-color: var(--coconut-cream);">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-xs text-[#c66b5c] hover:bg-[#EFD7CF]/40 font-semibold cursor-pointer">
                            Keluar Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="max-w-7xl mx-auto px-6 md:px-12 py-8">
        @yield('content')
    </main>
</body>
</html>