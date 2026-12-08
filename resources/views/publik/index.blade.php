@extends('layouts.app')

@section('title', 'Hasil Keputusan Kelompok')
@section('publik', '1')

@section('content')
@php
    $sudah = $hasil->isNotEmpty();
    $juaraK = $sudah ? $hasil->first() : null;
    $juara = $juaraK?->alternatif;
    $daftar = $sudah ? $hasil->pluck('alternatif') : $alternatifs;
    $tiga = $daftar->take(3)->values();
    $fotoHero = $juara?->foto_url ?? $alternatifs->map(fn ($a) => $a->foto_url)->filter()->first();
    $rupiah = fn ($v) => 'Rp'.number_format((int) $v, 0, ',', '.');
    $jam = fn ($v) => rtrim(rtrim(number_format((float) $v, 1, ',', '.'), '0'), ',');
    $singkat = fn ($nama) => \Illuminate\Support\Str::before($nama, ' (');
    $nDm = $dms->count();
    $termurah = $alternatifs->sortBy('biaya')->first();
    $tercepat = $alternatifs->sortBy('jam_tempuh')->first();
    $c3 = $kriterias->firstWhere('kode', 'C3');
    $menarik = ($sudah && $c3) ? $alternatifs->sortByDesc(fn ($a) => $rataKriteria[$a->id][$c3->id] ?? 0)->first() : null;
    $sorotan = [];
    if ($termurah) { $sorotan[] = ['Paling hemat', $termurah, $rupiah($termurah->biaya).' per orang', 'M12 3v18M16.5 7.5c-.6-1.2-2.2-2-4.5-2-2.6 0-4 1.1-4 2.7 0 4 9 1.8 9 6 0 1.7-1.7 2.8-4.5 2.8-2.4 0-4.1-.8-4.8-2.2']; }
    if ($tercepat) { $sorotan[] = ['Paling dekat', $tercepat, $jam($tercepat->jam_tempuh).' jam dari Malang', 'M12 7v5l3 2M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z']; }
    if ($menarik) { $sorotan[] = ['Paling menarik', $menarik, 'Skor daya tarik '.number_format($rataKriteria[$menarik->id][$c3->id] ?? 0, 1, ',', '.').' dari 5', 'M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z']; }
@endphp

{{-- ============ HERO ============ --}}
<section class="pb-hero">
    <div class="pb-kontainer pb-hero-grid">
        <div class="pb-hero-teks">
            @if ($sudah)
                <span class="pb-kicker">Keputusan kelompok</span>
                <h1>Kita berangkat ke <mark>{{ $singkat($juara->nama) }}</mark>.</h1>
                <p>{{ $nDm }} decision maker sudah menilai, lalu hasilnya digabung dengan Borda Count. {{ $singkat($juara->nama) }} unggul dengan {{ $juaraK->total_borda }} dari {{ $maksBorda }} poin.</p>
            @else
                <span class="pb-kicker">Rencana wisata dari Malang</span>
                <h1>Penentuan destinasi <mark>masih berlangsung.</mark></h1>
                <p>{{ $selesai }} dari {{ $nDm }} decision maker sudah selesai menilai. Pengumuman muncul di sini begitu Ketua mengunci keputusan.</p>
            @endif
            <div class="pb-aksi">
                <a class="pb-btn gelap" href="#{{ $sudah ? 'ranking' : 'destinasi' }}">{{ $sudah ? 'Lihat peringkat' : 'Lihat kandidat' }}</a>
                @if ($sudah)
                    <a class="pb-btn garis" href="{{ route('publik.pdf') }}">Unduh PDF</a>
                @else
                    <a class="pb-btn garis" href="#metode">Cara memutuskan</a>
                @endif
            </div>
            <div class="pb-fakta">
                <span><b>{{ $selesai }}/{{ $nDm }}</b> sudah menilai</span>
                <span><b>{{ $n }}</b> destinasi</span>
                <span><b>{{ $kriterias->count() }}</b> kriteria berbobot</span>
            </div>
        </div>

        @if ($tiga->isNotEmpty())
            <div class="pb-kolase" aria-hidden="false">
                <div class="k1">
                    @include('partials.foto', ['alt' => $tiga[0], 'kelas' => '', 'prioritas' => true])
                    <div class="pb-badge">
                        <span class="ik"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0z"/><path d="M17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/></svg></span>
                        <span>
                            @if ($sudah)
                                <b>{{ $singkat($juara->nama) }}</b>
                                <small>Pilihan kelompok &middot; {{ $juaraK->total_borda }}/{{ $maksBorda }} poin</small>
                            @else
                                <b>Belum diumumkan</b>
                                <small>{{ $selesai }} dari {{ $nDm }} DM sudah menilai</small>
                            @endif
                        </span>
                    </div>
                </div>
                @if ($tiga->get(1))<div class="k2">@include('partials.foto', ['alt' => $tiga[1], 'kelas' => ''])</div>@endif
                @if ($tiga->get(2))<div class="k3">@include('partials.foto', ['alt' => $tiga[2], 'kelas' => ''])</div>@endif
                <svg class="pb-garis" viewBox="0 0 190 90" aria-hidden="true"><path d="M4 80 C 44 14, 96 92, 150 30" fill="none" stroke="#c99700" stroke-width="2" stroke-dasharray="4 6" stroke-linecap="round"/><g transform="translate(150 30) rotate(-38)"><path d="M0 0l22 4-22 4 5-4z M8 4l-4-12 4 2 8 8z M8 4l-4 12 4-2 8-8z" fill="#2b2d31" transform="translate(-4 -4)"/></g></svg>
            </div>
        @else
            <div class="pb-panel">
                <h2>Belum ada destinasi</h2>
                <p class="muted" style="margin-bottom: 0">Daftar destinasi kandidat belum diisi oleh Ketua.</p>
            </div>
        @endif
    </div>
