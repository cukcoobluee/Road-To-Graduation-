@extends('layouts.admin')

@section('title', 'Pengguna & Hak Akses')

@section('content')

<div class="container-fluid users-page">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="fw-semibold mb-1">
            Pengguna & Hak Akses
        </h2>

        <p class="text-muted mb-0">
            Kelola akun admin.
        </p>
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
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    @php
        $statistics = [
            [
                'name' => 'Total Akun',
                'count' => $totalUsers,
                'icon' => 'bi-people',
                'color' => 'primary'
            ],
            [
                'name' => 'Super Admin',
                'count' => $totalSuperAdmin,
                'icon' => 'bi-shield-check',
                'color' => 'warning'
            ],
            [
                'name' => 'Admin',
                'count' => $totalAdmin,
                'icon' => 'bi-person-gear',
                'color' => 'info'
            ],
        ];
    @endphp

    <div class="row g-3 mb-4">

        @foreach($statistics as $stat)

            <div class="col-12 col-md-4">

                <div class="user-stat-card">

                    <div class="user-stat-icon
                                bg-{{ $stat['color'] }}
                                bg-opacity-10
                                text-{{ $stat['color'] }}">

                        <i class="bi {{ $stat['icon'] }}"></i>

                    </div>

                    <h2 class="fw-bold mb-1 text-dark">
                        {{ $stat['count'] }}
                    </h2>

                    <p class="text-secondary mb-0">
                        {{ $stat['name'] }}
                    </p>

                </div>

            </div>

        @endforeach

    </div>

    {{-- SEARCH --}}
    <div class="user-search-panel mb-4">

        <form method="GET"
              action="{{ route('admin.users') }}"
              class="d-flex gap-2">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama atau email pengguna..."
                   value="{{ request('search') }}">

            <button type="submit"
                    class="btn btn-primary search-btn">

                <i class="bi bi-search"></i>

            </button>

            @if(request('search'))

                <a href="{{ route('admin.users') }}"
                   class="btn btn-outline-secondary search-btn">

                    <i class="bi bi-x-lg"></i>

                </a>

            @endif

        </form>

    </div>

    {{-- TABLE PENGGUNA --}}
    <div class="users-table-wrapper">

        <div class="table-heading">

            <h5 class="fw-semibold mb-1">
                Daftar Admin
            </h5>

            <p class="text-muted small mb-0">
                Daftar akun admin yang bisa login.
            </p>

        </div>

        <div class="table-responsive">

            <table class="table users-table align-middle mb-0">

                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>

                            <td class="text-center">
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-3">

                                    <div class="user-avatar">
                                        <i class="bi bi-person"></i>
                                    </div>

                                    <span class="fw-semibold">
                                        {{ $user->name }}
                                    </span>

                                </div>
                            </td>

                            <td>
                                {{ $user->email }}
                            </td>

                            <td class="text-center">

                                @if($user->role === 'super_admin')

                                    <span class="role-badge role-super">
                                        Super Admin
                                    </span>

                                @else

                                    <span class="role-badge role-admin">
                                        Admin
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($user->role !== 'super_admin')

                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- DELETE --}}
                                        <form method="POST"
                                              action="{{ route('admin.users.destroy', $user->id) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action-btn delete-btn"
                                                    title="Hapus Pengguna">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                @else

                                    <div class="text-center text-muted">
                                        <i class="bi bi-lock"></i>
                                    </div>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-5">

                                <i class="bi bi-people fs-1 text-secondary"></i>

                                <h5 class="mt-3">
                                    Tidak ada pengguna
                                </h5>

                                <p class="text-muted mb-0">
                                    Belum ada data pengguna yang ditemukan.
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
        {{ $users->links() }}
    </div>

</div>


{{-- CSS --}}
<style>

    .users-page {
        padding: 24px;
    }

    /* STATISTIK */
    .user-stat-card {
        background: #ffffff;
        border: 1px solid #dfe4ec;
        border-radius: 16px;
        padding: 24px 16px;
        text-align: center;
        height: 100%;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }

    .user-stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin: 0 auto 14px;
    }

    /* SEARCH */
    .user-search-panel {
        background: #ffffff;
        border: 1px solid #dfe4ec;
        border-radius: 16px;
        padding: 16px;
    }

    .user-search-panel .form-control {
        border-radius: 10px;
        padding: 12px 16px;
        border: 1px solid #d1d5db;
    }

    .search-btn {
        border-radius: 10px;
        padding: 10px 18px;
    }

    /* TABLE CONTAINER */
    .users-table-wrapper {
        background: #ffffff;
        border: 1px solid #dfe4ec;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }

    .table-heading {
        padding: 20px 24px;
        background: #ffffff;
    }

    .users-table {
        --bs-table-bg: #ffffff;
        --bs-table-color: #263244;
        --bs-table-border-color: #dce2eb;
        min-width: 700px;
    }

    /* TABLE HEADER */
    .users-table thead th {
        background: #f1f4f8 !important;
        color: #334155 !important;
        padding: 16px;
        font-size: 14px;
        font-weight: 600;
        border-top: 1px solid #dce2eb;
        border-bottom: 1px solid #dce2eb;
        white-space: nowrap;
    }

    /* TABLE BODY */
    .users-table tbody td {
        background: #ffffff !important;
        color: #334155 !important;
        padding: 16px;
        border-bottom: 1px solid #dce2eb;
        vertical-align: middle;
    }

    .users-table th,
    .users-table td {
        border-right: 1px solid #dce2eb;
    }

    .users-table th:last-child,
    .users-table td:last-child {
        border-right: none;
    }

    .users-table tbody tr:hover td {
        background: #f8faff !important;
    }

    .users-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* AVATAR */
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e8eeff;
        color: #315cf5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    /* ROLE BADGE */
    .role-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .role-super {
        background: #fef3c7;
        color: #92400e;
    }

    .role-admin {
        background: #dbeafe;
        color: #1d4ed8;
    }

    /* ACTION BUTTON */
    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: #ffffff;
        border: 1px solid #dce2eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }

    .edit-btn {
        color: #315cf5;
    }

    .edit-btn:hover {
        background: #315cf5;
        color: #ffffff;
        border-color: #315cf5;
    }

    .delete-btn {
        color: #dc3545;
    }

    .delete-btn:hover {
        background: #dc3545;
        color: #ffffff;
        border-color: #dc3545;
    }

    /* MODAL */
    .user-modal {
        background: #ffffff;
        border: none;
        border-radius: 18px;
    }

    .user-modal .modal-header,
    .user-modal .modal-body,
    .user-modal .modal-footer {
        padding: 20px 24px;
    }

    .user-modal .form-control,
    .user-modal .form-select {
        border-radius: 10px;
        padding: 10px 14px;
    }

</style>

@endsection