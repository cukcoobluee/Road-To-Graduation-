@php
    $menu = [
        [
            'Dashboard',
            'bi-grid',
            'admin.dashboard',
            'admin.dashboard'
        ],
        [
            'Kelola Karakter',
            'bi-people',
            'admin.karakter.*',
            'admin.karakter.index'
        ],
        [
            'Kelola Guides',
            'bi-journal-bookmark',
            'admin.guides.*',
            'admin.guides.index'
        ],
        [
            'Pengguna & Hak Akses',
            'bi-shield-lock',
            'admin.users*',
            'admin.users'
        ],
    ];
@endphp

<aside class="sidebar bg-white position-fixed top-0 start-0 vh-100 overflow-y-auto d-flex flex-column p-3">
    <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 px-2 py-3 text-decoration-none">
        <span class="icon-box bg-primary text-white d-flex align-items-center justify-content-center" style="width:40px;height:40px;font-size:1.1rem">
            <i class="bi bi-mortarboard-fill"></i>
        </span>
        <span class="brand-text fw-bold fs-5 text-primary">Road To Graduation</span>
    </a>

    <ul class="nav flex-column gap-1 mt-3">
        @foreach ($menu as [$label, $icon, $pattern, $route])
            <li class="nav-item">
                <a href="{{ Route::has($route) ? route($route) : '#' }}"
                   class="nav-link d-flex align-items-center gap-3 {{ request()->routeIs($pattern) ? 'active' : '' }}">
                    <i class="bi {{ $icon }}"></i>
                    <span class="menu-text">{{ $label }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    <div class="mt-auto">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
    
            <button type="submit"
                class="nav-link d-flex align-items-center gap-3 w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i>
                <span class="menu-text">Logout</span>
            </button>
        </form>
    </div>
</aside>