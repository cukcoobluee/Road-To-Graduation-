
@extends('layouts.app')

@section('title', $card->name . ' | Road To Graduation')

@section('content')

<div class="min-h-screen">
    <div class="mx-auto w-full max-w-5xl px-4 py-8 md:px-8">

        {{-- BREADCRUMB --}}
        <nav class="mb-5 flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-blue-700">Beranda</a>
            <span>/</span>
            <a href="{{ route('card.collection') }}" class="hover:text-blue-700">Card Collection</a>
            <span>/</span>
            <span class="font-semibold text-blue-700">{{ $card->name }}</span>
        </nav>

        <article class="grid grid-cols-1 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:grid-cols-2">

            {{-- GAMBAR --}}
            <div class="min-h-80 bg-gradient-to-br from-blue-100 to-sky-100">
                @if($card->image)
                    <img src="{{ asset('storage/' . $card->image) }}"
                         alt="{{ $card->name }}"
                         class="h-full w-full object-cover">
                @else
                    <div class="flex h-full min-h-80 items-center justify-center">
                        <span class="material-symbols-outlined text-7xl text-blue-600">person</span>
                    </div>
                @endif
            </div>

            {{-- INFORMASI --}}
            <div class="p-6 md:p-8">

                {{-- KATEGORI --}}
                <span class="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-extrabold text-blue-700">
                    {{ $card->category }}
                </span>

                {{-- NAMA KARAKTER --}}
                <h1 class="mt-4 text-3xl font-extrabold text-slate-900">
                    {{ $card->name }}
                </h1>

                {{-- FAKULTAS --}}
                @if($card->faculty)
                    <p class="mt-1 text-sm font-bold text-blue-600">
                        Fakultas: {{ $card->faculty }}
                    </p>
                @endif

                {{-- JULUKAN --}}
                <div class="mt-5 rounded-xl bg-blue-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-500">
                        Julukan Karakter
                    </p>

                    <p class="mt-1 font-extrabold text-blue-800">
                        {{ $card->nickname ?: '-' }}
                    </p>
                </div>

                {{-- SKILL KARAKTER --}}
                <div class="mt-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Skill Karakter
                    </p>

                    <p class="mt-1 text-sm leading-6 text-slate-700">
                        {{ $card->buff ?: 'Belum ada skill karakter.' }}
                    </p>
                </div>

                {{-- RATING BINTANG --}}
                <div class="mt-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Rating Karakter
                    </p>

                    <div class="mt-2 flex items-center gap-1">

                        @for($i = 1; $i <= 5; $i++)

                            @if($i <= ($card->stars ?? 0))

                                <span class="material-symbols-outlined text-2xl text-amber-400"
                                      style="font-variation-settings: 'FILL' 1;">
                                    star
                                </span>

                            @else

                                <span class="material-symbols-outlined text-2xl text-slate-300">
                                    star
                                </span>

                            @endif

                        @endfor

                        <span class="ml-2 text-sm font-semibold text-slate-500">
                            {{ $card->stars ?? 0 }}/5
                        </span>

                    </div>
                </div>

                {{-- DESKRIPSI --}}
                @if($card->description)
                    <div class="mt-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Deskripsi
                        </p>

                        <p class="mt-1 text-sm leading-6 text-slate-700">
                            {{ $card->description }}
                        </p>
                    </div>
                @endif

                {{-- TOMBOL KEMBALI --}}
                <a href="{{ route('home') }}"
                   class="mt-8 inline-flex items-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800">

                    <span class="material-symbols-outlined text-base">
                        arrow_back
                    </span>

                    Kembali
                </a>

            </div>
        </article>

    </div>
</div>

@endsection
