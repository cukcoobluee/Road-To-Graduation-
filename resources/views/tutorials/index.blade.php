@extends('layouts.app')

@section('title', "Tutorial & Panduan | Road to Graduation")

@section('content')
<div class="flex flex-col w-full">
<div class="max-w-[1440px] w-full mx-auto px-gutter-mobile md:px-margin py-space-md flex flex-col gap-space-lg">
<!-- 1. Breadcrumbs & Academic Classification Strip -->
<div class="flex flex-wrap items-center justify-between gap-space-xs text-on-surface-variant">
<nav aria-label="Breadcrumb" class="flex items-center gap-2">
<a class="font-label-md text-label-md hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
<span class="material-symbols-outlined text-[16px]">school</span>
          Beranda
        </a>
<span class="font-label-sm text-label-sm text-outline-variant">/</span>
<span class="font-label-md text-label-md text-primary font-bold">Tutorial &amp; Panduan</span>
</nav>
<div class="hidden sm:flex items-center gap-space-sm">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-primary font-label-sm text-label-sm">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary-container animate-pulse"></span>
          Silabus Semester Genap 2025/2026
        </span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-mono">DOC-RTG-TUT-V2.4</span>
</div>
</div>
<!-- 2. Header Block with Astrological Arc Accent -->
<section class="relative bg-surface-container-lowest rounded-xl p-space-md md:p-space-xl shadow-sm overflow-hidden">
<div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-secondary-fixed/30 blur-3xl pointer-events-none"></div>
<div class="absolute -left-12 -bottom-12 w-64 h-64 rounded-full bg-tertiary-fixed/40 blur-2xl pointer-events-none"></div>
<div class="relative z-10 max-w-4xl flex flex-col gap-space-xs">
<div class="flex items-center gap-2">
<span class="font-label-sm text-label-sm uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-bold">
            Curriculum &amp; Battle Arts
          </span>
<span class="font-label-sm text-label-sm text-secondary font-medium">Archival Codex № 04</span>
</div>
<h1 class="font-headline-xl text-headline-xl text-primary tracking-tight">Tutorial &amp; Guides</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl leading-relaxed">
          Kuasai seni bertarung, strategi penjelajahan dungeon, dan rahasia akademis untuk menyelesaikan ujian kelulusan.
        </p>
<!-- Quick Stats Gauge Grid -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm pt-space-sm max-w-xl">
<div class="bg-surface-container-low rounded-lg p-2.5 flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Modul Tersedia</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">148 Bab</span>
</div>
<div class="bg-surface-container-low rounded-lg p-2.5 flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Tingkat Kelulusan</span>
<span class="font-headline-sm text-headline-sm text-secondary font-bold">94.2%</span>
</div>
<div class="bg-surface-container-low rounded-lg p-2.5 flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Video Terindeks</span>
<span class="font-headline-sm text-headline-sm text-tertiary font-bold">52 Klip</span>
</div>
<div class="bg-surface-container-low rounded-lg p-2.5 flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Kurikulum</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">Patch 1.4</span>
</div>
</div>
</div>
</section>
<!-- 3. Search and Category Filter Complex -->
<section class="flex flex-col gap-space-sm">
<div class="flex flex-col lg:flex-row gap-space-sm lg:items-center justify-between">
<!-- Search Field -->
<div class="relative flex-grow max-w-xl">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">
            manage_search
          </span>
<input class="w-full pl-11 pr-10 py-3 rounded-full bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-on-surface-variant/60 focus:bg-surface-container-lowest focus:shadow-md transition-all outline-none" id="tutorial-search" placeholder="Cari topik tutorial, nama mekanika, atau bos..." type="search"/>
<kbd class="hidden sm:inline-block absolute right-3.5 top-1/2 -translate-y-1/2 font-mono text-[11px] px-2 py-0.5 rounded bg-surface-container-high text-on-surface-variant">
            ⌘K
          </kbd>
