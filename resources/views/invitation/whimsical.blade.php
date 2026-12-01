<!DOCTYPE html><html lang="id" class="scroll-smooth"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Wedding of {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }} — Undang.in</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'primary': '#521830', 'on-primary': '#FFFFFF', 'primary-container': '#6D2E46', 'on-primary-container': '#FFECF0',
        'secondary': '#516445', 'on-secondary': '#FFFFFF', 'secondary-container': '#CEE4BD', 'on-secondary-container': '#24351A',
        'tertiary': '#844F59', 'on-tertiary': '#FFFFFF', 'tertiary-container': '#FFD9DE', 'on-tertiary-container': '#350E17',
        'error': '#BA1A1A', 'on-error': '#FFFFFF', 'error-container': '#FFDAD6', 'on-error-container': '#93000A',
        'background': '#FFF8F4', 'on-background': '#221A12', 'surface': '#FFF8F4', 'surface-dim': '#E7D7C9',
        'surface-bright': '#FFF8F4', 'surface-container-lowest': '#FFFFFF', 'surface-container-low': '#FFF1E5',
        'surface-container': '#FBEBDD', 'surface-container-high': '#F5E6D7', 'surface-container-highest': '#EFE0D2',
        'on-surface': '#221A12', 'surface-variant': '#F3DDE2', 'on-surface-variant': '#524347', 'outline': '#847377',
        'outline-variant': '#D6C1C6', 'blush-soft': '#F7E6E8', 'blush-mid': '#E3B8C0', 'blush-deep': '#9E5A68',
        'butter-soft': '#F7EED7', 'butter-mid': '#DFC896', 'peach-soft': '#F6E5DC', 'peach-mid': '#DFB49F',
        'lilac-soft': '#EFE7F3', 'lilac-mid': '#C4B0CC', 'sage-soft': '#E7EFE2', 'sage-mid': '#A3B899',
        'sky-soft': '#EAF0F5', 'sky-mid': '#B6C6D4', 'ivory-warm': '#FDF9F3',
      },
      borderRadius: { 'sm': '6px', 'DEFAULT': '12px', 'md': '16px', 'lg': '24px', 'xl': '36px', 'full': '9999px' },
      spacing: { 'gutter-xs': '4px', 'gutter-sm': '8px', 'gutter-md': '16px', 'gutter-lg': '24px', 'gutter-xl': '32px', 'section': '56px', 'page-margin': '20px' },
      fontFamily: { 'script': ['"Great Vibes"', 'cursive'], 'display': ['"Cormorant Garamond"', 'serif'], 'headline': ['"Cormorant Garamond"', 'serif'], 'title': ['"Cormorant Garamond"', 'serif'], 'body': ['"Cormorant Garamond"', 'serif'], 'label': ['"Cormorant Garamond"', 'serif'] },
      fontSize: {
        'script-xl': ['64px', { lineHeight: '74px', letterSpacing: '0px', fontWeight: '400' }], 'script-xl-mobile': ['32px', { lineHeight: '40px', letterSpacing: '0px', fontWeight: '400' }], 'script-lg': ['44px', { lineHeight: '54px', letterSpacing: '0px', fontWeight: '400' }], 'script-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '0px', fontWeight: '400' }],
        'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.5px', fontWeight: '600' }], 'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '600' }], 'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.25px', fontWeight: '600' }], 'headline-lg-mobile': ['26px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '600' }], 'headline-md': ['26px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '600' }], 'title-lg': ['22px', { lineHeight: '28px', letterSpacing: '0.2px', fontWeight: '700' }], 'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0.25px', fontWeight: '700' }], 'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0.1px', fontWeight: '500' }], 'body-md': ['15px', { lineHeight: '23px', letterSpacing: '0.1px', fontWeight: '500' }], 'label-lg': ['15px', { lineHeight: '20px', letterSpacing: '0.5px', fontWeight: '700' }], 'label-sm': ['13px', { lineHeight: '17px', letterSpacing: '0.5px', fontWeight: '700' }]
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400;1,600&amp;family=Great+Vibes&amp;family=PT+Sans:wght@400;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    .paper-texture { background-image: radial-gradient(circle at 12% 14%, rgba(227, 184, 192, 0.35) 0%, transparent 40%), radial-gradient(circle at 88% 28%, rgba(223, 200, 150, 0.32) 0%, transparent 38%), radial-gradient(circle at 18% 66%, rgba(196, 176, 204, 0.28) 0%, transparent 42%), radial-gradient(circle at 85% 84%, rgba(163, 184, 153, 0.32) 0%, transparent 42%); }
    .vintage-card-shadow { box-shadow: 0 16px 38px -10px rgba(82, 24, 48, 0.14), 0 4px 12px -4px rgba(81, 100, 69, 0.10); }
    .floral-arch-frame { border-radius: 9999px 9999px 36px 36px; }
  </style>
</head>
<body class="bg-surface text-on-surface font-body antialiased overflow-x-hidden paper-texture">

  <!-- Sticky Botanical Top Navigation -->
  <header class="sticky top-0 z-40 bg-ivory-warm border-b border-blush-mid px-gutter-lg md:px-gutter-xl py-3">
    <nav class="max-w-5xl mx-auto flex items-center justify-between gap-gutter-md" aria-label="Navigasi Undangan">
      <a href="#cover" class="font-script text-script-lg-mobile text-primary whitespace-nowrap" data-design-text-token="script-lg-mobile">
        {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}
      </a>
      <div class="hidden md:flex items-center gap-gutter-lg">
        <a href="#couple" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">Mempelai</a>
        <a href="#love-story" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">Kisah</a>
        <a href="#events" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">Acara</a>
        <a href="#rsvp" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">RSVP</a>
      </div>
      <span class="px-3 py-1 rounded-full bg-butter-soft border border-butter-mid font-label text-label-sm text-primary whitespace-nowrap" data-design-text-token="label-sm">
        Undang.in
      </span>
    </nav>
  </header>

  <main class="min-h-[1024px] w-full overflow-x-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- 1. WEDDING INVITATION COVER -->
    <section id="cover" class="relative min-h-[1024px] flex items-center justify-center px-gutter-md md:px-gutter-xl py-section bg-blush-soft overflow-hidden" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden" data-floral-count="42"></div>

      <div class="relative z-20 max-w-2xl w-full bg-ivory-warm border-2 border-blush-deep rounded-xl p-gutter-md md:p-gutter-xl vintage-card-shadow">
        <div class="border border-butter-mid rounded-lg px-gutter-md md:px-gutter-xl py-gutter-xl md:py-section text-center flex flex-col items-center gap-gutter-md bg-surface-container-lowest">
          <div class="inline-flex items-center gap-gutter-sm px-gutter-md py-1.5 rounded-full bg-blush-soft border border-blush-mid">
            <span class="material-symbols-outlined text-primary text-title-md" aria-hidden="true">auto_awesome</span>
            <span class="font-label text-label-sm uppercase tracking-widest text-primary whitespace-nowrap" data-design-text-token="label-sm">Undangan Pernikahan</span>
            <span class="material-symbols-outlined text-primary text-title-md" aria-hidden="true">auto_awesome</span>
          </div>

          <p class="font-headline italic text-headline-md text-secondary mt-gutter-xs" data-design-text-token="headline-md">
            The Wedding of
          </p>

          <h1 class="font-script text-script-xl-mobile md:text-script-xl text-primary leading-tight" data-design-text-token="script-xl">
            {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}
          </h1>

          <div class="px-gutter-xl py-2 rounded-full bg-butter-soft border border-butter-mid">
            <p class="font-headline text-title-lg text-primary tracking-wider whitespace-nowrap" data-design-text-token="title-lg">
              {{ $wedding->wedding_date }}
            </p>
          </div>

          <div class="max-w-md w-full bg-surface-container-low border border-butter-mid rounded-lg px-gutter-lg py-gutter-md mt-gutter-xs">
            <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
              Kepada Yth. Bapak/Ibu/Saudara/i
            </p>
            <p class="font-headline text-headline-md text-primary mt-1" data-design-text-token="headline-md">
              Tamu Terhormat
            </p>
          </div>

          <a href="#hero" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="mt-gutter-sm inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-primary text-on-primary border border-primary-container shadow-lg hover:bg-primary-container transition-colors duration-state-change whitespace-nowrap">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
            <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Buka Undangan</span>
          </a>
        </div>
      </div>
    </section>

    <!-- 2. HERO SECTION -->
    <section id="hero" class="relative bg-ivory-warm border-t border-outline-variant px-gutter-md md:px-gutter-xl py-section overflow-hidden">
      <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden" data-floral-count="28"></div>
      <div class="relative z-20 max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-center">
        <div class="md:col-span-5 relative">
          <div class="p-3 bg-blush-soft border-2 border-blush-deep floral-arch-frame vintage-card-shadow">
            <!-- FOTO DI GANTI KE LINK YANG PASTI MUNCUL -->
            <img src="https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1000&auto=format&fit=crop" alt="Foto {{ $wedding->bride_nickname }} dan {{ $wedding->groom_nickname }}" class="w-full h-96 md:h-[460px] object-cover floral-arch-frame border-2 border-ivory-warm">
          </div>
        </div>

        <div class="md:col-span-7 flex flex-col items-start gap-gutter-md md:pl-gutter-lg min-w-0">
          <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-surface-container-low border border-butter-mid">
            <span class="material-symbols-outlined text-primary text-title-md" aria-hidden="true">local_florist</span>
            <span class="font-label text-label-sm uppercase tracking-widest text-primary whitespace-nowrap" data-design-text-token="label-sm">We are getting married!</span>
          </div>

          <h2 class="font-script text-script-xl-mobile md:text-script-xl text-primary min-w-0" data-design-text-token="script-xl">
            {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}
          </h2>

          <p class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance" data-design-text-token="headline-lg">
            Minggu, {{ $wedding->wedding_date }} · Jakarta
          </p>

          <div class="bg-surface-container-lowest border border-blush-mid rounded-xl p-gutter-lg shadow-sm max-w-lg">
            <p class="font-body text-body-md text-on-surface-variant text-pretty" data-design-text-token="body-md">
              Di antara mekarnya bunga taman dan hangatnya doa orang-orang terkasih, kami mengundang Bapak/Ibu/Saudara/i untuk menyaksikan janji suci kami menuju kehidupan baru bersama selamanya.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. COUPLE INTRODUCTION -->
    <section id="couple" class="relative bg-surface-container border-t border-butter-mid px-gutter-md md:px-gutter-xl py-section overflow-hidden">
      <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden" data-floral-count="28"></div>
      <div class="relative z-20 max-w-5xl mx-auto">
        <div class="text-center mb-gutter-xl">
          <p class="font-label text-label-sm uppercase tracking-widest text-primary mb-1" data-design-text-token="label-sm">Mempelai Berbahagia</p>
          <h2 class="font-headline text-display-lg-mobile md:text-display-lg text-primary" data-design-text-token="display-lg">Dua Hati Satu Cerita</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-11 gap-gutter-lg items-center">
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="md:col-span-5 bg-ivory-warm border-2 border-blush-mid rounded-xl p-gutter-xl vintage-card-shadow text-center">
            <h3 class="font-script text-script-lg-mobile md:text-script-lg text-primary" data-design-text-token="script-lg">{{ $wedding->bride_fullname }}</h3>
            <p class="font-label text-label-sm text-primary mt-1" data-design-text-token="label-sm">Mempelai Wanita</p>
            <p class="font-body text-body-md text-on-surface mt-gutter-sm text-balance" data-design-text-token="body-md">
              {{ $wedding->bride_parents }}
            </p>
            <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs italic" data-design-text-token="body-md">
              Pecinta taman botani, ilustrasi cat air, dan sore hari yang tenang bersama secangkir teh melati.
            </p>
          </article>

          <div class="md:col-span-1 flex justify-center">
            <div class="w-20 h-20 rounded-full bg-ivory-warm border-2 border-blush-deep flex items-center justify-center shadow-lg">
              <span class="font-script text-script-lg-mobile md:text-script-lg text-primary" data-design-text-token="script-lg">&amp;</span>
            </div>
          </div>

          <article data-component-id="card-elevated-groom" data-component-type="card" data-component-variant="elevated" class="md:col-span-5 bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-xl vintage-card-shadow text-center">
            <h3 class="font-script text-script-lg-mobile md:text-script-lg text-primary" data-design-text-token="script-lg">{{ $wedding->groom_fullname }}</h3>
            <p class="font-label text-label-sm text-primary mt-1" data-design-text-token="label-sm">Mempelai Pria</p>
            <p class="font-body text-body-md text-on-surface mt-gutter-sm text-balance" data-design-text-token="body-md">
              {{ $wedding->groom_parents }}
            </p>
            <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs italic" data-design-text-token="body-md">
              Arsitek ruang hijau yang percaya bahwa rumah terindah selalu dibangun dengan tawa dan kesabaran.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- 4. LOVE STORY SECTION -->
    <section id="love-story" class="relative bg-ivory-warm border-y border-outline-variant py-section px-gutter-md md:px-gutter-xl overflow-hidden">
      <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden" data-floral-count="22"></div>
      <div class="relative z-20 max-w-4xl mx-auto">
        <div class="text-center mb-gutter-xl">
          <p class="font-label text-label-sm uppercase tracking-widest text-primary mb-1" data-design-text-token="label-sm">Storybook Timeline</p>
          <h2 class="font-headline text-display-lg-mobile md:text-display-lg text-primary" data-design-text-token="display-lg">Kisah Cinta Kami</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
          <article class="bg-surface-container-lowest border border-blush-mid rounded-xl p-gutter-lg vintage-card-shadow flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-primary" data-design-text-token="label-sm">September 2022</span>
            <h3 class="font-headline text-headline-md text-primary" data-design-text-token="headline-md">Awal Bertemu</h3>
            <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
              Kami bertemu di pameran buku botani di Taman Menteng. Satu buku ilustrasi bunga yang sama mengawali obrolan panjang hingga senja.
            </p>
          </article>

          <article class="bg-surface-container-low border border-butter-mid rounded-xl p-gutter-lg vintage-card-shadow flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-primary" data-design-text-token="label-sm">Mei 2024</span>
            <h3 class="font-headline text-headline-md text-primary" data-design-text-token="headline-md">Menjalin Cerita</h3>
            <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
              Dari perjalanan akhir pekan ke kebun raya hingga merawat tanaman kecil di balkon, kami belajar tumbuh bersama dalam setiap musim.
            </p>
          </article>

          <article class="bg-blush-soft border border-blush-mid rounded-xl p-gutter-lg vintage-card-shadow flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-primary" data-design-text-token="label-sm">{{ $wedding->wedding_date }}</span>
            <h3 class="font-headline text-headline-md text-primary" data-design-text-token="headline-md">Menuju Selamanya</h3>
            <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
              Dengan restu kedua keluarga, kami berjanji mengikat cinta suci di hadapan Tuhan dan seluruh sahabat terkasih.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- 5. COUNTDOWN SECTION -->
    <section id="countdown" class="relative bg-blush-soft border-y border-blush-mid py-section px-gutter-md md:px-gutter-xl overflow-hidden">
      <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden" data-floral-count="20"></div>
      <div class="relative z-20 max-w-4xl mx-auto text-center">
        <p class="font-label text-label-sm uppercase tracking-widest text-primary mb-1" data-design-text-token="label-sm">Save The Date</p>
        <h2 class="font-headline text-display-lg-mobile md:text-display-lg text-primary mb-gutter-xl" data-design-text-token="display-lg">
          Menuju Hari Bahagia
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-gutter-md md:gap-gutter-lg max-w-3xl mx-auto">
          <div class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-lg vintage-card-shadow">
            <span class="font-headline text-display-lg-mobile md:text-display-lg text-primary tabular-nums block" id="cd-days" data-design-text-token="display-lg">208</span>
            <span class="font-label text-label-lg text-on-surface-variant mt-1 block" data-design-text-token="label-lg">Hari</span>
          </div>
          <div class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-lg vintage-card-shadow">
            <span class="font-headline text-display-lg-mobile md:text-display-lg text-primary tabular-nums block" id="cd-hours" data-design-text-token="display-lg">09</span>
            <span class="font-label text-label-lg text-on-surface-variant mt-1 block" data-design-text-token="label-lg">Jam</span>
          </div>
          <div class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-lg vintage-card-shadow">
            <span class="font-headline text-display-lg-mobile md:text-display-lg text-primary tabular-nums block" id="cd-mins" data-design-text-token="display-lg">17</span>
            <span class="font-label text-label-lg text-on-surface-variant mt-1 block" data-design-text-token="label-lg">Menit</span>
          </div>
          <div class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-lg vintage-card-shadow">
            <span class="font-headline text-display-lg-mobile md:text-display-lg text-primary tabular-nums block" id="cd-secs" data-design-text-token="display-lg">50</span>
            <span class="font-label text-label-lg text-on-surface-variant mt-1 block" data-design-text-token="label-lg">Detik</span>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. WEDDING EVENT DETAILS -->
    <section id="events" class="relative bg-surface-container px-gutter-md md:px-gutter-xl py-section overflow-hidden">
      <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden" data-floral-count="24"></div>
      <div class="relative z-20 max-w-5xl mx-auto">
        <div class="text-center mb-gutter-xl">
          <p class="font-label text-label-sm uppercase tracking-widest text-primary mb-1" data-design-text-token="label-sm">Rangkaian Acara</p>
          <h2 class="font-headline text-display-lg-mobile md:text-display-lg text-primary" data-design-text-token="display-lg">Waktu &amp; Tempat Bahagia</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl mb-gutter-xl">
          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-ivory-warm border-2 border-blush-mid rounded-xl p-gutter-xl vintage-card-shadow text-center flex flex-col items-center gap-gutter-sm">
            <h3 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary" data-design-text-token="headline-lg">Akad Nikah</h3>
            <p class="font-label text-label-lg text-on-surface-variant" data-design-text-token="label-lg">Minggu, {{ $wedding->wedding_date }} · {{ $wedding->akad_time }}</p>
            <p class="font-title text-title-lg text-primary mt-gutter-xs" data-design-text-token="title-lg">{{ $wedding->location_name }}</p>
            <p class="font-body text-body-md text-on-surface-variant text-balance" data-design-text-token="body-md">{{ $wedding->location_address }}</p>
            <a href="#map-preview" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="mt-gutter-sm inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-blush-soft text-primary border border-blush-deep hover:bg-blush-mid transition-colors whitespace-nowrap">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
              <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Lihat Lokasi</span>
            </a>
          </article>

          <article data-component-id="card-action-resepsi" data-component-type="card" data-component-variant="action" class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-xl vintage-card-shadow text-center flex flex-col items-center gap-gutter-sm">
            <h3 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary" data-design-text-token="headline-lg">Resepsi Pernikahan</h3>
            <p class="font-label text-label-lg text-on-surface-variant" data-design-text-token="label-lg">Minggu, {{ $wedding->wedding_date }} · {{ $wedding->resepsi_time }}</p>
            <p class="font-title text-title-lg text-primary mt-gutter-xs" data-design-text-token="title-lg">{{ $wedding->location_name }}</p>
            <p class="font-body text-body-md text-on-surface-variant text-balance" data-design-text-token="body-md">{{ $wedding->location_address }}</p>
            <a href="#map-preview" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="mt-gutter-sm inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-blush-soft text-primary border border-blush-deep hover:bg-blush-mid transition-colors whitespace-nowrap">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
              <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Lihat Lokasi</span>
            </a>
          </article>
        </div>

        <div id="map-preview" class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-md max-w-3xl mx-auto vintage-card-shadow flex flex-col items-center gap-gutter-md">
          <div class="relative w-full">
            <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=1000&auto=format&fit=crop" alt="Peta lokasi {{ $wedding->location_name }}" class="w-full h-56 object-cover rounded-lg border border-outline-variant">
            <div class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-ivory-warm border border-blush-mid shadow-sm">
              <span class="material-symbols-outlined text-primary text-label-lg" aria-hidden="true">location_on</span>
              <span class="font-label text-label-sm text-primary" data-design-text-token="label-sm">Presisi Lokasi Venue</span>
            </div>
          </div>
          <a href="{{ $wedding->maps_link }}" target="_blank" rel="noopener noreferrer" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-primary text-on-primary border border-primary-container shadow-lg hover:bg-primary-container transition-colors duration-state-change whitespace-nowrap">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">near_me</span>
            <span class="font-label text-label-lg uppercase tracking-wider whitespace-nowrap" data-design-text-token="label-lg">Buka Google Maps</span>
          </a>
        </div>
      </div>
    </section>

    <!-- 6B. ATTIRE GUIDE & KETENTUAN KEHADIRAN -->
    <section id="dresscode" class="relative bg-blush-soft border-t border-blush-mid px-gutter-md md:px-gutter-xl py-section overflow-hidden">
      <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden" data-floral-count="20"></div>
      <div class="relative z-20 max-w-3xl mx-auto flex flex-col gap-gutter-lg">
        <article class="bg-ivory-warm border-2 border-blush-mid rounded-xl p-gutter-lg md:p-gutter-xl vintage-card-shadow text-center flex flex-col items-center gap-gutter-sm">
          <div class="flex items-center justify-center gap-gutter-sm">
            <span class="h-px w-8 bg-blush-mid"></span>
            <p class="font-label text-label-sm uppercase tracking-widest text-primary" data-design-text-token="label-sm">Attire Guide</p>
            <span class="h-px w-8 bg-blush-mid"></span>
          </div>
          <h2 class="font-headline italic text-headline-lg-mobile md:text-headline-lg text-primary" data-design-text-token="headline-lg">
            Panduan Dresscode
          </h2>
          <p class="font-script text-script-lg-mobile md:text-script-lg text-tertiary -mt-2" data-design-text-token="script-lg">
            {{ $wedding->dresscode }}
          </p>
          <p class="font-body text-body-md text-on-surface-variant text-balance max-w-md" data-design-text-token="body-md">
            Kami mengundang Anda mengenakan busana bernuansa lembut &amp; elegan: Cream, Sage, Peach, atau Beige.
          </p>
        </article>

        <article class="bg-ivory-warm border-2 border-butter-mid rounded-xl p-gutter-lg vintage-card-shadow flex items-center gap-gutter-md">
          <div class="w-12 h-12 rounded-md bg-butter-soft border border-butter-mid flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-primary text-headline-md" aria-hidden="true">schedule</span>
          </div>
          <div>
            <h3 class="font-headline italic text-title-lg text-primary" data-design-text-token="title-lg">Ketentuan Kehadiran</h3>
            <p class="font-body text-body-md text-on-surface-variant text-pretty mt-0.5" data-design-text-token="body-md">
              Demi kenyamanan bersama, tamu undangan diharapkan hadir tepat waktu sesuai sesi yang tertera.
            </p>
          </div>
        </article>
      </div>
    </section>

    <!-- 7 & 8. RSVP + WEDDING WISHES (HANYA UCAPAN, TANPA HADIR) -->
    <section id="rsvp" class="relative bg-ivory-warm border-t border-outline-variant px-gutter-md md:px-gutter-xl py-section overflow-hidden">
      <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden" data-floral-count="24"></div>
      <div class="relative z-20 max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-start">
        <div class="md:col-span-6 bg-surface-container-lowest border-2 border-blush-mid rounded-xl p-gutter-lg md:p-gutter-xl vintage-card-shadow">
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary mb-gutter-md" data-design-text-token="headline-lg">RSVP &amp; Doa Restu</h2>
          <form id="rsvpForm" class="flex flex-col gap-gutter-md">
            <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-primary" data-design-text-token="label-lg">Nama</span>
              <input id="rsvpName" type="text" required placeholder="Nama Bapak/Ibu/Saudara/i" class="w-full rounded-md border border-blush-mid bg-ivory-warm px-gutter-md py-3 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
            </label>
            <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-primary" data-design-text-token="label-lg">Jumlah Kehadiran</span>
              <input id="rsvpGuests" type="number" min="1" max="5" value="2" required class="w-full rounded-md border border-blush-mid bg-ivory-warm px-gutter-md py-3 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
            </label>
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-primary" data-design-text-token="label-lg">Konfirmasi Kehadiran</span>
              <select id="rsvpStatus" class="w-full rounded-md border border-blush-mid bg-ivory-warm px-gutter-md py-3 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="Hadir">Ya, Saya Akan Hadir</option>
                <option value="Berhalangan">Maaf, Belum Bisa Hadir</option>
              </select>
            </label>
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-primary" data-design-text-token="label-lg">Ucapan dan Doa</span>
              <textarea id="rsvpMessage" rows="3" required placeholder="Tuliskan doa hangat untuk {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}..." class="w-full rounded-md border border-blush-mid bg-ivory-warm px-gutter-md py-3 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary"></textarea>
            </label>
            <button type="submit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-primary text-on-primary shadow-md hover:bg-primary-container transition-colors whitespace-nowrap">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
              <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Kirim Konfirmasi</span>
            </button>
            <p id="rsvpSuccess" class="hidden font-body text-body-md text-secondary" role="status">Terima kasih! Konfirmasi Anda telah tersimpan.</p>
          </form>
        </div>

        <div class="md:col-span-6 bg-blush-soft border-2 border-blush-mid rounded-xl p-gutter-lg md:p-gutter-xl vintage-card-shadow">
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary mb-gutter-md" data-design-text-token="headline-lg">Ucapan &amp; Doa Hangat</h2>
          <div id="wishesList" class="flex flex-col gap-gutter-md">
            <article class="bg-ivory-warm border border-blush-mid rounded-lg p-gutter-md shadow-sm">
              <div class="flex items-center gap-1.5 mb-gutter-xs">
                <span class="material-symbols-outlined text-blush-deep text-title-md" aria-hidden="true">local_florist</span>
                <span class="font-title text-title-md text-primary min-w-0">Nadia Larasati</span>
              </div>
              <p class="font-body text-body-md text-on-surface-variant">Selamat menempuh hidup baru {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}! Semoga taman cinta kalian selalu mekar indah dan penuh berkah selamanya.</p>
            </article>
            <article class="bg-surface-container-low border border-butter-mid rounded-lg p-gutter-md shadow-sm">
              <div class="flex items-center gap-1.5 mb-gutter-xs">
                <span class="material-symbols-outlined text-blush-deep text-title-md" aria-hidden="true">local_florist</span>
                <span class="font-title text-title-md text-primary min-w-0">Dimas &amp; Clara</span>
              </div>
              <p class="font-body text-body-md text-on-surface-variant">Turut berbahagia untuk kalian berdua! Sampai jumpa di Plataran Menteng tanggal 20 Juni nanti.</p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- 10. CLOSING SECTION -->
    <footer class="relative bg-blush-soft border-t border-blush-mid py-section px-gutter-md md:px-gutter-xl text-center overflow-hidden">
      <div class="floral-garden-layer absolute inset-0 pointer-events-none z-10 overflow-hidden" data-floral-count="24"></div>
      <div class="relative z-20">
        <p class="font-headline italic text-headline-lg-mobile md:text-headline-lg text-primary" data-design-text-token="headline-lg">
          Terima Kasih Telah Menjadi Bagian dari Cerita Kami
        </p>
        <p class="font-script text-script-xl-mobile md:text-script-xl text-primary mt-gutter-md" data-design-text-token="script-xl">
          {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}
        </p>
        <p class="font-label text-label-lg text-primary mt-gutter-xs" data-design-text-token="label-lg">
          {{ $wedding->wedding_date }} · Undang.in
        </p>
      </div>
    </footer>
  </main>

  <script>
    // Render 200+ elegant vintage botanical flowers across section borders & corners
    (function () {
      var palettes = [
        { petal: '#E3B8C0', inner: '#9E5A68', center: '#DFC896' },
        { petal: '#F7EED7', inner: '#DFC896', center: '#6D2E46' },
        { petal: '#EAD4D8', inner: '#B87A86', center: '#DFC896' },
        { petal: '#DFB49F', inner: '#C88A94', center: '#521830' },
        { petal: '#F7E6E8', inner: '#E3B8C0', center: '#9E5A68' }
      ];
      var seed = 42;
      function rand() {
        seed = (seed * 1664525 + 1013904223) % 4294967296;
        return seed / 4294967296;
      }
      function makeFlowerSVG(size, pal, rot) {
        return '<svg width="' + size + '" height="' + size + '" viewBox="0 0 60 60" fill="none" style="transform:rotate(' + rot + 'deg)">' +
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
      document.querySelectorAll('.floral-garden-layer').forEach(function (layer) {
        var count = parseInt(layer.getAttribute('data-floral-count') || '20', 10);
        var html = '';
        for (var i = 0; i < count; i++) {
          var pal = palettes[i % palettes.length];
          var size = Math.round(32 + rand() * 42);
          var rot = Math.round(rand() * 360);
          var edge = i % 4;
          var x, y;
          if (edge === 0) { x = -2 + rand() * 14; y = rand() * 92; }
          else if (edge === 1) { x = 84 + rand() * 14; y = rand() * 92; }
          else if (edge === 2) { x = rand() * 92; y = -3 + rand() * 12; }
          else { x = rand() * 92; y = 84 + rand() * 12; }
          html += '<div data-flower="true" style="position:absolute;left:' + x.toFixed(1) + '%;top:' + y.toFixed(1) + '%;opacity:0.92;">' + makeFlowerSVG(size, pal, rot) + '</div>';
        }
        layer.innerHTML = html;
      });
    })();

    (function () {
      var target = new Date('2027-06-20T08:00:00+07:00').getTime();
      function tick() {
        var diff = Math.max(0, target - Date.now());
        document.getElementById('cd-days').textContent = String(Math.floor(diff / 86400000)).padStart(2, '0');
        document.getElementById('cd-hours').textContent = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
        document.getElementById('cd-mins').textContent = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
        document.getElementById('cd-secs').textContent = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
      }
      tick();
      setInterval(tick, 1000);
    })();
    document.getElementById('rsvpForm').addEventListener('submit', function (e) {
      e.preventDefault();
      var name = document.getElementById('rsvpName').value.trim();
      var msg = document.getElementById('rsvpMessage').value.trim();
      if (!name || !msg) return;
      var card = document.createElement('article');
      card.className = 'bg-ivory-warm border border-blush-mid rounded-lg p-gutter-md shadow-sm';
      card.innerHTML = '<div class="flex items-center gap-1.5 mb-gutter-xs"><span class="material-symbols-outlined text-blush-deep text-title-md" aria-hidden="true">local_florist</span><span class="font-title text-title-md text-primary"></span></div><p class="font-body text-body-md text-on-surface-variant"></p>';
      card.querySelectorAll('span')[1].textContent = name;
      card.querySelector('p').textContent = msg;
      var list = document.getElementById('wishesList');
      list.insertBefore(card, list.firstChild);
      document.getElementById('rsvpSuccess').classList.remove('hidden');
      this.reset();
    });
  </script>
</body></html>