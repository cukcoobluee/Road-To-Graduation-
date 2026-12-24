@extends('layouts.admin')

@section('content')

<style>
    /* GUIDE TABLE */
.guide-table-wrapper {
    background: #ffffff;
    border: 1px solid #e2e5eb;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
}

.guide-table {
    --bs-table-bg: #ffffff;
    --bs-table-color: #263244;
    --bs-table-border-color: #e2e5eb;
    min-width: 650px;
}

/* HEADER */
.guide-table thead th {
    background: #f3f4f6 !important;
    color: #374151 !important;
    padding: 16px 20px;
    font-size: 13px;
    font-weight: 600;
    border-bottom: 1px solid #d1d5db;
}

/* BODY */
.guide-table tbody td {
    background: #ffffff !important;
    padding: 18px 20px;
    border-bottom: 1px solid #e2e5eb;
    vertical-align: middle;
}

/* HOVER */
.guide-table tbody tr:hover td {
    background: #f9fafb !important;
}

/* LAST ROW */
.guide-table tbody tr:last-child td {
    border-bottom: none;
}

/* TITLE */
.guide-name {
    font-weight: 600;
    font-size: 15px;
    color: #1f2937 !important;
    min-width: 150px;
}

/* CONTENT */
.guide-description {
    color: #64748b !important;
    font-size: 14px;
    min-width: 200px;
    overflow-wrap: anywhere;
}

/* ORDER */
.guide-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 32px;
    height: 32px;
    background: #f1f3f5;
    color: #374151;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
}

/* ACTION BUTTON */
.guide-btn {
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: #ffffff;
    border: 1px solid #e2e5eb;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.edit-btn {
    color: #315cf5;
}

.edit-btn:hover {
    background: #315cf5;
    border-color: #315cf5;
    color: #ffffff;
}

.delete-btn {
    color: #dc3545;
}

.delete-btn:hover {
    background: #dc3545;
    border-color: #dc3545;
    color: #ffffff;
}
</style>
<div class="container-fluid guides-page">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>
            <h2 class="fw-semibold mb-1">
                Kelola Guides
            </h2>

            <p class="text-muted mb-0">
                Kelola panduan dan tutorial permainan.
            </p>
        </div>

        <button class="btn btn-primary btn-guide"
                data-bs-toggle="modal"
                data-bs-target="#addGuideModal">

            <i class="bi bi-plus-lg me-2"></i>
            Tambah Guide
        </button>

    </div>

    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>
    @endif

    {{-- ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger">

            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- SEARCH --}}
    <div class="guide-panel mb-4">

        <form method="GET"
              action="{{ route('admin.guides.index') }}"
              class="d-flex gap-2">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari judul guide..."
                   value="{{ request('search') }}">

            <button type="submit"
                    class="btn btn-primary">

                <i class="bi bi-search"></i>

            </button>

            @if(request('search'))

                <a href="{{ route('admin.guides.index') }}"
                   class="btn btn-light">

                    <i class="bi bi-x-lg"></i>

                </a>

            @endif

        </form>

    </div>

    {{-- LIST GUIDES --}}
<div class="guide-table-wrapper">

    <div class="table-responsive">

        <table class="table guide-table align-middle mb-0">

            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Judul Guide</th>
                    <th>Content</th>
                    <th class="text-center">Urutan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($guides as $guide)

                    <tr>

                        <td class="text-center text-secondary">
                            {{ $guides->firstItem() + $loop->index }}
                        </td>

                        <td class="guide-name">
                            {{ $guide->title }}
                        </td>

                        <td class="guide-description">
                            {{ \Illuminate\Support\Str::limit($guide->content, 100) }}
                        </td>

                        <td class="text-center">
                            <span class="guide-number">
                                {{ $guide->sort_order }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                <button type="button"
                                        class="guide-btn edit-btn"
                                        title="Edit Guide"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editGuide{{ $guide->id }}">

                                    <i class="bi bi-pencil"></i>

                                </button>

                                <form method="POST"
                                      action="{{ route('admin.guides.destroy', $guide->id) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus guide ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="guide-btn delete-btn"
                                            title="Hapus Guide">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center py-5">

                            <i class="bi bi-journal-bookmark fs-1 text-secondary"></i>

                            <h5 class="mt-3 mb-1">
                                Belum ada Guide
                            </h5>

                            <p class="text-secondary mb-0">
                                Tambahkan guide pertama untuk permainan.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $guides->links() }}
    </div>

