<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h2 { text-align: center; margin: 0; }
        .sub { text-align: center; margin: 4px 0 16px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 6px; vertical-align: middle; }
        th { background: #4338ca; color: #fff; }
        .c { text-align: center; }
        img { width: 42px; height: 56px; }
        .foot { margin-top: 14px; text-align: right; }
            @media print { .no-print { display: none; } @page { size: A4 landscape; margin: 12mm; } }
    </style>
</head>
<body>
    @if (!empty($print))
        <div class="no-print" style="text-align:right;margin-bottom:10px">
            <button onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
        <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });</script>
    @endif
    <h2>LAPORAN DATA BUKU PERPUSTAKAAN</h2>
    <div class="sub">Dicetak pada {{ $tanggal }}</div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th><th width="55">ID Buku</th><th width="55">Gambar</th>
                <th>Judul Buku</th><th>Penulis</th><th>Penerbit</th><th width="70">Tahun Terbit</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($bukus as $b)
            @php
                $path = $b->gambar ? storage_path('app/public/' . $b->gambar) : null;
                $ext  = $path ? strtolower(pathinfo($path, PATHINFO_EXTENSION)) : null;
                $src  = ($path && file_exists($path) && in_array($ext, ['jpg', 'jpeg', 'png']))
                        ? 'data:image/' . ($ext === 'jpg' ? 'jpeg' : $ext) . ';base64,' . base64_encode(file_get_contents($path))
                        : null;
            @endphp
            <tr>
                <td class="c">{{ $loop->iteration }}</td>
                <td class="c">{{ $b->id_buku }}</td>
                <td class="c">@if ($src)<img src="{{ $src }}">@else - @endif</td>
                <td>{{ $b->judul_buku }}</td>
                <td>{{ $b->penulis }}</td>
                <td>{{ $b->penerbit }}</td>
                <td class="c">{{ $b->tahun_terbit }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="c">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="foot">Total: {{ $bukus->count() }} buku</div>
</body>
</html>
