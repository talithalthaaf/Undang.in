<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        /** @type {import('tailwindcss').Config} */
        globalThis.tailwind = globalThis.tailwind || {};
        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'primary': '#4E624D',
                        'on-primary': '#FFFFFF',
                        'primary-container': '#3D4E3B',
                        'on-primary-container': '#F7F3EC',
                        'secondary': '#73541C',
                        'on-secondary': '#FFFFFF',
                        'secondary-container': '#EADBC0',
                        'on-secondary-container': '#4A3818',
                        'tertiary': '#8E735B',
                        'on-tertiary': '#FFFFFF',
                        'tertiary-container': '#EFE9DF',
                        'on-tertiary-container': '#3B2E22',
                        'error': '#BA1A1A',
                        'on-error': '#FFFFFF',
                        'error-container': '#FFDAD6',
                        'on-error-container': '#93000A',
                        'background': '#F7F3EC',
                        'on-background': '#2C332B',
                        'surface': '#FAF7F2',
                        'surface-dim': '#E8E1D5',
                        'surface-bright': '#FDFBF7',
                        'surface-container-lowest': '#FFFFFF',
                        'surface-container-low': '#F4EFE6',
                        'surface-container': '#EFE9DF',
                        'surface-container-high': '#E7E0D4',
                        'surface-container-highest': '#DFD7C8',
                        'on-surface': '#2C332B',
                        'surface-variant': '#E4EAE2',
                        'on-surface-variant': '#555E53',
                        'outline': '#8B9488',
                        'outline-variant': '#D6D0C4',
                        'ivory-warm': '#FDFBF7',
                        'linen-soft': '#F4EFE6',
                        'sage-soft': '#E4EAE2',
                        'sage-mid': '#9EB19B',
                        'sage-deep': '#4E624D',
                        'gold-soft': '#F3EAD8',
                        'gold-mid': '#D6B46C',
                        'gold-deep': '#73541C',
                        'peach-soft': '#F6E5DC',
                        'blush-soft': '#F7E6E8',
                        'butter-soft': '#F7EED7',
                    },
                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '12px',
                        'md': '16px',
                        'lg': '24px',
                        'xl': '32px',
                        'full': '9999px'
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '56px',
                        'page-margin': '20px'
                    },
                    fontFamily: {
                        'script': ['"Great Vibes"', 'cursive'],
                        'display': ['"Cormorant Garamond"', 'serif'],
                        'headline': ['"Cormorant Garamond"', 'serif'],
                        'title': ['"Cormorant Garamond"', 'serif'],
                        'body': ['"Cormorant Garamond"', 'serif'],
                        'label': ['"Cormorant Garamond"', 'serif']
                    },
                    fontSize: {
                        'script-xl': ['64px', {
                            lineHeight: '74px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'script-xl-mobile': ['32px', {
                            lineHeight: '40px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'script-lg': ['44px', {
                            lineHeight: '54px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'script-lg-mobile': ['28px', {
                            lineHeight: '36px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'display-lg': ['48px', {
                            lineHeight: '56px',
                            letterSpacing: '-0.5px',
                            fontWeight: '600'
                        }],
                        'display-lg-mobile': ['32px', {
                            lineHeight: '38px',
                            letterSpacing: '-0.25px',
                            fontWeight: '600'
                        }],
                        'headline-lg': ['36px', {
                            lineHeight: '44px',
                            letterSpacing: '-0.25px',
                            fontWeight: '600'
                        }],
                        'headline-lg-mobile': ['26px', {
                            lineHeight: '32px',
                            letterSpacing: '0px',
                            fontWeight: '600'
                        }],
                        'headline-md': ['26px', {
                            lineHeight: '34px',
                            letterSpacing: '0px',
                            fontWeight: '600'
                        }],
                        'title-lg': ['22px', {
                            lineHeight: '28px',
                            letterSpacing: '0.2px',
                            fontWeight: '700'
                        }],
                        'title-md': ['16px', {
                            lineHeight: '24px',
                            letterSpacing: '0.25px',
                            fontWeight: '700'
                        }],
                        'body-lg': ['16px', {
                            lineHeight: '26px',
                            letterSpacing: '0.1px',
                            fontWeight: '500'
                        }],
                        'body-md': ['15px', {
                            lineHeight: '23px',
                            letterSpacing: '0.1px',
                            fontWeight: '500'
                        }],
                        'label-lg': ['15px', {
                            lineHeight: '20px',
                            letterSpacing: '0.5px',
                            fontWeight: '700'
                        }],
                        'label-sm': ['13px', {
                            lineHeight: '17px',
                            letterSpacing: '0.5px',
                            fontWeight: '700'
                        }]
                    },
                },
            },
        };
        if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
    </script>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&amp;family=Great+Vibes&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block"
        rel="stylesheet">
    <style>
        .material-symbols-outlined,
        .material-symbols-rounded,
        .material-symbols-sharp,
        .material-icons {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }

        .stationery-shadow {
            box-shadow: 0 14px 32px -10px rgba(44, 51, 43, 0.12), 0 2px 6px rgba(44, 51, 43, 0.05);
        }

        .paper-grain {
            background-image: radial-gradient(rgba(78, 98, 77, 0.045) 1px, transparent 0);
            background-size: 22px 22px;
        }

        .gold-frame {
            box-shadow: 0 14px 32px -10px rgba(44, 51, 43, 0.12), inset 0 0 0 1px rgba(214, 180, 108, 0.35);
        }
    </style>
