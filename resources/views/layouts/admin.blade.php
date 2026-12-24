<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Manajemen - Road To Graduation')</title>

    {{-- partials.assets (Tailwind) sengaja dihapus: bentrok dengan Bootstrap --}}
    @stack('head')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bs-primary: #3563e9;
            --bs-primary-rgb: 53, 99, 233;
            --bs-body-bg: #f6f7fb;
            --bs-body-color: #3d4455;
            --bs-body-font-family: 'Plus Jakarta Sans', sans-serif;
            --bs-body-font-size: .875rem;
            --bs-border-color: #eceff5;
            --bs-border-radius: .75rem;
            --bs-border-radius-lg: 1.25rem;
            --soft: #e9efff;
            --muted: #98a1b3;
            --sidebar-w: 260px;
        }
        body { background: var(--bs-body-bg); }
        h1,h2,h3,h4,h5,h6 { color: #2f3442; font-weight: 700; }
        .text-muted-soft { color: var(--muted) !important; }

        /* Sidebar */
        .sidebar { width: var(--sidebar-w); z-index: 1000; transition: width .2s; }
        .main-content { margin-left: var(--sidebar-w); transition: margin .2s; }
        .sidebar .nav-link { color: #6b7385; font-weight: 600; padding: .8rem 1rem; border-radius: .75rem; }
        .sidebar .nav-link:hover { background: #f3f6ff; color: var(--bs-primary); }
        .sidebar .nav-link.active { background: var(--soft); color: var(--bs-primary); }
        .sidebar .nav-link i { font-size: 1.1rem; }

        /* Komponen gaya baru (kartu lembut, tanpa border tebal) */
        .card-soft { background: #fff; border: 0; border-radius: 1.25rem; box-shadow: 0 8px 28px rgba(31,45,90,.05); }
        .btn { border-radius: 50rem; font-weight: 600; padding: .6rem 1.25rem; }
        .btn-primary { --bs-btn-bg:#3563e9; --bs-btn-border-color:#3563e9; --bs-btn-hover-bg:#2a52c9; --bs-btn-hover-border-color:#2a52c9; }
        .btn-soft { background: var(--soft); color: var(--bs-primary); border: 0; }
        .btn-soft:hover { background: #dbe5ff; color: var(--bs-primary); }
        .chip { background: #f1f3f8; color: #7b8494; border-radius: 50rem; font-size: .7rem; font-weight: 600; padding: .3rem .75rem; }
        .icon-box { width: 48px; height: 48px; border-radius: 1rem; font-size: 1.3rem; }

        @media (max-width: 991.98px) {
            :root { --sidebar-w: 78px; }
            .sidebar .menu-text, .sidebar .brand-text, .sidebar .menu-label { display: none; }
            .sidebar .nav-link { justify-content: center; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @include('partials.admin-sidebar')

    <div class="main-content min-vh-100">
        @include('partials.admin-topbar')
        <main class="p-3 p-md-4 p-xl-5 pt-md-2">
            @yield('content')
        </main>
    </div>

    @if(session('akses_ditolak'))
        <div class="modal fade" id="modalAksesDitolak" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 text-center p-4">
                    <i class="bi bi-shield-x text-danger" style="font-size:3rem"></i>
                    <h5 class="mt-3">Akses Ditolak</h5>
                    <p class="mb-4">Kamu tidak bisa membuka halaman Pengguna &amp; Hak Akses. Halaman ini khusus Super Admin.</p>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Mengerti</button>
                </div>
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if(session('akses_ditolak'))
        <script>
            new bootstrap.Modal(document.getElementById('modalAksesDitolak')).show();
        </script>
    @endif
    @stack('scripts')
</body>
</html>