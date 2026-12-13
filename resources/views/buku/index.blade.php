
@extends('layouts.admin')
@section('title', 'Data Buku')

@section('content')
<div class="card">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h4 class="fw-bold mb-0">Data Buku Perpustakaan</h4>

            <div class="d-flex gap-2">
                <a href="{{ route('buku.pdf') }}" target="_blank" class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>

                <a href="{{ route('buku.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Data
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelBuku" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID Buku</th>
                        <th>Gambar</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($bukus as $b)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $b->id_buku }}</td>

                        <td>
                            @if ($b->gambar)
                                <img
                                    src="{{ asset('storage/' . (str_starts_with($b->gambar, 'buku/') ? $b->gambar : 'buku/' . $b->gambar)) }}"
                                    class="thumb"
                                    alt="{{ $b->judul_buku }}"
                                    style="width: 75px; height: 105px; object-fit: cover; border-radius: 6px;"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';"
                                >

                                <span class="thumb-empty"
                                    style="display:none; width:75px; height:105px; align-items:center; justify-content:center;">
                                    <i class="bi bi-book"></i>
                                </span>
                            @else
                                <span class="thumb-empty">
                                    <i class="bi bi-book"></i>
                                </span>
                            @endif
                        </td>

                        <td class="fw-medium">{{ $b->judul_buku }}</td>
                        <td>{{ $b->penulis }}</td>
                        <td>{{ $b->penerbit }}</td>
                        <td>{{ $b->tahun_terbit }}</td>

                        <td class="text-center text-nowrap">
                            <a href="{{ route('buku.show', $b) }}"
                               class="btn btn-sm btn-info text-white"
                               title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ route('buku.edit', $b) }}"
                               class="btn btn-sm btn-success"
                               title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form action="{{ route('buku.destroy', $b) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus buku &quot;{{ addslashes($b->judul_buku) }}&quot;?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tabelBuku').DataTable({
            columnDefs: [
                { orderable: false, targets: [2, 7] }
            ],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                paginate: {
                    previous: 'Sebelumnya',
                    next: 'Berikutnya'
                }
            }
        });
    });
</script>
@endpush
