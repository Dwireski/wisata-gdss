@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1>Halo, {{ $user->name }}</h1>
<p class="muted">
    Jabatan: {{ ucfirst($user->role) }} (level {{ $user->level }})
    @if ((int) $user->level === (int) $levelTertinggi)
        - jabatan tertinggi, memegang keputusan saat konsensus
    @endif
</p>

<div class="stats">
    <div class="stat">
        <span class="ico i1"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M21 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
        <div><b>{{ $totalDm }}</b><span class="l">Decision maker</span></div>
    </div>
    <div class="stat">
        <span class="ico i2"><svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg></span>
        <div><b>{{ $selesai }}/{{ $totalDm }}</b><span class="l">Sudah selesai menilai</span></div>
    </div>
    <div class="stat">
        <span class="ico i3"><svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
        <div><b>{{ $alternatifs->count() }}</b><span class="l">Destinasi alternatif</span></div>
    </div>
    <div class="stat">
        <span class="ico i4"><svg viewBox="0 0 24 24"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg></span>
        <div><b>{{ $terkunci ? 'Selesai' : 'Belum' }}</b><span class="l">Status konsensus</span></div>
    </div>
</div>

<div class="grid">
    <div class="card">
        <h2>Status penilaian Anda</h2>
        <span class="badge {{ $saya['kelas'] }}">{{ $saya['label'] }}</span>
        <p>{{ $saya['terisi'] }} / {{ $saya['target'] }} nilai terisi</p>
        <div class="bar"><div style="width: {{ $saya['persen'] }}%"></div></div>
        @if ($terkunci)
            <p class="muted">Penilaian dikunci karena konsensus sudah dijalankan.</p>
            @if ($saya['label'] === 'Sudah menilai')
                <div class="aksi-form">
                    <a class="btn secondary" href="{{ route('hasil.saya') }}">Lihat hasil TOPSIS saya</a>
                </div>
            @endif
        @else
            <div class="aksi-form">
                <a class="btn" href="{{ route('penilaian.edit') }}">{{ $saya['terisi'] === 0 ? 'Isi penilaian' : 'Ubah penilaian' }}</a>
                @if ($saya['label'] === 'Sudah menilai')
                    <a class="btn secondary" href="{{ route('hasil.saya') }}">Lihat hasil TOPSIS saya</a>
                @endif
            </div>
        @endif
    </div>

    <div class="card accent">
        <h2>Konsensus</h2>
        <p>{{ $selesai }} dari {{ $totalDm }} decision maker sudah selesai menilai.</p>
        @if ($terkunci)
            <span class="badge ok">Konsensus sudah dijalankan</span>
            <p>Keputusan kelompok: <strong>{{ $keputusan }}</strong></p>
            <a class="btn" href="{{ route('hasil.akhir') }}">Lihat hasil akhir</a>
        @elseif ($semuaSelesai)
            @if ($adalahKetua)
                <p class="muted">Semua decision maker sudah selesai. Sebagai Ketua, Anda dapat menjalankan konsensus.</p>
                <form method="POST" action="{{ route('konsensus.jalankan') }}"
                      data-konfirmasi="Penilaian semua decision maker akan dikunci setelah konsensus dijalankan. Lanjutkan?"
                      data-konfirmasi-judul="Jalankan konsensus?" data-konfirmasi-ya="Ya, jalankan">
                    @csrf
                    <button type="submit" class="btn" data-loading="Menjalankan...">Jalankan konsensus (Borda Count)</button>
                </form>
            @else
                <p class="muted">Semua decision maker sudah selesai. Menunggu Ketua menjalankan konsensus.</p>
            @endif
        @else
            <p class="muted">Konsensus dapat dijalankan oleh Ketua setelah semua decision maker selesai menilai.</p>
        @endif
    </div>
</div>

<div class="card">
    <h2>Progres decision maker</h2>
    <div class="scroll">
        <table>
            <thead>
                <tr><th>Nama</th><th>Jabatan</th><th>Level</th><th>Progres</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach ($status as $s)
                    <tr>
                        <td><div class="nama-foto">@include('partials.avatar', ['u' => $s['user'], 'kelas' => 'av-xs']) {{ $s['user']->name }}</div></td>
                        <td>{{ ucfirst($s['user']->role) }}</td>
                        <td>{{ $s['user']->level }}</td>
                        <td>{{ $s['terisi'] }} / {{ $s['target'] }}</td>
                        <td><span class="badge {{ $s['kelas'] }}">{{ $s['label'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2>Daftar destinasi (data Ketua)</h2>
    @if ($adalahKetua)
        <p><a class="btn small" href="{{ route('destinasi.index') }}">Kelola destinasi</a></p>
    @endif
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Kode</th><th>Destinasi</th><th>Moda</th>
                    <th>Biaya / orang</th><th>Skor C1</th>
                    <th>Jam tempuh</th><th>Skor C2</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($alternatifs as $a)
                    <tr>
                        <td>{{ $a->kode }}</td>
                        <td><div class="nama-foto">@include('partials.foto', ['alt' => $a, 'kelas' => 'foto-xs']) {{ $a->nama }}</div></td>
                        <td>{{ $a->moda }}</td>
                        <td class="num">Rp{{ number_format($a->biaya, 0, ',', '.') }}</td>
                        <td class="num">{{ $a->skor_biaya }}</td>
                        <td class="num">{{ number_format($a->jam_tempuh, 2, ',', '.') }} jam</td>
                        <td class="num">{{ $a->skor_jam }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