</div>
<!-- Filter View Switcher & Sorting -->
<div class="flex items-center gap-space-xs self-start lg:self-auto">
<div class="bg-surface-container-low p-1 rounded-full flex items-center">
<button class="px-3 py-1.5 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-bold flex items-center gap-1 shadow-sm" type="button">
<span class="material-symbols-outlined text-[16px]">grid_view</span>
              Grid
            </button>
<button class="px-3 py-1.5 rounded-full text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm font-semibold flex items-center gap-1 transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">view_agenda</span>
              Daftar
            </button>
</div>
<div class="relative">
<button class="px-3.5 py-2 rounded-full bg-surface-container-low text-on-surface font-label-sm text-label-sm font-semibold flex items-center gap-1.5 hover:bg-surface-container transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">sort</span>
<span>Terbaru</span>
<span class="material-symbols-outlined text-[16px]">expand_more</span>
</button>
</div>
</div>
</div>
<!-- Category Filter Pills with Horizontal Scrolling -->
<div class="overflow-x-auto pb-1 scrollbar-none">
<div class="flex items-center gap-2 min-w-max" id="category-pills">
        <button class="category-btn px-4 py-2 rounded-full bg-primary text-on-primary font-label-md text-label-md    font-bold shadow-sm transition-all flex items-center gap-1.5" data-cat="all" type="button">
          <span class="material-symbols-outlined text-[18px]">auto_stories</span>
            Semua Tutorial
        </button>
<button class="category-btn px-4 py-2 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-md text-label-md transition-all flex items-center gap-1.5" data-cat="getting-started" type="button">
<span class="material-symbols-outlined text-[18px]">explore</span>
            Getting Started (Memulai)
          </button>
<button class="category-btn px-4 py-2 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-md text-label-md transition-all flex items-center gap-1.5" data-cat="basic-gameplay" type="button">
<span class="material-symbols-outlined text-[18px]">sports_esports</span>
            Basic Gameplay (Dasar Bermain)
          </button>
<button class="category-btn px-4 py-2 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-md text-label-md transition-all flex items-center gap-1.5" data-cat="character-guide" type="button">
<span class="material-symbols-outlined text-[18px]">person_celebrate</span>
            Character Guide (Panduan Karakter)
          </button>
<button class="category-btn px-4 py-2 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-md text-label-md transition-all flex items-center gap-1.5" data-cat="combat-system" type="button">
<span class="material-symbols-outlined text-[18px]">swords</span>
            Combat System (Sistem Pertarungan)
          </button>
<button class="category-btn px-4 py-2 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-label-md text-label-md transition-all flex items-center gap-1.5" data-cat="tips-tricks" type="button">
<span class="material-symbols-outlined text-[18px]">lightbulb</span>
            Tips &amp; Tricks (Tips &amp; Trik)
          </button>
</div>
</div>
</section>
<!-- 4. Hero Featured Tutorial Card (Cinematic Presentation) -->
<section class="w-full">
<div class="relative rounded-2xl bg-inverse-surface text-inverse-on-surface overflow-hidden shadow-xl group">
<div class="grid grid-cols-1 lg:grid-cols-12 min-h-[460px]">
<!-- Cinematic Image / Video Canvas -->
<div class="lg:col-span-7 relative min-h-[300px] lg:min-h-full overflow-hidden">
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="Cinematic high fantasy scene of a grand sorcery academy grand hall, bathed in warm golden rays and floating illuminated grimoires, blue astral magic swirling around a female anime apprentice sorceress wearing an academic cape and wielding a glowing sapphire crystalline staff." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBqsrtb_f75BFnDbvp4ggtISPgyiC6e5cnEG3IYVhyi7da9dpPWMyfE65C-cfm_wecCIwSunI1J1VdpnluRLukBaOl4xpOI809dFC-jhJZwplQSkf3iuP-pfyDEWQsc51ELVAjihb-K5Am7i5EZoO33QDjYnxlzItwOHhaLKBt86F3HFNNoxT5sR0DNSYMnogU9MSWPTWQC7LWQagLFb3repXF1Q94P_q5s1jsr3Q3c"/>
<div class="absolute inset-0 bg-gradient-to-t from-inverse-surface via-inverse-surface/30 to-transparent lg:bg-gradient-to-r lg:from-transparent lg:via-inverse-surface/40 lg:to-inverse-surface"></div>
<!-- Floating Badge: Video Overlay -->
<div class="absolute top-4 left-4 flex flex-wrap gap-2">
<span class="px-3 py-1 rounded-full bg-tertiary text-on-tertiary font-label-sm text-label-sm uppercase tracking-wider font-bold flex items-center gap-1.5 shadow-md">
<span class="material-symbols-outlined text-[16px]">stars</span>
                Featured Masterclass
              </span>
