@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
@php
    $keliling = 326.73;                       // 2 * pi * 52
    $offset = round($keliling * (1 - $persen / 100), 2);
@endphp

<div class="profil-hero">
    <div class="cover"></div>
    <div class="hero-body">
        <div class="hero-av">@include('partials.avatar', ['u' => $user, 'kelas' => 'av-xl'])</div>
        <div class="hero-info">
            <h1>{{ $user->name }}</h1>
            <div class="pills">
                <span class="badge ok">{{ ucfirst($user->role) }}</span>
                <span class="badge none">Level {{ $user->level }}</span>
                @if ($adalahKetua)
                    <span class="badge warn">Pemegang keputusan</span>
                @endif
            </div>
            <p class="muted">{{ $user->email }}</p>
        </div>
        <div class="hero-aksi">
            <a class="btn" href="{{ route('profil.edit') }}">Edit profil</a>
            <a class="btn secondary" href="{{ route('akun.password.edit') }}">Ubah password</a>
        </div>
    </div>
</div>

<div class="profil-grid">
    <div class="card">
        <h2>Informasi akun</h2>
        <dl class="info">
            <div class="info-row">
                <span class="ico sm i1"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                <div><dt>Nama lengkap</dt><dd>{{ $user->name }}</dd></div>
            </div>
            <div class="info-row">
                <span class="ico sm i2"><svg viewBox="0 0 24 24"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg></span>
                <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
            </div>
            <div class="info-row">
                <span class="ico sm i3"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 10h8M8 14h5"/></svg></span>
                <div><dt>NIM</dt><dd>{{ $user->nim ?: 'Belum diisi' }}</dd></div>
            </div>
            <div class="info-row">
                <span class="ico sm i4"><svg viewBox="0 0 24 24"><path d="M12 2l3 6 6 .9-4.5 4.4 1 6.2L12 16.6 6.5 19.5l1-6.2L3 8.9 9 8z"/></svg></span>
                <div><dt>Jabatan</dt><dd>{{ ucfirst($user->role) }} (level {{ $user->level }})</dd></div>
            </div>
            <div class="info-row">
                <span class="ico sm i1"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg></span>
                <div><dt>Akun dibuat</dt><dd>{{ $user->created_at?->timezone('Asia/Jakarta')->format('d/m/Y') ?? '-' }}</dd></div>
            </div>
        </dl>
    </div>

    <div class="card">
        <h2>Peran dalam keputusan</h2>
        <p class="muted">
            @if ($adalahKetua)
                Anda memegang jabatan tertinggi, sehingga memegang keputusan akhir kelompok.
            @else
                Anda menilai destinasi secara individual; hasilnya digabung lewat konsensus Borda Count oleh Ketua.
            @endif
        </p>
        <ul class="caps">
            <li class="cap ya"><span class="c"><svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg></span> Menilai destinasi</li>
            <li class="cap ya"><span class="c"><svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg></span> Melihat hasil konsensus</li>
            <li class="cap {{ $adalahKetua ? 'ya' : 'tidak' }}"><span class="c"><svg viewBox="0 0 24 24">@if ($adalahKetua)<path d="M20 6L9 17l-5-5"/>@else<path d="M18 6L6 18M6 6l12 12"/>@endif</svg></span> Menjalankan konsensus</li>
            <li class="cap {{ $adalahKetua ? 'ya' : 'tidak' }}"><span class="c"><svg viewBox="0 0 24 24">@if ($adalahKetua)<path d="M20 6L9 17l-5-5"/>@else<path d="M18 6L6 18M6 6l12 12"/>@endif</svg></span> Mengelola destinasi</li>
        </ul>
    </div>

    <div class="card">
        <h2>Progres penilaian</h2>
        <div class="progres-wrap">
            <div class="ring">
                <svg viewBox="0 0 120 120" aria-hidden="true">
                    <defs>
                        <linearGradient id="ringGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#ffd60a"/><stop offset="1" stop-color="#f2b705"/>
                        </linearGradient>
                    </defs>
                    <circle class="ring-bg" cx="60" cy="60" r="52"/>
                    <circle class="ring-fg" cx="60" cy="60" r="52" stroke-dasharray="{{ $keliling }}" style="--off: {{ $offset }}"/>
                </svg>
                <div class="angka">{{ $persen }}%</div>
            </div>
            <div>
                <p class="progres-teks"><strong>{{ $terisi }}</strong> dari {{ $target }} nilai terisi</p>
                @if ($terkunci)
                    <span class="badge ok">Dikunci (konsensus dijalankan)</span>
                @elseif ($lengkap)
                    <span class="badge ok">Penilaian lengkap</span>
                @else
                    <span class="badge warn">Belum lengkap</span>
                @endif
                <p style="margin: 14px 0 0">
                    @unless ($terkunci)
                        <a class="btn small" href="{{ route('penilaian.edit') }}">{{ $terisi === 0 ? 'Isi penilaian' : 'Ubah penilaian' }}</a>
                    @endunless
                    @if ($lengkap)
                        <a class="btn small secondary" href="{{ route('hasil.saya') }}">Hasil TOPSIS saya</a>
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Ringkasan keputusan</h2>
        @if ($pilihan && $pilihan['alt'])
            <div class="ringkas-mini">
                @include('partials.foto', ['alt' => $pilihan['alt'], 'kelas' => 'foto-sm'])
                <div>
                    <span class="l">Pilihan teratas Anda</span>
                    <b>{{ $pilihan['alt']->nama }}</b>
                    <span class="l">Nilai preferensi {{ number_format($pilihan['skor'], 4, ',', '.') }}</span>
                </div>
            </div>
        @else
            <p class="muted">Pilihan teratas Anda muncul setelah penilaian lengkap.</p>
        @endif

        @if ($keputusan)
            <div class="ringkas-mini">
                @include('partials.foto', ['alt' => $keputusan, 'kelas' => 'foto-sm'])
                <div>
                    <span class="l">Keputusan kelompok</span>
                    <b>{{ $keputusan->nama }}</b>
                    <a href="{{ route('hasil.akhir') }}" class="l">Lihat hasil akhir</a>
                </div>
            </div>
        @else
            <p class="muted" style="margin-bottom: 0">Konsensus belum dijalankan oleh Ketua.</p>
        @endif
    </div>
</div>
@endsection
