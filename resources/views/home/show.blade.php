
@extends('layouts.public')
@section('title', $buku->judul_buku . ' | Perpustakaan Digital')

@section('content')
<section class="container py-5">

    <a href="{{ route('koleksi.index') }}" class="text-decoration-none">
        <i class="bi bi-arrow-left"></i> Kembali ke koleksi
    </a>

    <div class="row g-5 mt-1">

        <div class="col-md-4">
            @if ($buku->gambar)
                <img
                    src="{{ asset('storage/' . (str_starts_with($buku->gambar, 'buku/') ? $buku->gambar : 'buku/' . $buku->gambar)) }}"
                    class="cover rounded-4 shadow"
                    alt="{{ $buku->judul_buku }}"
                >
            @else
                <div class="cover-empty rounded-4 shadow">
                    <i class="bi bi-book"></i>
                </div>
            @endif
        </div>

        <div class="col-md-8">
            <span class="badge badge-year mb-2">
                ID Buku #{{ $buku->id_buku }}
            </span>

            <h2 class="fw-bold">{{ $buku->judul_buku }}</h2>

            <table class="table table-borderless mt-4" style="max-width:520px">
                <tr>
                    <th width="150">
                        <i class="bi bi-person text-primary"></i> Penulis
                    </th>
                    <td>{{ $buku->penulis }}</td>
                </tr>

                <tr>
                    <th>
                        <i class="bi bi-building text-primary"></i> Penerbit
                    </th>
                    <td>{{ $buku->penerbit }}</td>
                </tr>

                <tr>
                    <th>
                        <i class="bi bi-calendar3 text-primary"></i> Tahun Terbit
                    </th>
                    <td>{{ $buku->tahun_terbit }}</td>
                </tr>
            </table>
        </div>

    </div>

    @if ($lainnya->count())
        <h5 class="fw-bold mt-5 mb-3">Buku Lainnya</h5>

        <div class="row g-4">
            @foreach ($lainnya as $b)
                <div class="col-6 col-md-3">
                    <a href="{{ route('koleksi.show', $b) }}"
                       class="text-decoration-none text-reset">

                        <div class="card book-card">

                            @if ($b->gambar)
                                <img
                                    src="{{ asset('storage/' . (str_starts_with($b->gambar, 'buku/') ? $b->gambar : 'buku/' . $b->gambar)) }}"
                                    class="cover"
                                    alt="{{ $b->judul_buku }}"
                                >
                            @else
                                <div class="cover-empty">
                                    <i class="bi bi-book"></i>
                                </div>
                            @endif

                            <div class="card-body">
                                <h6 class="fw-semibold mb-0">
                                    {{ $b->judul_buku }}
                                </h6>
                            </div>

                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif

</section>
@endsection