<span class="px-3 py-1 rounded-full bg-inverse-surface/80 backdrop-blur-md text-tertiary-fixed font-label-sm text-label-sm font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">play_circle</span>
                15:40 Menit
              </span>
</div>
<!-- Big Centered Play Button for Visual Richness -->
<div class="absolute inset-0 flex items-center justify-center pointer-events-none">
<div class="w-16 h-16 rounded-full bg-tertiary-fixed/90 text-on-tertiary-fixed flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[32px] ml-0.5" style="font-variation-settings: 'FILL' 1;">play_arrow</span>
</div>
</div>
</div>
<!-- Editorial & Syllabus Summary -->
<div class="lg:col-span-5 p-space-md sm:p-space-xl flex flex-col justify-between relative z-10">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold uppercase">
                  Getting Started
                </span>
<span class="text-tertiary-fixed-dim text-sm">•</span>
<span class="font-label-sm text-label-sm text-surface-container-highest">18 Mei 2025</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-inverse-on-surface leading-tight font-serif group-hover:text-tertiary-fixed transition-colors">
                Panduan Lengkap Memulai: Dari Mahasiswa Baru Menuju Kelulusan Bintang 5
              </h2>
<p class="font-body-md text-body-md text-surface-container-highest/90 leading-relaxed">
                Pelajari rute tercepat membuka lisensi petualang akademi, alokasi Mana Resonance harian, rotasi gacha bijak tanpa membuang kristal astral, dan cara menuntaskan Bab Pengenalan dalam waktu kurang dari 3 jam.
              </p>