</section>

<div class="pb-kontainer">

    {{-- ============ DESTINASI ============ --}}
    <section class="pb-seksi" id="destinasi">
        <div class="pb-judul">
            <h2>{{ $sudah ? 'Mengenal destinasi' : 'Destinasi yang dipertimbangkan' }}</h2>
            <span class="pb-sub">{{ $n }} tujuan dari Malang. Geser untuk melihat semuanya.</span>
        </div>
        <div class="pb-tab" role="group" aria-label="Urutkan destinasi">
            <button type="button" class="aktif" data-urut="rank">{{ $sudah ? 'Peringkat' : 'Semua' }}</button>
            <button type="button" data-urut="murah">Termurah</button>
            <button type="button" data-urut="cepat">Tercepat</button>
        </div>
        <div class="pb-baris" id="baris-destinasi">
            @foreach ($daftar as $i => $a)
                <article class="pb-kartu" data-rank="{{ $i }}" data-biaya="{{ (int) $a->biaya }}" data-jam="{{ (float) $a->jam_tempuh }}">
                    <div class="gbr">
                        @include('partials.foto', ['alt' => $a, 'kelas' => ''])
                        @if ($sudah)
                            <span class="pill-no {{ $i === 0 ? 'utama' : '' }}">{{ $i === 0 ? 'Terpilih' : '#'.($i + 1) }}</span>
                        @endif
                    </div>
                    <h3>{{ $singkat($a->nama) }}</h3>
                    <div class="kecil">{{ $a->moda }} dari Malang</div>
                    <div class="meta">{{ $rupiah($a->biaya) }} &middot; {{ $jam($a->jam_tempuh) }} jam</div>
                </article>
            @endforeach
        </div>
        <p class="pb-catatan">Biaya = transportasi pulang-pergi + penginapan + tiket masuk tiga wisata utama, per orang. Jam tempuh dihitung door to door dari Malang.</p>
    </section>

    {{-- ============ SOROTAN ============ --}}
    <section class="pb-seksi" id="sorotan">
        <div class="pb-judul">
            <h2>Sorotan</h2>
            <span class="pb-sub">{{ $sudah ? 'Unggul berdasarkan biaya, waktu tempuh, dan daya tarik.' : 'Unggul berdasarkan biaya dan waktu tempuh.' }}</span>
        </div>
        <div class="pb-sorot">
            @foreach ($sorotan as [$label, $alt, $nilai, $ikon])
                <article class="item">
                    <div class="thumb">@include('partials.foto', ['alt' => $alt, 'kelas' => ''])</div>
                    <div class="isi">
                        <span class="lbl"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $ikon }}"/></svg>{{ $label }}</span>
                        <h3>{{ $singkat($alt->nama) }}</h3>
                        <p>{{ $nilai }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    @if ($sudah)
        {{-- ============ TIGA BESAR ============ --}}
        <section class="pb-seksi" id="tiga-besar">
            <div class="pb-judul">
                <h2>Tiga besar</h2>
                <a class="pb-btn garis kecil" href="#ranking">Lihat peringkat lengkap</a>
            </div>
            <div class="pb-cerita">
                @php $k1 = $hasil->get(0); @endphp
                <article class="besar">
                    <div class="gbr">
                        @include('partials.foto', ['alt' => $k1->alternatif, 'kelas' => ''])
                        <span class="pill-no utama">Pilihan kelompok</span>
                    </div>
                    <span class="lbl">Peringkat 1</span>
                    <h3>{{ $singkat($k1->alternatif->nama) }}</h3>
                    <p>{{ $k1->alternatif->moda }} dari Malang &middot; {{ $rupiah($k1->alternatif->biaya) }} &middot; {{ $jam($k1->alternatif->jam_tempuh) }} jam. Total {{ $k1->total_borda }} poin Borda.</p>
                </article>
                <div class="samping">
                    @foreach ($hasil->slice(1, 2) as $k)
                        <article class="kecil-kartu">
                            <div class="thumb">@include('partials.foto', ['alt' => $k->alternatif, 'kelas' => ''])</div>
                            <div>
                                <span class="lbl">Peringkat {{ $k->ranking_akhir }}</span>
                                <h3>{{ $singkat($k->alternatif->nama) }}</h3>
                                <p>{{ $k->total_borda }} poin Borda &middot; {{ $rupiah($k->alternatif->biaya) }} &middot; {{ $jam($k->alternatif->jam_tempuh) }} jam</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ RANKING ============ --}}
        <section class="pb-seksi" id="ranking">
            <div class="pb-judul"><h2>Peringkat akhir</h2></div>
            <div class="pb-panel">
                <div class="scroll">
                    <table>
                        <thead><tr><th>Peringkat</th><th>Destinasi</th><th class="num">Total Borda</th><th class="kol-bar">Perbandingan</th></tr></thead>
                        <tbody>
                            @foreach ($hasil as $k)
                                <tr class="{{ $k->ranking_akhir === 1 ? 'juara' : '' }}">
                                    <td>{{ $k->ranking_akhir }}</td>
                                    <td><div class="nama-foto">@include('partials.foto', ['alt' => $k->alternatif, 'kelas' => 'foto-xs']) {{ $k->alternatif->nama }}</div></td>
                                    <td class="num">{{ $k->total_borda }}</td>
                                    <td class="kol-bar" style="min-width: 160px">
                                        <div class="ctrack"><div class="cfill {{ $k->ranking_akhir === 1 ? 'c-juara' : 'c0' }}" style="width: {{ round($k->total_borda / $maksBorda * 100) }}%"></div></div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="muted" style="margin: 14px 0 0">
                    @if ($ringkasan['status'])
                        Kesepakatan untuk pilihan teratas: <span class="badge {{ $ringkasan['status'] === 'Sepakat' ? 'ok' : ($ringkasan['status'] === 'Hampir sepakat' ? 'warn' : 'bad') }}">{{ $ringkasan['status'] }}</span>
                        ({{ $ringkasan['peringkat1'] }} dari {{ $ringkasan['jumlah_dm'] }} decision maker menempatkannya di peringkat 1).
                    @endif
                    @if ($waktu ?? null)
                        Diputuskan {{ $waktu->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB.
                    @endif
                </p>
            </div>
        </section>

        {{-- ============ PER KRITERIA ============ --}}
        <section class="pb-seksi" id="kriteria">
            <div class="pb-judul">
                <h2>Perbandingan per kriteria</h2>
                <span class="pb-sub">Skor kelompok skala 1 sampai 5, makin tinggi makin baik.</span>
            </div>
            <div class="pb-panel">
                <div class="scroll">
                    <table class="krit-tabel">
                        <thead>
                            <tr>
                                <th>Destinasi</th>
                                @foreach ($kriterias as $kr)
                                    <th>{{ $kr->kode }} {{ $singkat($kr->nama) }}<span class="bobot-chip">bobot {{ number_format($kr->bobot, 2, ',', '.') }}</span></th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hasil as $k)
                                <tr class="{{ $k->ranking_akhir === 1 ? 'juara' : '' }}">
                                    <td>{{ $k->alternatif->nama }}</td>
                                    @foreach ($kriterias as $kr)
                                        @php $v = $rataKriteria[$k->alternatif_id][$kr->id] ?? null; @endphp
                                        <td class="nilai-sel">
                                            @if ($v !== null)
                                                <div class="mini">
                                                    <div class="ctrack"><div class="cfill c0" style="width: {{ round($v / 5 * 100) }}%"></div></div>
                                                    <span class="cval">{{ number_format($v, 1, ',', '.') }}</span>
                                                </div>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="muted" style="margin: 14px 0 0">Biaya dan jarak dari data nyata; tiga kriteria lain adalah rata-rata penilaian para decision maker.</p>
            </div>
        </section>
    @endif

    {{-- ============ CARA MEMUTUSKAN ============ --}}
    <section class="pb-seksi" id="metode">
        <div class="pb-metode">
            <div>
                <h2>Alur keputusan kelompok</h2>
                <p>Setiap decision maker menilai secara terpisah tanpa melihat nilai anggota lain, lalu seluruh skor dihitung dengan rumus yang sama.</p>
                <ol class="pb-langkah">
                    <li><span class="tahap">Penilaian DM</span><span class="isi">Setiap decision maker menilai daya tarik, fasilitas, dan keamanan tiap destinasi, melengkapi data biaya dan jarak tempuh.</span></li>
                    <li><span class="tahap">TOPSIS</span><span class="isi">Nilai tiap destinasi dinormalisasi dan dibobotkan menjadi peringkat pribadi masing-masing decision maker.</span></li>
                    <li><span class="tahap">Borda Count</span><span class="isi">Semua peringkat pribadi digabung menjadi skor kelompok; Ketua menjalankan dan menetapkan keputusan akhir.</span></li>
                </ol>
            </div>
            <div class="pb-foto-bobot">
                @php $fotoBobot = $juara ?? $alternatifs->first(); @endphp
                @if ($fotoBobot)
                    <div class="latar">@include('partials.foto', ['alt' => $fotoBobot, 'kelas' => ''])</div>
                @endif
                <div class="kartu">
                    <strong>Bobot kriteria</strong>
                    @foreach ($kriterias as $kr)
                        <div class="baris"><span>{{ $kr->kode }} {{ $singkat($kr->nama) }}</span><b>{{ number_format($kr->bobot, 2, ',', '.') }}</b></div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ============ DECISION MAKER ============ --}}
    <section class="pb-seksi" id="dm">
        <div class="pb-judul"><h2>Decision maker</h2><span class="pb-sub">{{ $nDm }} orang yang ikut menilai destinasi.</span></div>
        <div class="pb-dm">
            @foreach ($dms as $dm)
                <div class="item">
                    <span class="ini" style="--h: {{ \App\Support\Avatar::hue($dm->name) }}">{{ \App\Support\Avatar::inisial($dm->name) }}</span>
                    <div><b>{{ $dm->name }}</b><small>{{ ucfirst($dm->role) }}</small></div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============ AJAKAN ============ --}}
    <section class="pb-seksi">
        <div class="pb-cta" @if ($fotoHero) style="--foto: url('{{ $fotoHero }}')" @endif>
            <div>
                @guest
                    <h2>Anda termasuk decision maker? Masuk untuk memberi nilai.</h2>
                    <p>Penilaian dilakukan di dalam akun. Halaman ini hanya menampilkan hasil kelompok.</p>
                    <a class="pb-btn kuning" href="{{ route('login') }}">Masuk sebagai DM</a>
                @else
                    <h2>Kembali ke ruang kerja decision maker.</h2>
                    <p>Isi penilaian, lihat hasil TOPSIS pribadi, dan jalankan konsensus dari dashboard.</p>
                    <a class="pb-btn kuning" href="{{ route('dashboard') }}">Buka dashboard</a>
                @endguest
                @if ($sudah)
                    <a class="pb-btn garis-terang" href="{{ route('publik.pdf') }}">Unduh hasil PDF</a>
                @endif
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    var kurangGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var baris = document.getElementById('baris-destinasi');
    if (baris) {
        var tombol = document.querySelectorAll('.pb-tab button');
        var kunci = { rank: 'rank', murah: 'biaya', cepat: 'jam' };
        tombol.forEach(function (t) {
            t.addEventListener('click', function () {
                var k = kunci[t.getAttribute('data-urut')];
                var kartu = Array.prototype.slice.call(baris.children);
                var posisiAwal = new Map();
                if (!kurangGerak) {
                    kartu.forEach(function (el) { posisiAwal.set(el, el.getBoundingClientRect().left); });
                }
                kartu.sort(function (a, b) { return parseFloat(a.dataset[k]) - parseFloat(b.dataset[k]); });
                kartu.forEach(function (el, i) { el.style.order = i; });
                if (!kurangGerak) {
                    kartu.forEach(function (el) {
                        var dx = posisiAwal.get(el) - el.getBoundingClientRect().left;
                        if (Math.abs(dx) > 1) {
                            el.style.transition = 'none';
                            el.style.transform = 'translateX(' + dx + 'px)';
                            requestAnimationFrame(function () {
                                el.style.transition = 'transform .36s cubic-bezier(.22,.8,.3,1)';
                                el.style.transform = '';
                            });
                        }
                    });
                }
                tombol.forEach(function (x) { x.classList.toggle('aktif', x === t); });
                baris.scrollTo({ left: 0, behavior: kurangGerak ? 'auto' : 'smooth' });
            });
        });
    }

    /* Mouse parallax halus pada kolase hero di perangkat desktop */
    var hero = document.querySelector('.pb-hero');
    var kolase = document.querySelector('.pb-kolase');
    if (hero && kolase && !kurangGerak && window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
        var k1 = kolase.querySelector('.k1');
        var k2 = kolase.querySelector('.k2');
        var k3 = kolase.querySelector('.k3');
        var garis = kolase.querySelector('.pb-garis');
        hero.addEventListener('mousemove', function (e) {
            var r = hero.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            if (k1) { k1.style.transform = 'translate3d(' + (x * 10).toFixed(1) + 'px,' + (y * 10).toFixed(1) + 'px,0)'; }
            if (k2) { k2.style.transform = 'translate3d(' + (x * 16).toFixed(1) + 'px,' + (y * 14).toFixed(1) + 'px,0)'; }
            if (k3) { k3.style.transform = 'translate3d(' + (x * -12).toFixed(1) + 'px,' + (y * 14).toFixed(1) + 'px,0)'; }
            if (garis) { garis.style.transform = 'translate3d(' + (x * 14).toFixed(1) + 'px,' + (y * 8).toFixed(1) + 'px,0)'; }
        });
        hero.addEventListener('mouseleave', function () {
            [k1, k2, k3, garis].forEach(function (el) { if (el) { el.style.transform = ''; } });
        });
    }

    /* Scroll-spy navigasi publik & tutup menu mobile setelah klik */
    var navLinks = Array.prototype.slice.call(document.querySelectorAll('.pb-links a[href^="#"]'));
    if (navLinks.length && 'IntersectionObserver' in window) {
        var mapNav = {};
        navLinks.forEach(function (a) { mapNav[a.getAttribute('href').slice(1)] = a; });
        var spy = new IntersectionObserver(function (entries) {
            entries.forEach(function (ent) {
                if (!ent.isIntersecting) { return; }
                navLinks.forEach(function (a) { a.classList.remove('aktif'); });
                if (mapNav[ent.target.id]) { mapNav[ent.target.id].classList.add('aktif'); }
            });
        }, { rootMargin: '-35% 0px -55% 0px' });
        Object.keys(mapNav).forEach(function (id) {
            var sec = document.getElementById(id);
            if (sec) { spy.observe(sec); }
        });
    }

    var burger = document.querySelector('.pb-burger');
    if (burger) {
        burger.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () { burger.removeAttribute('open'); });
        });
    }
})();
</script>
@endsection

@section('footer')
<footer class="foot-gelap">
    <div class="foot-isi">
        <div>
            <div class="merek">GDSS Wisata</div>
            <p>Sistem pendukung keputusan kelompok untuk memilih destinasi wisata dari Malang menggunakan TOPSIS dan konsensus Borda Count.</p>
        </div>
        <div><h4>Navigasi</h4><ul>
            <li><a href="#destinasi">Destinasi</a></li>
            @if ($sudah)<li><a href="#ranking">Peringkat akhir</a></li>@endif
            <li><a href="#metode">Cara memutuskan</a></li><li><a href="#dm">Decision maker</a></li></ul></div>
        <div><h4>Akses Decision Maker</h4><ul>@guest<li><a href="{{ route('login') }}">Masuk ke akun</a></li>@else<li><a href="{{ route('dashboard') }}">Buka dashboard</a></li>@endguest<li>Penilaian dan penguncian keputusan dilakukan di dalam akun</li></ul></div>
    </div>
    <div class="foot-bawah">GDSS Wisata &middot; Project Akhir Praktikum Sistem Informasi</div>
</footer>
@endsection
