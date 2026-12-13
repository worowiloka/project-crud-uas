@php $b = $buku ?? null; @endphp
<div class="row g-3">
    <div class="col-md-8">
        <div class="mb-3">
            <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
            <input type="text" name="judul_buku" value="{{ old('judul_buku', $b->judul_buku ?? '') }}"
                   class="form-control @error('judul_buku') is-invalid @enderror">
            @error('judul_buku') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Penulis <span class="text-danger">*</span></label>
            <input type="text" name="penulis" value="{{ old('penulis', $b->penulis ?? '') }}"
                   class="form-control @error('penulis') is-invalid @enderror">
            @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Penerbit <span class="text-danger">*</span></label>
            <input type="text" name="penerbit" value="{{ old('penerbit', $b->penerbit ?? '') }}"
                   class="form-control @error('penerbit') is-invalid @enderror">
            @error('penerbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
            <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $b->tahun_terbit ?? '') }}"
                   class="form-control @error('tahun_terbit') is-invalid @enderror" placeholder="contoh: 2024">
            @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-md-4">
        <label class="form-label">Gambar Sampul @if(!$b)<span class="text-danger">*</span>@endif</label>
        <div class="mb-2">
            <img id="preview" src="{{ $b && $b->gambar ? $b->gambar_url : '' }}"
                 class="img-fluid rounded border {{ $b && $b->gambar ? '' : 'd-none' }}" style="max-height:260px" alt="preview">
        </div>
        <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,.webp"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">JPG/PNG/WEBP, maks. 2 MB. @if($b) Kosongkan jika tidak ingin mengganti. @endif</div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('gambar').addEventListener('change', function () {
        const f = this.files[0], img = document.getElementById('preview');
        if (f) { img.src = URL.createObjectURL(f); img.classList.remove('d-none'); }
    });
</script>
@endpush
