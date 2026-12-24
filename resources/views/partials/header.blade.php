
<header class="rtg-header">
    <div class="rtg-header-inner">

        {{-- LOGO --}}
        <a href="{{ route('home') }}" class="rtg-brand" aria-label="Road To Graduation - Beranda">
            <span class="rtg-brand-mark">
                <span class="material-symbols-outlined">school</span>
            </span>

            <span class="rtg-brand-copy">
                <strong>Road To Graduation</strong>
                <small>Academic Game Encyclopedia</small>
            </span>
        </a>

        {{-- NAVIGASI --}}
        <nav class="rtg-nav" aria-label="Navigasi utama">

            <a href="{{ route('home') }}"
               class="rtg-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">
                <span class="material-symbols-outlined">home</span>
                <span>Beranda</span>
            </a>

         
            <a href="{{ route('card.collection') }}"
               class="rtg-nav-link {{ request()->routeIs('card.collection') ? 'is-active' : '' }}">
                <span class="material-symbols-outlined">style</span>
                <span>Card Collection</span>
            </a>


            <a href="{{ route('about') }}"
               class="rtg-nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}">
                <span class="material-symbols-outlined">info</span>
                <span>Tentang</span>
            </a>

        </nav>

    </div>
</header>