</head>

<body
    class="bg-background text-on-background font-body antialiased selection:bg-sage-soft selection:text-primary overflow-x-hidden">
    <div class="min-h-[1024px] w-full bg-background paper-grain relative"
        data-stitch-vh="min-h-[1024px]===min-h-screen">

        <!-- STICKY TOP NAV -->
        <header class="sticky top-0 z-40 bg-ivory-warm border-b border-outline-variant px-gutter-xl py-3">
            <div class="max-w-5xl mx-auto flex items-center justify-between gap-gutter-md">
                <a href="#hero" class="font-script text-script-lg text-primary">{{ $wedding->bride_nickname }} &
                    {{ $wedding->groom_nickname }}</a>
                <nav class="hidden md:flex items-center gap-gutter-lg" aria-label="Navigasi Undangan">
                    <a href="#couple"
                        class="font-label text-label-sm uppercase tracking-wider text-on-surface hover:text-primary transition-colors">Mempelai</a>
                    <a href="#love-story"
                        class="font-label text-label-sm uppercase tracking-wider text-on-surface hover:text-primary transition-colors">Kisah</a>
                    <a href="#events"
                        class="font-label text-label-sm uppercase tracking-wider text-on-surface hover:text-primary transition-colors">Acara</a>
                    <a href="#dresscode"
                        class="font-label text-label-sm uppercase tracking-wider text-on-surface hover:text-primary transition-colors">Dresscode</a>
                    <a href="#rsvp"
                        class="font-label text-label-sm uppercase tracking-wider text-on-surface hover:text-primary transition-colors">RSVP</a>
                </nav>
                <span
                    class="px-3 py-1 rounded-full bg-sage-soft border border-sage-mid font-label text-label-sm text-primary">Undang.in</span>
            </div>
        </header>

        <main>
            <!-- 1. ENVELOPE HERO & OPENING -->
            <section id="hero" class="relative px-gutter-xl py-gutter-xl overflow-hidden">
                <div class="relative z-10 max-w-3xl mx-auto">
                    <div class="flex items-center justify-center gap-gutter-sm mb-gutter-lg">
                        <span class="w-10 h-px bg-gold-mid"></span>
                        <p class="font-label text-label-sm uppercase tracking-widest text-primary">We Are Getting
                            Married</p>
                        <span class="w-10 h-px bg-gold-mid"></span>
                    </div>

                    <div class="relative max-w-xl mx-auto">
                        <div
                            class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-0 items-stretch bg-ivory-warm border border-gold-mid rounded-t-xl overflow-hidden shadow-xl">
                            <div class="border-r border-outline-variant p-2 bg-ivory-warm">
                                <img src="{{ !empty($wedding->gallery_photos) ? asset('storage/' . $wedding->gallery_photos[0]) : 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1000&auto=format&fit=crop' }}"
                                    alt="Foto Pasangan" class="w-full h-72 object-cover rounded-sm">
                            </div>
                            <div
                                class="px-gutter-lg pt-gutter-xl pb-12 flex flex-col items-center justify-center text-center bg-ivory-warm">
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold-soft border border-gold-mid text-gold-deep font-label text-label-sm uppercase tracking-wider">
                                    <span class="material-symbols-outlined text-label-sm"
                                        aria-hidden="true">favorite</span> You&#39;re Invited
                                </span>
                                <p
                                    class="font-label text-label-sm uppercase tracking-widest text-on-surface-variant mt-gutter-md">
                                    The Wedding of</p>
                                <h1 class="font-script text-script-lg text-primary mt-1">{{ $wedding->bride_nickname }}
                                    & {{ $wedding->groom_nickname }}</h1>
                                <p class="font-title text-title-lg text-gold-deep mt-1">
                                    {{ \Carbon\Carbon::parse($wedding->akad_date)->translatedFormat('d F Y') }}</p>
                            </div>
                        </div>

                        <div
                            class="relative z-20 -mt-6 bg-primary text-on-primary rounded-xl p-gutter-xl pt-gutter-lg text-center border border-gold-mid stationery-shadow">
                            <div
                                class="w-14 h-14 rounded-full bg-gradient-to-br from-gold-soft to-gold-mid border-2 border-ivory-warm mx-auto -mt-12 mb-gutter-sm flex items-center justify-center shadow-md">
                                <span class="material-symbols-outlined text-gold-deep text-title-lg"
                                    aria-hidden="true">local_florist</span>
                            </div>
                            <p class="font-label text-label-sm uppercase tracking-widest text-on-primary-container">
                                Kepada Yth. Bapak/Ibu/Saudara/i</p>
                            <p class="font-headline italic text-headline-md text-on-primary mt-1">Tamu Terhormat</p>
                            <a href="#couple"
                                class="mt-gutter-md inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3 rounded-full bg-ivory-warm text-primary border border-gold-mid shadow-md hover:bg-gold-soft transition-colors">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">drafts</span>
                                <span class="font-label text-label-lg">Buka Undangan</span>
                            </a>
                        </div>
                    </div>

                    <div
                        class="mt-gutter-lg max-w-xl mx-auto bg-ivory-warm border border-outline-variant rounded-xl p-gutter-lg text-center gold-frame">
                        <p class="font-headline italic text-headline-md text-primary">
                            {{ \Carbon\Carbon::parse($wedding->akad_date)->translatedFormat('l, d F Y') }}</p>
                        <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs text-pretty">
                            Di antara mekarnya bunga taman dan hangatnya doa orang-orang terkasih, kami mengundang
                            Bapak/Ibu/Saudara/i untuk menyaksikan janji suci kami.
                        </p>
                    </div>
                </div>
            </section>

            <!-- 2. COUPLE INTRODUCTION -->
            <section id="couple"
                class="relative bg-surface-container border-t border-outline-variant px-gutter-xl py-gutter-xl overflow-hidden">
                <div class="relative z-10 max-w-5xl mx-auto">
                    <div class="text-center mb-gutter-lg">
                        <div class="flex items-center justify-center gap-gutter-sm mb-1">
                            <span class="w-10 h-px bg-gold-mid"></span>
                            <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep">Mempelai
                                Berbahagia</p>
                            <span class="w-10 h-px bg-gold-mid"></span>
                        </div>
                        <h2 class="font-headline italic text-display-lg text-primary">Dua Hati Satu Cerita</h2>
                    </div>

                    <div
                        class="relative bg-ivory-warm border border-outline-variant rounded-xl p-gutter-xl gold-frame grid grid-cols-1 md:grid-cols-11 gap-gutter-lg items-center overflow-hidden">
                        <article class="col-span-5 text-center relative z-10">
                            <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep">Mempelai Wanita
                            </p>
                            <h3 class="font-script text-script-lg text-primary mt-1">{{ $wedding->bride_name }}</h3>
                            <p class="font-body text-body-md text-on-surface mt-gutter-sm text-balance">
                                {{ $wedding->bride_parents }}</p>
                        </article>

                        <div class="col-span-1 flex justify-center relative z-10">
                            <div
                                class="w-14 h-14 rounded-full bg-gradient-to-br from-gold-soft to-gold-mid border border-gold-mid flex items-center justify-center shadow-sm">
                                <span class="font-script text-headline-lg text-gold-deep">&amp;</span>
                            </div>
                        </div>

                        <article class="col-span-5 text-center relative z-10">
                            <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep">Mempelai Pria
                            </p>
                            <h3 class="font-script text-script-lg text-primary mt-1">{{ $wedding->groom_name }}</h3>
                            <p class="font-body text-body-md text-on-surface mt-gutter-sm text-balance">
                                {{ $wedding->groom_parents }}</p>
                        </article>
                    </div>
                </div>
            </section>

            <!-- 3. LOVE STORY SECTION -->
            <section id="love-story"
                class="relative bg-background border-t border-outline-variant py-gutter-xl px-gutter-xl overflow-hidden">
                <div class="relative z-10 max-w-5xl mx-auto">

                    <!-- section heading -->
                    <div class="text-center mb-gutter-xl">
                        <div class="flex items-center justify-center gap-gutter-sm mb-1">
                            <span class="w-10 h-px bg-gold-mid"></span>
                            <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep">
                                Storybook Timeline
                            </p>
                            <span class="w-10 h-px bg-gold-mid"></span>
                        </div>

                        <h2 class="font-headline italic text-display-lg text-primary">
                            Kisah Cinta Kami
                        </h2>
                    </div>


                    <!-- love story cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">

                        @forelse ($wedding->love_stories ?? [] as $story)
                            <article
                                class="bg-ivory-warm border border-outline-variant rounded-xl p-gutter-lg gold-frame flex flex-col h-full">

                                <span class="font-label text-label-sm text-gold-deep">
                                    {{ $story['year'] ?? '' }}
                                </span>

                                <h3 class="font-headline italic text-title-lg text-primary mt-gutter-sm">
                                    {{ $story['title'] ?? '' }}
                                </h3>

                                <p
                                    class="font-body text-body-md text-on-surface-variant mt-gutter-xs text-pretty leading-relaxed">
                                    {{ $story['story'] ?? '' }}
                                </p>

                            </article>
                        @empty
                            <div class="col-span-full text-center py-gutter-lg">
                                <p class="font-body text-body-md text-on-surface-variant">
                                    Kisah cinta belum ditambahkan.
                                </p>
                            </div>
                        @endforelse

                    </div>
                </div>
            </section>

            <!-- 4. COUNTDOWN -->
            <section id="countdown"
                class="relative bg-surface-container border-t border-outline-variant py-gutter-xl px-gutter-xl overflow-hidden">
                <div class="relative z-10 max-w-3xl mx-auto">
                    <div
                        class="bg-primary text-on-primary rounded-xl p-gutter-xl pb-14 text-center stationery-shadow border border-gold-mid">
                        <div class="flex items-center justify-center gap-gutter-sm mb-1">
                            <span class="w-8 h-px bg-gold-mid"></span>
                            <p class="font-label text-label-sm uppercase tracking-widest text-on-primary-container">
                                Save Our Date</p>
                            <span class="w-8 h-px bg-gold-mid"></span>
                        </div>
                        <h2 class="font-script text-script-lg text-on-primary mt-1">Menuju Hari Bahagia</h2>
                        <div class="w-20 h-px bg-gold-mid mx-auto my-gutter-md opacity-80"></div>
                        <p class="font-headline italic text-headline-lg text-on-primary mt-0.5">
                            {{ \Carbon\Carbon::parse($wedding->akad_date)->translatedFormat('l, d F Y') }}</p>
                        <p class="font-body text-body-md text-on-primary-container mt-1">Pukul
                            {{ $wedding->akad_start_time }} WIB – Selesai</p>
                    </div>

                    <div
                        class="relative z-20 -mt-9 max-w-xl mx-auto grid grid-cols-1 md:grid-cols-2 md:grid-cols-4 gap-gutter-md text-center">
                        <div class="bg-ivory-warm border border-gold-mid rounded-lg py-gutter-md stationery-shadow">
                            <span id="cd-days"
                                class="block font-headline text-headline-lg text-primary tabular-nums">00</span>
                            <span class="font-label text-label-sm uppercase text-gold-deep">Hari</span>
                        </div>
                        <div class="bg-ivory-warm border border-gold-mid rounded-lg py-gutter-md stationery-shadow">
                            <span id="cd-hours"
                                class="block font-headline text-headline-lg text-primary tabular-nums">00</span>
                            <span class="font-label text-label-sm uppercase text-gold-deep">Jam</span>
                        </div>
                        <div class="bg-ivory-warm border border-gold-mid rounded-lg py-gutter-md stationery-shadow">
                            <span id="cd-minutes"
                                class="block font-headline text-headline-lg text-primary tabular-nums">00</span>
                            <span class="font-label text-label-sm uppercase text-gold-deep">Menit</span>
                        </div>
                        <div class="bg-ivory-warm border border-gold-mid rounded-lg py-gutter-md stationery-shadow">
                            <span id="cd-seconds"
                                class="block font-headline text-headline-lg text-primary tabular-nums">00</span>
                            <span class="font-label text-label-sm uppercase text-gold-deep">Detik</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 5. VENUE & EVENTS -->
            <section id="events"
                class="relative bg-background border-t border-outline-variant py-gutter-xl px-gutter-xl overflow-hidden">
                <div
                    class="relative z-10 max-w-4xl mx-auto bg-ivory-warm border border-outline-variant rounded-xl overflow-hidden gold-frame">
                    <div class="relative h-64 w-full">
                        <iframe
                            src="https://maps.google.com/maps?q={{ $wedding->akad_venue ?? 'Jakarta' }}&t=&z=13&ie=UTF8&iwloc=&output=embed"
                            width="100%" height="256" style="border:0;" allowfullscreen=""
                            loading="lazy"></iframe>
                        <div
                            class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-ivory-warm via-ivory-warm/50 to-transparent">
                        </div>
                        <div
                            class="absolute top-4 left-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-primary-container border border-gold-mid text-on-primary shadow-sm">
                            <span class="material-symbols-outlined text-label-sm" aria-hidden="true">park</span>
                            <span class="font-label text-label-sm uppercase tracking-wider">Venue Location</span>
                        </div>
                    </div>

                    <div class="p-gutter-xl pt-gutter-md flex flex-col gap-gutter-lg">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-gutter-sm mb-1">
                                <span class="w-10 h-px bg-gold-mid"></span>
                                <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep">Rangkaian
                                    Acara</p>
                                <span class="w-10 h-px bg-gold-mid"></span>
                            </div>
                            <h2 class="font-headline italic text-display-lg text-primary">Waktu &amp; Tempat Bahagia
                            </h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                            <article
                                class="bg-linen-soft border border-outline-variant rounded-xl p-gutter-lg text-center flex flex-col items-center gap-gutter-xs">
                                <div
                                    class="w-11 h-11 rounded-md bg-gradient-to-br from-gold-mid to-gold-deep text-on-primary shadow-md flex items-center justify-center mb-1">
                                    <span class="material-symbols-outlined text-title-lg"
                                        aria-hidden="true">favorite</span>
                                </div>
                                <h3 class="font-headline italic text-headline-md text-primary">Akad Nikah</h3>
                                <span
                                    class="inline-block px-4 py-1 rounded-full bg-surface-container-lowest border border-outline-variant font-title text-title-md text-on-surface tabular-nums shadow-sm">
                                    {{ $wedding->akad_start_time }} - {{ $wedding->akad_end_time }} WIB
                                </span>
                                <p class="font-title text-title-lg text-primary mt-1">{{ $wedding->akad_venue }}</p>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $wedding->akad_address }}
                                </p>
                            </article>

                            <article
                                class="bg-linen-soft border border-outline-variant rounded-xl p-gutter-lg text-center flex flex-col items-center gap-gutter-xs">
                                <div
                                    class="w-11 h-11 rounded-md bg-gradient-to-br from-gold-mid to-gold-deep text-on-primary shadow-md flex items-center justify-center mb-1">
                                    <span class="material-symbols-outlined text-title-lg"
                                        aria-hidden="true">celebration</span>
                                </div>
                                <h3 class="font-headline italic text-headline-md text-primary">Resepsi Pernikahan</h3>
                                <span
                                    class="inline-block px-4 py-1 rounded-full bg-surface-container-lowest border border-outline-variant font-title text-title-md text-on-surface tabular-nums shadow-sm">
                                    {{ $wedding->resepsi_start_time ?? '11.00' }} -
                                    {{ $wedding->resepsi_end_time ?? '14.00' }} WIB
                                </span>
                                <p class="font-title text-title-lg text-primary mt-1">
                                    {{ $wedding->resepsi_venue ?? $wedding->akad_venue }}</p>
                                <p class="font-body text-body-md text-on-surface-variant">
                                    {{ $wedding->resepsi_address ?? $wedding->akad_address }}</p>
                            </article>
                        </div>

                        <div id="map-preview" class="flex flex-col items-center gap-gutter-md">
                            <a href="{{ $wedding->akad_maps_url ?? '#' }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-primary text-on-primary border-2 border-gold-mid shadow-lg hover:bg-primary-container transition-colors">
                                <span class="material-symbols-outlined text-title-md"
                                    aria-hidden="true">near_me</span>
                                <span class="font-label text-label-lg uppercase tracking-wider">Buka Google Maps</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 6. ATTIRE GUIDE -->
            <section id="dresscode"
                class="relative bg-surface-container border-t border-outline-variant py-gutter-xl px-gutter-xl overflow-hidden">
                <div class="relative z-10 max-w-3xl mx-auto flex flex-col gap-gutter-md">
                    <article
                        class="bg-ivory-warm border border-outline-variant rounded-xl p-gutter-xl gold-frame text-center flex flex-col items-center gap-gutter-sm">
                        <div class="flex items-center justify-center gap-gutter-sm">
                            <span class="w-8 h-px bg-gold-mid"></span>
                            <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep">Attire Guide
                            </p>
                            <span class="w-8 h-px bg-gold-mid"></span>
                        </div>
                        <h2 class="font-headline italic text-headline-lg text-primary">Panduan Dresscode</h2>
                        <p class="font-script text-script-lg text-primary -mt-1">
                            {{ $wedding->dresscode ?? 'Bebas Rapi' }}</p>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">
                            Kami mengundang Anda untuk mengenakan busana sesuai dengan ketentuan dresscode yang telah
                            ditetapkan.
                        </p>
                    </article>

                    <article
                        class="bg-ivory-warm border border-outline-variant rounded-xl p-gutter-lg gold-frame flex items-center gap-gutter-md">
                        <div
                            class="w-11 h-11 rounded-md bg-gradient-to-br from-gold-mid to-gold-deep text-on-primary shadow-sm flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">schedule</span>
                        </div>
                        <div>
                            <h3 class="font-headline italic text-title-lg text-primary">Ketentuan Kehadiran</h3>
                            <p class="font-body text-body-md text-on-surface-variant mt-0.5 text-pretty">
                                {{ $wedding->additional_notes ?? 'Demi kenyamanan bersama, tamu undangan diharapkan hadir tepat waktu.' }}
                            </p>
                        </div>
                    </article>
                </div>
            </section>


            <!-- 7. RSVP & GUESTBOOK -->
            <section id="rsvp"
                class="relative bg-background border-t border-outline-variant py-gutter-xl px-gutter-xl overflow-hidden">

                <div class="relative z-10 max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-gutter-xl items-start">

                    <!-- FORM RSVP -->
                    <form id="rsvpForm" action="{{ route('rsvp.store', ['weddingId' => $wedding->id]) }}"
                        method="POST"
                        class="bg-ivory-warm border border-outline-variant rounded-xl p-gutter-xl gold-frame flex flex-col gap-gutter-md">

                        @csrf

                        <div>
                            <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep">
                                Konfirmasi Kehadiran
                            </p>
                            <h2 class="font-headline italic text-headline-lg text-primary">
                                RSVP &amp; Doa Restu
                            </h2>
                        </div>

                        <!-- NAMA TAMU -->
                        <div class="flex flex-col gap-1.5">
                            <label for="guestName"
                                class="font-label text-label-sm uppercase tracking-wider text-primary">
                                Nama Tamu Undangan
                            </label>

                            <input id="guestName" name="nama_tamu" type="text" required maxlength="100"
                                placeholder="Tuliskan nama lengkap Anda" value="{{ old('nama_tamu') }}"
                                class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-sage-soft">
                        </div>

                        <!-- STATUS KEHADIRAN -->
                        <div class="flex flex-col gap-1.5">
                            <label for="attendance"
                                class="font-label text-label-sm uppercase tracking-wider text-primary">
                                Konfirmasi Kehadiran
                            </label>

                            <select id="attendance" name="status_kehadiran" required
                                class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-md py-2.5 font-body text-body-md text-on-surface">

                                <option value="" disabled selected hidden>
                                    Pilih status kehadiran
                                </option>

                                <option value="hadir" {{ old('status_kehadiran') == 'hadir' ? 'selected' : '' }}>
                                    Hadir
                                </option>

                                <option value="tidak_hadir"
                                    {{ old('status_kehadiran') == 'tidak_hadir' ? 'selected' : '' }}>
                                    Berhalangan Hadir
                                </option>
                            </select>
                        </div>

                        <!-- JUMLAH KEHADIRAN -->
                        <div class="flex flex-col gap-1.5">
                            <label for="guestCount"
                                class="font-label text-label-sm uppercase tracking-wider text-primary">
                                Jumlah Kehadiran
                            </label>

                            <input id="guestCount" name="jumlah_tamu" type="number" min="1" max="5"
                                value="{{ old('jumlah_tamu', 1) }}"
                                class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-md py-2.5 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-2 focus:ring-sage-soft">
                        </div>

                        <!-- UCAPAN -->
                        <div class="flex flex-col gap-1.5">
                            <label for="guestWish"
                                class="font-label text-label-sm uppercase tracking-wider text-primary">
                                Ucapan &amp; Doa Restu
                            </label>

                            <textarea id="guestWish" name="ucapan" rows="3" required maxlength="1000"
                                placeholder="Tuliskan ucapan dan untaian doa tulus untuk {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}..."
                                class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-sage-soft">{{ old('ucapan') }}</textarea>
                        </div>

                        <!-- TOMBOL KIRIM -->
                        <button type="submit"
                            class="w-full mt-gutter-xs inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary border-2 border-gold-mid shadow-md hover:bg-primary-container transition-colors">

                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">
                                send
                            </span>

                            <span class="font-label text-label-lg uppercase tracking-wider">
                                Kirim Konfirmasi &amp; Doa
                            </span>
                        </button>

                        <!-- PESAN BERHASIL -->
                        @if (session('success'))
                            <p
                                class="font-body text-body-md text-primary bg-sage-soft border border-sage-mid rounded-md p-gutter-sm text-center">
                                {{ session('success') }}
                            </p>
                        @endif

                        <!-- PESAN VALIDASI -->
                        @if ($errors->any())
                            <div
                                class="font-body text-body-md text-red-700 bg-red-50 border border-red-200 rounded-md p-gutter-sm">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                    </form>

                    <!-- BUKU TAMU -->
                    <div id="wishes"
                        class="bg-ivory-warm border border-outline-variant rounded-xl p-gutter-xl gold-frame flex flex-col gap-gutter-md">

                        <div>
                            <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep">
                                Buku Tamu
                            </p>

                            <h3 class="font-headline italic text-headline-lg text-primary">
                                Ucapan &amp; Doa Hangat
                            </h3>
                        </div>

                        <div id="wishesList" class="flex flex-col gap-gutter-md">

                            @forelse ($guestbooks as $guestbook)
                                <article class="bg-linen-soft border border-outline-variant rounded-lg p-gutter-md">

                                    <div class="flex items-center gap-gutter-sm">
                                        <span class="material-symbols-outlined text-primary text-title-md"
                                            aria-hidden="true">
                                            person
                                        </span>

                                        <p class="font-title text-title-md text-primary">
                                            {{ $guestbook->nama_tamu }}
                                        </p>
                                    </div>

                                    <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs">
                                        {{ $guestbook->ucapan }}
                                    </p>

                                </article>
                            @empty
                                <p class="font-body text-body-md text-on-surface-variant text-center py-gutter-md">
                                    Belum ada ucapan. Jadilah yang pertama memberikan doa!
                                </p>
                            @endforelse

                        </div>
                    </div>

                </div>
            </section>

        </main>

        <!-- 8. FOOTER -->
        <footer
            class="relative px-gutter-xl py-gutter-xl bg-primary-container text-on-primary-container text-center overflow-hidden border-t-2 border-gold-mid">
            <div class="relative z-10 max-w-2xl mx-auto flex flex-col items-center gap-gutter-sm">
                <div
                    class="w-12 h-12 rounded-full bg-gradient-to-br from-gold-soft to-gold-mid border border-ivory-warm flex items-center justify-center mb-1 shadow-md">
                    <span class="material-symbols-outlined text-gold-deep text-title-lg"
                        aria-hidden="true">local_florist</span>
                </div>
                <p class="font-body text-body-md text-on-primary-container text-pretty opacity-90">
                    Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir
                    untuk memberikan doa restu.
                </p>
                <p class="font-label text-label-sm uppercase tracking-widest text-gold-soft mt-gutter-xs">Terima Kasih
                </p>
                <p class="font-script text-script-xl text-on-primary">{{ $wedding->bride_nickname }} &
                    {{ $wedding->groom_nickname }}</p>
                <p class="font-label text-label-sm text-on-primary-container opacity-80">
                    Sampai Jumpa di Hari Bahagia ·
                    {{ \Carbon\Carbon::parse($wedding->akad_date)->translatedFormat('d F Y') }} · Undang.in
                </p>
            </div>
        </footer>
    </div>

    <script>
        (function() {
            var dateString = "{{ \Carbon\Carbon::parse($wedding->akad_date)->format('Y-m-d') }}";
            var timeString = "{{ $wedding->akad_start_time ?? '08:00:00' }}";
            var targetDate = new Date(dateString + 'T' + timeString).getTime();

            function updateCountdown() {
                const diff = Math.max(0, targetDate - Date.now());
                const d = Math.floor(diff / 86400000);
                const h = Math.floor((diff % 86400000) / 3600000);
                const m = Math.floor((diff % 3600000) / 60000);
                const s = Math.floor((diff % 60000) / 1000);
                const pad = (n) => String(n).padStart(2, '0');
                document.getElementById('cd-days').textContent = String(d);
                document.getElementById('cd-hours').textContent = pad(h);
                document.getElementById('cd-minutes').textContent = pad(m);
                document.getElementById('cd-seconds').textContent = pad(s);
            }
            updateCountdown();
            setInterval(updateCountdown, 1000);
        })();
    </script>
</body>

</html>
