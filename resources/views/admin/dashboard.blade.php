@extends('layouts.admin')

@section('title', 'Dashboard - Road To Graduation')

@section('heading', 'Selamat datang, ' . (auth()->user()->name ?? 'Admin') . '!')

@php
    $stats = [
        [
            'Total Card',
            $totalCard ?? 0,
            'bi-collection',
            'primary',
            'admin.karakter.index'
        ],
        [
            'Action Card',
            $totalAction ?? 0,
            'bi-lightning-charge',
            'warning',
            'admin.karakter.index'
        ],
        [
            'Total Guides',
            $totalGuides ?? 0,
            'bi-journal-bookmark',
            'success',
            'admin.guides.index'
        ],
    ];
@endphp

@section('content')


{{-- STATISTIK DASHBOARD --}}
<section class="row g-3 mb-4">

    @foreach ($stats as [$label, $value, $icon, $color, $route])

        <div class="col-12 col-md-4">

            <a
                href="{{ Route::has($route) ? route($route) : '#' }}"
                class="card-soft stat-card d-block p-4 h-100 text-decoration-none"
            >

                <div class="icon-box bg-{{ $color }}-subtle
                            text-{{ $color }}
                            d-flex align-items-center
                            justify-content-center mb-3">

                    <i class="bi {{ $icon }}"></i>

                </div>

                <div class="text-secondary fw-semibold">
                    {{ $label }}
                </div>

                <div class="display-6 fw-bold text-dark">
                    {{ number_format($value, 0, ',', '.') }}
                </div>

            </a>

        </div>

    @endforeach

</section>


