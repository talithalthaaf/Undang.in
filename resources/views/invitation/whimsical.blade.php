<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>The Wedding of {{ $wedding->bride_nickname }} &amp; {{ $wedding->groom_nickname }} — Undang.in</title>

    {{-- tailwind harus dimuat sebelum konfigurasi --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script id="tailwind-config">
        globalThis.tailwind = globalThis.tailwind || {};

        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'primary': '#521830',
                        'on-primary': '#FFFFFF',
                        'primary-container': '#6D2E46',
                        'on-primary-container': '#FFECF0',
                        'secondary': '#516445',
                        'on-secondary': '#FFFFFF',
                        'secondary-container': '#CEE4BD',
                        'on-secondary-container': '#24351A',
                        'tertiary': '#844F59',
                        'on-tertiary': '#FFFFFF',
                        'tertiary-container': '#FFD9DE',
                        'on-tertiary-container': '#350E17',
                        'error': '#BA1A1A',
                        'on-error': '#FFFFFF',
                        'error-container': '#FFDAD6',
                        'on-error-container': '#93000A',
                        'background': '#FFF8F4',
                        'on-background': '#221A12',
                        'surface': '#FFF8F4',
                        'surface-dim': '#E7D7C9',
                        'surface-bright': '#FFF8F4',
                        'surface-container-lowest': '#FFFFFF',
                        'surface-container-low': '#FFF1E5',
                        'surface-container': '#FBEBDD',
                        'surface-container-high': '#F5E6D7',
                        'surface-container-highest': '#EFE0D2',
                        'on-surface': '#221A12',
                        'surface-variant': '#F3DDE2',
                        'on-surface-variant': '#524347',
                        'outline': '#847377',
                        'outline-variant': '#D6C1C6',
                        'blush-soft': '#F7E6E8',
                        'blush-mid': '#E3B8C0',
                        'blush-deep': '#9E5A68',
                        'butter-soft': '#F7EED7',
                        'butter-mid': '#DFC896',
                        'peach-soft': '#F6E5DC',
                        'peach-mid': '#DFB49F',
                        'lilac-soft': '#EFE7F3',
                        'lilac-mid': '#C4B0CC',
                        'sage-soft': '#E7EFE2',
                        'sage-mid': '#A3B899',
                        'sky-soft': '#EAF0F5',
                        'sky-mid': '#B6C6D4',
                        'ivory-warm': '#FDF9F3',
                    },

                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '12px',
                        'md': '16px',
                        'lg': '24px',
                        'xl': '36px',
                        'full': '9999px',
                    },

                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '56px',
                        'page-margin': '20px',
                    },

                    fontFamily: {
                        'script': ['"Great Vibes"', 'cursive'],
                        'display': ['"Cormorant Garamond"', 'serif'],
                        'headline': ['"Cormorant Garamond"', 'serif'],
                        'title': ['"Cormorant Garamond"', 'serif'],
                        'body': ['"Cormorant Garamond"', 'serif'],
                        'label': ['"Cormorant Garamond"', 'serif'],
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
                        }],
                    },

                    transitionDuration: {
                        'state-change': '180ms',
                        'surface-enter': '350ms',
                        'surface-exit': '200ms',
                    },

                    transitionDelay: {
                        'state-change': '0ms',
                        'surface-enter': '0ms',
                        'surface-exit': '0ms',
                    },

                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
                    },
                },
            },
        };
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Great+Vibes&family=PT+Sans:wght@400;700&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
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

        .paper-texture {
            background-image:
                radial-gradient(circle at 12% 14%, rgba(227, 184, 192, 0.35) 0%, transparent 40%),
                radial-gradient(circle at 88% 28%, rgba(223, 200, 150, 0.32) 0%, transparent 38%),
                radial-gradient(circle at 18% 66%, rgba(196, 176, 204, 0.28) 0%, transparent 42%),
                radial-gradient(circle at 85% 84%, rgba(163, 184, 153, 0.32) 0%, transparent 42%);
        }

        .vintage-card-shadow {
            box-shadow:
                0 16px 38px -10px rgba(82, 24, 48, 0.14),
                0 4px 12px -4px rgba(81, 100, 69, 0.10);
        }

        .floral-arch-frame {
            border-radius: 9999px 9999px 36px 36px;
        }
    </style>
</head>

