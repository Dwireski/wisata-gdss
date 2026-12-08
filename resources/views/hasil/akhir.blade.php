@extends('layouts.app')

@section('title', 'Hasil Akhir')

@section('content')
<h1>Hasil Akhir Konsensus</h1>
<p class="muted">Keputusan kelompok dengan metode Borda Count dari peringkat TOPSIS semua decision maker.</p>

@if ($hasil->isEmpty())
    <div class="card">
        <h2>Konsensus belum dijalankan</h2>
        <p>{{ $selesai }} dari {{ $dms->count() }} decision maker sudah selesai menilai.</p>
        @if ($semuaSelesai)
            @if ($adalahKetua)
                <form method="POST" action="{{ route('konsensus.jalankan') }}"
                      data-konfirmasi="Penilaian semua decision maker akan dikunci setelah konsensus dijalankan. Lanjutkan?"
                      data-konfirmasi-judul="Jalankan konsensus?" data-konfirmasi-ya="Ya, jalankan">
                    @csrf
                    <button type="submit" class="btn" data-loading="Menjalankan...">Jalankan konsensus (Borda Count)</button>
                </form>
            @else
                <p class="muted">Menunggu Ketua menjalankan konsensus.</p>
            @endif
        @else
            <p class="muted">Konsensus dapat dijalankan oleh Ketua setelah semua decision maker selesai menilai.</p>
        @endif
        <p><a class="btn secondary" style="margin-left: 0" href="{{ route('dashboard') }}">Kembali ke dashboard</a></p>
    </div>
@else
    @php $fotoJuara = $hasil->first()->alternatif->foto_url; @endphp
    <div class="winner {{ $fotoJuara ? 'ada-foto' : '' }}" @if ($fotoJuara) style="--foto: url('{{ $fotoJuara }}')" @endif>
        <span class="trophy"><svg viewBox="0 0 24 24"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0z"/><path d="M17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/></svg></span>
        <div>Keputusan kelompok: <strong>{{ $hasil->first()->alternatif->nama }}</strong></div>
    </div>

    <div class="card">
        <h2>Podium</h2>
        @php
            $urutPodium = collect([[2, $hasil->get(1)], [1, $hasil->get(0)], [3, $hasil->get(2)]])->filter(fn ($x) => $x[1] !== null);
        @endphp
        <div class="podium">
            @foreach ($urutPodium as [$no, $k])
                <div class="pod p{{ $no }}">
                    <div class="pod-foto">@include('partials.foto', ['alt' => $k->alternatif, 'kelas' => 'foto-md', 'prioritas' => $no === 1])</div>
                    <div class="pod-info">
                        <div class="pod-name">{{ $k->alternatif->nama }}</div>
                        <div class="pod-poin">{{ $k->total_borda }} poin Borda</div>
                    </div>
                    <div class="pod-blok">{{ $no }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <h2>Peringkat akhir</h2>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Destinasi</th>
                        <th class="num">Total Borda</th>
                        @foreach ($dms as $dm)
                            <th>{{ $dm->name }}<br><small>peringkat (poin)</small></th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil as $k)
                        <tr class="{{ $k->ranking_akhir === 1 ? 'juara' : '' }}">
                            <td>{{ $k->ranking_akhir }}</td>
                            <td><div class="nama-foto">@include('partials.foto', ['alt' => $k->alternatif, 'kelas' => 'foto-xs']) {{ $k->alternatif->kode }} - {{ $k->alternatif->nama }}</div></td>
                            <td class="num">{{ $k->total_borda }}</td>
                            @foreach ($dms as $dm)
                                @php $p = $peringkat[$dm->id][$k->alternatif_id] ?? null; @endphp
                                <td>{{ $p ? $p['ranking'] . ' (' . $p['poin'] . ' poin)' : '-' }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="muted" style="margin-top: 12px">
            Poin Borda = jumlah destinasi + 1 - peringkat (peringkat 1 = {{ $n }} poin), lalu dijumlahkan dari semua
            decision maker. Jika total poin sama, peringkat Ketua yang menentukan.
        </p>
        <p class="muted">
            Dijalankan oleh {{ $penjalan?->name }}
            @if ($waktu)
                pada {{ $waktu->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
            @endif
        </p>
    </div>

    <div class="card">
        <h2>Kesepakatan decision maker</h2>
        @php
            $pem = $hasil->first();
            $ks = $kesepakatan['per_alt'];
            $nDm = $kesepakatan['jumlah_dm'];
            $debat = $kesepakatan['paling_diperdebatkan'];
        @endphp
        <p>
            <strong>{{ $pem->alternatif->nama }}</strong> menempati peringkat 1 pada
            <strong>{{ $ks[$pem->alternatif_id]['peringkat1'] ?? 0 }} dari {{ $nDm }}</strong> decision maker.
            @if ($debat)
                Destinasi yang paling diperdebatkan:
                <strong>{{ $hasil->firstWhere('alternatif_id', $debat)->alternatif->nama }}</strong>
                (peringkat {{ $ks[$debat]['terbaik'] }} sampai {{ $ks[$debat]['terburuk'] }}).
            @else
                Semua decision maker memberi peringkat yang sama untuk setiap destinasi.
            @endif
        </p>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Destinasi</th>
                        <th class="num">Peringkat terbaik</th>
                        <th class="num">Peringkat terburuk</th>
                        <th class="num">Selisih</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil as $k)
                        @php $r = $ks[$k->alternatif_id] ?? null; @endphp
                        @if ($r)
                            <tr>
                                <td>{{ $k->alternatif->nama }}</td>
                                <td class="num">{{ $r['terbaik'] }}</td>
                                <td class="num">{{ $r['terburuk'] }}</td>
                                <td class="num">{{ $r['selisih'] }}</td>
                                <td>
                                    <span class="badge {{ $r['selisih'] === 0 ? 'ok' : ($r['selisih'] === 1 ? 'warn' : 'bad') }}">{{ $r['status'] }}</span>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="muted" style="margin-top: 12px">
            Selisih = peringkat terburuk dikurangi peringkat terbaik yang diberikan decision maker untuk destinasi itu.
            Selisih 0 berarti semua sepakat.
        </p>
    </div>

    @include('hasil._grafik')

    <div class="aksi-form">
        <a class="btn" href="{{ route('hasil.pdf') }}">Unduh PDF</a>
        <a class="btn secondary" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
    </div>

    @if ($adalahKetua)
        <div class="card" style="margin-top: 16px">
            <h2>Reset konsensus (Ketua)</h2>
            <p class="muted">Menghapus hasil ini dan membuka kembali penilaian semua decision maker.</p>
            <form method="POST" action="{{ route('konsensus.reset') }}"
                  data-konfirmasi="Hasil akhir akan dihapus dan penilaian semua decision maker dapat diubah lagi."
                  data-konfirmasi-judul="Reset konsensus?" data-konfirmasi-ya="Ya, reset" data-bahaya>
                @csrf
                <button type="submit" class="btn danger" data-loading="Mereset...">Reset konsensus</button>
            </form>
        </div>
    @endif
@endif
@endsection
