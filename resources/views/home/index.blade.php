@extends('layouts.public')
@section('title', 'Beranda | Perpustakaan Digital')

@section('content')
<section class="hero text-center">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">Temukan Buku Favoritmu</h1>
        <p class="lead mb-4 opacity-75">Jelajahi koleksi buku perpustakaan kami berdasarkan judul, penulis, atau penerbit.</p>
        <form action="{{ route('koleksi.index') }}" method="GET" class="search-box mx-auto">
            <div class="input-group input-group-lg shadow">
                <input type="text" name="q" class="form-control border-0" placeholder="Cari judul, penulis, penerbit...">
                <button class="btn btn-warning px-4"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</section>

<section class="container stat-card">
    <div class="row g-3 text-center">
        @foreach ([['Total Buku', $stat['buku'], 'bi-book'], ['Penulis', $stat['penulis'], 'bi-person-lines-fill'], ['Penerbit', $stat['penerbit'], 'bi-building']] as [$label, $val, $icon])
            <div class="col-12 col-md-4">
                <div class="card py-3">
                    <div class="fs-2 text-primary"><i class="bi {{ $icon }}"></i></div>
                    <div class="fs-3 fw-bold">{{ $val }}</div>
                    <div class="text-muted small">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="container pt-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <h3 class="fw-bold mb-0">Buku Terbaru</h3>
        <a href="{{ route('koleksi.index') }}" class="text-decoration-none">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @forelse ($terbaru as $b)
            @include('home._card')
        @empty
            <div class="col-12 text-center text-muted py-4">Belum ada data buku.</div>
        @endforelse
    </div>
</section>
@endsection
