<!DOCTYPE html><html lang="id" class="scroll-smooth"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Undangan Pernikahan {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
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
        'script-xl': ['64px', { lineHeight: '74px', letterSpacing: '0px', fontWeight: '400' }],
        'script-xl-mobile': ['32px', { lineHeight: '40px', letterSpacing: '0px', fontWeight: '400' }],
        'script-lg': ['44px', { lineHeight: '54px', letterSpacing: '0px', fontWeight: '400' }],
        'script-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '0px', fontWeight: '400' }],
        'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.5px', fontWeight: '600' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-lg-mobile': ['26px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '600' }],
        'headline-md': ['26px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '600' }],
        'title-lg': ['22px', { lineHeight: '28px', letterSpacing: '0.2px', fontWeight: '700' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0.25px', fontWeight: '700' }],
        'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0.1px', fontWeight: '500' }],
        'body-md': ['15px', { lineHeight: '23px', letterSpacing: '0.1px', fontWeight: '500' }],
        'label-lg': ['15px', { lineHeight: '20px', letterSpacing: '0.5px', fontWeight: '700' }],
        'label-sm': ['13px', { lineHeight: '17px', letterSpacing: '0.5px', fontWeight: '700' }],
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
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&amp;family=Great+Vibes&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block; width: 1em; height: 1em; line-height: 1 !important;
      box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle;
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
<body class="bg-background text-on-background font-body antialiased selection:bg-sage-soft selection:text-primary overflow-x-hidden">
  <div class="min-h-[1024px] w-full bg-background paper-grain relative" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- STICKY TOP NAV -->
    <header class="sticky top-0 z-40 bg-ivory-warm border-b border-outline-variant px-gutter-xl py-3">
      <div class="max-w-5xl mx-auto flex items-center justify-between gap-gutter-md">
        <a href="#hero" class="font-script text-script-lg text-primary" data-design-text-token="script-lg">{{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}</a>
        <nav class="flex items-center gap-gutter-lg" aria-label="Navigasi Undangan">
          <a href="#couple" class="font-label text-label-sm uppercase tracking-wider text-on-surface hover:text-primary transition-colors duration-state-change" data-design-text-token="label-sm">Mempelai</a>
          <a href="#love-story" class="font-label text-label-sm uppercase tracking-wider text-on-surface hover:text-primary transition-colors duration-state-change" data-design-text-token="label-sm">Kisah</a>
          <a href="#events" class="font-label text-label-sm uppercase tracking-wider text-on-surface hover:text-primary transition-colors duration-state-change" data-design-text-token="label-sm">Acara</a>
          <a href="#dresscode" class="font-label text-label-sm uppercase tracking-wider text-on-surface hover:text-primary transition-colors duration-state-change" data-design-text-token="label-sm">Dresscode</a>
          <a href="#rsvp" class="font-label text-label-sm uppercase tracking-wider text-on-surface hover:text-primary transition-colors duration-state-change" data-design-text-token="label-sm">RSVP</a>
        </nav>
        <span class="px-3 py-1 rounded-full bg-sage-soft border border-sage-mid font-label text-label-sm text-primary" data-design-text-token="label-sm">Undang.in</span>
      </div>
    </header>

    <main>
      <!-- 1. ENVELOPE HERO & OPENING (SYMMETRICAL) -->
      <section id="hero" class="relative px-gutter-xl py-gutter-xl overflow-hidden">
        <div class="relative z-10 max-w-3xl mx-auto">
          <div class="flex items-center justify-center gap-gutter-sm mb-gutter-lg">
            <span class="w-10 h-px bg-gold-mid"></span>
            <p class="font-label text-label-sm uppercase tracking-widest text-primary" data-design-text-token="label-sm">
              We Are Getting Married
            </p>
            <span class="w-10 h-px bg-gold-mid"></span>
          </div>

          <!-- Centered Symmetrical Sage Envelope Composition -->
          <div class="relative max-w-xl mx-auto">
            <!-- Symmetrical Side-by-Side Photo & Invitation Card -->
            <div class="relative z-10 grid grid-cols-2 gap-0 items-stretch bg-ivory-warm border border-gold-mid rounded-t-xl overflow-hidden shadow-xl">
              <div class="border-r border-outline-variant p-2 bg-ivory-warm">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrC3cM39Zj9bMwD_iirsUoceowkijD2TVrOqAQDokjhPV10eA3YXyPTjMnIy7vVImn_LmVCZ9ewrrXDnGLcfyDu0qfsTVF_T32PxqshLxZSpc0D29g8RecOSEg0ZyN-Cwi9ZmheGr_RzXeHHNeac0jyEdIhsrhRAGPWud0ewJZ9nYitodYAEZmmtop_4HrhFpx2Fes5JNTmU_ZhcirA06_Zwjiq27bzofum1f1Uy7inF1wwSMJc" alt="Alya dan Rizky" class="w-full h-72 object-cover rounded-sm">
              </div>
              <div class="px-gutter-lg pt-gutter-xl pb-12 flex flex-col items-center justify-center text-center bg-ivory-warm">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold-soft border border-gold-mid text-gold-deep font-label text-label-sm uppercase tracking-wider" data-design-text-token="label-sm">
                  <span class="material-symbols-outlined text-label-sm" aria-hidden="true">favorite</span>
                  You&#39;re Invited
                </span>
                <p class="font-label text-label-sm uppercase tracking-widest text-on-surface-variant mt-gutter-md" data-design-text-token="label-sm">
                  The Wedding of
                </p>
                <h1 class="font-script text-script-lg text-primary mt-1" data-design-text-token="script-lg">
                  {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}
                </h1>
                <p class="font-title text-title-lg text-gold-deep mt-1" data-design-text-token="title-lg">
                  {{ $wedding->wedding_date }}
                </p>
              </div>
            </div>

            <!-- Sage Envelope Pocket & Wax Seal -->
            <div class="relative z-20 -mt-6 bg-primary text-on-primary rounded-xl p-gutter-xl pt-gutter-lg text-center border border-gold-mid stationery-shadow">
              <div class="w-14 h-14 rounded-full bg-gradient-to-br from-gold-soft to-gold-mid border-2 border-ivory-warm mx-auto -mt-12 mb-gutter-sm flex items-center justify-center shadow-md">
                <span class="material-symbols-outlined text-gold-deep text-title-lg" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">local_florist</span>
              </div>
              <p class="font-label text-label-sm uppercase tracking-widest text-on-primary-container" data-design-text-token="label-sm">
                Kepada Yth. Bapak/Ibu/Saudara/i
              </p>
              <p class="font-headline italic text-headline-md text-on-primary mt-1" data-design-text-token="headline-md">
                Tamu Terhormat
              </p>
              <a href="#couple" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="mt-gutter-md inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3 rounded-full bg-ivory-warm text-primary border border-gold-mid shadow-md hover:bg-gold-soft transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">drafts</span>
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Buka Undangan</span>
              </a>
            </div>
          </div>

          <div class="mt-gutter-lg max-w-xl mx-auto bg-ivory-warm border border-outline-variant rounded-xl p-gutter-lg text-center gold-frame">
            <p class="font-headline italic text-headline-md text-primary" data-design-text-token="headline-md">Minggu, {{ $wedding->wedding_date }} · Jakarta</p>
            <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs text-pretty" data-design-text-token="body-md">
              Di antara mekarnya bunga taman dan hangatnya doa orang-orang terkasih, kami mengundang Bapak/Ibu/Saudara/i untuk menyaksikan janji suci kami menuju kehidupan baru bersama selamanya.
            </p>
          </div>
        </div>
      </section>

      <!-- 2. COUPLE INTRODUCTION (NO PHOTOS) -->
      <section id="couple" class="relative bg-surface-container border-t border-outline-variant px-gutter-xl py-gutter-xl overflow-hidden">
        <div class="relative z-10 max-w-5xl mx-auto">
          <div class="text-center mb-gutter-lg">
            <div class="flex items-center justify-center gap-gutter-sm mb-1">
              <span class="w-10 h-px bg-gold-mid"></span>
              <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep" data-design-text-token="label-sm">Mempelai Berbahagia</p>
              <span class="w-10 h-px bg-gold-mid"></span>
            </div>
            <h2 class="font-headline italic text-display-lg text-primary" data-design-text-token="display-lg">Dua Hati Satu Cerita</h2>
          </div>

          <div class="relative bg-ivory-warm border border-outline-variant rounded-xl p-gutter-xl gold-frame grid grid-cols-11 gap-gutter-lg items-center overflow-hidden">
            <svg class="absolute -top-3 -right-3 w-24 h-24 text-sage-mid opacity-20 pointer-events-none" viewBox="0 0 80 80" fill="none" aria-hidden="true">
              <path d="M72 8C54 14 42 28 36 46M56 12C50 22 44 26 34 28M68 26C56 28 48 34 44 44" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
            </svg>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="col-span-5 text-center relative z-10">
              <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep" data-design-text-token="label-sm">Mempelai Wanita</p>
              <h3 class="font-script text-script-lg text-primary mt-1" data-design-text-token="script-lg">{{ $wedding->bride_nickname }}</h3>
              <p class="font-body text-body-md text-on-surface mt-gutter-sm text-balance" data-design-text-token="body-md">
                Putri pertama Bapak Hendra Kusuma &amp; Ibu Ratna Dewi
              </p>
              <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs italic" data-design-text-token="body-md">
                Pecinta taman botani, ilustrasi cat air, dan sore hari yang tenang bersama secangkir teh melati.
              </p>
            </article>

            <div class="col-span-1 flex justify-center relative z-10">
              <div class="w-14 h-14 rounded-full bg-gradient-to-br from-gold-soft to-gold-mid border border-gold-mid flex items-center justify-center shadow-sm">
                <span class="font-script text-headline-lg text-gold-deep" data-design-text-token="headline-lg">&amp;</span>
              </div>
            </div>

            <article data-component-id="card-elevated-groom" data-component-type="card" data-component-variant="elevated" class="col-span-5 text-center relative z-10">
              <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep" data-design-text-token="label-sm">Mempelai Pria</p>
              <h3 class="font-script text-script-lg text-primary mt-1" data-design-text-token="script-lg">{{ $wedding->groom_nickname }}</h3>
              <p class="font-body text-body-md text-on-surface mt-gutter-sm text-balance" data-design-text-token="body-md">
                Putra kedua Bapak Bambang Wijaya &amp; Ibu Siti Nurhaliza
              </p>
              <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs italic" data-design-text-token="body-md">
                Arsitek ruang hijau yang percaya bahwa rumah terindah selalu dibangun dengan tawa dan kesabaran.
              </p>
            </article>
          </div>
        </div>
      </section>

      <!-- 3. LOVE STORY SECTION -->
      <section id="love-story" class="relative bg-background border-t border-outline-variant py-gutter-xl px-gutter-xl overflow-hidden">
        <div class="relative z-10 max-w-5xl mx-auto">
          <div class="text-center mb-gutter-lg">
            <div class="flex items-center justify-center gap-gutter-sm mb-1">
              <span class="w-10 h-px bg-gold-mid"></span>
              <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep" data-design-text-token="label-sm">Storybook Timeline</p>
              <span class="w-10 h-px bg-gold-mid"></span>
            </div>
            <h2 class="font-headline italic text-display-lg text-primary" data-design-text-token="display-lg">Kisah Cinta Kami</h2>
          </div>

          <div class="grid grid-cols-3 gap-gutter-lg items-stretch">
            <article class="bg-ivory-warm border border-outline-variant rounded-xl p-gutter-lg gold-frame flex flex-col">
              <span class="self-start px-3 py-0.5 rounded-full bg-gold-soft border border-gold-mid font-label text-label-sm text-gold-deep" data-design-text-token="label-sm">September 2022</span>
              <h3 class="font-headline italic text-title-lg text-primary mt-gutter-sm" data-design-text-token="title-lg">Awal Bertemu</h3>
              <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs text-pretty" data-design-text-token="body-md">
                Kami bertemu di pameran buku botani di Taman Menteng. Satu buku ilustrasi bunga membuat obrolan kami mengalir hingga senja.
              </p>
            </article>

            <article class="bg-surface-container-low border border-outline-variant rounded-xl p-gutter-lg gold-frame flex flex-col">
              <span class="self-start px-3 py-0.5 rounded-full bg-ivory-warm border border-outline-variant font-label text-label-sm text-gold-deep" data-design-text-token="label-sm">Mei 2024</span>
              <h3 class="font-headline italic text-title-lg text-primary mt-gutter-sm" data-design-text-token="title-lg">Menjalin Cerita</h3>
              <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs text-pretty" data-design-text-token="body-md">
                Dari perjalanan akhir pekan ke kebun raya hingga merawat tanaman kecil di balkon, kami belajar tumbuh bersama dalam setiap musim.
              </p>
            </article>

            <article class="bg-sage-soft border border-sage-mid rounded-xl p-gutter-lg gold-frame flex flex-col">
              <span class="self-start px-3 py-0.5 rounded-full bg-ivory-warm border border-sage-mid font-label text-label-sm text-primary" data-design-text-token="label-sm">{{ $wedding->wedding_date }}</span>
              <h3 class="font-headline italic text-title-lg text-primary mt-gutter-sm" data-design-text-token="title-lg">Menuju Selamanya</h3>
              <p class="font-body text-body-md text-on-surface mt-gutter-xs text-pretty" data-design-text-token="body-md">
                Dengan restu kedua keluarga, kami berjanji mengikat cinta suci di hadapan Tuhan dan seluruh sahabat terkasih.
              </p>
            </article>
          </div>
        </div>
      </section>

      <!-- 4. SAVE THE DATE / COUNTDOWN (DEEP SAGE CARD) -->
      <section id="countdown" class="relative bg-surface-container border-t border-outline-variant py-gutter-xl px-gutter-xl overflow-hidden">
        <div class="relative z-10 max-w-3xl mx-auto">
          <div class="bg-primary text-on-primary rounded-xl p-gutter-xl pb-14 text-center stationery-shadow border border-gold-mid">
            <div class="flex items-center justify-center gap-gutter-sm mb-1">
              <span class="w-8 h-px bg-gold-mid"></span>
              <p class="font-label text-label-sm uppercase tracking-widest text-on-primary-container" data-design-text-token="label-sm">Save Our Date</p>
              <span class="w-8 h-px bg-gold-mid"></span>
            </div>
            <h2 class="font-script text-script-lg text-on-primary mt-1" data-design-text-token="script-lg">Menuju Hari Bahagia</h2>
            <div class="w-20 h-px bg-gold-mid mx-auto my-gutter-md opacity-80"></div>
            <p class="font-label text-label-sm uppercase tracking-widest text-gold-soft" data-design-text-token="label-sm">Minggu</p>
            <p class="font-headline italic text-headline-lg text-on-primary mt-0.5" data-design-text-token="headline-lg">{{ $wedding->wedding_date }}</p>
            <p class="font-body text-body-md text-on-primary-container mt-1" data-design-text-token="body-md">Pukul 08.00 WIB – Selesai</p>
          </div>

          <div class="relative z-20 -mt-9 max-w-xl mx-auto grid grid-cols-4 gap-gutter-md text-center">
            <div class="bg-ivory-warm border border-gold-mid rounded-lg py-gutter-md stationery-shadow">
              <span id="cd-days" class="block font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">200</span>
              <span class="font-label text-label-sm uppercase text-gold-deep" data-design-text-token="label-sm">Hari</span>
            </div>
            <div class="bg-ivory-warm border border-gold-mid rounded-lg py-gutter-md stationery-shadow">
              <span id="cd-hours" class="block font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">18</span>
              <span class="font-label text-label-sm uppercase text-gold-deep" data-design-text-token="label-sm">Jam</span>
            </div>
            <div class="bg-ivory-warm border border-gold-mid rounded-lg py-gutter-md stationery-shadow">
              <span id="cd-minutes" class="block font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">51</span>
              <span class="font-label text-label-sm uppercase text-gold-deep" data-design-text-token="label-sm">Menit</span>
            </div>
            <div class="bg-ivory-warm border border-gold-mid rounded-lg py-gutter-md stationery-shadow">
              <span id="cd-seconds" class="block font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">22</span>
              <span class="font-label text-label-sm uppercase text-gold-deep" data-design-text-token="label-sm">Detik</span>
            </div>
          </div>
        </div>
      </section>

      <!-- 5. VENUE & EVENTS (INSPIRED BY REFERENCE IMAGE) -->
      <section id="events" class="relative bg-background border-t border-outline-variant py-gutter-xl px-gutter-xl overflow-hidden">
        <div class="relative z-10 max-w-4xl mx-auto bg-ivory-warm border border-outline-variant rounded-xl overflow-hidden gold-frame">
          <div class="relative h-64 w-full">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCMdKcDCN9KrjAYdY3Uwl6DZcByv_CIVesLfVTY8UKH6_jTjubuAbSD5Q2MG1ExibIqp3QK7ysu_l7WSBE8iMKY_6qQ2W7b_0oFd1Fgfr9nSzfW0RhBOcuDlmIv4PQCsAB_INccFg-uNqijTlSL6IA556wp0e8lQQ7GjLE5_6872KDnfgPwOgYyOknlGdogAlMkHmZPhnh9F9F0CzkTZBBKjYoAiJqXZvsvwbvOPLRqJCRtHiOhfdQg9gI" alt="{{ $wedding->location_name }}" class="w-full h-full object-cover">
            <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-ivory-warm via-ivory-warm/50 to-transparent"></div>
            <div class="absolute top-4 left-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-primary-container border border-gold-mid text-on-primary shadow-sm">
              <span class="material-symbols-outlined text-label-sm" aria-hidden="true">park</span>
              <span class="font-label text-label-sm uppercase tracking-wider" data-design-text-token="label-sm">Garden Conservatory</span>
            </div>
          </div>

          <div class="p-gutter-xl pt-gutter-md flex flex-col gap-gutter-lg">
            <div class="text-center">
              <div class="flex items-center justify-center gap-gutter-sm mb-1">
                <span class="w-10 h-px bg-gold-mid"></span>
                <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep" data-design-text-token="label-sm">Rangkaian Acara</p>
                <span class="w-10 h-px bg-gold-mid"></span>
              </div>
              <h2 class="font-headline italic text-display-lg text-primary" data-design-text-token="display-lg">Waktu &amp; Tempat Bahagia</h2>
              <p class="font-body text-body-md text-on-surface-variant italic mt-1" data-design-text-token="body-md">
                Kami menantikan kehadiran dan doa restu Bapak/Ibu/Saudara/i.
              </p>
            </div>

            <div class="grid grid-cols-2 gap-gutter-lg items-stretch">
              <article data-component-id="card-action-akad" data-component-type="card" data-component-variant="elevated" class="bg-linen-soft border border-outline-variant rounded-xl p-gutter-lg text-center flex flex-col items-center gap-gutter-xs">
                <div class="w-11 h-11 rounded-md bg-gradient-to-br from-gold-mid to-gold-deep text-on-primary shadow-md flex items-center justify-center mb-1">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">favorite</span>
                </div>
                <h3 class="font-headline italic text-headline-md text-primary" data-design-text-token="headline-md">Akad Nikah</h3>
                <span class="inline-block px-4 py-1 rounded-full bg-surface-container-lowest border border-outline-variant font-title text-title-md text-on-surface tabular-nums shadow-sm" data-design-text-token="title-md">
                  08.00 – 10.00 WIB
                </span>
                <p class="font-title text-title-lg text-primary mt-1" data-design-text-token="title-lg">{{ $wedding->location_name }}</p>
                <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">Minggu, {{ $wedding->wedding_date }} · Jl. HOS. Cokroaminoto No. 42, Menteng</p>
              </article>

              <article data-component-id="card-action-resepsi" data-component-type="card" data-component-variant="elevated" class="bg-linen-soft border border-outline-variant rounded-xl p-gutter-lg text-center flex flex-col items-center gap-gutter-xs">
                <div class="w-11 h-11 rounded-md bg-gradient-to-br from-gold-mid to-gold-deep text-on-primary shadow-md flex items-center justify-center mb-1">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">celebration</span>
                </div>
                <h3 class="font-headline italic text-headline-md text-primary" data-design-text-token="headline-md">Resepsi Pernikahan</h3>
                <span class="inline-block px-4 py-1 rounded-full bg-surface-container-lowest border border-outline-variant font-title text-title-md text-on-surface tabular-nums shadow-sm" data-design-text-token="title-md">
                  11.00 – 14.00 WIB
                </span>
                <p class="font-title text-title-lg text-primary mt-1" data-design-text-token="title-lg">Glasshouse &amp; Rose Courtyard</p>
                <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">Minggu, {{ $wedding->wedding_date }} · Jl. HOS. Cokroaminoto No. 42, Menteng</p>
              </article>
            </div>

            <div id="map-preview" class="flex flex-col items-center gap-gutter-md">
              <div class="relative w-full">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDXsdp_MOItkILmwwNAvlAZNy563DHaWTSJkQ-fJNFZyW2DSxPIC1LcqgKo-H0AOQ-gImKaKvMa8FZ--AhOkiRegw9RLd1M3zOs8F1QRyqibOYOoG-9tTjLu4bYkzDFuFEF2PjPOMqOUFU3mJ0fcYm3oN6pAYTKyqsRHpYHsnipSg4lcpxreCWFaKAV8UysTQtTfXv3-M4SBUIdENWPbLDIdGeudJ8AqBIi2ZA0apS8xc4fev_UefTXfy9v" alt="Peta lokasi {{ $wedding->location_name }}" class="w-full h-56 object-cover rounded-lg border border-outline-variant">
                <div class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-ivory-warm border border-gold-mid shadow-sm">
                  <span class="material-symbols-outlined text-primary text-label-lg" aria-hidden="true">location_on</span>
                  <span class="font-label text-label-sm text-primary" data-design-text-token="label-sm">Presisi Lokasi Venue</span>
                </div>
              </div>
              <a href="{{ $wedding->maps_link }}" target="_blank" rel="noopener noreferrer" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-primary text-on-primary border-2 border-gold-mid shadow-lg hover:bg-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">near_me</span>
                <span class="font-label text-label-lg uppercase tracking-wider" data-design-text-token="label-lg">Buka Google Maps</span>
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- 6. ATTIRE GUIDE & KETENTUAN KEHADIRAN -->
      <section id="dresscode" class="relative bg-surface-container border-t border-outline-variant py-gutter-xl px-gutter-xl overflow-hidden">
        <div class="relative z-10 max-w-3xl mx-auto flex flex-col gap-gutter-md">
          <article class="bg-ivory-warm border border-outline-variant rounded-xl p-gutter-xl gold-frame text-center flex flex-col items-center gap-gutter-sm">
            <div class="flex items-center justify-center gap-gutter-sm">
              <span class="w-8 h-px bg-gold-mid"></span>
              <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep" data-design-text-token="label-sm">Attire Guide</p>
              <span class="w-8 h-px bg-gold-mid"></span>
            </div>
            <h2 class="font-headline italic text-headline-lg text-primary" data-design-text-token="headline-lg">Panduan Dresscode</h2>
            <p class="font-script text-script-lg text-primary -mt-1" data-design-text-token="script-lg">Early Warm Pastel</p>
            <p class="font-body text-body-md text-on-surface-variant text-pretty" data-design-text-token="body-md">
              Kami mengundang Anda mengenakan busana bernuansa lembut &amp; elegan: Cream, Sage, Peach, atau Beige.
            </p>
          </article>

          <article class="bg-ivory-warm border border-outline-variant rounded-xl p-gutter-lg gold-frame flex items-center gap-gutter-md">
            <div class="w-11 h-11 rounded-md bg-gradient-to-br from-gold-mid to-gold-deep text-on-primary shadow-sm flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">schedule</span>
            </div>
            <div>
              <h3 class="font-headline italic text-title-lg text-primary" data-design-text-token="title-lg">Ketentuan Kehadiran</h3>
              <p class="font-body text-body-md text-on-surface-variant mt-0.5 text-pretty" data-design-text-token="body-md">
                Demi kenyamanan bersama, tamu undangan diharapkan hadir tepat waktu sesuai sesi yang tertera.
              </p>
            </div>
          </article>
        </div>
      </section>

      <!-- 7. RSVP & GUESTBOOK -->
      <section id="rsvp" class="relative bg-background border-t border-outline-variant py-gutter-xl px-gutter-xl overflow-hidden">
        <div class="relative z-10 max-w-5xl mx-auto grid grid-cols-2 gap-gutter-xl items-start">
          <form id="rsvpForm" class="bg-ivory-warm border border-outline-variant rounded-xl p-gutter-xl gold-frame flex flex-col gap-gutter-md">
            <div>
              <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep" data-design-text-token="label-sm">Konfirmasi Kehadiran</p>
              <h2 class="font-headline italic text-headline-lg text-primary" data-design-text-token="headline-lg">RSVP &amp; Doa Restu</h2>
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="guestName" class="font-label text-label-sm uppercase tracking-wider text-primary" data-design-text-token="label-sm">Nama Tamu Undangan</label>
              <input id="guestName" type="text" required placeholder="Tuliskan nama lengkap Anda" class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-sage-soft">
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="guestCount" class="font-label text-label-sm uppercase tracking-wider text-primary" data-design-text-token="label-sm">Jumlah Kehadiran</label>
              <input id="guestCount" type="number" min="1" max="5" value="2" class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-md py-2.5 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-2 focus:ring-sage-soft">
            </div>

            <div class="flex flex-col gap-1.5">
              <span class="font-label text-label-sm uppercase tracking-wider text-primary" data-design-text-token="label-sm">Status Kehadiran</span>
              <input id="guestStatus" type="hidden" value="Hadir">
              <div class="grid grid-cols-2 gap-gutter-sm">
                <button type="button" data-status-btn="Hadir" class="py-2.5 rounded-md bg-primary text-on-primary border border-gold-mid font-label text-label-sm uppercase tracking-wider transition-colors duration-state-change">
                  Hadir
                </button>
                <button type="button" data-status-btn="Tidak Hadir" class="py-2.5 rounded-md bg-linen-soft text-on-surface border border-outline-variant font-label text-label-sm uppercase tracking-wider transition-colors duration-state-change">
                  Tidak Hadir
                </button>
              </div>
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="guestWish" class="font-label text-label-sm uppercase tracking-wider text-primary" data-design-text-token="label-sm">Ucapan &amp; Doa Restu</label>
              <textarea id="guestWish" rows="3" required placeholder="Tuliskan ucapan dan untaian doa tulus untuk {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}..." class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-sage-soft"></textarea>
            </div>

            <button type="submit" data-component-id="button-submit" data-component-type="button" data-component-variant="primary" class="w-full mt-gutter-xs inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary border-2 border-gold-mid shadow-md hover:bg-primary-container transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
              <span class="font-label text-label-lg uppercase tracking-wider" data-design-text-token="label-lg">Kirim Konfirmasi &amp; Doa</span>
            </button>

            <p id="rsvpFeedback" class="hidden font-body text-body-md text-primary bg-sage-soft border border-sage-mid rounded-md p-gutter-sm text-center" data-design-text-token="body-md">
              Terima kasih! Konfirmasi dan doa Anda telah tersimpan.
            </p>
          </form>

          <div id="wishes" class="bg-ivory-warm border border-outline-variant rounded-xl p-gutter-xl gold-frame flex flex-col gap-gutter-md">
            <div>
              <p class="font-label text-label-sm uppercase tracking-widest text-gold-deep" data-design-text-token="label-sm">Buku Tamu</p>
              <h3 class="font-headline italic text-headline-lg text-primary" data-design-text-token="headline-lg">Ucapan &amp; Doa Hangat</h3>
            </div>

            <div id="wishesList" class="flex flex-col gap-gutter-md">
              <article class="bg-linen-soft border border-outline-variant rounded-lg p-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-primary text-title-md" aria-hidden="true">person</span>
                  <p class="font-title text-title-md text-primary" data-design-text-token="title-md">Nadia Larasati</p>
                </div>
                <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs" data-design-text-token="body-md">
                  Selamat menempuh hidup baru {{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}! Semoga taman cinta kalian selalu mekar indah dan penuh berkah selamanya.
                </p>
              </article>

              <article class="bg-linen-soft border border-outline-variant rounded-lg p-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-primary text-title-md" aria-hidden="true">person</span>
                  <p class="font-title text-title-md text-primary" data-design-text-token="title-md">Dimas &amp; Clara</p>
                </div>
                <p class="font-body text-body-md text-on-surface-variant mt-gutter-xs" data-design-text-token="body-md">
                  Turut berbahagia untuk kalian berdua! Sampai jumpa di Plataran Menteng tanggal 20 Juni nanti.
                </p>
              </article>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- 8. FOOTER (DEEP SAGE) -->
    <footer class="relative px-gutter-xl py-gutter-xl bg-primary-container text-on-primary-container text-center overflow-hidden border-t-2 border-gold-mid">
      <div class="relative z-10 max-w-2xl mx-auto flex flex-col items-center gap-gutter-sm">
        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-gold-soft to-gold-mid border border-ivory-warm flex items-center justify-center mb-1 shadow-md">
          <span class="material-symbols-outlined text-gold-deep text-title-lg" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">local_florist</span>
        </div>
        <p class="font-body text-body-md text-on-primary-container text-pretty opacity-90" data-design-text-token="body-md">
          Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.
        </p>
        <p class="font-label text-label-sm uppercase tracking-widest text-gold-soft mt-gutter-xs" data-design-text-token="label-sm">Terima Kasih</p>
        <p class="font-script text-script-xl text-on-primary" data-design-text-token="script-xl">{{ $wedding->bride_nickname }} & {{ $wedding->groom_nickname }}</p>
        <p class="font-label text-label-sm text-on-primary-container opacity-80" data-design-text-token="label-sm">
          Sampai Jumpa di Hari Bahagia · {{ $wedding->wedding_date }} · Undang.in
        </p>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      const targetDate = new Date('2027-06-20T08:00:00+07:00').getTime();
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

      const statusInput = document.getElementById('guestStatus');
      const statusBtns = document.querySelectorAll('[data-status-btn]');
      statusBtns.forEach((btn) => {
        btn.addEventListener('click', function () {
          statusInput.value = btn.getAttribute('data-status-btn');
          statusBtns.forEach((b) => {
            const active = b === btn;
            b.className = active
              ? 'py-2.5 rounded-md bg-primary text-on-primary border border-gold-mid font-label text-label-sm uppercase tracking-wider transition-colors duration-state-change'
              : 'py-2.5 rounded-md bg-linen-soft text-on-surface border border-outline-variant font-label text-label-sm uppercase tracking-wider transition-colors duration-state-change';
          });
        });
      });

      const form = document.getElementById('rsvpForm');
      const wishesList = document.getElementById('wishesList');
      const feedback = document.getElementById('rsvpFeedback');
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const name = document.getElementById('guestName').value.trim();
        const wish = document.getElementById('guestWish').value.trim();
        const status = statusInput.value;
        if (!name || !wish) return;
        const card = document.createElement('article');
        card.className = 'bg-linen-soft border border-outline-variant rounded-lg p-gutter-md';
        card.innerHTML =
          '<div class="flex items-center gap-gutter-sm">' +
            '<span class="material-symbols-outlined text-primary text-title-md" aria-hidden="true">person</span>' +
            '<p class="font-title text-title-md text-primary" data-design-text-token="title-md"></p>' +
          '</div>' +
          '<p class="font-body text-body-md text-on-surface-variant mt-gutter-xs" data-design-text-token="body-md"></p>';
        card.querySelector('p.font-title').textContent = name;
        card.querySelector('p.font-body').textContent = wish;
        wishesList.prepend(card);
        feedback.classList.remove('hidden');
        form.reset();
      });
    })();
  </script>


</body></html>