<!-- Progress Syllabus Steps -->
<div class="space-y-2 pt-2">
<div class="flex items-center justify-between font-label-sm text-label-sm text-surface-dim">
<span>Silabus Pembelajaran: 4 Fase Utama</span>
<span class="font-bold text-tertiary-fixed">100% Terverifikasi Riset</span>
</div>
<div class="w-full h-1.5 rounded-full bg-primary-container overflow-hidden flex">
<div class="h-full bg-tertiary-fixed w-1/4"></div>
<div class="h-full bg-secondary-fixed w-1/4"></div>
<div class="h-full bg-primary-fixed-dim w-1/4"></div>
<div class="h-full bg-inverse-primary w-1/4"></div>
</div>
</div>
</div>
<!-- Author Lockup & Button -->
<div class="pt-space-md mt-space-md border-t border-primary-container flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-sm">
<div class="flex items-center gap-2.5">
<img class="w-10 h-10 rounded-full object-cover ring-2 ring-tertiary-fixed" data-alt="Portrait avatar of Professor Alden Vance, an elderly distinguished mage with silver hair, wearing academic velvet robes with astronomical golden brooches, calm wise expression." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfflc0tIT90nwD7VSSUd-X2anxjpFXcwB877Nrjg1v6yNMC-oLAhnm0p-JNvDw4urUJKYYxEuKZp85_ijZKjehi5HOlQupHRXfFJ4B2jDBpRP5seCy54EUXAPueCobpWKOp8w15RauxsvM3cucU3pjUtqPUIWDutIVaeU_c_UH_gtOOHN2HwjQDL1wR5WCuv4-u1fwHJ6YzTVwf7EfnZliLM8JGu5JE_Q6qeA63ZQE"/>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-inverse-on-surface font-semibold">Prof. Alden Vance</span>
<span class="font-label-sm text-label-sm text-surface-container-highest">Kepala Depertemen Kurikulum</span>
</div>
</div>
<a class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-lg text-label-lg font-bold hover:bg-tertiary-fixed-dim transition-all shadow-md active:scale-95" href="#">
<span>Tonton Video &amp; Rangkuman</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</section>
<!-- 5. Tutorial Articles Grid Section -->
<section class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div>
<h2 class="font-headline-md text-headline-md text-primary font-bold">Koleksi Panduan Terbuka</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Menampilkan berkas panduan terkini dari kurikulum fakultas taktis dan tempur.</p>
</div>
<div class="hidden sm:flex items-center gap-2 font-label-sm text-label-sm text-on-surface-variant">
<span>Menampilkan</span>
<span class="font-bold text-primary">6 dari 148 Berkas</span>
</div>
</div>
<!-- Responsive Articles Grid (12-column logic: 1 col on mobile, 2 col on tablet, 3 col on desktop) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md">
<!-- Card 1: Elemental Reaction -->
<article class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col group">
<div class="relative h-48 w-full overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Anime fantasy combat concept showcasing a fiery red spell colliding with swirling deep blue water vortex, creating a shimmering vapor burst with arcane calculation runes floating midair in a stony cathedral." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZjwBo3t9AKDI3pFYUQfxAcn3krt-QsKt3QMgLvsCmMQWMMVPpFPhrTpFOAtZKNZ2g5uzRn_uKGbv14ea6drDUWuP02RVg2GpGRQdFXtRzhhWHT-vYDjn__ac54Mv5UTCuz8lpnNZbFs1cUKvY0yNltRapd7ZblgxP61x1JRPv9z7RVIETpRXEzuGpImg6y62HRsmabuF_hjkBzyPpQkPy8NcAMLB9SBf-p4MSq8_1"/>
<div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/80 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold uppercase shadow-sm">
                Combat System
              </span>
</div>
<button aria-label="Simpan Artikel" class="bookmark-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/80 backdrop-blur text-primary flex items-center justify-center hover:bg-tertiary-fixed transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">bookmark_border</span>
</button>
<div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between text-on-primary font-label-sm text-label-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">timer</span>
                8 Menit Baca
              </span>
<span class="text-surface-container-highest/90">02 Mei 2025</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-primary font-bold group-hover:text-secondary transition-colors line-clamp-2">
                Panduan Reaksi Elemental: Maksimalkan DMG Kombo Ignis &amp; Aqua
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
                Kupas tuntas penggandaan kerusakan termal (Vaporize), urutan penerapan status elemen primer, serta penghitungan stat Elemental Mastery untuk mencapai 250% burst bonus.
              </p>
</div>
<div class="pt-space-xs flex items-center justify-between border-t border-surface-container-low">
<span class="font-label-sm text-label-sm font-semibold text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">science</span>
                Formula Calc
              </span>
<a class="font-label-md text-label-md text-primary font-bold hover:text-secondary flex items-center gap-1" href="#">
                Buka Berkas <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
