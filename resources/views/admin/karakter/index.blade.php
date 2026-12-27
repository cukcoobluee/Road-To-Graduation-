@extends('layouts.admin')

@section('content')

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Kelola Kartu</h2>
            <p class="text-muted mb-0">
                Kelola Character, Mission, Action, dan Item Card Road To Graduation.
            </p>
        </div>

        <button type="button" class="btn btn-primary rounded-3 px-4"
                onclick="openCreateDrawer()">
            <i class="bi bi-plus-lg me-2"></i>
            Tambah Kartu
        </button>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ALERT VALIDATION --}}
    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Data belum berhasil disimpan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
@php
    $categories = [
        ['name' => 'Action Card', 'count' => 40, 'color' => 'warning', 'icon' => 'bi-lightning-charge'],
        ['name' => 'Item Card', 'count' => 30, 'color' => 'success', 'icon' => 'bi-box-seam'],
        ['name' => 'Mission Card', 'count' => 36, 'color' => 'primary', 'icon' => 'bi-journal-check'],
        ['name' => 'Character Card', 'count' => 24, 'color' => 'info', 'icon' => 'bi-person-badge'],
    ];
@endphp

<div class="row g-3 mb-4">

    @foreach($categories as $category)

        <div class="col-xl-3 col-md-6 col-12">

            <div class="card border-0 bg-white shadow-sm rounded-4 h-100">

                <div class="card-body  p-4">

                    <div class="d-flex justify-content-between align-items-center gap-2">

                        <div>

                            <p class="text-muted small mb-2">
                                {{ $category['name'] }}
                            </p>

                            <h3 class="fw-bold mb-0">
                                {{ $cards->where('category', $category['name'])->count() }}

                                <small class="text-muted fs-6 fw-normal">
                                    / {{ $category['count'] }}
                                </small>
                            </h3>

                        </div>

                        <div class="bg-{{ $category['color'] }} bg-opacity-10 rounded-4 d-flex align-items-center justify-content-center"
                             style="width: 60px; height: 60px; flex-shrink: 0;">

                            <i class="bi {{ $category['icon'] }} fs-3 text-{{ $category['color'] }}"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>
    {{-- FILTER DAN SEARCH --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">

            <div class="row g-3 align-items-center">

                <div class="col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>

                        <input type="text" id="searchCard"
                               class="form-control bg-light border-0 shadow-none"
                               placeholder="Cari nama kartu, fakultas, atau efek...">
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">

                        <button type="button"
                                class="btn btn-primary btn-sm rounded-pill px-3 filter-btn active"
                                data-filter="All">
                            Semua
                        </button>

                        @foreach($categories as $category)
                            <button type="button"
                                    class="btn btn-light btn-sm rounded-pill px-3 filter-btn"
                                    data-filter="{{ $category['name'] }}">
                                {{ $category['name'] }}
                            </button>
                        @endforeach

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- DAFTAR KARTU --}}
    <div class="row g-4" id="cardList">

        @forelse($cards as $card)

            <div class="col-xl-3 col-lg-4 col-md-6 card-item"
                 data-category="{{ $card->category }}"
                 data-search="{{ strtolower($card->name.' '.$card->category.' '.$card->faculty.' '.$card->nickname.' '.$card->buff.' '.$card->skill.' '.$card->value.' '.$card->effect.' '.$card->task) }}">

                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

                    {{-- GAMBAR --}}
                    <div class="position-relative bg-light" style="height: 210px;">

                        @if($card->image)
                            <img src="{{ asset('storage/'.$card->image) }}"
                                 class="w-100 h-100"
                                 style="object-fit: cover;"
                                 alt="{{ $card->name }}">
                        @else
                            <div class="h-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-card-image text-secondary"
                                   style="font-size: 65px;"></i>
                            </div>
                        @endif

                        <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2">
                            {{ $card->category }}
                        </span>

                    </div>

                    {{-- INFORMASI KARTU --}}
                    <div class="card-body p-4">
                    
                        {{-- NAMA KARTU --}}
                        <h5 class="fw-bold mb-3">
                            {{ $card->name }}
                        </h5>
                    
                        {{-- ================= CHARACTER CARD ================= --}}
                        @if($card->category === 'Character Card')
                    
                            {{-- FAKULTAS --}}
                            <div class="bg-info bg-opacity-10 rounded-3 p-3 mb-3">
                                <small class="text-info fw-bold d-block">
                                    FAKULTAS
                                </small>
                    
                                <h5 class="fw-bold mb-0 mt-1">
                                    {{ $card->faculty }}
                                </h5>
                            </div>
                    
                            {{-- JULUKAN --}}
                            <div class="bg-light rounded-3 p-3 mb-3">
                                <small class="text-muted fw-bold d-block">
                                    JULUKAN
                                </small>
                    
                                <p class="mb-0 mt-1">
                                    {{ $card->nickname }}
                                </p>
                            </div>
                    
                            {{-- BUFF --}}
                            <div class="bg-light rounded-3 p-3 mb-3">
                                <small class="text-muted fw-bold d-block">
                                    BUFF
                                </small>

                                <p class="mb-0 mt-1">
                                    {{ $card->buff }}
                                </p>
                            </div>

                            {{-- SKILL --}}
                            <div class="bg-light rounded-3 p-3 mb-3">
                                <small class="text-muted fw-bold d-block">
                                    SKILL
                                </small>
                    
                                <p class="mb-0 mt-1">
                                    {{ $card->skill }}
                                </p>
                            </div>
                    
                        {{-- ================= MISSION CARD ================= --}}
                        @elseif($card->category === 'Mission Card')
                    
                            {{-- HADIAH --}}
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3 mb-3">
                                <small class="text-primary fw-bold d-block">
                                    HADIAH MISI
                                </small>
                    
                                <h5 class="fw-bold mb-0 mt-1">
                                    {{ $card->reward_amount }}
                                    {{ $card->reward_type }}
                                </h5>
                            </div>
                    
                            {{-- SYARAT MISI --}}
                            <div class="bg-light rounded-3 p-3 mb-3">
                                <small class="text-muted fw-bold d-block">
                                    SYARAT MISI
                                </small>
                    
                                <p class="mb-0 mt-1">
                                    {{ $card->task }}
                                </p>
                            </div>
                    
                        {{-- ================= ACTION CARD ================= --}}
                        @elseif($card->category === 'Action Card')
                    
                            {{-- NILAI AKSI --}}
                            <div class="bg-warning bg-opacity-10 rounded-3 p-3 mb-3">
                                <small class="text-warning fw-bold d-block">
                                    NILAI AKSI
                                </small>
                    
                                <h5 class="fw-bold mb-0 mt-1">
                                    {{ $card->value }}
                                </h5>
                            </div>
                    
                            {{-- EFEK AKSI --}}
                            <div class="bg-light rounded-3 p-3 mb-3">
                                <small class="text-muted fw-bold d-block">
                                    EFEK AKSI
                                </small>
                    
                                <p class="mb-0 mt-1">
                                    {{ $card->effect }}
                                </p>
                            </div>
                    
                        {{-- ================= ITEM CARD ================= --}}
                        @elseif($card->category === 'Item Card')
                    
                            {{-- HARGA ITEM --}}
                            <div class="bg-success bg-opacity-10 rounded-3 p-3 mb-3">
                                <small class="text-success fw-bold d-block">
                                    HARGA ITEM
                                </small>
                    
                                <h5 class="fw-bold mb-0 mt-1">
                                    {{ $card->price }} Koin
                                </h5>
                            </div>
                    
                            {{-- EFEK ITEM --}}
                            <div class="bg-light rounded-3 p-3 mb-3">
                                <small class="text-muted fw-bold d-block">
                                    EFEK ITEM
                                </small>
                    
                                <p class="mb-0 mt-1">
                                    {{ $card->effect }}
                                </p>
                            </div>
                    
                        @endif
                    
                        {{-- ================= BINTANG KARTU ================= --}}
                    
                            <div class="mt-3">
                    
                                <small class="text-muted fw-bold d-block mb-2">
                                    RATING KARTU
                                </small>
                    
                                <div class="d-flex align-items-center gap-1">
                    
                                    @for($i = 1; $i <= 5; $i++)
                    
                                        @if($i <= $card->stars)
                    
                                            <i class="bi bi-star-fill text-warning fs-5"></i>
                    
                                        @else
                    
                                            <i class="bi bi-star text-secondary fs-5"></i>
                    
                                        @endif
                    
                                    @endfor
                    
                                    <small class="text-muted ms-2">
                                        {{ $card->stars ?? 0 }}/5
                                    </small>
                    
                                </div>
                    
                            </div>

                    
                    </div>


                    {{-- AKSI --}}
                    <div class="card-footer bg-white border-0 px-4 pb-4 pt-0">
                        <div class="d-flex gap-2">

                            <button type="button"
                                    class="btn btn-outline-primary rounded-3 flex-fill"
                                    onclick="openEditDrawer(this)"
                                    data-id="{{ $card->id }}"
                                    data-category="{{ $card->category }}"
                                    data-name="{{ $card->name }}"
                                    data-faculty="{{ $card->faculty }}"
                                    data-nickname="{{ $card->nickname }}"
                                    data-buff="{{ $card->buff }}"
                                    data-skill="{{ $card->skill }}"
                                    data-value="{{ $card->value }}"
                                    data-stars="{{ $card->stars }}"
                                    data-effect="{{ $card->effect }}"
                                    data-task="{{ $card->task }}"
                                    data-price="{{ $card->price }}"
                                    data-reward_type="{{ $card->reward_type }}"
                                    data-reward_amount="{{ $card->reward_amount }}"
                                    data-image="{{ $card->image ? asset('storage/'.$card->image) : '' }}">

                                <i class="bi bi-pencil-square me-1"></i>
                                Edit
                            </button>

                            <form action="{{ route('admin.karakter.destroy', $card->id) }}"
                                  method="POST"
                                  data-confirm="Yakin ingin menghapus kartu {{ $card->name }}?">

                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="original_category" value="{{ $card->category }}">

                                <button type="submit"
                                        class="btn btn-outline-danger rounded-3">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        @empty

            <div class="col-12" id="emptyDatabase">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center py-5">

                        <i class="bi bi-collection text-muted"
                           style="font-size: 60px;"></i>

                        <h5 class="fw-bold mt-3">Belum Ada Data Kartu</h5>

                        <p class="text-muted">
                            Mulai tambahkan kartu untuk permainan Road To Graduation.
                        </p>

                        <button type="button" class="btn btn-primary rounded-3"
                                onclick="openCreateDrawer()">
                            <i class="bi bi-plus-lg me-2"></i>
                            Tambah Kartu Pertama
                        </button>

                    </div>
                </div>
            </div>

        @endforelse

    </div>

    {{-- EMPTY SEARCH --}}
    <div id="emptySearch" class="d-none">
        <div class="text-center py-5">
            <i class="bi bi-search text-muted" style="font-size: 50px;"></i>
            <h5 class="fw-bold mt-3">Kartu Tidak Ditemukan</h5>
            <p class="text-muted">Coba kata kunci atau kategori lainnya.</p>
        </div>
    </div>

