@extends('layouts.app')

@section('title', $title . ' | Road to Graduation')

@section('content')
<section class="max-w-[1440px] mx-auto px-gutter-mobile md:px-margin py-space-xl min-h-[60vh] flex items-center justify-center">
    <div class="text-center max-w-xl bg-surface-container-lowest rounded-xl p-space-xl border border-tertiary-fixed-dim/40 shadow-[0_4px_20px_-2px_rgba(35,59,91,0.06)] flex flex-col items-center gap-space-md">
        <span class="material-symbols-outlined text-[48px] text-tertiary-fixed-dim">auto_stories</span>
        <h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary">{{ $title }}</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">
            Gulungan ini masih ditulis oleh para arsiparis akademi. Halaman akan segera tersedia.
        </p>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-full bg-primary-container text-on-primary font-label-lg text-label-lg hover:shadow-[0_0_14px_rgba(232,184,109,0.5)] transition-all">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Kembali ke Beranda
        </a>
    </div>
</section>
@endsection