{{-- ARSIP GUIDES --}}
<section class="guides-section mb-4">

    {{-- HEADER --}}
    <div class="guides-header">

        <div class="d-flex align-items-center gap-3">

            <div class="header-icon">
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>

            <div>

                <h2 class="guides-title">
                    Arsip Modul Tutorial & Panduan Kurikulum
                </h2>

                <p class="guides-subtitle">
                    Daftar konten panduan yang tersedia.
                </p>

            </div>

        </div>

        <span class="guide-total">
            {{ $totalGuides ?? 0 }} Guides
        </span>

    </div>


    {{-- TABEL GUIDES --}}
    <div class="guides-table-wrapper">

        <div class="table-responsive">

            <table class="guides-table">

                <thead>

                    <tr>
                        <th class="col-number">No.</th>
                        <th class="col-title">Judul Guide</th>
                        <th>Content</th>
                        <th class="col-order">Urutan</th>
                        <th class="col-date">Tanggal Dibuat</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($guides as $index => $item)

                        <tr
                            class="guide-row"
                            data-title="{{ \Illuminate\Support\Str::lower($item->title ?? '') }}"
                            data-content="{{ \Illuminate\Support\Str::lower(strip_tags($item->content ?? '')) }}"
                        >

                            {{-- NOMOR --}}
                            <td class="text-center">

                                <span class="number-text">
                                    {{ $index + 1 }}
                                </span>

                            </td>

                            {{-- JUDUL --}}
                            <td>

                                <div class="guide-title-wrap">

                                    <div class="guide-icon">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </div>

                                    <span class="guide-title">
                                        {{ $item->title }}
                                    </span>

                                </div>

                            </td>

                            {{-- CONTENT --}}
                            <td>

                                <div class="guide-content">

                                    {{ \Illuminate\Support\Str::limit(
                                        strip_tags($item->content ?? ''),
                                        150
                                    ) ?: '-' }}

                                </div>

                            </td>

                            {{-- URUTAN --}}
                            <td class="text-center">

                                <span class="order-number">
                                    {{ $item->sort_order ?? '-' }}
                                </span>

                            </td>

                            {{-- TANGGAL --}}
                            <td>

                                <span class="guide-date">

                                    <i class="bi bi-calendar3 me-1"></i>

                                    {{ $item->created_at
                                        ? $item->created_at->format('d M Y')
                                        : '-' }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="empty-state">

                                <i class="bi bi-journal-x"></i>

                                <h5>Belum Ada Guide</h5>

                                <p>
                                    Guides yang ditambahkan akan muncul
                                    di tabel ini.
                                </p>

                            </td>

                        </tr>

                    @endforelse


                    {{-- HASIL PENCARIAN KOSONG --}}
                    <tr id="emptySearch" class="d-none">

                        <td colspan="5" class="empty-state">

                            <i class="bi bi-search"></i>

                            <h5>Guide Tidak Ditemukan</h5>

                            <p>
                                Coba gunakan kata kunci yang berbeda.
                            </p>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>


        {{-- FOOTER TABEL --}}
        <div class="guides-footer">

            <div class="footer-info">

                <i class="bi bi-info-circle"></i>

                <span id="guideCount">
                    Menampilkan {{ $guides->count() }}
                    dari {{ $totalGuides ?? 0 }} Guides
                </span>

            </div>

            <a
                href="{{ route('admin.guides.index') }}"
                class="btn-manage-guides"
            >

                <i class="bi bi-journal-text"></i>

                Lihat Kelola Guides

                <i class="bi bi-arrow-right"></i>

            </a>

        </div>

    </div>

</section>

@endsection


{{-- CSS --}}
@push('styles')

<style>

    /* =========================
       SEARCH BANNER
    ========================= */

    .search-hero {
        background: #edf1fa;
        border: 1px solid #dce3f0;
        color: #26334d;
    }

    .search-bar {
        background: #ffffff;
        border: 1px solid #d5dceb;
        border-radius: 16px;
        padding: 8px 12px 8px 18px;
    }

    .search-input {
        width: 100%;
        border: none;
        outline: none;
        background: transparent;
        color: #1e293b;
        font-size: 15px;
        font-weight: 500;
        padding: 10px 0;
    }

    .search-input::placeholder {
        color: #7b8496;
    }

    .btn-search {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        flex-shrink: 0;
    }

    .btn-clear {
        border: none;
        background: #e9edf5;
        color: #475569;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        flex-shrink: 0;
    }


    /* =========================
       STATISTIK
    ========================= */

    .stat-card {
        background: #ffffff;
        border: 1px solid #dce2ed;
        transition: all .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, .06);
    }


    /* =========================
       GUIDES SECTION
    ========================= */

    .guides-section {
        background: #ffffff;
        border: 1px solid #d8dfeb;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 4px 14px rgba(31, 45, 70, .05);
    }

    .guides-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 22px;
    }

    .header-icon {
        width: 48px;
        height: 48px;
        background: #e8efff;
        color: #2855cf;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        flex-shrink: 0;
    }

    .guides-title {
        font-size: 21px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 4px;
        line-height: 1.35;
    }

    .guides-subtitle {
        font-size: 14px;
        color: #64748b;
        margin: 0;
    }

    .guide-total {
        background: #eaf0ff;
        color: #244dc4;
        border: 1px solid #cbd8ff;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
    }


    /* =========================
       TABLE CONTAINER
    ========================= */

    .guides-table-wrapper {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
    }

    .guides-table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
        background: #ffffff;
        color: #1e293b;
        margin: 0;
    }


    /* =========================
       TABLE HEADER
    ========================= */

    .guides-table thead {
        background: #e4ecfa;
    }

    .guides-table thead th {
        background: #e4ecfa;
        color: #243b64;
        font-size: 13px;
        font-weight: 700;
        padding: 15px 16px;
        text-align: left;
        vertical-align: middle;
        border-right: 1px solid #c4d1e6;
        border-bottom: 2px solid #b8c8df;
        white-space: nowrap;
    }

    .guides-table thead th:last-child {
        border-right: none;
    }


    /* =========================
       TABLE BODY
    ========================= */

    .guides-table tbody td {
        background: #ffffff;
        color: #263244;
        padding: 16px;
        font-size: 14px;
        vertical-align: middle;
        border-right: 1px solid #d5dce6;
        border-bottom: 1px solid #d5dce6;
    }

    .guides-table tbody td:last-child {
        border-right: none;
    }

    .guides-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Zebra striping */
    .guides-table tbody tr:nth-child(even) td {
        background: #f4f6fa;
    }

    /* Hover */
    .guides-table tbody tr.guide-row:hover td {
        background: #eaf1ff;
    }

    .col-number {
        width: 60px;
        text-align: center !important;
    }

    .col-title {
        width: 25%;
    }

    .col-order {
        width: 85px;
        text-align: center !important;
    }

    .col-date {
        width: 145px;
    }


    /* =========================
       TABLE CONTENT
    ========================= */

    .number-text {
        font-weight: 600;
        color: #334155;
    }

    .guide-title-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .guide-icon {
        width: 36px;
        height: 36px;
        background: #e6edff;
        border: 1px solid #cdd9fb;
        color: #2855cf;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 17px;
    }

    .guide-title {
        color: #17243b;
        font-weight: 600;
        font-size: 14px;
        line-height: 1.5;
    }

    .guide-content {
        color: #475569;
        font-size: 14px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .order-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 28px;
        padding: 0 8px;
        border-radius: 7px;
        background: #e8edf5;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .guide-date {
        color: #475569;
        font-size: 13px;
        font-weight: 500;
        white-space: nowrap;
    }


    /* =========================
       FOOTER TABLE
    ========================= */

    .guides-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        background: #f8faff;
        border-top: 1px solid #cbd5e1;
        padding: 16px;
    }

    .footer-info {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #475569;
        font-weight: 500;
    }

    .btn-manage-guides {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 10px 17px;
        border-radius: 9px;
        background: #2855cf;
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: background .2s ease;
    }

    .btn-manage-guides:hover {
        background: #1c3fa7;
        color: #ffffff;
    }


    /* =========================
       EMPTY STATE
    ========================= */

    .guides-table td.empty-state {
        text-align: center;
        padding: 35px 20px;
        background: #ffffff;
    }

    .empty-state i {
        font-size: 36px;
        color: #64748b;
    }

    .empty-state h5 {
        margin-top: 12px;
        color: #1e293b;
        font-weight: 600;
    }

    .empty-state p {
        color: #64748b;
        margin-bottom: 0;
    }


    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 767px) {

        .guides-section {
            padding: 15px;
        }

        .guides-title {
            font-size: 17px;
        }

        .header-icon {
            width: 40px;
            height: 40px;
        }

        .guides-table thead th,
        .guides-table tbody td {
            padding: 12px;
        }

        .guides-footer {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-manage-guides {
            width: 100%;
        }

    }

</style>

@endpush


{{-- JAVASCRIPT --}}
@push('scripts')

<script>

(function () {

    const form = document.getElementById('searchForm');
    const input = document.getElementById('q');
    const clear = document.getElementById('clearQ');
    const rows = document.querySelectorAll('.guide-row');
    const emptySearch = document.getElementById('emptySearch');
    const guideCount = document.getElementById('guideCount');

    const totalGuides = {{ (int) ($totalGuides ?? 0) }};

    function filterGuides() {

        const keyword = input.value.trim().toLowerCase();

        let visibleCount = 0;

        rows.forEach(function (row) {

            const title = row.dataset.title || '';
            const content = row.dataset.content || '';

            const match =
                title.includes(keyword) ||
                content.includes(keyword);

            row.classList.toggle('d-none', !match);

            if (match) {
                visibleCount++;
            }

        });

        clear.classList.toggle('d-none', keyword === '');

        emptySearch.classList.toggle(
            'd-none',
            keyword === '' || visibleCount > 0 || rows.length === 0
        );

        if (keyword !== '') {

            guideCount.textContent =
                visibleCount + ' hasil pencarian';

        } else {

            guideCount.textContent =
                'Menampilkan ' + visibleCount +
                ' dari ' + totalGuides + ' Guides';

        }

    }

    input.addEventListener('input', filterGuides);

    clear.addEventListener('click', function () {

        input.value = '';

        filterGuides();

        input.focus();

    });

    form.addEventListener('submit', function (e) {

        e.preventDefault();

        filterGuides();

    });

    filterGuides();

})();

</script>

@endpush