</div>


{{-- ================================================= --}}
{{-- DRAWER TAMBAH DAN EDIT KARTU --}}
{{-- ================================================= --}}

<div class="offcanvas offcanvas-end"
     tabindex="-1"
     id="characterDrawer"
     style="width: 480px; max-width: 100%;">

    <div class="offcanvas-header border-bottom px-4 py-3">

        <div>
            <h5 class="offcanvas-title fw-bold" id="drawerTitle">
                Tambah Kartu
            </h5>

            <small class="text-muted">
                Lengkapi informasi kartu di bawah ini.
            </small>
        </div>

        <button type="button" class="btn-close"
                data-bs-dismiss="offcanvas"></button>

    </div>

    <div class="offcanvas-body p-4">

        <form id="cardForm"
              action="{{ route('admin.karakter.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="original_category" id="original_category">
            <input type="hidden" name="card_id" id="card_id">

            {{-- KATEGORI --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori Kartu</label>

                <select name="category" id="category"
                        class="form-select rounded-3" required>

                    <option value="">Pilih kategori kartu</option>
                    <option value="Character Card">Character Card</option>
                    <option value="Mission Card">Mission Card</option>
                    <option value="Action Card">Action Card</option>
                    <option value="Item Card">Item Card</option>

                </select>
            </div>

            {{-- NAMA --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Kartu</label>

                <input type="text" name="name" id="name"
                       class="form-control rounded-3"
                       placeholder="Masukkan nama kartu" required>
            </div>

            {{-- FOTO --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">Gambar Kartu</label>

                <input type="file" name="image" id="image"
                       class="form-control rounded-3"
                       accept="image/jpeg,image/png,image/webp">

                <div class="mt-3 text-center">
                    <img id="imagePreview" src=""
                         class="d-none rounded-3"
                         style="width: 150px; height: 150px; object-fit: cover;">
                </div>

                <small class="text-muted">
                    Format JPG, PNG, WEBP. Maksimal 5 MB.
                </small>
            </div>

            {{-- CHARACTER CARD --}}
            <div id="characterFields" class="category-fields d-none">

                <hr>

                <h6 class="fw-bold mb-3 text-info">
                    <i class="bi bi-person-badge me-2"></i>
                    Informasi Character Card
                </h6>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Fakultas</label>

                    <select name="faculty" id="faculty"
                            class="form-select rounded-3">

                        <option value="">Pilih Fakultas</option>
                        <option value="FIF">FIF</option>
                        <option value="FIT">FIT</option>
                        <option value="FIK">FIK</option>
                        <option value="FKS">FKS</option>
                        <option value="FRI">FRI</option>
                        <option value="FTE">FTE</option>
                        <option value="FK">FK</option>
                        <option value="FEB">FEB</option>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Julukan</label>

                    <input type="text" name="nickname" id="nickname"
                           class="form-control rounded-3"
                           placeholder="Contoh: The Master Coder">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Buff</label>

                    <input type="text" name="buff" id="buff"
                           class="form-control rounded-3"
                           placeholder="Contoh: +1 langkah">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Skill</label>

                    <textarea name="skill" id="skill"
                              class="form-control rounded-3" rows="3"
                              placeholder="Contoh: Reroll dadu 1x per giliran"></textarea>
                </div>

            </div>

            {{-- MISSION CARD --}}
            <div id="missionFields" class="category-fields d-none">

                <hr>

                <h6 class="fw-bold mb-3 text-primary">
                    <i class="bi bi-journal-check me-2"></i>
                    Informasi Mission Card
                </h6>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Hadiah</label>

                    <select name="reward_type" id="reward_type"
                            class="form-select rounded-3">

                        <option value="">Pilih hadiah</option>
                        <option value="PP">Poin Prestasi (PP)</option>
                        <option value="Koin">Koin</option>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Hadiah</label>

                    <input type="number" name="reward_amount"
                           id="reward_amount" min="1"
                           class="form-control rounded-3"
                           placeholder="Contoh: 5">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Syarat Misi</label>

                    <textarea name="task" id="task"
                              class="form-control rounded-3" rows="4"
                              placeholder="Tuliskan syarat yang harus diselesaikan..."></textarea>
                </div>

            </div>

            {{-- ACTION CARD --}}
            <div id="actionFields" class="category-fields d-none">

                <hr>

                <h6 class="fw-bold mb-3 text-warning">
                    <i class="bi bi-lightning-charge me-2"></i>
                    Informasi Action Card
                </h6>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nilai</label>

                    <input type="text" name="value" id="value"
                           class="form-control rounded-3"
                           placeholder="Contoh: +2 PP">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Efek Aksi</label>

                    <textarea name="effect" id="actionEffect"
                              class="form-control rounded-3" rows="4"
                              placeholder="Jelaskan efek kartu aksi..."></textarea>
                </div>

            </div>

            {{-- ITEM CARD --}}
            <div id="itemFields" class="category-fields d-none">

                <hr>

                <h6 class="fw-bold mb-3 text-success">
                    <i class="bi bi-box-seam me-2"></i>
                    Informasi Item Card
                </h6>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Efek Item</label>

                    <textarea name="effect" id="itemEffect"
                              class="form-control rounded-3" rows="4"
                              placeholder="Jelaskan efek item..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga Item (Koin)</label>

                    <input type="number" name="price" id="price"
                           class="form-control rounded-3" min="0"
                           placeholder="Contoh: 3">
                </div>

            </div>

            {{-- BINTANG SEMUA KARTU --}}
            <div id="starFields" class="mb-3 d-none">

                <label class="form-label fw-semibold">Bintang Kartu</label>

                <select name="stars" id="stars" class="form-select rounded-3">
                    <option value="">Pilih jumlah bintang</option>
                    <option value="1">⭐ 1 </option>
                    <option value="2">⭐⭐ 2 </option>
                    <option value="3">⭐⭐⭐ 3 </option>
                    <option value="4">⭐⭐⭐⭐ 4 </option>
                    <option value="5">⭐⭐⭐⭐⭐ 5 </option>
                </select>

            </div>


            {{-- TOMBOL --}}
            <div class="d-flex gap-2 border-top pt-3">

                <button type="button"
                        class="btn btn-light rounded-3 flex-fill"
                        data-bs-dismiss="offcanvas">
                    Batal
                </button>

                <button type="submit"
                        class="btn btn-primary rounded-3 flex-fill"
                        id="submitButton">

                    <i class="bi bi-check-lg me-1"></i>
                    Simpan Kartu

                </button>

            </div>

        </form>

    </div>
</div>


{{-- ================================================= --}}
{{-- LOADING OVERLAY --}}
{{-- ================================================= --}}

<div id="loadingOverlay">
    <div class="loading-content">

        <div class="spinner-border text-primary mb-3"
             style="width: 3rem; height: 3rem;"
             role="status">
            <span class="visually-hidden">Loading...</span>
        </div>

        <h5 class="fw-bold mb-2" id="loadingTitle">
            Sedang memproses...
        </h5>

        <p class="text-muted small mb-0">
            Mohon tunggu sebentar.
            Jangan tutup halaman ini.
        </p>

    </div>
</div>


{{-- ================================================= --}}
{{-- CSS LOADING --}}
{{-- ================================================= --}}

<style>
    #loadingOverlay {
        position: fixed;
        inset: 0;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(5px);
        z-index: 2000;
        display: none;
        justify-content: center;
        align-items: center;
    }

    #loadingOverlay.active {
        display: flex;
    }

    .loading-content {
        background: #ffffff;
        padding: 35px 45px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.10);
        min-width: 280px;
        max-width: calc(100% - 32px);
    }

    #submitButton:disabled {
        opacity: 0.75;
        cursor: not-allowed;
    }

    .loading-content .spinner-border {
        animation-duration: 0.8s;
    }
</style>


{{-- ================================================= --}}
{{-- JAVASCRIPT --}}
{{-- ================================================= --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const drawerElement = document.getElementById('characterDrawer');
    const drawer = bootstrap.Offcanvas.getOrCreateInstance(drawerElement);

    const form = document.getElementById('cardForm');
    const category = document.getElementById('category');

    const loadingOverlay = document.getElementById('loadingOverlay');
    const loadingTitle = document.getElementById('loadingTitle');
    const submitButton = document.getElementById('submitButton');

    let isProcessing = false;

    // MENAMPILKAN LOADING
    function showLoading(message) {
        loadingTitle.innerText = message;
        loadingOverlay.classList.add('active');
    }

    // MENGATUR TOMBOL SIMPAN
    function setButtonLoading() {
        submitButton.disabled = true;

        submitButton.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"
                  role="status"></span>
            Memproses...
        `;
    }

    function resetSubmitButton(text) {
        submitButton.disabled = false;
        submitButton.innerHTML = text;
        isProcessing = false;
    }

    const sections = {
        'Action Card': document.getElementById('actionFields'),
        'Item Card': document.getElementById('itemFields'),
        'Mission Card': document.getElementById('missionFields'),
        'Character Card': document.getElementById('characterFields')
    };

    const requiredFields = {
        'Action Card': ['value', 'actionEffect'],
        'Item Card': ['price', 'itemEffect'],
        'Mission Card': ['task', 'reward_type', 'reward_amount'],
        'Character Card': ['faculty', 'nickname', 'buff', 'skill']
    };

    function updateCategoryFields() {

        // Sembunyikan semua field kategori
        Object.values(sections).forEach(section => {
            section.classList.add('d-none');
        });

        // Nonaktifkan semua input kategori
        document.querySelectorAll(
            '.category-fields input, .category-fields textarea, .category-fields select'
        ).forEach(input => {
            input.disabled = true;
            input.required = false;
        });

        // Bintang dipakai semua kategori
        const starFields = document.getElementById('starFields');
        const stars = document.getElementById('stars');

        starFields.classList.add('d-none');
        stars.disabled = true;
        stars.required = false;

        const selected = sections[category.value];

        if (!selected) return;

        // Tampilkan kategori yang dipilih
        selected.classList.remove('d-none');

        selected.querySelectorAll('input, textarea, select')
            .forEach(input => {
                input.disabled = false;
            });

        // Field wajib
        const fields = requiredFields[category.value] || [];

        fields.forEach(id => {
            document.getElementById(id).required = true;
        });

        // Tampilkan bintang
        starFields.classList.remove('d-none');
        stars.disabled = false;
        stars.required = true;
    }

    category.addEventListener('change', updateCategoryFields);


    // TAMBAH KARTU
    window.openCreateDrawer = function () {

        form.reset();

        form.action = "{{ route('admin.karakter.store') }}";

        document.getElementById('formMethod').value = 'POST';
        document.getElementById('original_category').value = '';
        document.getElementById('card_id').value = '';
        document.getElementById('drawerTitle').innerText = 'Tambah Kartu';

        resetSubmitButton(
            '<i class="bi bi-check-lg me-1"></i> Simpan Kartu'
        );

        resetImagePreview();
        updateCategoryFields();

        drawer.show();
    };


    // EDIT KARTU
    window.openEditDrawer = function (button) {

        form.reset();

        form.action = `/admin/karakter/${button.dataset.id}`;

        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('original_category').value = button.dataset.category;
        document.getElementById('card_id').value = button.dataset.id;
        document.getElementById('drawerTitle').innerText = 'Edit Kartu';

        resetSubmitButton(
            '<i class="bi bi-save me-1"></i> Simpan Perubahan'
        );

        const fields = [
            'category',
            'name',
            'faculty',
            'nickname',
            'buff',
            'skill',
            'value',
            'stars',
            'task',
            'price',
            'reward_type',
            'reward_amount'
        ];

        fields.forEach(field => {

            const input = document.getElementById(field);

            if (input) {
                input.value = button.dataset[field] || '';
            }

        });

        updateCategoryFields();

        // Mengisi efek sesuai kategori
        const effectIds = {
            'Action Card': 'actionEffect',
            'Item Card': 'itemEffect'
        };

        const effectId = effectIds[category.value];

        if (effectId) {
            document.getElementById(effectId).value =
                button.dataset.effect || '';
        }

        // Preview gambar lama
        const preview = document.getElementById('imagePreview');

        if (button.dataset.image) {
            preview.src = button.dataset.image;
            preview.classList.remove('d-none');
        } else {
            resetImagePreview();
        }

        drawer.show();
    };


    // PREVIEW FOTO
    document.getElementById('image').addEventListener('change', function(event) {

        const file = event.target.files[0];

        if (!file) return;

        const reader = new FileReader();

        reader.onload = function(e) {

            const preview = document.getElementById('imagePreview');

            preview.src = e.target.result;
            preview.classList.remove('d-none');

        };

        reader.readAsDataURL(file);
    });


    function resetImagePreview() {

        const preview = document.getElementById('imagePreview');

        preview.src = '';
        preview.classList.add('d-none');

        document.getElementById('image').value = '';
    }


    // LOADING SAAT SIMPAN / EDIT
    form.addEventListener('submit', function(event) {

        if (isProcessing) {
            event.preventDefault();
            return;
        }

        isProcessing = true;

        showLoading(
            document.getElementById('formMethod').value === 'PUT'
                ? 'Sedang memperbarui kartu...'
                : 'Sedang menyimpan kartu...'
        );

        setButtonLoading();

    });


    // LOADING SAAT HAPUS
    document.querySelectorAll('form[data-confirm]').forEach(deleteForm => {

        deleteForm.addEventListener('submit', function(event) {

            event.preventDefault();

            const confirmationMessage = deleteForm.dataset.confirm;

            if (!confirm(confirmationMessage)) {
                return;
            }

            const deleteButton = deleteForm.querySelector('button[type="submit"]');

            showLoading('Sedang menghapus kartu...');

            if (deleteButton) {
                deleteButton.disabled = true;
                deleteButton.innerHTML = `
                    <span class="spinner-border spinner-border-sm"
                          role="status"></span>
                `;
            }

            deleteForm.submit();

        });

    });


    // FILTER KATEGORI
    let activeFilter = 'All';

    const filterButtons = document.querySelectorAll('.filter-btn');
    const searchInput = document.getElementById('searchCard');

    function filterCards() {

        const keyword = searchInput.value.toLowerCase().trim();

        let visibleCount = 0;

        document.querySelectorAll('.card-item').forEach(card => {

            const categoryMatch =
                activeFilter === 'All' ||
                card.dataset.category === activeFilter;

            const searchMatch =
                card.dataset.search.includes(keyword);

            const visible = categoryMatch && searchMatch;

            card.style.display = visible ? '' : 'none';

            if (visible) visibleCount++;

        });

        const emptySearch = document.getElementById('emptySearch');
        const emptyDatabase = document.getElementById('emptyDatabase');

        emptySearch.classList.toggle(
            'd-none',
            visibleCount > 0 || !!emptyDatabase
        );
    }

    filterButtons.forEach(button => {

        button.addEventListener('click', function() {

            activeFilter = this.dataset.filter;

            filterButtons.forEach(item => {
                item.classList.remove('btn-primary', 'active');
                item.classList.add('btn-light');
            });

            this.classList.remove('btn-light');
            this.classList.add('btn-primary', 'active');

            filterCards();

        });

    });


    // SEARCH
    searchInput.addEventListener('input', filterCards);

    updateCategoryFields();

    // Buka kembali form jika validasi Laravel gagal
    @if($errors->any())
        openCreateDrawer();

        const oldData = @json(session()->getOldInput());

        Object.keys(oldData).forEach(key => {

            const input = document.getElementById(key);

            if (input && key !== '_token' && key !== '_method' && key !== 'image') {
                input.value = oldData[key] ?? '';
            }

        });

        updateCategoryFields();

        if (oldData.category === 'Action Card') {
            document.getElementById('actionEffect').value = oldData.effect || '';
        }

        if (oldData.category === 'Item Card') {
            document.getElementById('itemEffect').value = oldData.effect || '';
        }

        // Pertahankan mode edit jika validasi gagal saat update
        if (oldData._method === 'PUT') {
            form.action = `/admin/karakter/${oldData.card_id}`;
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('drawerTitle').innerText = 'Edit Kartu';
        }
    @endif

});
</script>

@endsection