</div>


{{-- EDIT MODAL --}}
@foreach($guides as $guide)

    <div class="modal fade"
         id="editGuide{{ $guide->id }}"
         tabindex="-1">

        <div class="modal-dialog modal-dialog-centered modal-lg">

            <div class="modal-content">

                <form method="POST"
                      action="{{ route('admin.guides.update', $guide->id) }}">

                    @csrf
                    @method('PUT')

                    <input type="hidden"
                           name="form_type"
                           value="edit">

                    <input type="hidden"
                           name="guide_id"
                           value="{{ $guide->id }}">

                    <div class="modal-header">

                        <h5 class="modal-title">
                            Edit Guide
                        </h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="mb-3">

                            <label class="form-label">
                                Judul Guide
                            </label>

                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   value="{{ old('guide_id') == $guide->id ? old('title') : $guide->title }}"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Content
                            </label>

                            <textarea name="content"
                                      class="form-control"
                                      rows="8"
                                      required>{{ old('guide_id') == $guide->id ? old('content') : $guide->content }}</textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Sort Order
                            </label>

                            <input type="number"
                                   name="sort_order"
                                   class="form-control"
                                   min="0"
                                   value="{{ old('guide_id') == $guide->id ? old('sort_order') : $guide->sort_order }}"
                                   required>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal">

                            Batal

                        </button>

                        <button type="submit"
                                class="btn btn-primary">

                            Simpan Perubahan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endforeach


{{-- ADD MODAL --}}
<div class="modal fade"
     id="addGuideModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <form method="POST"
                  action="{{ route('admin.guides.store') }}">

                @csrf

                <input type="hidden"
                       name="form_type"
                       value="create">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Tambah Guide
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            Judul Guide
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               placeholder="Contoh: Cara Bermain"
                               value="{{ old('form_type') == 'create' ? old('title') : '' }}"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Content
                        </label>

                        <textarea name="content"
                                  class="form-control"
                                  rows="8"
                                  placeholder="Masukkan isi panduan..."
                                  required>{{ old('form_type') == 'create' ? old('content') : '' }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Sort Order
                        </label>

                        <input type="number"
                               name="sort_order"
                               class="form-control"
                               min="0"
                               value="{{ old('form_type') == 'create' ? old('sort_order') : 1 }}"
                               required>

                        <small class="text-muted">
                            Angka terkecil akan ditampilkan terlebih dahulu.
                        </small>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button type="submit"
                            class="btn btn-primary">

                        Simpan Guide

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- CSS --}}
<style>

    .guides-page {
        padding: 24px;
    }

    .guide-panel,
    .guide-card {
        background: #ffffff;
        border: 1px solid #edf0f5;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .guide-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: #e4ecff;
        color: #315cf5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .btn-guide {
        border-radius: 14px;
        padding: 12px 20px;
        background: #315cf5;
        border-color: #315cf5;
    }

    .guides-page .form-control,
    .modal .form-control {
        border-radius: 12px;
        padding: 12px 16px;
    }

    .guide-content {
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .modal-content {
        border: none;
        border-radius: 22px;
    }

    .modal-header,
    .modal-body,
    .modal-footer {
        padding: 20px 24px;
    }

</style>


{{-- VALIDATION ERROR MODAL --}}
@if($errors->any())

<script>

    document.addEventListener('DOMContentLoaded', function () {

        @if(old('form_type') == 'edit' && old('guide_id'))

            const modalElement = document.getElementById(
                'editGuide{{ (int) old('guide_id') }}'
            );

        @else

            const modalElement = document.getElementById(
                'addGuideModal'
            );

        @endif

        if (modalElement) {
            new bootstrap.Modal(modalElement).show();
        }

    });

</script>

@endif

@endsection