
@extends('layouts.admin')

@section('title', $title . ' | Road to Graduation')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">{{ $title }}</h4>
    <p class="text-muted mb-0">Kelola data Road to Graduation.</p>
</div>

<div class="content-card text-center py-5">
    <i class="bi bi-tools text-primary" style="font-size: 45px;"></i>

    <h5 class="fw-semibold mt-3">{{ $title }}</h5>

    <p class="text-muted">
        Halaman ini sedang dalam tahap pengembangan.
    </p>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Dashboard
    </a>
</div>

@endsection
    