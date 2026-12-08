@php
    $angka = fn ($v, $d = 4) => number_format((float) $v, $d, ',', '.');
    $rupiah = fn ($v) => 'Rp'.number_format((int) $v, 0, ',', '.');
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $tgl = fn ($t) => $t->day.' '.$bulan[$t->month].' '.$t->year;
    $nama = fn ($n) => \Illuminate\Support\Str::before($n, ' (');
    $juara = $hasil->first();
    $jmlDm = $dms->count();
    $pertama = $peringkat1[$juara->alternatif_id] ?? 0;
    $statusJuara = $status[$juara->alternatif_id] ?? '-';
    $singkatDm = fn ($n) => \Illuminate\Support\Str::of($n)->words(2, '');
@endphp
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Hasil GDSS Rekomendasi Destinasi Wisata</title>
<style>
    @page { margin: 20mm 20mm 18mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #2b2d31; margin: 0; }
    table { border-collapse: collapse; width: 100%; }
    td, th { vertical-align: top; padding: 0; }
    p { margin: 0 0 6px; line-height: 1.6; }

    .label { font-size: 8px; letter-spacing: 1.5px; color: #8b8e94; text-transform: uppercase; }
    h1 { font-size: 20px; font-weight: bold; margin: 4px 0 4px; }
    .meta { font-size: 8.5px; color: #6b6e75; line-height: 1.6; }
    .garis { border-top: 2px solid #2b2d31; margin: 12px 0 0; }

    .ringkas { margin: 16px 0 4px; }
    .ringkas .kecil { font-size: 8.5px; color: #6b6e75; }
    .ringkas .besar { font-size: 24px; font-weight: bold; margin: 2px 0 3px; border-bottom: 3px solid #f9c80e; display: inline-block; padding-bottom: 2px; }

    h2 { font-size: 11px; font-weight: bold; margin: 20px 0 6px; }
    .tb th { text-align: left; font-size: 8px; font-weight: bold; color: #6b6e75; padding: 5px 6px; border-bottom: 1.5px solid #2b2d31; }
    .tb td { padding: 6px 6px; border-bottom: 1px solid #e3e3e5; }
    .tb .c { text-align: center; }
    .tb .n { text-align: right; }
    .tb tr.j td { font-weight: bold; }
    .sub { font-size: 8px; color: #6b6e75; font-weight: normal; }
    .cat { font-size: 8.5px; color: #6b6e75; line-height: 1.6; margin-top: 5px; }

    .akhir { margin-top: 18px; border-top: 1px solid #e3e3e5; padding-top: 6px; font-size: 7.5px; color: #8b8e94; }
</style>
</head>
<body>
<div class="label">GDSS &middot; Rekomendasi wisata dari Malang</div>
<h1>Hasil Keputusan Kelompok</h1>
<div class="meta">
    Ditetapkan {{ $tgl($waktu) }}@if ($penjalan) oleh {{ $penjalan->name }} (Ketua)@endif &middot; Dicetak {{ $tgl($dicetak) }}<br>
    Metode: TOPSIS (peringkat tiap decision maker) dan Borda Count (keputusan kelompok)
</div>
<div class="garis"></div>

<div class="ringkas">
    <div class="kecil">Destinasi pilihan kelompok</div>
    <div class="besar">{{ $nama($juara->alternatif->nama) }}</div>
    <div class="kecil">
        {{ $juara->total_borda }} dari {{ $maksBorda }} poin Borda &middot; {{ $jmlDm }} decision maker &middot; {{ $statusJuara }}@if ($pertama > 0) ({{ $pertama }} dari {{ $jmlDm }} menaruh di peringkat 1)@endif
    </div>
</div>

<h2>1. Peringkat akhir</h2>
<table class="tb">
    <tr>
        <th style="width:24px">#</th>
        <th>Destinasi</th>
        @if ($lengkap)
            @foreach ($dms as $dm)<th class="c">{{ $singkatDm($dm->name) }}<br><span class="sub">peringkat (V)</span></th>@endforeach
        @endif
        <th class="c">Total Borda</th>
        <th class="c">Kesepakatan</th>
    </tr>
    @foreach ($hasil as $k)
        <tr class="{{ $k->ranking_akhir === 1 ? 'j' : '' }}">
            <td>{{ $k->ranking_akhir }}</td>
            <td>{{ $nama($k->alternatif->nama) }}<div class="sub">{{ $k->alternatif->moda }}</div></td>
            @if ($lengkap)
                @foreach ($dms as $dm)
                    <td class="c">{{ $rankingPerDm[$dm->id][$k->alternatif_id] ?? '-' }} <span class="sub">({{ isset($skor[$dm->id][$k->alternatif_id]) ? $angka($skor[$dm->id][$k->alternatif_id]) : '-' }})</span></td>
                @endforeach
            @endif
            <td class="c">{{ $k->total_borda }}</td>
            <td class="c">{{ $status[$k->alternatif_id] ?? '-' }}</td>
        </tr>
    @endforeach
</table>
<div class="cat">Poin Borda = jumlah destinasi + 1 - peringkat, dijumlahkan dari semua decision maker (maksimum {{ $maksBorda }}). Jika total seri, peringkat Ketua yang menentukan.@if ($lengkap) V adalah nilai preferensi TOPSIS (0 sampai 1).@endif</div>

<h2>2. Kriteria dan bobot</h2>
<table class="tb">
    <tr><th style="width:36px">Kode</th><th>Kriteria</th><th class="c" style="width:50px">Bobot</th><th>Sumber nilai</th></tr>
    @foreach ($kriterias as $kr)
        <tr>
            <td>{{ $kr->kode }}</td>
            <td>{{ $kr->nama }}</td>
            <td class="c">{{ $angka($kr->bobot, 2) }}</td>
            <td>{{ $kr->sumber === 'dm' ? 'Penilaian decision maker (1-5)' : 'Data destinasi (skor 1-5)' }}</td>
        </tr>
    @endforeach
</table>

<h2>3. Data destinasi</h2>
<table class="tb">
    <tr><th>Destinasi</th><th>Moda dari Malang</th><th class="n">Total biaya</th><th class="n">Jam tempuh</th></tr>
    @foreach ($hasil as $k)
        <tr>
            <td>{{ $nama($k->alternatif->nama) }}</td>
            <td>{{ $k->alternatif->moda }}</td>
            <td class="n">{{ $rupiah($k->alternatif->biaya) }}</td>
            <td class="n">{{ $angka($k->alternatif->jam_tempuh, 1) }} jam</td>
        </tr>
    @endforeach
</table>

<h2>4. Cara keputusan diambil</h2>
<p>Tiap decision maker menilai daya tarik, fasilitas, dan keamanan setiap destinasi, sedangkan biaya dan jarak tempuh diambil dari data destinasi. Sistem menghitung peringkat pribadi tiap decision maker dengan TOPSIS, lalu semua peringkat digabung dengan Borda Count menjadi keputusan kelompok.</p>
<div class="akhir">Hasil GDSS Rekomendasi Destinasi Wisata dari Malang</div>
</body>
</html>
