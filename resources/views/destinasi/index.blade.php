@extends('layouts.app')

@section('title', 'Kelola Destinasi')

@section('content')
<h1>Kelola Destinasi</h1>
<p class="muted">Khusus Ketua. Isi data biaya dan jam tempuh; skor C1 dan C2 dihitung otomatis oleh sistem.</p>

@if ($errors->any())
    <div class="alert err">Data belum valid, periksa isian di formulir tambah destinasi.</div>
@endif

@if ($terkunci)
    <div class="alert err">Konsensus sudah dijalankan, destinasi dikunci. Reset konsensus di halaman Hasil Akhir untuk mengubahnya.</div>
@elseif ($adaPenilaian)
    <div class="alert warn">Sudah ada penilaian dari decision maker. Menambah destinasi membuat mereka harus mengisi nilai destinasi baru; menghapus destinasi ikut menghapus nilainya.</div>
@endif

<div class="card">
    <h2>Daftar destinasi ({{ $alternatifs->count() }} dari maks. {{ $maks }})</h2>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Kode</th><th>Destinasi</th><th>Moda</th>
                    <th class="num">Transport PP</th><th class="num">Penginapan</th><th class="num">Tiket</th>
                    <th class="num">Total biaya</th><th class="num">Skor C1</th>
                    <th class="num">Jam</th><th class="num">Skor C2</th>
                    @unless ($terkunci)<th>Aksi</th>@endunless
                </tr>
            </thead>
            <tbody>
                @foreach ($alternatifs as $a)
                    <tr>
                        <td><span class="kode">{{ $a->kode }}</span></td>
                        <td><div class="nama-foto">@include('partials.foto', ['alt' => $a, 'kelas' => 'foto-xs']) {{ $a->nama }}</div></td>
                        <td>{{ $a->moda }}</td>
                        <td class="num">Rp{{ number_format($a->transport_pp, 0, ',', '.') }}</td>
                        <td class="num">Rp{{ number_format($a->penginapan, 0, ',', '.') }}</td>
                        <td class="num">Rp{{ number_format($a->tiket_masuk, 0, ',', '.') }}</td>
                        <td class="num">Rp{{ number_format($a->biaya, 0, ',', '.') }}</td>
                        <td class="num"><span class="sk sk{{ $a->skor_biaya }}">{{ $a->skor_biaya }}</span></td>
                        <td class="num">{{ number_format($a->jam_tempuh, 2, ',', '.') }}</td>
                        <td class="num"><span class="sk sk{{ $a->skor_jam }}">{{ $a->skor_jam }}</span></td>
                        @unless ($terkunci)
                            <td class="aksi">
                                <div class="aksi-tabel">
                                    <a class="btn small" href="{{ route('destinasi.edit', $a) }}">Ubah</a>
                                    <form method="POST" action="{{ route('destinasi.destroy', $a) }}"
                                          data-konfirmasi="Nilai decision maker untuk destinasi ini ikut terhapus. Tindakan ini tidak dapat dibatalkan."
                                          data-konfirmasi-judul="Hapus {{ $a->nama }}?" data-konfirmasi-ya="Ya, hapus" data-bahaya>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn small danger" data-loading="Menghapus...">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        @endunless
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@unless ($terkunci)
    @if ($alternatifs->count() < $maks)
        <div class="card">
            <h2>Tambah destinasi</h2>
            <form method="POST" action="{{ route('destinasi.store') }}" enctype="multipart/form-data">
                @csrf
                @include('destinasi._form', ['alt' => null])
                <button type="submit" class="btn" data-loading="Menyimpan...">Tambah destinasi</button>
            </form>
        </div>
    @else
        <div class="alert warn">Jumlah destinasi sudah mencapai batas maksimum ({{ $maks }}). Hapus salah satu untuk menambah yang baru.</div>
    @endif
@endunless

<div class="grid">
    <div class="card">
        <h2>Skala skor C1 (total biaya)</h2>
        <table>
            <thead><tr><th>Total biaya</th><th class="num">Skor</th></tr></thead>
            <tbody>
                @foreach ($skalaBiaya as [$batas, $skor])
                    <tr><td>sampai Rp{{ number_format($batas, 0, ',', '.') }}</td><td class="num">{{ $skor }}</td></tr>
                @endforeach
                <tr><td>di atas Rp{{ number_format(end($skalaBiaya)[0], 0, ',', '.') }}</td><td class="num">1</td></tr>
            </tbody>
        </table>
    </div>
    <div class="card">
        <h2>Skala skor C2 (jam tempuh)</h2>
        <table>
            <thead><tr><th>Jam tempuh</th><th class="num">Skor</th></tr></thead>
            <tbody>
                @foreach ($skalaJam as [$batas, $skor])
                    <tr><td>sampai {{ number_format($batas, 1, ',', '.') }} jam</td><td class="num">{{ $skor }}</td></tr>
                @endforeach
                <tr><td>di atas {{ number_format(end($skalaJam)[0], 1, ',', '.') }} jam</td><td class="num">1</td></tr>
            </tbody>
        </table>
    </div>
</div>

<a class="btn secondary" style="margin-left:0" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
@endsection