<body class="bg-surface text-on-surface font-body antialiased overflow-x-hidden paper-texture">

    @php
        // menyiapkan foto galeri
        $galleryPhotos = $wedding->gallery_photos ?? [];

        if (is_string($galleryPhotos)) {
            $galleryPhotos = json_decode($galleryPhotos, true) ?? [];
        }

        if ($galleryPhotos instanceof \Illuminate\Support\Collection) {
            $galleryPhotos = $galleryPhotos->toArray();
        }

        $galleryPhoto = is_array($galleryPhotos) ? $galleryPhotos[0] ?? null : null;

        if (is_array($galleryPhoto)) {
            $galleryPhoto = $galleryPhoto['path'] ?? ($galleryPhoto['url'] ?? null);
        } elseif (is_object($galleryPhoto)) {
            $galleryPhoto = $galleryPhoto->path ?? ($galleryPhoto->url ?? null);
        }

        if ($galleryPhoto && preg_match('/^https?:\/\//i', $galleryPhoto)) {
            $galleryPhotoUrl = $galleryPhoto;
        } elseif ($galleryPhoto) {
            $galleryPhotoUrl = asset(
                str_starts_with(ltrim($galleryPhoto, '/'), 'storage/')
                    ? ltrim($galleryPhoto, '/')
                    : 'storage/' . ltrim($galleryPhoto, '/'),
            );
        } else {
            $galleryPhotoUrl =
                'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1000&auto=format&fit=crop';
        }

        // menyiapkan data love story
        $loveStories = $wedding->love_stories ?? [];

        if (is_string($loveStories)) {
            $loveStories = json_decode($loveStories, true) ?? [];
        }

        if ($loveStories instanceof \Illuminate\Support\Collection) {
            $loveStories = $loveStories->toArray();
        }

        if (!is_array($loveStories)) {
            $loveStories = [];
        }

        // jumlah kartu love story tetap tiga sesuai desain stitch
        $storyOne = $loveStories[0] ?? null;
        $storyTwo = $loveStories[1] ?? null;
        $storyThree = $loveStories[2] ?? null;

        // menyiapkan tanggal dan waktu
        $akadDate = $wedding->akad_date ? \Carbon\Carbon::parse($wedding->akad_date) : now();

        $akadMapsUrl =
            $wedding->akad_maps_url ?: 'https://maps.google.com/?q=' . urlencode($wedding->akad_venue ?? 'Jakarta');
    @endphp

    <!-- sticky botanical top navigation -->
    <header class="sticky top-0 z-40 bg-ivory-warm border-b border-blush-mid px-gutter-lg md:px-gutter-xl py-3">
        <nav class="max-w-5xl mx-auto flex items-center justify-between gap-gutter-md" aria-label="Navigasi Undangan">

            <a href="#cover" class="font-script text-script-lg-mobile text-primary whitespace-nowrap">
                {{ $wedding->bride_nickname }} &amp; {{ $wedding->groom_nickname }}
            </a>

            <div class="hidden md:flex items-center gap-gutter-lg">
                <a href="#couple"
                    class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">Mempelai</a>
                <a href="#love-story"
                    class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">Kisah</a>
                <a href="#events"
                    class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">Acara</a>
                <a href="#rsvp"
                    class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">RSVP</a>
            </div>

            <span
                class="px-3 py-1 rounded-full bg-butter-soft border border-butter-mid font-label text-label-sm text-primary whitespace-nowrap">
                Undang.in
            </span>
        </nav>
    </header>

    <main class="min-h-[1024px] w-full overflow-x-hidden">

        <!-- 1. wedding invitation cover -->
        <section id="cover"
            class="relative min-h-[1024px] flex items-center justify-center px-gutter-md md:px-gutter-xl py-section bg-blush-soft overflow-hidden">

            <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden"
                data-floral-count="42"></div>

            <div
                class="relative z-20 max-w-2xl w-full bg-ivory-warm border-2 border-blush-deep rounded-xl p-gutter-md md:p-gutter-xl vintage-card-shadow">

                <div
                    class="border border-butter-mid rounded-lg px-gutter-md md:px-gutter-xl py-gutter-xl md:py-section text-center flex flex-col items-center gap-gutter-md bg-surface-container-lowest">

                    <div
                        class="inline-flex items-center gap-gutter-sm px-gutter-md py-1.5 rounded-full bg-blush-soft border border-blush-mid">
                        <span class="material-symbols-outlined text-primary text-title-md"
                            aria-hidden="true">auto_awesome</span>
                        <span
                            class="font-label text-label-sm uppercase tracking-widest text-primary whitespace-nowrap">Undangan
                            Pernikahan</span>
                        <span class="material-symbols-outlined text-primary text-title-md"
                            aria-hidden="true">auto_awesome</span>
                    </div>

                    <p class="font-headline italic text-headline-md text-secondary mt-gutter-xs">
                        The Wedding of
                    </p>

                    <h1 class="font-script text-script-xl-mobile md:text-script-xl text-primary leading-tight">
                        {{ $wedding->bride_nickname }} &amp; {{ $wedding->groom_nickname }}
                    </h1>

                    <div class="px-gutter-xl py-2 rounded-full bg-butter-soft border border-butter-mid">
                        <p class="font-headline text-title-lg text-primary tracking-wider whitespace-nowrap">
                            {{ $akadDate->translatedFormat('d F Y') }}
                        </p>
                    </div>

                    <div
                        class="max-w-md w-full bg-surface-container-low border border-butter-mid rounded-lg px-gutter-lg py-gutter-md mt-gutter-xs">
                        <p class="font-body text-body-md text-on-surface-variant">
                            Kepada Yth. Bapak/Ibu/Saudara/i
                        </p>

                        <p class="font-headline text-headline-md text-primary mt-1">
                            Tamu Terhormat
                        </p>
                    </div>

                    <a href="#hero" data-component-id="button-with-icon" data-component-type="button"
                        data-component-variant="with-icon"
                        class="mt-gutter-sm inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-primary text-on-primary border border-primary-container shadow-lg hover:bg-primary-container transition-colors duration-state-change whitespace-nowrap">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
                        <span class="font-label text-label-lg whitespace-nowrap">Buka Undangan</span>
                    </a>

                </div>
            </div>
        </section>

        <!-- 2. hero section -->
        <section id="hero"
            class="relative bg-ivory-warm border-t border-outline-variant px-gutter-md md:px-gutter-xl py-section overflow-hidden">

            <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden"
                data-floral-count="28"></div>

            <div class="relative z-20 max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-center">

                <div class="md:col-span-5 relative">
                    <div class="p-3 bg-blush-soft border-2 border-blush-deep floral-arch-frame vintage-card-shadow">
                        <img src="{{ $galleryPhotoUrl }}"
                            alt="Foto {{ $wedding->bride_nickname }} dan {{ $wedding->groom_nickname }}"
                            class="w-full h-96 md:h-[460px] object-cover floral-arch-frame border-2 border-ivory-warm"
                            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1000&auto=format&fit=crop';">
                    </div>
                </div>

                <div class="md:col-span-7 flex flex-col items-start gap-gutter-md md:pl-gutter-lg min-w-0">

                    <div
                        class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-surface-container-low border border-butter-mid">
                        <span class="material-symbols-outlined text-primary text-title-md"
                            aria-hidden="true">local_florist</span>
                        <span
                            class="font-label text-label-sm uppercase tracking-widest text-primary whitespace-nowrap">We
                            are getting married!</span>
                    </div>

                    <h2 class="font-script text-script-xl-mobile md:text-script-xl text-primary min-w-0">
                        {{ $wedding->bride_nickname }} &amp; {{ $wedding->groom_nickname }}
                    </h2>

                    <p class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">
                        {{ $akadDate->translatedFormat('l, d F Y') }} · {{ $wedding->akad_venue ?? 'Jakarta' }}
                    </p>

                    <div
                        class="bg-surface-container-lowest border border-blush-mid rounded-xl p-gutter-lg shadow-sm max-w-lg">
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">
                            Di antara mekarnya bunga taman dan hangatnya doa orang-orang terkasih, kami mengundang
                            Bapak/Ibu/Saudara/i untuk menyaksikan janji suci kami menuju kehidupan baru bersama
                            selamanya.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- 3. couple introduction -->
        <section id="couple"
            class="relative bg-surface-container border-t border-butter-mid px-gutter-md md:px-gutter-xl py-section overflow-hidden">

            <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden"
                data-floral-count="28"></div>

            <div class="relative z-20 max-w-5xl mx-auto">

                <div class="text-center mb-gutter-xl">
                    <p class="font-label text-label-sm uppercase tracking-widest text-primary mb-1">Mempelai Berbahagia
                    </p>
                    <h2 class="font-headline text-display-lg-mobile md:text-display-lg text-primary">Dua Hati Satu
                        Cerita</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-11 gap-gutter-lg items-center">

                    <article
                        class="md:col-span-5 bg-ivory-warm border-2 border-blush-mid rounded-xl p-gutter-xl vintage-card-shadow text-center">

                        <h3 class="font-script text-script-lg-mobile md:text-script-lg text-primary">
                            {{ $wedding->bride_name }}
                        </h3>

                        <p class="font-label text-label-sm text-primary mt-1">
                            Mempelai Wanita
                        </p>

                        <p class="font-body text-body-md text-on-surface mt-gutter-sm text-balance">
                            {{ $wedding->bride_parents }}
                        </p>

                        <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs italic">
                            {{ $wedding->bride_description ?? 'Dengan penuh kebahagiaan menyambut awal perjalanan baru bersama.' }}
                        </p>

                    </article>

                    <div class="md:col-span-1 flex justify-center">
                        <div
                            class="w-20 h-20 rounded-full bg-ivory-warm border-2 border-blush-deep flex items-center justify-center shadow-lg">
                            <span class="font-script text-script-lg-mobile md:text-script-lg text-primary">&amp;</span>
                        </div>
                    </div>

                    <article
                        class="md:col-span-5 bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-xl vintage-card-shadow text-center">

                        <h3 class="font-script text-script-lg-mobile md:text-script-lg text-primary">
                            {{ $wedding->groom_name }}
                        </h3>

                        <p class="font-label text-label-sm text-primary mt-1">
                            Mempelai Pria
                        </p>

                        <p class="font-body text-body-md text-on-surface mt-gutter-sm text-balance">
                            {{ $wedding->groom_parents }}
                        </p>

                        <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs italic">
                            {{ $wedding->groom_description ?? 'Dengan penuh kebahagiaan menyambut awal perjalanan baru bersama.' }}
                        </p>

                    </article>

                </div>
            </div>
        </section>

        <!-- 4. love story section -->
        <section id="love-story"
            class="relative bg-ivory-warm border-y border-outline-variant py-section px-gutter-md md:px-gutter-xl overflow-hidden">

            <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden"
                data-floral-count="22"></div>

            <div class="relative z-20 max-w-4xl mx-auto">

                <div class="text-center mb-gutter-xl">
                    <p class="font-label text-label-sm uppercase tracking-widest text-primary mb-1">
                        Storybook Timeline
                    </p>

                    <h2 class="font-headline text-display-lg-mobile md:text-display-lg text-primary">
                        Kisah Cinta Kami
                    </h2>
                </div>


                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

                    @forelse ($wedding->love_stories ?? [] as $story)
                        <article
                            class="bg-surface-container-lowest border border-blush-mid rounded-xl p-gutter-lg vintage-card-shadow flex flex-col gap-gutter-xs">

                            <span class="font-label text-label-sm text-primary">
                                {{ $story['year'] ?? '' }}
                            </span>

                            <h3 class="font-headline text-headline-md text-primary">
                                {{ $story['title'] ?? '' }}
                            </h3>

                            <p class="font-body text-body-md text-on-surface-variant">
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

        <!-- 5. countdown section -->
        <section id="countdown"
            class="relative bg-blush-soft border-y border-blush-mid py-section px-gutter-md md:px-gutter-xl overflow-hidden">

            <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden"
                data-floral-count="20"></div>

            <div class="relative z-20 max-w-4xl mx-auto text-center">

                <p class="font-label text-label-sm uppercase tracking-widest text-primary mb-1">
                    Save The Date
                </p>

                <h2 class="font-headline text-display-lg-mobile md:text-display-lg text-primary mb-gutter-xl">
                    Menuju Hari Bahagia
                </h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-gutter-md md:gap-gutter-lg max-w-3xl mx-auto">

                    <div class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-lg vintage-card-shadow">
                        <span
                            class="font-headline text-display-lg-mobile md:text-display-lg text-primary tabular-nums block"
                            id="cd-days">00</span>
                        <span class="font-label text-label-lg text-on-surface-variant mt-1 block">Hari</span>
                    </div>

                    <div class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-lg vintage-card-shadow">
                        <span
                            class="font-headline text-display-lg-mobile md:text-display-lg text-primary tabular-nums block"
                            id="cd-hours">00</span>
                        <span class="font-label text-label-lg text-on-surface-variant mt-1 block">Jam</span>
                    </div>

                    <div class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-lg vintage-card-shadow">
                        <span
                            class="font-headline text-display-lg-mobile md:text-display-lg text-primary tabular-nums block"
                            id="cd-mins">00</span>
                        <span class="font-label text-label-lg text-on-surface-variant mt-1 block">Menit</span>
                    </div>

                    <div class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-lg vintage-card-shadow">
                        <span
                            class="font-headline text-display-lg-mobile md:text-display-lg text-primary tabular-nums block"
                            id="cd-secs">00</span>
                        <span class="font-label text-label-lg text-on-surface-variant mt-1 block">Detik</span>
                    </div>

                </div>
            </div>
        </section>

        <!-- 6. wedding event details -->
        <section id="events"
            class="relative bg-surface-container px-gutter-md md:px-gutter-xl py-section overflow-hidden">

            <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden"
                data-floral-count="24"></div>

            <div class="relative z-20 max-w-5xl mx-auto">

                <div class="text-center mb-gutter-xl">
                    <p class="font-label text-label-sm uppercase tracking-widest text-primary mb-1">
                        Rangkaian Acara
                    </p>

                    <h2 class="font-headline text-display-lg-mobile md:text-display-lg text-primary">
                        Waktu &amp; Tempat Bahagia
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl mb-gutter-xl">

                    <!-- akad -->
                    <article
                        class="bg-ivory-warm border-2 border-blush-mid rounded-xl p-gutter-xl vintage-card-shadow text-center flex flex-col items-center gap-gutter-sm">

                        <h3 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary">
                            Akad Nikah
                        </h3>

                        <p class="font-label text-label-lg text-on-surface-variant">
                            {{ $akadDate->translatedFormat('l, d F Y') }}
                            · {{ $wedding->akad_start_time ?? '08.00' }} – {{ $wedding->akad_end_time ?? '10.00' }}
                            WIB
                        </p>

                        <p class="font-title text-title-lg text-primary mt-gutter-xs">
                            {{ $wedding->akad_venue }}
                        </p>

                        <p class="font-body text-body-md text-on-surface-variant text-balance">
                            {{ $wedding->akad_address }}
                        </p>

                        <a href="#map-preview"
                            class="mt-gutter-sm inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-blush-soft text-primary border border-blush-deep hover:bg-blush-mid transition-colors whitespace-nowrap">
                            <span class="material-symbols-outlined text-title-md"
                                aria-hidden="true">location_on</span>
                            <span class="font-label text-label-lg whitespace-nowrap">Lihat Lokasi</span>
                        </a>

                    </article>

                    <!-- resepsi -->
                    <article
                        class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-xl vintage-card-shadow text-center flex flex-col items-center gap-gutter-sm">

                        <h3 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary">
                            Resepsi Pernikahan
                        </h3>

                        <p class="font-label text-label-lg text-on-surface-variant">
                            {{ \Carbon\Carbon::parse($wedding->resepsi_date ?? $wedding->akad_date)->translatedFormat('l, d F Y') }}
                            · {{ $wedding->resepsi_start_time ?? '11.00' }} –
                            {{ $wedding->resepsi_end_time ?? '14.00' }} WIB
                        </p>

                        <p class="font-title text-title-lg text-primary mt-gutter-xs">
                            {{ $wedding->resepsi_venue ?? $wedding->akad_venue }}
                        </p>

                        <p class="font-body text-body-md text-on-surface-variant text-balance">
                            {{ $wedding->resepsi_address ?? $wedding->akad_address }}
                        </p>

                        <a href="#map-preview"
                            class="mt-gutter-sm inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-blush-soft text-primary border border-blush-deep hover:bg-blush-mid transition-colors whitespace-nowrap">
                            <span class="material-symbols-outlined text-title-md"
                                aria-hidden="true">location_on</span>
                            <span class="font-label text-label-lg whitespace-nowrap">Lihat Lokasi</span>
                        </a>

                    </article>

                </div>

                <!-- map preview -->
                <div id="map-preview"
                    class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-md max-w-3xl mx-auto vintage-card-shadow flex flex-col items-center gap-gutter-md">

                    <div class="relative w-full">

                        <iframe
                            src="https://maps.google.com/maps?q={{ urlencode(($wedding->akad_venue ?? '') . ' ' . ($wedding->akad_address ?? '')) }}&t=&z=15&ie=UTF8&iwloc=&output=embed"
                            width="100%" height="224"
                            class="w-full h-56 rounded-lg border border-outline-variant" style="border: 0;"
                            allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>

                        <div
                            class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-ivory-warm border border-blush-mid shadow-sm">
                            <span class="material-symbols-outlined text-primary text-label-lg"
                                aria-hidden="true">location_on</span>
                            <span class="font-label text-label-sm text-primary">Presisi Lokasi Venue</span>
                        </div>

                    </div>

                    <a href="{{ $akadMapsUrl }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-primary text-on-primary border border-primary-container shadow-lg hover:bg-primary-container transition-colors duration-state-change whitespace-nowrap">

                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">near_me</span>
                        <span class="font-label text-label-lg uppercase tracking-wider whitespace-nowrap">Buka Google
                            Maps</span>

                    </a>

                </div>
            </div>
        </section>

        <!-- 6b. attire guide and attendance notes -->
        <section id="dresscode"
            class="relative bg-blush-soft border-t border-blush-mid px-gutter-md md:px-gutter-xl py-section overflow-hidden">

            <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden"
                data-floral-count="20"></div>

            <div class="relative z-20 max-w-3xl mx-auto flex flex-col gap-gutter-lg">

                <article
                    class="bg-ivory-warm border-2 border-blush-mid rounded-xl p-gutter-lg md:p-gutter-xl vintage-card-shadow text-center flex flex-col items-center gap-gutter-sm">

                    <div class="flex items-center justify-center gap-gutter-sm">
                        <span class="h-px w-8 bg-blush-mid"></span>
                        <p class="font-label text-label-sm uppercase tracking-widest text-primary">Attire Guide</p>
                        <span class="h-px w-8 bg-blush-mid"></span>
                    </div>

                    <h2 class="font-headline italic text-headline-lg-mobile md:text-headline-lg text-primary">
                        Panduan Dresscode
                    </h2>

                    <p class="font-script text-script-lg-mobile md:text-script-lg text-tertiary -mt-2">
                        {{ $wedding->dresscode ?? 'Early Warm Pastel' }}
                    </p>

                    <p class="font-body text-body-md text-on-surface-variant text-balance max-w-md">
                        Kami mengundang Anda mengenakan busana bernuansa lembut &amp; elegan: Cream, Sage, Peach, atau
                        Beige.
                    </p>

                </article>

                <article
                    class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-lg vintage-card-shadow flex items-center gap-gutter-md">

                    <div
                        class="w-12 h-12 rounded-md bg-butter-soft border border-butter-mid flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-primary text-headline-md"
                            aria-hidden="true">schedule</span>
                    </div>

                    <div>
                        <h3 class="font-headline italic text-title-lg text-primary">
                            Ketentuan Kehadiran
                        </h3>

                        <p class="font-body text-body-md text-on-surface-variant text-pretty mt-0.5">
                            {{ $wedding->additional_notes ?? 'Demi kenyamanan bersama, tamu undangan diharapkan hadir tepat waktu sesuai sesi yang tertera.' }}
                        </p>
                    </div>

                </article>

            </div>
        </section>

   
        <!-- 7 and 8. rsvp and wedding wishes -->
        <section id="rsvp"
            class="relative bg-ivory-warm border-t border-outline-variant px-gutter-md md:px-gutter-xl py-section overflow-hidden">

            <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden"
                data-floral-count="24"></div>

            <div class="relative z-20 max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-start">

                <!-- RSVP Form -->
                <div
                    class="md:col-span-6 bg-surface-container-lowest border-2 border-blush-mid rounded-xl p-gutter-lg md:p-gutter-xl vintage-card-shadow">

                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary mb-gutter-md">
                        RSVP &amp; Doa Restu
                    </h2>

                    <form
                        id="rsvpForm"
                        action="{{ route('rsvp.store', ['weddingId' => $wedding->id]) }}"
                        method="POST"
                        class="flex flex-col gap-gutter-md">

                        @csrf

                        <!-- Nama Tamu -->
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-lg text-primary">
                                Nama
                            </span>

                            <input
                                id="rsvpName"
                                name="nama_tamu"
                                type="text"
                                value="{{ old('nama_tamu') }}"
                                required
                                maxlength="100"
                                placeholder="Nama Bapak/Ibu/Saudara/i"
                                class="w-full rounded-md border border-blush-mid bg-ivory-warm px-gutter-md py-3">
                        </label>

                        <!-- Status Kehadiran -->
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-lg text-primary">
                                Konfirmasi Kehadiran
                            </span>

                            <select
                                id="rsvpStatus"
                                name="status_kehadiran"
                                required
                                class="w-full rounded-md border border-blush-mid bg-ivory-warm px-gutter-md py-3">

                                <option value="hadir" {{ old('status_kehadiran', 'hadir') === 'hadir' ? 'selected' : '' }}>
                                    Ya, Saya Akan Hadir
                                </option>

                                <option value="tidak_hadir" {{ old('status_kehadiran') === 'tidak_hadir' ? 'selected' : '' }}>
                                    Maaf, Belum Bisa Hadir
                                </option>
                            </select>
                        </label>

                        <!-- Jumlah Tamu -->
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-lg text-primary">
                                Jumlah Kehadiran
                            </span>

                            <input
                                id="rsvpGuests"
                                name="jumlah_tamu"
                                type="number"
                                min="1"
                                max="5"
                                value="{{ old('jumlah_tamu', 1) }}"
                                required
                                class="w-full rounded-md border border-blush-mid bg-ivory-warm px-gutter-md py-3">
                        </label>

                        <!-- Ucapan -->
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-lg text-primary">
                                Ucapan dan Doa
                            </span>

                            <textarea
                                id="rsvpMessage"
                                name="ucapan"
                                rows="3"
                                required
                                maxlength="1000"
                                placeholder="Tuliskan doa hangat..."
                                class="w-full rounded-md border border-blush-mid bg-ivory-warm px-gutter-md py-3">{{ old('ucapan') }}</textarea>
                        </label>

                        <!-- Submit -->
                        <button
                            type="submit"
                            class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-primary text-on-primary border border-primary-container shadow-lg hover:bg-primary-container transition-colors">

                            <span class="material-symbols-outlined" aria-hidden="true">
                                send
                            </span>

                            <span class="font-label text-label-lg">
                                Kirim Konfirmasi
                            </span>
                        </button>

                        <!-- Success Message -->
                        @if (session('success'))
                            <p class="text-secondary text-sm" role="status">
                                {{ session('success') }}
                            </p>
                        @endif

                        <!-- Validation Error -->
                        @if ($errors->any())
                            <div class="text-red-600 text-sm" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                    </form>
                </div>

                <!-- Wedding Wishes -->
                <div
                    class="md:col-span-6 bg-blush-soft border-2 border-blush-mid rounded-xl p-gutter-lg md:p-gutter-xl vintage-card-shadow">

                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary mb-gutter-md">
                        Ucapan &amp; Doa Hangat
                    </h2>

                    <div id="wishesList" class="flex flex-col gap-gutter-md">

                        @forelse ($guestbooks as $guestbook)
                            <article
                                class="bg-ivory-warm border border-blush-mid rounded-lg p-gutter-md shadow-sm">

                                <div class="flex items-center gap-1.5 mb-gutter-xs">

                                    <span
                                        class="material-symbols-outlined text-blush-deep text-title-md"
                                        aria-hidden="true">
                                        local_florist
                                    </span>

                                    <span class="font-title text-title-md text-primary min-w-0">
                                        {{ $guestbook->nama_tamu }}
                                    </span>

                                </div>

                                <p class="font-body text-body-md text-on-surface-variant">
                                    {{ $guestbook->ucapan }}
                                </p>

                            </article>

                        @empty
                            <p class="font-body text-body-md text-on-surface-variant text-center">
                                Belum ada ucapan. Jadilah yang pertama mengirim doa!
                            </p>
                        @endforelse

                    </div>
                </div>

            </div>
        </section>


        <!-- 10. closing section -->
        <footer
            class="relative bg-blush-soft border-t border-blush-mid py-section px-gutter-md md:px-gutter-xl text-center overflow-hidden">

            <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden"
                data-floral-count="24"></div>

            <div class="relative z-20">

                <p class="font-headline italic text-headline-lg-mobile md:text-headline-lg text-primary">
                    Terima Kasih Telah Menjadi Bagian dari Cerita Kami
                </p>

                <p class="font-script text-script-xl-mobile md:text-script-xl text-primary mt-gutter-md">
                    {{ $wedding->bride_nickname }} &amp; {{ $wedding->groom_nickname }}
                </p>

                <p class="font-label text-label-lg text-primary mt-gutter-xs">
                    {{ $akadDate->translatedFormat('d F Y') }} · Undang.in
                </p>

            </div>
        </footer>

    </main>

    <script>
        // render dekorasi bunga pada setiap section
        (function() {
            var palettes = [{
                    petal: '#E3B8C0',
                    inner: '#9E5A68',
                    center: '#DFC896'
                },
                {
                    petal: '#F7EED7',
                    inner: '#DFC896',
                    center: '#6D2E46'
                },
                {
                    petal: '#EAD4D8',
                    inner: '#B87A86',
                    center: '#DFC896'
                },
                {
                    petal: '#DFB49F',
                    inner: '#C88A94',
                    center: '#521830'
                },
                {
                    petal: '#F7E6E8',
                    inner: '#E3B8C0',
                    center: '#9E5A68'
                }
            ];

            var seed = 42;

            function rand() {
                seed = (seed * 1664525 + 1013904223) % 4294967296;
                return seed / 4294967296;
            }

            function makeFlowerSVG(size, pal, rot) {
                return '<svg width="' + size + '" height="' + size +
                    '" viewBox="0 0 60 60" fill="none" style="transform:rotate(' + rot + 'deg)">' +
                    '<ellipse cx="14" cy="44" rx="10" ry="5" transform="rotate(-35 14 44)" fill="#A3B899" opacity="0.88"/>' +
                    '<ellipse cx="46" cy="44" rx="10" ry="5" transform="rotate(35 46 44)" fill="#8FA382" opacity="0.85"/>' +
                    '<circle cx="30" cy="14" r="10" fill="' + pal.petal + '"/>' +
                    '<circle cx="45" cy="25" r="10" fill="' + pal.petal + '"/>' +
                    '<circle cx="40" cy="42" r="10" fill="' + pal.petal + '"/>' +
                    '<circle cx="20" cy="42" r="10" fill="' + pal.petal + '"/>' +
                    '<circle cx="15" cy="25" r="10" fill="' + pal.petal + '"/>' +
                    '<circle cx="30" cy="29" r="9" fill="' + pal.inner + '" opacity="0.75"/>' +
                    '<circle cx="30" cy="29" r="4.5" fill="' + pal.center + '"/>' +
                    '</svg>';
            }

            document.querySelectorAll('.floral-garden-layer').forEach(function(layer) {
                var count = parseInt(layer.getAttribute('data-floral-count') || '20', 10);
                var html = '';

                for (var i = 0; i < count; i++) {
                    var pal = palettes[i % palettes.length];
                    var size = Math.round(32 + rand() * 42);
                    var rot = Math.round(rand() * 360);
                    var edge = i % 4;

                    var x;
                    var y;

                    if (edge === 0) {
                        x = -2 + rand() * 14;
                        y = rand() * 92;
                    } else if (edge === 1) {
                        x = 84 + rand() * 14;
                        y = rand() * 92;
                    } else if (edge === 2) {
                        x = rand() * 92;
                        y = -3 + rand() * 12;
                    } else {
                        x = rand() * 92;
                        y = 84 + rand() * 12;
                    }

                    html += '<div data-flower="true" style="position:absolute;left:' + x.toFixed(1) + '%;top:' +
                        y.toFixed(1) + '%;opacity:0.92;">' +
                        makeFlowerSVG(size, pal, rot) +
                        '</div>';
                }

                layer.innerHTML = html;
            });
        })();

        // countdown pernikahan
        (function() {
            const dateString = @json($akadDate->format('Y-m-d'));
            const timeString = @json($wedding->akad_start_time ?? '08:00:00');

            const normalizedTime = timeString.length === 5 ?
                timeString + ':00' :
                timeString;

            const target = new Date(
                `${dateString}T${normalizedTime}+07:00`
            ).getTime();

            const daysElement = document.getElementById('cd-days');
            const hoursElement = document.getElementById('cd-hours');
            const minsElement = document.getElementById('cd-mins');
            const secsElement = document.getElementById('cd-secs');

            function tick() {
                const diff = Math.max(0, target - Date.now());

                daysElement.textContent = String(
                    Math.floor(diff / 86400000)
                ).padStart(2, '0');

                hoursElement.textContent = String(
                    Math.floor((diff % 86400000) / 3600000)
                ).padStart(2, '0');

                minsElement.textContent = String(
                    Math.floor((diff % 3600000) / 60000)
                ).padStart(2, '0');

                secsElement.textContent = String(
                    Math.floor((diff % 60000) / 1000)
                ).padStart(2, '0');
            }

            tick();
            setInterval(tick, 1000);
        })();


            
        // Mengatur jumlah tamu berdasarkan status kehadiran
        (function() {
            const status = document.getElementById('rsvpStatus');
            const jumlah = document.getElementById('rsvpGuests');

            if (!status || !jumlah) return;

            function aturJumlahTamu() {
                if (status.value === 'tidak_hadir') {
                    jumlah.value = 0;
                    jumlah.disabled = true;
                    jumlah.required = false;
                } else {
                    if (Number(jumlah.value) < 1) {
                        jumlah.value = 1;
                    }

                    jumlah.disabled = false;
                    jumlah.required = true;
                }
            }

            status.addEventListener('change', aturJumlahTamu);

            aturJumlahTamu();
        })();


    </script>

</body>

</html>
