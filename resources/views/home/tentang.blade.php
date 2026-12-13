@extends('layouts.public')
@section('title', 'Tentang | Perpustakaan Digital')

@section('content')
<section class="page-head">
    <div class="container"><h2 class="fw-bold mb-0">Tentang Perpustakaan</h2></div>
</section>

<section class="container py-5">
    <div class="row g-4">
        <div class="col-lg-7">
            <h4 class="fw-bold">Perpustakaan Digital</h4>
            <p class="text-muted">Perpustakaan Digital adalah layanan informasi koleksi buku yang memudahkan pengunjung mencari buku berdasarkan judul, penulis, dan penerbit. Data koleksi dikelola oleh petugas melalui halaman admin.</p>
            <h5 class="fw-bold mt-4">Visi</h5>
            <p class="text-muted">Menjadi pusat informasi buku yang mudah diakses oleh semua kalangan.</p>
            <h5 class="fw-bold mt-4">Misi</h5>
            <ul class="text-muted">
                <li>Menyediakan data koleksi buku yang lengkap dan terbarui.</li>
                <li>Memudahkan pencarian buku secara cepat dan akurat.</li>
                <li>Mendorong budaya membaca di lingkungan kampus.</li>
            </ul>
        </div>
        <div class="col-lg-5">
            <div class="row g-3 text-center">
                @foreach ([['Total Buku', $stat['buku'], 'bi-book'], ['Penulis', $stat['penulis'], 'bi-person-lines-fill'], ['Penerbit', $stat['penerbit'], 'bi-building']] as [$label, $val, $icon])
                    <div class="col-12">
                        <div class="card book-card py-3">
                            <div class="fs-2 text-primary"><i class="bi {{ $icon }}"></i></div>
                            <div class="fs-3 fw-bold">{{ $val }}</div>
                            <div class="text-muted small">{{ $label }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
