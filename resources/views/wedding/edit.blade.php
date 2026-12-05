<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan dan Data Pernikahan - Undang.in</title>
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

        h1, h2, h3, button, .btn-primary, .btn-secondary,
        header, nav, header a, header span, header div, header button {
            font-family: 'Inknut Antiqua', serif;
        }

        .card-surface p,
        .card-surface span,
        .card-surface label,
        .card-surface input,
        .card-surface textarea,
        .card-surface select,
        .card-surface table,
        .card-surface th,
        .card-surface td {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .card-surface h2,
        .card-surface h3,
        .card-surface button,
        .card-surface .btn-primary,
        .card-surface .btn-secondary {
            font-family: 'Inknut Antiqua', serif;
        }

        .card-surface {
            background-color: #F2ECE1;
            border-radius: 16px;
        }

        .btn-primary {
            background-color: #DDB9AA;
            color: #191919;
            transition: background-color 0.2s;
        }
        .btn-primary:hover {
            background-color: #CFA899;
        }

        .btn-secondary {
            background-color: #747451;
            color: #FFFFFF;
            transition: background-color 0.2s;
        }
        .btn-secondary:hover {
            background-color: #5c5c40;
        }

        .form-input {
            background-color: #FFFFFF;
            border: 1px solid #DCD5C7;
            border-radius: 8px;
            padding: 10px 14px;
            width: 100%;
            font-size: 13.5px;
            color: #2B2A27;
        }
        .form-input::placeholder {
            color: #A6A095;
        }
        .form-input:focus {
            outline: none;
            border-color: #B5B58E;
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

    <main class="max-w-4xl mx-auto px-4 sm:px-6 pt-10">
        <h1 class="text-3xl md:text-[34px] font-bold text-[#1E1D1B] tracking-tight">Pengaturan dan Data Pernikahan</h1>
        <p class="text-[13px] text-[#6E6A61] mt-1.5">Lengkapi informasi pernikahan anda untuk ditampilkan otomatis pada template undangan digital</p>

        <div class="flex items-center justify-between my-10 px-2 md:px-6">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-[#E5DEC9] text-[#6E6A61] flex items-center justify-center text-xs font-bold">1</div>
                <div>
                    <p class="text-xs font-bold text-[#1E1D1B]">Data Pengantin</p>
                    <p class="text-[11px] text-[#8C877D]">Profil dan Keluarga</p>
                </div>
            </div>
            <div class="hidden sm:block flex-1 h-[1px] bg-[#DCD5C7] mx-4"></div>
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-[#E5DEC9] text-[#6E6A61] flex items-center justify-center text-xs font-bold">2</div>
                <div>
                    <p class="text-xs font-bold text-[#1E1D1B]">Detail Acara</p>
                    <p class="text-[11px] text-[#8C877D]">Waktu dan Tempat</p>
                </div>
            </div>
            <div class="hidden sm:block flex-1 h-[1px] bg-[#DCD5C7] mx-4"></div>
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-[#E5DEC9] text-[#6E6A61] flex items-center justify-center text-xs font-bold">3</div>
                <div>
                    <p class="text-xs font-bold text-[#1E1D1B]">Galeri Foto</p>
                    <p class="text-[11px] text-[#8C877D]">Galeri foto prewedding</p>
                </div>
            </div>
        </div>

        {{-- Flash Notification --}}
        @if(session('success'))
            <div class="mb-6 px-4 py-3 rounded-xl bg-[#E4ECE1] border border-[#747451] text-[#2F3B2B] text-xs font-medium flex items-center gap-2">
                <svg class="w-4 h-4 text-[#2F3B2B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 px-4 py-3 rounded-xl bg-red-100 border border-red-300 text-red-800 text-xs font-medium flex items-center gap-2">
                <svg class="w-4 h-4 text-red-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 px-4 py-3 rounded-xl bg-red-100 border border-red-300 text-red-800 text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <p class="flex items-center gap-2">
                        <svg class="w-3 h-3 text-red-800 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        {{ $err }}
                    </p>
                @endforeach
            </div>
        @endif

        {{-- Data Kedua Mempelai --}}
        <form action="{{ route('wedding.update.couple') }}" method="POST" class="card-surface p-6 md:p-8 mb-8">
            @csrf
            <div class="flex items-start space-x-4 mb-6">
                <div class="mt-1">
                    <svg class="w-5 h-5 text-[#747451]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[#1E1D1B]">Data kedua mempelai</h2>
                    <p class="text-xs text-[#7D786E]">Informasi lengkap calon mempelai dan orang tua</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Mempelai Pria --}}
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-[#3D3B35] flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Calon Mempelai Pria
                    </h3>
                    <div>
                        <label class="block text-xs font-medium mb-1">Nama Lengkap & Gelar</label>
                        <input type="text" name="groom_name" value="{{ old('groom_name', $wedding->groom_name) }}" placeholder="Contoh: Dimas Prasetyo, S.T." class="form-input" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Nama Panggilan</label>
                        <input type="text" name="groom_nickname" value="{{ old('groom_nickname', $wedding->groom_nickname) }}" placeholder="Contoh: Dimas" class="form-input" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Nama Orang Tua / Wali</label>
                        <input type="text" name="groom_parents" value="{{ old('groom_parents', $wedding->groom_parents) }}" placeholder="Contoh: Putra pertama dari Bapak Bambang Wijaya & Ibu Ratna" class="form-input" required>
                    </div>
                </div>

                {{-- Mempelai Wanita --}}
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-[#3D3B35] flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Calon Mempelai Wanita
                    </h3>
                    <div>
                        <label class="block text-xs font-medium mb-1">Nama Lengkap & Gelar</label>
                        <input type="text" name="bride_name" value="{{ old('bride_name', $wedding->bride_name) }}" placeholder="Contoh: Alya Dhamierea, S.Kom." class="form-input" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Nama Panggilan</label>
                        <input type="text" name="bride_nickname" value="{{ old('bride_nickname', $wedding->bride_nickname) }}" placeholder="Contoh: Dhami" class="form-input" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Nama Orang Tua / Wali</label>
                        <input type="text" name="bride_parents" value="{{ old('bride_parents', $wedding->bride_parents) }}" placeholder="Contoh: Putri kedua dari Bapak Doni & Ibu Rea" class="form-input" required>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="btn-primary px-5 py-2 rounded-full text-xs font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Data Mempelai
                </button>
            </div>
        </form>

        {{-- Waktu dan Lokasi Acara --}}
        <form action="{{ route('wedding.update.event') }}" method="POST" class="card-surface p-6 md:p-8 mb-8">
            @csrf
            <div class="flex items-start space-x-4 mb-6">
                <div class="mt-1">
                    <svg class="w-5 h-5 text-[#747451]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[#1E1D1B]">Waktu dan Lokasi Acara</h2>
                    <p class="text-xs text-[#7D786E]">Detail pelaksanaan akad dan resepsi pernikahan</p>
                </div>
            </div>

            {{-- Akad Nikah / Pemberkatan --}}
            <div class="space-y-4 mb-8">
                <h3 class="text-xs font-bold text-[#3D3B35]">Akad Nikah / Pemberkatan</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium mb-1">Tanggal</label>
                        <input type="date" name="akad_date" value="{{ old('akad_date', $wedding->akad_date) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Jam Mulai</label>
                        <input type="time" name="akad_start_time" value="{{ old('akad_start_time', $wedding->akad_start_time) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Jam Selesai</label>
                        <input type="time" name="akad_end_time" value="{{ old('akad_end_time', $wedding->akad_end_time) }}" class="form-input" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Nama Tempat / Venue / Gedung</label>
                    <input type="text" name="akad_venue" value="{{ old('akad_venue', $wedding->akad_venue) }}" placeholder="Contoh: Gedung Arsip Jakarta" class="form-input" required>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Alamat Lengkap Venue</label>
                    <input type="text" name="akad_address" value="{{ old('akad_address', $wedding->akad_address) }}" placeholder="Contoh: Jalan Bungasari No.15, Jakarta Timur" class="form-input" required>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Tautan Google Maps</label>
                    <input type="url" name="akad_maps_url" value="{{ old('akad_maps_url', $wedding->akad_maps_url) }}" placeholder="https://..." class="form-input">
                </div>
            </div>

            {{-- Resepsi Pernikahan --}}
            <div class="space-y-4">
                <h3 class="text-xs font-bold text-[#3D3B35]">Resepsi Pernikahan</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium mb-1">Tanggal</label>
                        <input type="date" name="resepsi_date" value="{{ old('resepsi_date', $wedding->resepsi_date) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Jam Mulai</label>
                        <input type="time" name="resepsi_start_time" value="{{ old('resepsi_start_time', $wedding->resepsi_start_time) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Jam Selesai</label>
                        <input type="time" name="resepsi_end_time" value="{{ old('resepsi_end_time', $wedding->resepsi_end_time) }}" class="form-input" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Nama Tempat / Venue / Gedung</label>
                    <input type="text" name="resepsi_venue" value="{{ old('resepsi_venue', $wedding->resepsi_venue) }}" placeholder="Contoh: Gedung Arsip Jakarta" class="form-input" required>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Alamat Lengkap Venue</label>
                    <input type="text" name="resepsi_address" value="{{ old('resepsi_address', $wedding->resepsi_address) }}" placeholder="Contoh: Jalan Bungasari No.15, Jakarta Timur" class="form-input" required>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Tautan Google Maps</label>
                    <input type="url" name="resepsi_maps_url" value="{{ old('resepsi_maps_url', $wedding->resepsi_maps_url) }}" placeholder="https://..." class="form-input">
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="btn-primary px-5 py-2 rounded-full text-xs font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Waktu & Lokasi
                </button>
            </div>
        </form>

        {{-- Catatan Tambahan & Ketentuan --}}
        <form action="{{ route('wedding.update.notes') }}" method="POST" class="card-surface p-6 md:p-8 mb-8">
            @csrf
            <div class="flex items-start space-x-4 mb-6">
                <div class="mt-1">
                    <svg class="w-5 h-5 text-[#747451]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[#1E1D1B]">Catatan Tambahan & Ketentuan</h2>
                    <p class="text-xs text-[#7D786E]">Busana dan Petunjuk Kehadiran Tamu Undangan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-medium mb-1">Panduan Dresscode</label>
                    <input type="text" name="dresscode" value="{{ old('dresscode', $wedding->dresscode) }}" placeholder="Contoh: Early warm pastel" class="form-input">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Ketentuan</label>
                    <input type="text" name="additional_notes" value="{{ old('additional_notes', $wedding->additional_notes) }}" placeholder="Contoh: tamu undangan diharapkan hadir tepat waktu" class="form-input">
                    <p class="text-[10.5px] text-[#8C877D] mt-1">catatan : ketentuan disesuaikan masing-masing mempelai</p>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="btn-primary px-5 py-2 rounded-full text-xs font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Ketentuan
                </button>
            </div>
        </form>

        {{-- Love Story --}}
        <form action="{{ route('wedding.update.story') }}" method="POST" class="card-surface p-6 md:p-8 mb-8">
            @csrf
            <div class="flex items-start justify-between mb-6">
                <div class="flex items-start space-x-4">
                    <div class="mt-1">
                        <svg class="w-5 h-5 text-[#747451]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-[#1E1D1B]">Cerita Cinta / Love Story <span class="text-xs font-normal text-[#7D786E]">(Opsional)</span></h2>
                        <p class="text-xs text-[#7D786E]">Kisah perjalanan cinta kedua mempelai</p>
                    </div>
                </div>
                <button type="button" onclick="addStoryRow()" class="btn-secondary text-xs font-medium px-3 py-1 rounded-full transition flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Momen
                </button>
            </div>

            <div id="love-story-list" class="space-y-4">
             @php
                $stories = old('stories', $wedding->love_stories ?: [['year' => '', 'title' => '', 'story' => '']]);
             @endphp
             @foreach($stories as $i => $item)
            <div class="story-item p-4 rounded-xl bg-[#FAF7F2] border border-[#DCD5C7] space-y-3">
                <div class="flex items-center justify-between">
                  <span class="story-label text-[11px] font-bold text-[#747451]">Momen #{{ $i + 1 }}</span>
                  <button type="button"
                            onclick="removeStoryRow(this)"
                           class="text-[11px] font-semibold text-[#a64f42] hover:underline flex items-center gap-1 cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Hapus
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-medium mb-1">Tahun / Momen</label>
                <input type="text" name="stories[{{ $i }}][year]" value="{{ $item['year'] ?? '' }}" placeholder="2022" class="form-input">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium mb-1">Judul Cerita</label>
                <input type="text" name="stories[{{ $i }}][title]" value="{{ $item['title'] ?? '' }}" placeholder="Pertama Kali Bertemu" class="form-input">
            </div>
        </div>
        <div>
                 <label class="block text-xs font-medium mb-1">Deskripsi Singkat</label>
                 <textarea name="stories[{{ $i }}][story]" rows="2" placeholder="Ceritakan kisah singkatnya..." class="form-input">{{ $item['story'] ?? '' }}</textarea>
             </div>
        </div>
         @endforeach
     </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="btn-primary px-5 py-2 rounded-full text-xs font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Love Story
                </button>
            </div>
        </form>

        {{-- Unggah Foto Prewedding --}}
        <div class="card-surface p-6 md:p-8 mb-8">
            <div class="flex items-start space-x-4 mb-6">
                <div class="mt-1">
                    <svg class="w-5 h-5 text-[#747451]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[#1E1D1B]">Unggah Foto</h2>
                    <p class="text-xs text-[#7D786E]">Foto prewedding untuk mempercantik desain undangan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-stretch">
                {{-- Preview Foto yang Diunggah --}}
                @if(!empty($wedding->gallery_photos))
                    @foreach($wedding->gallery_photos as $index => $photo)
                    <div class="relative group rounded-xl overflow-hidden aspect-[3/4] bg-[#E5DEC9]">
                        <img src="{{ asset('storage/' . $photo) }}" alt="Foto Prewedding" class="w-full h-full object-cover">
                        <form action="{{ route('wedding.delete.photo', $index) }}" method="POST" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-secondary text-[11px] px-2.5 py-1 rounded-full flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                    @endforeach
                @endif

                {{-- Form Unggah Foto --}}
                <form action="{{ route('wedding.upload.photo') }}" method="POST" enctype="multipart/form-data" class="{{ empty($wedding->gallery_photos) ? 'sm:col-span-3' : 'sm:col-span-2' }}">
                    @csrf
                    <label class="flex flex-col items-center justify-center h-full min-h-[210px] border border-dashed border-[#B5AEA0] rounded-xl bg-[#EAE3D5]/70 hover:bg-[#EAE3D5] cursor-pointer transition p-6 text-center">
                        <div class="w-8 h-8 rounded-full bg-[#B5AEA0] text-white flex items-center justify-center mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                        <span class="text-xs font-semibold text-[#3D3B35]">Unggah Foto</span>
                        <span class="text-[11px] text-[#8C877D] mt-1">PNG, JPG hingga 10 MB</span>
                        <input type="file" name="photo" accept="image/png, image/jpeg" class="hidden" onchange="this.form.submit()">
                    </label>
                </form>
            </div>
        </div>

        {{-- Pilih Template Desain Undangan --}}
        <form id="template" action="{{ route('wedding.update.template') }}" method="POST" class="card-surface p-6 md:p-8 mb-10">
            @csrf
            <div class="flex items-start space-x-4 mb-6">
                <div class="mt-1">
                    <svg class="w-5 h-5 text-[#747451]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[#1E1D1B]">Pilih Template Design Undangan</h2>
                    <p class="text-xs text-[#7D786E]">Pilih template design undangan yang sesuai dengan konsep pernikahan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Whimsical Design --}}
                <label class="cursor-pointer block">
                    <input type="radio" name="template" value="whimsical" class="peer hidden" {{ ($wedding->template ?? 'whimsical') === 'whimsical' ? 'checked' : '' }}>
                    <div class="p-4 rounded-xl border border-[#C9C1B2] bg-[#EAE3D5] peer-checked:border-2 peer-checked:border-[#747451] transition">
                        <h3 class="text-xs font-bold text-[#1E1D1B] mb-3">Whimsical design</h3>
                        <div class="h-44 rounded-lg bg-[#D3DDD6] overflow-hidden mb-3">
                            <img src="{{ asset('images/template-whimsical.png') }}" onerror="this.src='https://placehold.co/400x240/D3DDD6/3D3B35?text=Whimsical+Design'" alt="Whimsical design" class="w-full h-full object-cover">
                        </div>
                        <p class="text-[11.5px] text-[#5C594F] leading-relaxed mb-4">Cocok untuk tema pernikahan rustic garden, bohemian, dan selebrasi intim penuh kehangatan.</p>
                        <div class="flex justify-end">
                            <span class="px-5 py-1 rounded-full text-[11px] font-medium bg-[#747451] text-white">pilih</span>
                        </div>
                    </div>
                </label>

                {{-- Minimalist Design --}}
                <label class="cursor-pointer block">
                    <input type="radio" name="template" value="minimalist" class="peer hidden" {{ ($wedding->template ?? '') === 'minimalist' ? 'checked' : '' }}>
                    <div class="p-4 rounded-xl border border-[#C9C1B2] bg-[#EAE3D5] peer-checked:border-2 peer-checked:border-[#747451] transition">
                        <h3 class="text-xs font-bold text-[#1E1D1B] mb-3">Minimalist design</h3>
                        <div class="h-44 rounded-lg bg-[#D6CBD0] overflow-hidden mb-3">
                            <img src="{{ asset('images/template-minimalist.png') }}" onerror="this.src='https://placehold.co/400x240/D6CBD0/3D3B35?text=Minimalist+Design'" alt="Minimalist design" class="w-full h-full object-cover">
                        </div>
                        <p class="text-[11.5px] text-[#5C594F] leading-relaxed mb-4">Didesain khusus untuk perayaan indoor berkonsep modern dengan sentuhan yang elegan dan mewah.</p>
                        <div class="flex justify-end">
                            <span class="px-5 py-1 rounded-full text-[11px] font-medium bg-[#747451] text-white">pilih</span>
                        </div>
                    </div>
                </label>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="btn-primary px-5 py-2 rounded-full text-xs font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Pilihan Template
                </button>
            </div>
        </form>

        {{-- Simpan Data dan Dapatkan Link Undangan --}}
        <div class="text-center space-y-3">
            <form action="{{ route('wedding.generate.link') }}" method="POST">
                @csrf
                <button type="submit" class="btn-primary px-8 py-3 rounded-full text-xs font-semibold shadow-sm inline-flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                    <span>Simpan Data & Dapatkan Link</span>
                </button>
            </form>
            <p class="text-[11px] text-[#8C877D]">Pastikan seluruh data telah terisi dengan benar sebelum membuat tautan undangan</p>
        </div>
    </main>

    <script>
        function reindexStories() {
            const items = document.querySelectorAll('#love-story-list .story-item');
            items.forEach((item, index) => {
                const label = item.querySelector('.story-label');
                if (label) {
                    label.textContent = `Momen #${index + 1}`;
                }

                const yearInput = item.querySelector('input[name*="[year]"]');
                const titleInput = item.querySelector('input[name*="[title]"]');
                const storyTextarea = item.querySelector('textarea[name*="[story]"]');

                if (yearInput) yearInput.name = `stories[${index}][year]`;
                if (titleInput) titleInput.name = `stories[${index}][title]`;
                if (storyTextarea) storyTextarea.name = `stories[${index}][story]`;
            });
        }

        function addStoryRow() {
            const list = document.getElementById('love-story-list');
            const index = list.querySelectorAll('.story-item').length;

            const row = `
                <div class="story-item p-4 rounded-xl bg-[#FAF7F2] border border-[#DCD5C7] space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="story-label text-[11px] font-bold text-[#747451]">Momen #${index + 1}</span>
                        <button type="button"
                                onclick="removeStoryRow(this)"
                                class="text-[11px] font-semibold text-[#a64f42] hover:underline flex items-center gap-1 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Hapus
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-medium mb-1">Tahun / Momen</label>
                            <input type="text" name="stories[${index}][year]" placeholder="2024" class="form-input">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium mb-1">Judul Cerita</label>
                            <input type="text" name="stories[${index}][title]" placeholder="Lamaran" class="form-input">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Deskripsi Singkat</label>
                        <textarea name="stories[${index}][story]" rows="2" placeholder="Ceritakan kisah singkatnya..." class="form-input"></textarea>
                    </div>
                </div>`;

            list.insertAdjacentHTML('beforeend', row);
            reindexStories();
        }

        function removeStoryRow(button) {
            const list = document.getElementById('love-story-list');
            const items = list.querySelectorAll('.story-item');
            const currentItem = button.closest('.story-item');

            if (!currentItem) return;

            if (items.length > 1) {
                currentItem.remove();
                reindexStories();
            } else {
                currentItem.querySelectorAll('input, textarea').forEach(el => {
                    el.value = '';
                });
            }
        }
    </script>
</body>
</html>