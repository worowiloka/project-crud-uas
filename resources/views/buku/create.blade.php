@extends('layouts.admin')
@section('title', 'Tambah Buku')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4">Tambah Data Buku</h4>
        <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('buku._form')
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
