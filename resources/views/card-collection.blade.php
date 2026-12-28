@extends('layouts.app')

@section('title', 'Card Collection | Road To Graduation')

@section('content')

<div class="min-h-screen">
    <div class="relative mx-auto w-full max-w-[1440px] px-4 py-8 md:px-8 lg:px-10">

        <div class="pointer-events-none absolute left-1/2 top-10 -z-10 h-72 w-3/4 -translate-x-1/2 rounded-full bg-blue-100/70 blur-3xl"></div>

        {{-- ================= BREADCRUMB ================= --}}
        <nav class="mb-5 flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 hover:text-blue-700">
                <span class="material-symbols-outlined text-base">home</span>
                Beranda
            </a>
            <span>/</span>
            <span class="font-semibold text-blue-700">Card Collection</span>
        </nav>

        {{-- ================= HEADER ================= --}}
        <header class="mb-8 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
            <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-blue-700">
                    <span class="material-symbols-outlined text-base">style</span>
                    Road To Graduation
                </div>

                <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 md:text-4xl">
                    Card Collection
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600 md:text-base">
                    Kenali seluruh jenis kartu, kemampuan karakter, dan efek yang dapat digunakan selama perjalanan menuju Wisuda Emas.
                </p>
            </div>

            <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                    <span class="material-symbols-outlined text-2xl">style</span>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">Total seluruh kartu</p>
                    <p class="text-2xl font-extrabold text-slate-900">
                        {{ $totalCards }}
                        <span class="text-sm font-semibold text-slate-500">Kartu</span>
                    </p>
                </div>
            </div>
        </header>

        {{-- ================= CATEGORY SUMMARY ================= --}}
        <section class="mb-8 grid grid-cols-2 gap-3 lg:grid-cols-4">

            @foreach($categories as $category)

                <button type="button"
                    class="category-summary group rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-md"
                    data-category="{{ $category['name'] }}">

                    <div class="mb-3 flex items-center justify-between">
                        <span class="material-symbols-outlined text-2xl
                            {{ $category['color'] === 'amber' ? 'text-amber-500' : '' }}
                            {{ $category['color'] === 'emerald' ? 'text-emerald-600' : '' }}
                            {{ $category['color'] === 'blue' ? 'text-blue-600' : '' }}
                            {{ $category['color'] === 'violet' ? 'text-violet-600' : '' }}">
                            {{ $category['icon'] }}
                        </span>

                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">
                            {{ $category['count'] }} kartu
                        </span>
                    </div>

                    <h2 class="font-bold text-slate-900">
                        {{ $category['name'] }}
                    </h2>

                    <p class="mt-1 text-xs leading-5 text-slate-500">
                        {{ $category['description'] }}
                    </p>

                </button>

            @endforeach

        </section>

        {{-- ================= MAIN CATALOG ================= --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-6">

            <div class="mb-5 flex flex-col gap-4">

                <div class="flex flex-col justify-between gap-3 md:flex-row md:items-center">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900">
                            Jelajahi Kartu
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Pilih kategori untuk melihat informasi kartu.
                        </p>
                    </div>

                    <div class="relative w-full md:max-w-xs">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-lg text-slate-400">
                            search
                        </span>

                        <input id="cardSearch"
                            type="search"
                            placeholder="Cari nama kartu atau kemampuan..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                    </div>
                </div>

                {{-- ================= CATEGORY TABS ================= --}}
                <div class="flex flex-wrap gap-2" id="categoryTabs">

                    <button type="button"
                        data-filter="All"
                        class="category-tab rounded-full bg-blue-700 px-4 py-2 text-sm font-bold text-white">
                        Semua Kartu
                    </button>

                    @foreach($categories as $category)

                        <button type="button"
                            data-filter="{{ $category['name'] }}"
                            class="category-tab rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-blue-100">
                            {{ $category['name'] }}
                        </button>

                    @endforeach

                </div>

                {{-- ================= FACULTY FILTER ================= --}}
                <div id="facultyFilters" class="flex flex-wrap items-center gap-2">

                    <span class="mr-1 text-xs font-bold uppercase tracking-wider text-slate-400">
                        Fakultas:
                    </span>

                    <button type="button"
                        data-faculty="All"
                        class="faculty-tab rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-bold text-white">
                        Semua
                    </button>

                    @foreach(['FIF','FIT','FIK','FKS','FRI','FTE','FK','FEB'] as $faculty)

                        <button type="button"
                            data-faculty="{{ $faculty }}"
                            class="faculty-tab rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-blue-100 hover:text-blue-700">
                            {{ $faculty }}
                        </button>

                    @endforeach

                </div>

            </div>

            {{-- ================= CARD GRID ================= --}}
            <div id="cardGrid" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                @foreach($cards as $card)

                    @php
                        $placeholder = [
                            'Action Card' => [
                                'from-amber-100 to-orange-100',
                                'text-amber-400',
                                'bolt'
                            ],
                            'Item Card' => [
                                'from-emerald-100 to-teal-100',
                                'text-emerald-400',
                                'inventory_2'
                            ],
                            'Mission Card' => [
                                'from-blue-100 to-indigo-100',
                                'text-blue-400',
                                'assignment'
                            ],
                            'Character Card' => [
                                'from-violet-100 to-indigo-100',
                                'text-violet-400',
                                'person'
                            ],
                        ];

                        [$bgGradient, $iconColor, $iconName] =
                            $placeholder[$card->category] ?? $placeholder['Character Card'];

                        $infoIcon = null;
                        $infoText = null;
                        $pill = $card->category;

                        switch ($card->category) {

                            case 'Character Card':
                                $summary = $card->description ?: $card->effect;
                                $infoIcon = 'auto_awesome';
                                $infoText = $card->buff
                                    ? '<strong>Buff:</strong> ' . e($card->buff)
                                    : null;
                                $pill = $card->faculty ?: 'Character';
                                break;

                            case 'Item Card':
                                $summary = $card->effect ?: $card->description;
                                $infoIcon = 'payments';
                                $infoText = $card->price !== null
                                    ? '<strong>Harga:</strong> ' . e($card->price) . ' Koin'
                                    : null;
                                break;

                            case 'Mission Card':
                                $summary = $card->task ?: $card->description;
                                $infoIcon = 'emoji_events';
                                $infoText = $card->reward_amount
                                    ? '<strong>Hadiah:</strong> ' . e($card->reward_amount) . ' ' . e($card->reward_type)
                                    : null;
                                break;

                            default:
                                $summary = $card->effect ?: $card->description;
                        }

                        $searchText = strtolower(implode(' ', array_filter([
                            $card->name,
                            $card->category,
                            $card->faculty,
                            $card->nickname ?? '',
                            $card->buff,
                            $card->effect,
                            $card->task,
                            $card->description,
                        ])));
                    @endphp

                    <article
                        class="catalog-card group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                        data-type="{{ $card->category }}"
                        data-faculty="{{ $card->faculty ?? '' }}"
                        data-search="{{ $searchText }}">

                        {{-- GAMBAR + NAMA --}}
                        <div class="relative h-72 overflow-hidden bg-gradient-to-br {{ $bgGradient }}">

                            @if($card->image)

                                <img src="{{ asset('storage/' . $card->image) }}"
                                    alt="{{ $card->name }}"
                                    class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">

                            @else

                                <div class="flex h-full items-center justify-center">
                                    <span class="material-symbols-outlined text-7xl {{ $iconColor }}">
                                        {{ $iconName }}
                                    </span>
                                </div>

                            @endif

                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#0F1F45]/90 to-transparent p-5 pt-12">
                                <span class="rounded-full bg-amber-400 px-3 py-1 text-xs font-bold text-[#26344A]">
                                    {{ $pill }}
                                </span>

                                <h3 class="mt-2 text-xl font-bold text-white">
                                    {{ $card->name }}
                                </h3>
                            </div>

                        </div>

                        {{-- INFORMASI --}}
                        <div class="flex flex-1 flex-col p-5">

                            <p class="line-clamp-2 text-sm leading-6 text-gray-500">
                                {{ $summary ?: 'Belum ada deskripsi.' }}
                            </p>

                            @if($infoText)

                                <p class="mt-3 flex items-start gap-2 rounded-xl bg-amber-50 p-3 text-xs text-gray-700">
                                    <span class="material-symbols-outlined text-base text-amber-500">
                                        {{ $infoIcon }}
                                    </span>
                                    <span>{!! $infoText !!}</span>
                                </p>

                            @endif

                            <div class="mt-auto pt-4">
                                <button type="button"
                                    class="detail-button block w-full rounded-xl bg-[#F3F5FA] py-2.5 text-center text-sm font-semibold text-[#3563F5] hover:bg-[#3563F5] hover:text-white"
                                    data-card-id="{{ $loop->iteration }}">
                                    Lihat Detail
                                </button>
                            </div>

                        </div>
                        {{-- DATA DETAIL POPUP --}}
                        <template id="card-detail-{{ $loop->iteration }}">
                        
                            <article class="grid grid-cols-1 overflow-hidden rounded-2xl bg-white md:grid-cols-2">
                        
                                {{-- GAMBAR --}}
                                <div class="min-h-80 bg-gradient-to-br from-blue-100 to-sky-100">
                        
                                    @if($card->image)
                        
                                        <img src="{{ asset('storage/' . $card->image) }}"
                                             alt="{{ $card->name }}"
                                             class="h-full w-full object-cover">
                        
                                    @else
                        
                                        <div class="flex h-full min-h-80 items-center justify-center">
                                            <span class="material-symbols-outlined text-7xl text-blue-600">
                                                {{ $iconName }}
                                            </span>
                                        </div>
                        
                                    @endif
                        
                                </div>
                        
                                {{-- INFORMASI --}}
                                <div class="p-6 md:p-8">
                        
                                    {{-- KATEGORI --}}
                                    <span class="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-extrabold text-blue-700">
                                        {{ $card->category }}
                                    </span>
                        
                                    {{-- NAMA KARTU --}}
                                    <h1 class="mt-4 text-3xl font-extrabold text-slate-900">
                                        {{ $card->name }}
                                    </h1>
                        
                                    {{-- CHARACTER CARD --}}
                                    @if($card->category === 'Character Card')
                        
                                        {{-- FAKULTAS --}}
                                        @if($card->faculty)
                                            <p class="mt-1 text-sm font-bold text-blue-600">
                                                Fakultas: {{ $card->faculty }}
                                            </p>
                                        @endif
                        
                                        {{-- JULUKAN --}}
                                        <div class="mt-5 rounded-xl bg-blue-50 p-4">
                        
                                            <p class="text-xs font-bold uppercase tracking-wider text-blue-500">
                                                Julukan Karakter
                                            </p>
                        
                                            <p class="mt-1 font-extrabold text-blue-800">
                                                {{ $card->nickname ?: '-' }}
                                            </p>
                        
                                        </div>
                        
                                        {{-- SKILL --}}
                                        <div class="mt-5">
                        
                                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                                Skill Karakter
                                            </p>
                        
                                            <p class="mt-1 text-sm leading-6 text-slate-700">
                                                {{ $card->buff ?: 'Belum ada skill karakter.' }}
                                            </p>
                        
                                        </div>
                        
                                    @endif
                        
                                    {{-- MISSION CARD --}}
                                    @if($card->category === 'Mission Card')
                        
                                        <div class="mt-5 rounded-xl bg-blue-50 p-4">
                        
                                            <p class="text-xs font-bold uppercase tracking-wider text-blue-500">
                                                Hadiah
                                            </p>
                        
                                            <p class="mt-1 font-extrabold text-blue-800">
                                                {{ $card->reward_amount ?? '-' }}
                                                {{ $card->reward_type }}
                                            </p>
                        
                                        </div>
                        
                                        <div class="mt-5">
                        
                                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                                Syarat Misi
                                            </p>
                        
                                            <p class="mt-1 text-sm leading-6 text-slate-700">
                                                {{ $card->task ?: 'Belum ada syarat misi.' }}
                                            </p>
                        
                                        </div>
                        
                                    @endif
                        
                                    {{-- ACTION CARD --}}
                                    @if($card->category === 'Action Card')
                        
                                        <div class="mt-5 rounded-xl bg-blue-50 p-4">
                        
                                            <p class="text-xs font-bold uppercase tracking-wider text-blue-500">
                                                Nilai
                                            </p>
                        
                                            <p class="mt-1 font-extrabold text-blue-800">
                                                {{ $card->value ?? '-' }}
                                            </p>
                        
                                        </div>
                        
                                        <div class="mt-5">
                        
                                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                                Efek Action
                                            </p>
                        
                                            <p class="mt-1 text-sm leading-6 text-slate-700">
                                                {{ $card->effect ?: 'Belum ada efek kartu.' }}
                                            </p>
                        
                                        </div>
                        
                                    @endif
                        
                                    {{-- ITEM CARD --}}
                                    @if($card->category === 'Item Card')
                        
                                        <div class="mt-5 rounded-xl bg-blue-50 p-4">
                        
                                            <p class="text-xs font-bold uppercase tracking-wider text-blue-500">
                                                Harga
                                            </p>
                        
                                            <p class="mt-1 font-extrabold text-blue-800">
                                                {{ $card->price ?? '-' }} Koin
                                            </p>
                        
                                        </div>
                        
                                        <div class="mt-5">
                        
                                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                                Efek Item
                                            </p>
                        
                                            <p class="mt-1 text-sm leading-6 text-slate-700">
                                                {{ $card->effect ?: 'Belum ada efek item.' }}
                                            </p>
                        
                                        </div>
                        
                                    @endif
                        
                                    {{-- RATING BINTANG --}}
                                    @if(in_array($card->category, ['Character Card', 'Mission Card', 'Action Card']))
                        
                                        <div class="mt-5">
                        
                                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                                {{ $card->category === 'Character Card' ? 'Rating Karakter' : 'Rating Kartu' }}
                                            </p>
                        
                                            <div class="mt-2 flex items-center gap-1">
                        
                                                @for($i = 1; $i <= 5; $i++)
                        
                                                    @if($i <= ($card->stars ?? 0))
                        
                                                        <span class="material-symbols-outlined text-2xl text-amber-400"
                                                              style="font-variation-settings: 'FILL' 1;">
                                                            star
                                                        </span>
                        
                                                    @else
                        
                                                        <span class="material-symbols-outlined text-2xl text-slate-300">
                                                            star
                                                        </span>
                        
                                                    @endif
                        
                                                @endfor
                        
                                                <span class="ml-2 text-sm font-semibold text-slate-500">
                                                    {{ $card->stars ?? 0 }}/5
                                                </span>
                        
                                            </div>
                        
                                        </div>
                        
                                    @endif
                        
                                    {{-- DESKRIPSI --}}
                                    @if($card->description)
                        
                                        <div class="mt-5">
                        
                                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                                Deskripsi
                                            </p>
                        
                                            <p class="mt-1 text-sm leading-6 text-slate-700">
                                                {{ $card->description }}
                                            </p>
                        
                                        </div>
                        
                                    @endif
                        
                                    {{-- TOMBOL KEMBALI --}}
                                    <button type="button"
                                        class="close-detail-modal mt-8 inline-flex items-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-800">
                        
                                        <span class="material-symbols-outlined text-base">
                                            arrow_back
                                        </span>
                        
                                        Kembali
                        
                                    </button>
                        
                                </div>
                        
                            </article>
                        
                        </template>

                    </article>

                @endforeach

            </div>

            {{-- ================= EMPTY STATE ================= --}}
            <div id="emptyState"
                class="{{ $cards->isEmpty() ? '' : 'hidden' }} rounded-2xl border border-dashed border-slate-300 px-6 py-12 text-center">

                <span class="material-symbols-outlined text-4xl text-slate-300">
                    search_off
                </span>

                <p class="mt-2 font-bold text-slate-700">
                    {{ $cards->isEmpty() ? 'Belum ada kartu tersedia' : 'Kartu tidak ditemukan' }}
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    Kartu yang ditambahkan oleh admin akan muncul di halaman ini.
                </p>

            </div>

        </section>

        {{-- ================= INFORMATION NOTE ================= --}}
        <section class="mt-6 flex flex-col gap-3 rounded-2xl border border-blue-100 bg-blue-50 p-5 sm:flex-row sm:items-start">

            <span class="material-symbols-outlined text-2xl text-blue-700">
                info
            </span>

            <div>
                <h3 class="font-bold text-blue-900">
                    Informasi aturan kartu
                </h3>

                <p class="mt-1 text-sm leading-6 text-blue-800">
                    Seluruh informasi kartu ditampilkan berdasarkan data yang dikelola oleh admin.
                    Kartu baru akan otomatis muncul setelah admin menyimpannya.
                </p>
            </div>

        </section>

    </div>
</div>

{{-- =========================================
     DETAIL MODAL
========================================== --}}
<div id="cardModal"
    role="dialog"
    aria-modal="true"
    aria-label="Detail kartu"
    class="fixed inset-0 z-[9999] hidden items-center justify-center overflow-y-auto bg-slate-950/60 p-3 backdrop-blur-sm md:p-6">

    <div id="modalContent"
        class="relative my-auto w-full max-w-[1080px] overflow-hidden rounded-[24px] bg-white shadow-2xl">
    </div>

</div>

{{-- ================= JAVASCRIPT ================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const tabs = document.querySelectorAll('.category-tab');
    const summaryButtons = document.querySelectorAll('.category-summary');
    const facultyFilters = document.getElementById('facultyFilters');
    const facultyTabs = document.querySelectorAll('.faculty-tab');
    const cards = document.querySelectorAll('.catalog-card');
    const searchInput = document.getElementById('cardSearch');
    const emptyState = document.getElementById('emptyState');

    let activeCategory = 'All';
    let activeFaculty = 'All';

    // ================= CATEGORY FILTER =================
    function setCategory(category) {

        activeCategory = category;
        activeFaculty = 'All';

        tabs.forEach(tab => {

            const selected = tab.dataset.filter === category;

            tab.classList.toggle('bg-blue-700', selected);
            tab.classList.toggle('text-white', selected);
            tab.classList.toggle('font-bold', selected);

            tab.classList.toggle('bg-slate-100', !selected);
            tab.classList.toggle('text-slate-600', !selected);

        });

        const showFaculty =
            category === 'All' ||
            category === 'Character Card';

        facultyFilters.classList.toggle('hidden', !showFaculty);

        facultyTabs.forEach(button => {

            const selected = button.dataset.faculty === 'All';

            button.classList.toggle('bg-slate-900', selected);
            button.classList.toggle('text-white', selected);

            button.classList.toggle('bg-slate-100', !selected);
            button.classList.toggle('text-slate-600', !selected);

        });

        filterCards();
    }

    // ================= FILTER CARDS =================
    function filterCards() {

        const keyword = searchInput.value.trim().toLowerCase();

        let visible = 0;

        cards.forEach(card => {

            const categoryMatch =
                activeCategory === 'All' ||
                card.dataset.type === activeCategory;

            const facultyMatch =
                activeFaculty === 'All' ||
                card.dataset.faculty === activeFaculty;

            const searchMatch =
                card.dataset.search.includes(keyword);

            const show =
                categoryMatch &&
                facultyMatch &&
                searchMatch;

            card.classList.toggle('hidden', !show);

            if (show) visible++;

        });

        emptyState.classList.toggle('hidden', visible > 0);
    }

    // ================= CATEGORY TABS =================
    tabs.forEach(tab => {

        tab.addEventListener('click', function () {
            setCategory(this.dataset.filter);
        });

    });

    // ================= CATEGORY SUMMARY =================
    summaryButtons.forEach(button => {

        button.addEventListener('click', function () {

            setCategory(this.dataset.category);

            document.getElementById('categoryTabs').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        });

    });

    // ================= FACULTY FILTER =================
    facultyTabs.forEach(button => {

        button.addEventListener('click', function () {

            activeFaculty = this.dataset.faculty;

            facultyTabs.forEach(item => {

                const selected = item === button;

                item.classList.toggle('bg-slate-900', selected);
                item.classList.toggle('text-white', selected);

                item.classList.toggle('bg-slate-100', !selected);
                item.classList.toggle('text-slate-600', !selected);

            });

            filterCards();

        });

    });

    // ================= SEARCH =================
    searchInput.addEventListener('input', filterCards);

    // ================= DETAIL MODAL =================
    const modal = document.getElementById('cardModal');
    const modalContent = document.getElementById('modalContent');

    let lastFocusedButton = null;

    function openModal(button) {

        const cardId = button.dataset.cardId;

        const template = document.getElementById(
            'card-detail-' + cardId
        );

        if (!template) return;

        lastFocusedButton = button;

        // Masukkan isi template kartu ke popup
        modalContent.replaceChildren(
            template.content.cloneNode(true)
        );

        // Tampilkan popup
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        // Kunci scroll halaman belakang
        document.body.classList.add('overflow-hidden');

        // Tombol kembali
        const backButton = modalContent.querySelector(
            '.close-detail-modal'
        );

        if (backButton) {
            backButton.addEventListener('click', closeModal);
            backButton.focus();
        }

    }

    function closeModal() {

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        document.body.classList.remove('overflow-hidden');

        modalContent.replaceChildren();

        if (lastFocusedButton) {
            lastFocusedButton.focus();
        }

    }

    // ================= OPEN DETAIL =================
    document.querySelectorAll('.detail-button').forEach(button => {

        button.addEventListener('click', function () {
            openModal(this);
        });

    });

    // ================= CLICK OUTSIDE =================
    modal.addEventListener('click', function (event) {

        if (event.target === modal) {
            closeModal();
        }

    });

    // ================= ESCAPE KEY =================
    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            !modal.classList.contains('hidden')
        ) {
            closeModal();
        }

    });

    // ================= INITIAL VIEW =================
    setCategory('All');

});
</script>

@endsection