</article>
<!-- Card 2: Dungeon Floor 10 -->
<article class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col group">
<div class="relative h-48 w-full overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Atmospheric glowing fantasy underground dungeon boss arena with towering obsidian pillars, a massive celestial golem with glowing violet sigils preparing an area-of-effect shockwave on marble flooring." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCETPEceCzHXlvtVMpMkH-hcEnQGTKLbALv3QgRwIiYDjZUVI8MIMjjFXuktJqL1nmTix4sfXXmnVrLcLgEvSDCa4vIFNd8Z54XBtA3s-R5_6Qti14Zi8M4fJlI32Z2SFyMJ0cNiY2yx77IC6-RfbrrFqgbk7t_qt9kRA1kBL1PR5UFKnFI8ZSjSR75I_Xd4IomqZl20FWG7UiikPcrPZzmntxqW7C6HCjCbC_QJ2E0"/>
<div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/80 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-bold uppercase shadow-sm">
                Tips &amp; Tricks
              </span>
</div>
<!-- Video Clip Available Badge -->
<div class="absolute bottom-9 left-3">
<span class="px-2 py-0.5 rounded-full bg-primary/90 text-on-primary font-label-sm text-label-sm flex items-center gap-1 backdrop-blur-sm">
<span class="material-symbols-outlined text-[14px]">videocam</span> Video 08:20
              </span>
</div>
<button aria-label="Simpan Artikel" class="bookmark-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/80 backdrop-blur text-primary flex items-center justify-center hover:bg-tertiary-fixed transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">bookmark_border</span>
</button>
<div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between text-on-primary font-label-sm text-label-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">timer</span>
                12 Menit Baca
              </span>
<span class="text-surface-container-highest/90">14 Apr 2025</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-primary font-bold group-hover:text-secondary transition-colors line-clamp-2">
                Mekanisme Ujian Semester: Trik Menaklukkan Dungeon Arkana Lantai 10
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
                Menghadapi fase berserk Golem Runic, pola menghindari hujan meteor kristal, dan susunan party ideal tanpa menggunakan karakter SSR eksklusif.
              </p>
</div>
<div class="pt-space-xs flex items-center justify-between border-t border-surface-container-low">
<span class="font-label-sm text-label-sm font-semibold text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">military_tech</span>
                Boss Breakdown
              </span>
<a class="font-label-md text-label-md text-primary font-bold hover:text-secondary flex items-center gap-1" href="#">
                Buka Berkas <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
</article>
<!-- Card 3: Aria Valerius Character Build -->
<article class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col group">
<div class="relative h-48 w-full overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Portrait closeup illustration of Aria Valerius, elegant female anime prodigy mage with long silver-blue hair, wielding a crystal orb staff adorned with celestial constellation markers." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBIzgQr0-Wlu6nZ6YxnlSsZQiclH6F_m8_l0MXJdHaw65aQkxndF9ufCLTQ3lazPcnlqmidNlrTgrj-EnGW3nawVXBqE6SFVImBVLJWzL7coU3hSFrPFiC58OBKNxQPXwxkVAqP1yme3hUbQ3vnmF15ajF5yyh-rCQ90UVOfJmQ7UyGABNOgb1VwRotNO8Kk7qePKP0TMHQ0NGmCSam--mLYVt7ZVKtnIJI3Hxl-NUN"/>
<div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/80 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-bold uppercase shadow-sm">
                Character Guide
              </span>
</div>
<button aria-label="Simpan Artikel" class="bookmark-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/80 backdrop-blur text-primary flex items-center justify-center hover:bg-tertiary-fixed transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">bookmark_border</span>
</button>
<div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between text-on-primary font-label-sm text-label-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">timer</span>
                10 Menit Baca
              </span>
<span class="text-surface-container-highest/90">29 Apr 2025</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-primary font-bold group-hover:text-secondary transition-colors line-clamp-2">
                Build Karakter Terbaik untuk Aria Valerius (Senjata, Relik, &amp; Rotasi)
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
                Panduan komprehensif mengoptimalkan relik Arch-Mage 4-set, pemilihan senjata F2P bintang 4, dan sinkronisasi skill ulti dengan DPS cadangan.
              </p>
