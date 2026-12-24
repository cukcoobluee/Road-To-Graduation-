@php
    $user = auth()->user();
    $roleLabel = $user->role === 'super_admin' ? 'Super Admin' : 'Admin';
@endphp

<header class="d-flex align-items-center justify-content-between gap-3 px-3 px-md-4 px-xl-5 py-4">
    <div>
        <h1 class="h2 mb-0">
            @yield('heading', 'Halo, Admin!')
        </h1>

        <div class="text-muted-soft mt-1">
            @yield('subheading')
        </div>
    </div>

    {{-- PROFILE --}}
    <div class="d-flex align-items-center gap-2 bg-white rounded-pill shadow-sm py-2 ps-2 pe-3 flex-shrink-0">
        <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center"
             style="width:40px;height:40px">
            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
        </div>

        <div class="lh-sm">
            <div class="fw-semibold text-dark">{{ $user->name }}</div>
            <small class="text-muted-soft">{{ $roleLabel }}</small>
        </div>
    </div>
</header>