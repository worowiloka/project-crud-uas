@extends('layouts.admin')
@section('title', 'Edit Buku')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4">Edit Data Buku <small class="text-muted">#{{ $buku->id_buku }}</small></h4>
        <form action="{{ route('buku.update', $buku) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf @method('PUT')
            @include('buku._form')
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-success"><i class="bi bi-save"></i> Perbarui</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