</div>
<div class="pt-space-xs flex items-center justify-between border-t border-surface-container-low">
<span class="font-label-sm text-label-sm font-semibold text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">stars</span>
                SSR 5-Star Build
              </span>
<a class="font-label-md text-label-md text-primary font-bold hover:text-secondary flex items-center gap-1" href="#">
                Buka Berkas <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
</article>
<!-- Card 4: Stamina & Shards -->
<article class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col group">
<div class="relative h-48 w-full overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Intricate still-life composition of mystical glowing glass vials containing blue stamina elixirs, golden grimoire pages floating over polished mahogany academy desk with hourglass." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAnFPxF6lFgx4lytUPZGttUaveUOcx1gDkjoel3x0nq6oEqeuZ3Vc2DMazw_U3_-bP33uLGjRu39LEPyFWgey3_IZmFAe3Bc0LefiYYizzm4SkRiEZsNjouenG9oU4vn7Fl1CwsbZrMkSf5b40dl0dtE9VytzxmIoLwpth4bDHjq-DpwZ9jwytz8g8Zo1L8RO-hMaGEXkMOrIXF3o-7ujPX-dRWKrhdl2JoZ5zQtZsY"/>
<div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/80 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-label-sm text-label-sm font-bold uppercase shadow-sm">
                Basic Gameplay
              </span>
</div>
<button aria-label="Simpan Artikel" class="bookmark-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/80 backdrop-blur text-primary flex items-center justify-center hover:bg-tertiary-fixed transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">bookmark_border</span>
</button>
<div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between text-on-primary font-label-sm text-label-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">timer</span>
                6 Menit Baca
              </span>
<span class="text-surface-container-highest/90">10 Mei 2025</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-primary font-bold group-hover:text-secondary transition-colors line-clamp-2">
                Manajemen Stamina &amp; Grimoire Shard untuk Pemula
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
                Jangan biarkan stamina cap terbuang sia-sia! Temukan jadwal rotasi domain harian, prioritas farming pecahan buku sihir, dan efisiensi konversi bahan semester.
              </p>
</div>
<div class="pt-space-xs flex items-center justify-between border-t border-surface-container-low">
<span class="font-label-sm text-label-sm font-semibold text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">battery_charging_full</span>
                Resource Efficiency
              </span>
<a class="font-label-md text-label-md text-primary font-bold hover:text-secondary flex items-center gap-1" href="#">
                Buka Berkas <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
</article>
<!-- Card 5: Tier List Karakter 1.4 -->
<article class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col group">
<div class="relative h-48 w-full overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Collage layout of multiple elite anime RPG heroes and sorceresses in dramatic pose against celestial gold and cobalt emblems, representing a prestigious academy tier ranking." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAfOX_bIjasziKukThxNeyojrQ3MrRADREt3Qa59pIPJpLvdkZGXNJrwVueXS366S48gzeQolbHXpS6Hv5GERgYzBx09BLJLxn_IkxZw13UdINyA3maEOjd-8p0OBYXDHnvrhATj-D4DVwxJJAw4akpb0YR4Vk_QrjNMrgpo_Y-FrEuHjjnMWijx9KWmchqpsmpAR5rGob50YqbPY61cKc_36E3LrQc16NowlJi0iOf"/>
<div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/80 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-bold uppercase shadow-sm">
                Character Guide
              </span>
</div>
<!-- Video Available Badge -->
<div class="absolute bottom-9 left-3">
<span class="px-2 py-0.5 rounded-full bg-primary/90 text-on-primary font-label-sm text-label-sm flex items-center gap-1 backdrop-blur-sm">
<span class="material-symbols-outlined text-[14px]">videocam</span> Video 21:05
              </span>
</div>
<button aria-label="Simpan Artikel" class="bookmark-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/80 backdrop-blur text-primary flex items-center justify-center hover:bg-tertiary-fixed transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">bookmark_border</span>
</button>
<div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between text-on-primary font-label-sm text-label-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">timer</span>
                15 Menit Baca
              </span>
