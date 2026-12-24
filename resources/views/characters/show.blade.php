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
            <div class="min-h-80 bg-gradient-to-br from-violet-100 to-indigo-100">
                @if($card->image)
                    <img src="{{ asset('storage/' . $card->image) }}"
                         alt="{{ $card->name }}"
                         class="h-full w-full object-cover">
                @else
                    <div class="flex h-full min-h-80 items-center justify-center">
                        <span class="material-symbols-outlined text-7xl text-violet-600">person</span>
                    </div>
                @endif
            </div>

            {{-- INFORMASI --}}
            <div class="p-6 md:p-8">
                <span class="rounded-full bg-violet-100 px-3 py-1.5 text-xs font-extrabold text-violet-700">
                    {{ $card->category }}
                </span>

                <h1 class="mt-4 text-3xl font-extrabold text-slate-900">{{ $card->name }}</h1>

                @if($card->faculty)
                    <p class="mt-1 text-sm font-bold text-violet-600">Fakultas: {{ $card->faculty }}</p>
                @endif

                <div class="mt-5 rounded-xl bg-violet-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-violet-500">Special Buff</p>
                    <p class="mt-1 font-extrabold text-violet-800">{{ $card->buff ?: '-' }}</p>
                </div>

                <div class="mt-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kemampuan Karakter</p>
                    <p class="mt-1 text-sm leading-6 text-slate-700">{{ $card->effect ?: '-' }}</p>
                </div>

                <div class="mt-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Deskripsi</p>
                    <p class="mt-1 text-sm leading-6 text-slate-700">{{ $card->description ?: 'Belum ada deskripsi karakter.' }}</p>
                </div>

                <a href="{{ route('home') }}"
                   class="mt-8 inline-flex items-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800">
                    <span class="material-symbols-outlined text-base">arrow_back</span>
                    Kembali
                </a>
            </div>

        </article>

    </div>
</div>

@endsection