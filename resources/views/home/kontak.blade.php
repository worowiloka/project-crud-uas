@extends('layouts.public')
@section('title', 'Kontak | Perpustakaan Digital')

@section('content')
<section class="page-head">
    <div class="container"><h2 class="fw-bold mb-0">Kontak & Jam Layanan</h2></div>
</section>

<section class="container py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card book-card p-4 h-100">
                <div class="fs-2 text-primary"><i class="bi bi-geo-alt"></i></div>
                <h6 class="fw-bold mt-2">Alamat</h6>
                <p class="text-muted mb-0">Universitas Pamulang, Jl. Puspitek Raya No. 10, Serpong, Tangerang Selatan</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card book-card p-4 h-100">
                <div class="fs-2 text-primary"><i class="bi bi-clock"></i></div>
                <h6 class="fw-bold mt-2">Jam Layanan</h6>
                <p class="text-muted mb-0">Senin - Jumat: 08.00 - 16.00 WIB<br>Sabtu: 08.00 - 12.00 WIB<br>Minggu: Tutup</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card book-card p-4 h-100">
                <div class="fs-2 text-primary"><i class="bi bi-envelope"></i></div>
                <h6 class="fw-bold mt-2">Email & Telepon</h6>
                <p class="text-muted mb-0">sistem_informasi@unpam.ac.id<br>(021) 742 7010</p>
            </div>
        </div>
    </div>
</section>
@endsection
