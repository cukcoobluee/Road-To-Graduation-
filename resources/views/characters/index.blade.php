
@extends('layouts.app')

@section('title', 'Card Collection | Road to Graduation')

@section('content')

<div class="min-h-screen">
    <div class="relative mx-auto w-full max-w-[1440px] px-4 py-8 md:px-8 lg:px-10">

        <div class="pointer-events-none absolute left-1/2 top-10 -z-10 h-72 w-3/4 -translate-x-1/2 rounded-full bg-blue-100/70 blur-3xl"></div>

        {{-- BREADCRUMB --}}
        <nav class="mb-5 flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 hover:text-blue-700">
                <span class="material-symbols-outlined text-base">home</span>
                Beranda
            </a>
            <span>/</span>
            <span class="font-semibold text-blue-700">Card Collection</span>
        </nav>

        {{-- HEADER --}}
        <header class="mb-8 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
            <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-blue-700">
                    <span class="material-symbols-outlined text-base">style</span>
                    Road to Graduation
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

        {{-- CATEGORY SUMMARY --}}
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

        {{-- MAIN CATALOG --}}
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

                        <input id="cardSearch" type="search"
                            placeholder="Cari nama kartu atau kemampuan..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                    </div>
                </div>

                {{-- CATEGORY TABS --}}
                <div class="flex flex-wrap gap-2" id="categoryTabs">

                    <button type="button" data-filter="All"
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

                {{-- FACULTY FILTER --}}
                <div id="facultyFilters" class="flex flex-wrap items-center gap-2">

                    <span class="mr-1 text-xs font-bold uppercase tracking-wider text-slate-400">
                        Fakultas:
                    </span>

                    <button type="button" data-faculty="All"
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

            {{-- CARD GRID --}}
            <div id="cardGrid" class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                @foreach($cards as $index => $card)

                    @php
                        $colors = [
                            'Action Card' => [
                                'bg' => 'from-amber-100 to-orange-100',
                                'badge' => 'bg-amber-100 text-amber-700',
                                'text' => 'text-amber-600',
                                'button' => 'bg-amber-50 text-amber-700 hover:bg-amber-100',
                            ],
                            'Item Card' => [
                                'bg' => 'from-emerald-100 to-teal-100',
                                'badge' => 'bg-emerald-100 text-emerald-700',
                                'text' => 'text-emerald-600',
                                'button' => 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100',
                            ],
                            'Mission Card' => [
                                'bg' => 'from-blue-100 to-indigo-100',
                                'badge' => 'bg-blue-100 text-blue-700',
                                'text' => 'text-blue-600',
                                'button' => 'bg-blue-50 text-blue-700 hover:bg-blue-100',
                            ],
                            'Character Card' => [
                                'bg' => 'from-violet-100 to-indigo-100',
                                'badge' => 'bg-violet-100 text-violet-700',
                                'text' => 'text-violet-600',
                                'button' => 'bg-violet-50 text-violet-700 hover:bg-violet-100',
                            ],
                        ];

                        $style = $colors[$card->category] ?? $colors['Character Card'];

                        $searchText = strtolower(implode(' ', array_filter([
                            $card->name,
                            $card->category,
                            $card->faculty,
                            $card->buff,
                            $card->effect,
                            $card->task,
                            $card->description,
                        ])));

                        $detailEffect = match($card->category) {
                            'Character Card' => $card->effect,
                            'Action Card' => $card->effect,
                            'Item Card' => $card->effect,
                            'Mission Card' => $card->task,
                            default => $card->description,
                        };
                    @endphp

                    <article
                        class="catalog-card group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-lg"
                        data-type="{{ $card->category }}"
                        data-faculty="{{ $card->faculty ?? '' }}"
                        data-search="{{ $searchText }}">

                        {{-- IMAGE --}}
                        <div class="relative h-56 overflow-hidden bg-gradient-to-br {{ $style['bg'] }}">

                            @if($card->image)
                                <img
                                    src="{{ asset('storage/' . $card->image) }}"
                                    alt="{{ $card->name }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-full items-center justify-center">
                                    <span class="material-symbols-outlined text-7xl {{ $style['text'] }}">
                                        {{ $card->category === 'Character Card' ? 'person' : ($card->category === 'Action Card' ? 'bolt' : ($card->category === 'Item Card' ? 'inventory_2' : 'assignment')) }}
                                    </span>
                                </div>
                            @endif

                            {{-- CATEGORY BADGE --}}
                            <span class="absolute left-4 top-4 rounded-full px-3 py-1.5 text-xs font-extrabold shadow-sm {{ $style['badge'] }}">
                                {{ $card->category }}
                            </span>

                            {{-- CARD NUMBER --}}
                            <span class="absolute right-4 top-4 rounded-full bg-slate-900/70 px-3 py-1.5 text-xs font-bold text-white backdrop-blur">
                                #{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                        </div>

                        {{-- CARD INFORMATION --}}
                        <div class="p-5">

                            <h3 class="text-lg font-extrabold leading-snug text-slate-900">
                                {{ $card->name }}
                            </h3>

                            {{-- CHARACTER --}}
                            @if($card->category === 'Character Card')

                                <div class="mt-3 rounded-xl bg-violet-50 p-3">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-violet-500">
                                        Special Buff
                                    </p>

                                    <p class="mt-1 font-extrabold text-violet-800">
                                        {{ $card->buff ?: '-' }}
                                    </p>
                                </div>

                                <div class="mt-3">
                                    <p class="text-xs font-bold text-slate-500">
                                        Kemampuan Karakter
                                    </p>
                                    <p class="mt-1 text-sm leading-6 text-slate-600">
                                        {{ $card->effect ?: $card->description }}
                                    </p>
                                </div>

                                @if($card->faculty)
                                    <p class="mt-3 text-xs font-bold text-violet-600">
                                        Fakultas: {{ $card->faculty }}
                                    </p>
                                @endif

                            {{-- ACTION --}}
                            @elseif($card->category === 'Action Card')

                                <div class="mt-3">
                                    <p class="text-xs font-bold text-slate-500">
                                        Efek Kartu
                                    </p>
                                    <p class="mt-1 text-sm leading-6 text-slate-600">
                                        {{ $card->effect ?: $card->description ?: 'Belum ada deskripsi.' }}
                                    </p>
                                </div>

                            {{-- ITEM --}}
                            @elseif($card->category === 'Item Card')

                                <div class="mt-3 rounded-xl bg-emerald-50 p-3">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">
                                        Harga Item
                                    </p>
                                    <p class="mt-1 font-extrabold text-emerald-800">
                                        {{ $card->price !== null ? $card->price . ' Koin' : '-' }}
                                    </p>
                                </div>

                                <p class="mt-3 text-sm leading-6 text-slate-600">
                                    {{ $card->effect ?: $card->description ?: 'Belum ada deskripsi.' }}
                                </p>

                            {{-- MISSION --}}
                            @elseif($card->category === 'Mission Card')

                                <div class="mt-3">
                                    <p class="text-xs font-bold text-slate-500">
                                        Tugas Misi
                                    </p>
                                    <p class="mt-1 text-sm leading-6 text-slate-600">
                                        {{ $card->task ?: $card->description ?: 'Belum ada deskripsi.' }}
                                    </p>
                                </div>

                                <div class="mt-3 rounded-xl bg-blue-50 p-3">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-blue-600">
                                        Hadiah
                                    </p>
                                    <p class="mt-1 font-extrabold text-blue-800">
                                        {{ $card->reward_amount ?? '-' }}
                                        {{ $card->reward_type ?? '' }}
                                    </p>
                                </div>

                            @endif

                            {{-- DETAIL BUTTON --}}
                            <button type="button"
                                class="detail-button mt-4 flex w-full items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold transition {{ $style['button'] }}"
                                data-title="{{ $card->name }}"
                                data-subtitle="{{ $card->category }}{{ $card->faculty ? ' • ' . $card->faculty : '' }}"
                                data-effect="{{ $detailEffect ?: $card->description ?: 'Belum ada informasi tambahan.' }}"
                                data-extra="{{ $card->category === 'Character Card' ? 'Buff: ' . ($card->buff ?: '-') : ($card->category === 'Item Card' ? 'Harga: ' . ($card->price ?? '-') . ' Koin' : ($card->category === 'Mission Card' ? 'Hadiah: ' . ($card->reward_amount ?? '-') . ' ' . ($card->reward_type ?? '') : '')) }}">

                                Lihat Detail
                                <span class="material-symbols-outlined text-base">
                                    arrow_forward
                                </span>
                            </button>

                        </div>
                    </article>

                @endforeach

            </div>

            {{-- EMPTY STATE --}}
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

        {{-- INFORMATION NOTE --}}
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

