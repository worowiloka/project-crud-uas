@extends('layouts.admin')
@section('title', 'Detail Buku')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4">Detail Buku</h4>
        <div class="row g-4">
            <div class="col-md-3">
                @if ($buku->gambar)
                    <img src="{{ $buku->gambar_url }}" class="img-fluid rounded shadow-sm" alt="cover">
                @else
                    <div class="thumb-empty" style="width:100%;height:240px"><i class="bi bi-book fs-1"></i></div>
                @endif
            </div>
            <div class="col-md-9">
                <table class="table">
                    <tr><th width="180">ID Buku</th><td>{{ $buku->id_buku }}</td></tr>
                    <tr><th>Judul Buku</th><td>{{ $buku->judul_buku }}</td></tr>
                    <tr><th>Penulis</th><td>{{ $buku->penulis }}</td></tr>
                    <tr><th>Penerbit</th><td>{{ $buku->penerbit }}</td></tr>
                    <tr><th>Tahun Terbit</th><td>{{ $buku->tahun_terbit }}</td></tr>
                    <tr><th>Dibuat</th><td>{{ $buku->created_at?->format('d-m-Y H:i') }}</td></tr>
                </table>
                <a href="{{ route('buku.edit', $buku) }}" class="btn btn-success"><i class="bi bi-pencil-square"></i> Edit</a>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