<span class="text-surface-container-highest/90">05 Mei 2025</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-primary font-bold group-hover:text-secondary transition-colors line-clamp-2">
                Tier List Karakter Road to Graduation Patch 1.4
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
                Analisis mendalam meta patch terbaru pasca penyesuaian elemental resonansi: siapa yang naik takhta ke Tier S+, dan hero pendukung mana yang paling fleksibel.
              </p>
</div>
<div class="pt-space-xs flex items-center justify-between border-t border-surface-container-low">
<span class="font-label-sm text-label-sm font-semibold text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">leaderboard</span>
                Meta Patch 1.4
              </span>
<a class="font-label-md text-label-md text-primary font-bold hover:text-secondary flex items-center gap-1" href="#">
                Buka Berkas <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
</article>
<!-- Card 6: Secret Quest Forbidden Library -->
<article class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col group">
<div class="relative h-48 w-full overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Grand ancient library at midnight with towering curved bookshelves, spiral staircases, glowing astral sigils inscribed in the wooden floor, secret doorway bathed in azure light." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC29Qu7xjGZvLkyJDkKcl2gkdwlWrK_HsnlWPmZYJB-oL_-Zz5zG_VZBIewG0xZkb5h1FKcDHyQnjhFS3j7zsIW0mSvYffkoXP1Kx0ELxd4jDdDMSQSlJZN5icgGTEHLlb2jkoh2PAtei83T2RELC5UaSvvWZ5vUWWqPkOxwvGZJrU0FbJbY-K3vceTsnGqamTPD6pKgvoSuLrSWEUaDJr8Bo2f8vht0M7srRnv1dM8"/>
<div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/80 via-transparent to-transparent"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-bold uppercase shadow-sm">
                Tips &amp; Tricks
              </span>
</div>
<button aria-label="Simpan Artikel" class="bookmark-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/80 backdrop-blur text-primary flex items-center justify-center hover:bg-tertiary-fixed transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">bookmark_border</span>
</button>
<div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between text-on-primary font-label-sm text-label-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">timer</span>
                7 Menit Baca
              </span>
<span class="text-surface-container-highest/90">22 Apr 2025</span>
</div>
</div>
<div class="p-space-md flex flex-col flex-grow justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-primary font-bold group-hover:text-secondary transition-colors line-clamp-2">
                Rahasia Menyelesaikan Secret Quest di Perpustakaan Terlarang
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
                Langkah demi langkah memecahkan teka-teki jam dinding astral, rute menyelinap dari penjaga koridor malam hari, dan lokasi peti tersembunyi berhadiah Title eksklusif.
              </p>
</div>
<div class="pt-space-xs flex items-center justify-between border-t border-surface-container-low">
<span class="font-label-sm text-label-sm font-semibold text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">key</span>
                Hidden Achievement
              </span>
<a class="font-label-md text-label-md text-primary font-bold hover:text-secondary flex items-center gap-1" href="#">
                Buka Berkas <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
</article>
</div>
<!-- Pagination Component -->
<div class="flex items-center justify-between pt-space-md">
<span class="font-body-sm text-body-sm text-on-surface-variant">
          Menampilkan halaman 1 dari 25
        </span>