{{-- DETAIL MODAL --}}
<div id="cardModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">

    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">

        <div class="mb-5 flex items-start justify-between">
            <div>
                <p id="modalSubtitle"
                    class="text-xs font-bold uppercase tracking-wider text-violet-600">
                </p>

                <h3 id="modalTitle"
                    class="mt-1 text-xl font-extrabold text-slate-900">
                </h3>
            </div>

            <button type="button" id="closeModal"
                class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div class="rounded-xl bg-slate-50 p-4">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                Informasi Kartu
            </p>

            <p id="modalEffect"
                class="mt-2 text-sm leading-6 text-slate-700">
            </p>

            <p id="modalExtra"
                class="mt-3 text-sm font-semibold text-violet-700">
            </p>
        </div>

        <button type="button" id="closeModalBottom"
            class="mt-5 w-full rounded-xl bg-blue-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-blue-800">
            Tutup
        </button>

    </div>
</div>

{{-- JAVASCRIPT --}}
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

        // Filter fakultas hanya untuk Character Card
        const showFaculty = category === 'All' || category === 'Character Card';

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

    // CATEGORY TABS
    tabs.forEach(tab => {

        tab.addEventListener('click', function () {
            setCategory(this.dataset.filter);
        });

    });

    // CATEGORY SUMMARY
    summaryButtons.forEach(button => {

        button.addEventListener('click', function () {

            setCategory(this.dataset.category);

            document.getElementById('categoryTabs').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        });

    });

    // FACULTY FILTER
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

    // SEARCH
    searchInput.addEventListener('input', filterCards);

    // DETAIL MODAL
    const modal = document.getElementById('cardModal');

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.querySelectorAll('.detail-button').forEach(button => {

        button.addEventListener('click', function () {

            document.getElementById('modalTitle').textContent =
                this.dataset.title;

            document.getElementById('modalSubtitle').textContent =
                this.dataset.subtitle;

            document.getElementById('modalEffect').textContent =
                this.dataset.effect;

            document.getElementById('modalExtra').textContent =
                this.dataset.extra;

            modal.classList.remove('hidden');
            modal.classList.add('flex');

        });

    });

    document.getElementById('closeModal').addEventListener('click', closeModal);

    document.getElementById('closeModalBottom').addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {
            closeModal();
        }

    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeModal();
        }

    });

    // INITIAL VIEW
    setCategory('All');

});
</script>

@endsection
