@extends('layouts.app')

@section('title', 'Form Penilaian')

@section('content')
<h1>Form Penilaian</h1>
<p class="muted">
    Beri nilai 1-5 untuk setiap destinasi pada tiga kriteria di bawah. Skor biaya (C1) dan jarak tempuh (C2)
    dihitung dari data destinasi yang diisi Ketua.
</p>

<div class="card">
    <h2>Pedoman nilai</h2>
    <div class="skala">
        <span><i class="sk sk5">5</i> Sangat baik</span>
        <span><i class="sk sk4">4</i> Baik</span>
        <span><i class="sk sk3">3</i> Cukup</span>
        <span><i class="sk sk2">2</i> Kurang</span>
        <span><i class="sk sk1">1</i> Sangat kurang</span>
    </div>
    <ul class="kriteria-list">
        @foreach ($kriterias as $kri)
            <li>
                <span class="kode">{{ $kri->kode }}</span> {{ $kri->nama }}
                <span class="bobot">(bobot {{ number_format($kri->bobot * 100, 0) }}%)</span>
            </li>
        @endforeach
    </ul>
</div>

@if ($errors->any())
    <div class="alert err">
        <strong>Penilaian belum bisa disimpan:</strong>
        <ul>
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $total = $alternatifs->count() * $kriterias->count();
    $terisi = 0;
    foreach ($alternatifs as $a) {
        foreach ($kriterias as $k) {
            if ((string) old("nilai.{$a->id}.{$k->id}", $nilai[$a->id][$k->id] ?? '') !== '') {
                $terisi++;
            }
        }
    }
@endphp

<form method="POST" action="{{ route('penilaian.update') }}" id="form-penilaian" data-total="{{ $total }}" novalidate>
    @csrf

    <div class="sticky-progress">
        <span class="teks" id="prog-teks">{{ $terisi }} dari {{ $total }} nilai terisi</span>
        <div class="bar"><div id="prog-isi" style="width: {{ $total > 0 ? round($terisi / $total * 100) : 0 }}%"></div></div>
    </div>

    @foreach ($alternatifs as $alt)
        <div class="card">
            <div class="dest-head">
                <h2>@include('partials.foto', ['alt' => $alt, 'kelas' => 'foto-sm']) <span class="kode">{{ $alt->kode }}</span> {{ $alt->nama }}</h2>
                <div class="chips">
                    <span class="dest-done">&#10003; Lengkap</span>
                    <span class="chip2 skor">Skor biaya <i class="sk sk{{ $alt->skor_biaya }}">{{ $alt->skor_biaya }}</i></span>
                    <span class="chip2 skor">Skor jarak <i class="sk sk{{ $alt->skor_jam }}">{{ $alt->skor_jam }}</i></span>
                </div>
            </div>
            <div class="chips">
                <span class="chip2">{{ $alt->moda }}</span>
                <span class="chip2">Rp{{ number_format($alt->biaya, 0, ',', '.') }} per orang</span>
                <span class="chip2">{{ number_format($alt->jam_tempuh, 2, ',', '.') }} jam dari Malang</span>
            </div>

            @foreach ($kriterias as $kri)
                @php
                    $dipilih = (string) old("nilai.{$alt->id}.{$kri->id}", $nilai[$alt->id][$kri->id] ?? '');
                    $galat = $errors->has("nilai.{$alt->id}.{$kri->id}");
                @endphp
                <div class="rate {{ $galat ? 'kosong' : '' }}">
                    <div class="rate-label"><span class="kode">{{ $kri->kode }}</span> {{ $kri->nama }}</div>
                    <div class="rate-kanan">
                        <div class="rate-options">
                            @foreach (range(1, 5) as $n)
                                <label class="radio" title="{{ $n }} - {{ ['', 'Sangat kurang', 'Kurang', 'Cukup', 'Baik', 'Sangat baik'][$n] }}">
                                    <input type="radio" name="nilai[{{ $alt->id }}][{{ $kri->id }}]" value="{{ $n }}" required @checked($dipilih === (string) $n)>
                                    <span>{{ $n }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div class="rate-ends"><span>Sangat kurang</span><span>Sangat baik</span></div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach

    <div class="aksi-form">
        <button type="submit" class="btn" data-loading="Menyimpan...">Simpan penilaian</button>
        <a class="btn secondary" style="margin-left: 0" href="{{ route('dashboard') }}">Kembali</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('form-penilaian');
    if (!form) { return; }
    var total = parseInt(form.getAttribute('data-total'), 10) || 0;
    var teks = document.getElementById('prog-teks');
    var isi = document.getElementById('prog-isi');
    var sticky = document.querySelector('.sticky-progress');
    var kartuList = Array.prototype.slice.call(form.querySelectorAll('.card'));

    function baris() { return Array.prototype.slice.call(form.querySelectorAll('.rate')); }
    function hitung() {
        var terisi = 0;
        baris().forEach(function (r) {
            if (r.querySelector('input:checked')) { terisi++; r.classList.remove('kosong'); }
        });
        kartuList.forEach(function (card) {
            var semuaBaris = card.querySelectorAll('.rate').length;
            var terisiKartu = card.querySelectorAll('.rate input:checked').length;
            card.classList.toggle('lengkap', semuaBaris > 0 && terisiKartu === semuaBaris);
        });
        teks.textContent = terisi + ' dari ' + total + ' nilai terisi';
        isi.style.width = (total ? Math.round(terisi / total * 100) : 0) + '%';
        if (sticky) { sticky.classList.toggle('prog-selesai', total > 0 && terisi === total); }
    }
    form.addEventListener('change', function (e) {
        var barisAktif = e.target && e.target.closest ? e.target.closest('.rate') : null;
        if (barisAktif) {
            barisAktif.classList.add('baru-isi');
            setTimeout(function () { barisAktif.classList.remove('baru-isi'); }, 450);
        }
        hitung();
    });
    hitung();

    // Cegah kirim jika belum lengkap: tandai baris kosong dan gulir ke yang pertama.
    form.addEventListener('submit', function (e) {
        var kosong = baris().filter(function (r) { return !r.querySelector('input:checked'); });
        if (!kosong.length) { return; }
        e.preventDefault();
        kosong.forEach(function (r) { r.classList.add('kosong'); });
        kosong[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (window.tampilToast) { window.tampilToast('Masih ada ' + kosong.length + ' nilai yang belum diisi.', 'err'); }
    });
})();
</script>
@endpush