<div class="flex items-center gap-1">
<button aria-label="Previous Page" class="w-9 h-9 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container flex items-center justify-center transition-colors disabled:opacity-50" disabled="" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-9 h-9 rounded-full bg-primary text-on-primary font-label-md text-label-md font-bold flex items-center justify-center" type="button">1</button>
<button class="w-9 h-9 rounded-full bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container flex items-center justify-center transition-colors" type="button">2</button>
<button class="w-9 h-9 rounded-full bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container flex items-center justify-center transition-colors" type="button">3</button>
<span class="px-2 text-on-surface-variant">...</span>
<button class="w-9 h-9 rounded-full bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container flex items-center justify-center transition-colors" type="button">25</button>
<button aria-label="Next Page" class="w-9 h-9 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container flex items-center justify-center transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</section>
<!-- 6. Community Contribution Banner (Aristocratic Heraldic Style) -->
<section class="relative rounded-2xl bg-gradient-to-r from-primary via-primary-container to-secondary p-space-md sm:p-space-xl text-on-primary shadow-lg overflow-hidden">
<!-- Decorative Background Embellishments -->
<div class="absolute right-0 top-0 bottom-0 w-1/3 opacity-10 pointer-events-none flex items-center justify-end pr-8">
<span class="material-symbols-outlined text-[240px]">history_edu</span>
</div>
<div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg">
<div class="flex items-start gap-space-md max-w-2xl">
<div class="w-14 h-14 rounded-2xl bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0 shadow-md">
<span class="material-symbols-outlined text-[32px]">edit_note</span>
</div>
<div class="flex flex-col gap-1.5">
<div class="flex items-center gap-2">
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-lowest/20 backdrop-blur font-label-sm text-label-sm font-semibold uppercase tracking-wider text-surface-container-highest">
                Dewan Penulis Mahasiswa
              </span>
<span class="font-label-sm text-label-sm text-tertiary-fixed font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">verified</span> Terbuka Umum
              </span>
</div>
<h3 class="font-headline-md text-headline-md text-on-primary font-serif">
              Punya strategi atau video tutorial sendiri?
            </h3>
<p class="font-body-md text-body-md text-on-primary-container max-w-xl">
              Bagikan ke sesama petualang akademi dan dapatkan lencana kontributor resmi, border avatar “Scholar of Eternity”, serta akses langsung ke Discord Sanctum Theorycrafting!
            </p>
</div>
</div>
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-xs shrink-0">
<a class="px-6 py-3.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-lg text-label-lg font-bold hover:bg-tertiary-fixed-dim transition-all shadow-md flex items-center justify-center gap-2" href="#">
<span class="material-symbols-outlined text-[20px]">upload_file</span>
<span>Kirim Panduan</span>
</a>
<a class="px-5 py-3.5 rounded-full bg-surface-container-lowest/15 backdrop-blur-md text-on-primary hover:bg-surface-container-lowest/25 font-label-lg text-label-lg font-medium transition-all flex items-center justify-center gap-1.5" href="#">
<span class="material-symbols-outlined text-[18px]">menu_book</span>
<span>Panduan Format Penulisan</span>
</a>
</div>
</div>
</section>
</div>
</div>
@endsection

@push('scripts')
<script>
  // Simple interactive filter toggle & bookmark state logic
  document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('.category-btn');
    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        filterButtons.forEach(b => {
          b.classList.remove('bg-primary', 'text-on-primary', 'font-bold', 'shadow-sm');
          b.classList.add('bg-surface-container-low', 'text-on-surface-variant');
        });
        btn.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
        btn.classList.add('bg-primary', 'text-on-primary', 'font-bold', 'shadow-sm');
      });
    });

    // Bookmark toggling
    const bookmarkButtons = document.querySelectorAll('.bookmark-btn');
    bookmarkButtons.forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        const icon = btn.querySelector('.material-symbols-outlined');
        if (icon.innerText === 'bookmark_border') {
          icon.innerText = 'bookmark';
          icon.style.fontVariationSettings = "'FILL' 1";
          btn.classList.add('bg-tertiary-fixed', 'text-on-tertiary-fixed');
          btn.classList.remove('bg-surface-container-lowest/80', 'text-primary');
        } else {
          icon.innerText = 'bookmark_border';
          icon.style.fontVariationSettings = "'FILL' 0";
          btn.classList.remove('bg-tertiary-fixed', 'text-on-tertiary-fixed');
          btn.classList.add('bg-surface-container-lowest/80', 'text-primary');
        }
      });
    });
  });
</script>
