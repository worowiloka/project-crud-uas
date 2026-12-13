@extends('layouts.public')
@section('title', 'Koleksi | Perpustakaan Digital')

@section('content')
<section class="page-head">
    <div class="container">
        <h2 class="fw-bold mb-3">Koleksi Buku</h2>
        <form action="{{ route('koleksi.index') }}" method="GET" style="max-width:520px">
            <div class="input-group">
                <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari judul, penulis, penerbit...">
                <button class="btn btn-warning"><i class="bi bi-search"></i> Cari</button>
            </div>
        </form>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div class="text-muted">
            @if ($q !== '')
                Hasil untuk "{{ $q }}" &middot; <a href="{{ route('koleksi.index') }}">reset</a>
            @else
                Semua buku
            @endif
        </div>
        <span class="badge badge-year rounded-pill px-3 py-2">{{ $bukus->total() }} buku</span>
    </div>

    <div class="row g-4">
        @forelse ($bukus as $b)
            @include('home._card')
        @empty
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-emoji-frown fs-1"></i>
                <p class="mt-2">Buku tidak ditemukan.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $bukus->links('pagination::bootstrap-5') }}
    </div>
</section>
@endsection
