<div class="col-6 col-md-4 col-lg-3">
    <a href="{{ route('koleksi.show', $b) }}" class="text-decoration-none text-reset">
        <div class="card book-card">
            @if ($b->gambar)
                <img src="{{ $b->gambar_url }}" class="cover" alt="{{ $b->judul_buku }}" loading="lazy">
            @else
                <div class="cover-empty"><i class="bi bi-book"></i></div>
            @endif
            <div class="card-body">
                <span class="badge badge-year mb-2">{{ $b->tahun_terbit }}</span>
                <h6 class="fw-semibold mb-1">{{ $b->judul_buku }}</h6>
                <div class="small text-muted"><i class="bi bi-person"></i> {{ $b->penulis }}</div>
                <div class="small text-muted"><i class="bi bi-building"></i> {{ $b->penerbit }}</div>
            </div>
        </div>
    </a>
</div>
