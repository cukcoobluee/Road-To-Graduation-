@extends('layouts.app')

@section('title', 'Beranda | Road To Graduation')

@push('head')
<style>
    .home-float { animation: homeFloat 4s ease-in-out infinite; }

    @keyframes homeFloat {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(-14px); }
    }

    .reveal { opacity: 0; transform: translateY(24px); transition: opacity .6s ease, transform .6s ease; }
    .reveal.is-visible { opacity: 1; transform: none; }

    @media (prefers-reduced-motion: reduce) {
        .home-float { animation: none; }
        .reveal { opacity: 1; transform: none; transition: none; }
    }
</style>
@endpush

@section('content')

<div class="bg-[#F5F7FC] pb-16">

    {{-- ================= HERO ================= --}}
    <section class="relative isolate -mt-6 overflow-hidden">

        <div class="absolute inset-0 -z-10 bg-cover bg-center"
             style="background-image: url('{{ asset('images/home-bg.webp') }}');"></div>

        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#0F1F45]/90 via-[#1B3A7A]/60 to-transparent"></div>

        <div class="mx-auto grid max-w-[1200px] items-center gap-8 px-5 pt-14 pb-28 md:grid-cols-2 md:px-10 md:pt-20 md:pb-32">

            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-2 text-xs font-semibold text-white backdrop-blur">
                    <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                    Game Academy Platform
                </span>

                <h1 class="mt-5 text-4xl font-extrabold leading-tight text-white md:text-6xl">
                    Perjalananmu ke
                    <span class="text-amber-300">Wisuda Emas</span>
                    dimulai di sini.
                </h1>

                <p class="mt-5 max-w-lg text-sm leading-7 text-blue-50 md:text-base">
                    Kenali karakter dan pahami setiap kartu
                    sebelum memulai permainan Road To Graduation.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('card.collection') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-6 py-3 text-sm font-bold text-[#26344A] shadow-lg hover:bg-amber-300">
                        Jelajahi Kartu
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="hidden justify-center md:flex">
                <img src="{{ asset('images/learning-character.png') }}"
                     alt="Karakter mahasiswa Road To Graduation"
                     class="home-float h-[440px] w-auto object-contain drop-shadow-2xl">
            </div>

        </div>
    </section>

    {{-- ================= STATISTIK ================= --}}
    @php
        $statItems = [
            ['Total Kartu', $stats['cards'], 'style', 'bg-blue-50 text-[#3563F5]'],
            ['Karakter Terdaftar', $stats['characters'], 'groups', 'bg-amber-50 text-amber-500'],
            ['Fakultas Terwakili', $stats['faculties'], 'school', 'bg-purple-50 text-purple-500'],
        ];
    @endphp

    <section class="relative z-10 mx-auto -mt-16 max-w-2xl px-5">
        <div class="grid grid-cols-3 gap-3 md:grid-cols-3">
            @foreach($statItems as [$label, $value, $icon, $color])
                <div class="flex aspect-square flex-col items-center justify-center gap-2 rounded-2xl border border-gray-100 bg-white p-2 sm:p-4 shadow-xl">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl sm:h-12 sm:w-12 {{ $color }}">
                            <span class="material-symbols-outlined text-2xl">{{ $icon }}</span>
                        </div>

                        <h3 class="stat-number text-2xl sm:text-3xl font-bold text-[#26344A]" data-count="{{ $value }}">0</h3>
                    </div>

                    <p class="text-center text-xs sm:text-sm text-gray-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= MENU JELAJAH ================= --}}
    @php
        $menus = [
            ['card.collection', 'style', 'Card Collection', 'Lihat semua kartu aksi, item, misi, dan karakter.', 'from-[#3563F5] to-[#6D8BFF]'],
            ['about', 'info', 'Tentang Game', 'Kenali cerita di balik Road To Graduation.', 'from-violet-500 to-fuchsia-400'],
        ];
    @endphp

    <section class="reveal mx-auto max-w-[1200px] px-5 pt-16 md:px-10">
        <div class="grid gap-5 md:grid-cols-2">
            @foreach($menus as [$route, $icon, $title, $text, $gradient])
                <a href="{{ route($route) }}"
                   class="group relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $gradient }} p-6 text-white shadow-lg transition-transform hover:-translate-y-1">

                    <span class="material-symbols-outlined absolute -bottom-5 -right-3 text-[120px] text-white/15">{{ $icon }}</span>

                    <span class="material-symbols-outlined text-3xl">{{ $icon }}</span>
                    <h3 class="mt-3 text-lg font-bold">{{ $title }}</h3>
                    <p class="mt-1 text-sm text-white/90">{{ $text }}</p>

                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-bold group-hover:gap-3">
                        Buka
                        <span class="material-symbols-outlined text-base">arrow_forward</span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= FEATURED CHARACTERS ================= --}}
    <section class="reveal mx-auto max-w-[1200px] px-5 pt-16 md:px-10">

        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="mb-2 text-xs font-bold uppercase tracking-wider text-[#3563F5]">Character Collection</p>
                <h2 class="text-2xl font-bold text-[#26344A] md:text-3xl">Featured Characters</h2>
                <p class="mt-2 text-sm text-gray-500">Temukan karakter pilihan dan informasi kemampuannya.</p>
            </div>

            <a href="{{ route('card.collection') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#3563F5] hover:gap-3">
                Lihat Semua Karakter
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($characters as $character)

                <article class="group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">

                    <div class="relative h-72 overflow-hidden bg-gradient-to-br from-violet-100 to-indigo-100">
                        @if($character->image)
                            <img src="{{ asset('storage/' . $character->image) }}"
                                 alt="{{ $character->name }}"
                                 class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center">
                                <span class="material-symbols-outlined text-7xl text-violet-400">person</span>
                            </div>
                        @endif

                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#0F1F45]/90 to-transparent p-5 pt-12">
                            <span class="rounded-full bg-amber-400 px-3 py-1 text-xs font-bold text-[#26344A]">
                                {{ $character->faculty ?? 'Character' }}
                            </span>
                            <h3 class="mt-2 text-xl font-bold text-white">{{ $character->name }}</h3>
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <p class="line-clamp-2 text-sm leading-6 text-gray-500">
                            {{ $character->description ?: 'Belum ada deskripsi karakter.' }}
                        </p>

                        @if($character->buff)
                            <p class="mt-3 flex items-start gap-2 rounded-xl bg-amber-50 p-3 text-xs text-gray-700">
                                <span class="material-symbols-outlined text-base text-amber-500">auto_awesome</span>
                                <span><strong>Buff:</strong> {{ $character->buff }}</span>
                            </p>
                        @endif

                        <div class="mt-auto pt-4">
                            <a href="{{ route('characters.show', $character) }}"
                               class="block w-full rounded-xl bg-[#F3F5FA] py-2.5 text-center text-sm font-semibold text-[#3563F5] hover:bg-[#3563F5] hover:text-white">
                                Lihat Detail
                            </a>
                        </div>
                    </div>

                </article>

            @empty

                <div class="col-span-full rounded-2xl border border-gray-100 bg-white py-12 text-center">
                    <span class="material-symbols-outlined text-5xl text-gray-300">person_search</span>
                    <h3 class="mt-3 font-bold text-[#26344A]">Belum Ada Karakter</h3>
                    <p class="mt-1 text-sm text-gray-400">Karakter yang ditambahkan akan muncul di sini.</p>
                </div>

            @endforelse
        </div>

    </section>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Angka statistik berhitung dari 0
    document.querySelectorAll('.stat-number').forEach(el => {
        const target = Number(el.dataset.count);
        let start = null;

        function step(time) {
            start ??= time;
            const progress = Math.min((time - start) / 1500, 1);
            el.textContent = Math.round(target * progress);

            if (progress < 1) requestAnimationFrame(step);
        }

        requestAnimationFrame(step);
    });

    // Section muncul saat di-scroll
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
});
</script>
@endpush