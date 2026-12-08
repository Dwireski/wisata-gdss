@extends('layouts.app')

@section('title', 'Hasil TOPSIS Saya')

@section('content')
<h1>Hasil TOPSIS Saya</h1>
<p class="muted">Urutan peringkat destinasi berdasarkan penilaian Anda dengan metode TOPSIS.</p>

@if ($hasil === null)
    <div class="card">
        <p>Anda belum menyelesaikan penilaian, jadi hasil TOPSIS belum bisa dihitung.</p>
        <a class="btn" href="{{ route('penilaian.edit') }}">Isi penilaian</a>
        <a class="btn secondary" href="{{ route('dashboard') }}">Kembali</a>
    </div>
@else
    @php
        $idTop = collect($urut)->keys()->first();
        $skorTop = collect($urut)->first()['skor'] ?? 0;
    @endphp
    @php $fotoTop = $alternatifs[$idTop]->foto_url; @endphp
    <div class="ringkas {{ $fotoTop ? 'ada-foto' : '' }}" @if ($fotoTop) style="--foto: url('{{ $fotoTop }}')" @endif>
        <div>
            <span class="l">Pilihan terbaik Anda</span>
            <strong>{{ $alternatifs[$idTop]->nama }}</strong>
        </div>
        <div class="skor">
            <span class="l">Nilai preferensi (V)</span>
            <strong>{{ number_format($skorTop, 4, ',', '.') }}</strong>
        </div>
    </div>

    <div class="card">
        <h2>Peringkat pribadi</h2>
        <div class="scroll">
            <table>
                <thead>
                    <tr><th>Peringkat</th><th>Destinasi</th><th>Nilai preferensi</th><th class="num">V</th></tr>
                </thead>
                <tbody>
                    @foreach ($urut as $altId => $h)
                        <tr class="{{ $h['ranking'] === 1 ? 'juara' : '' }}">
                            <td><span class="rank {{ $h['ranking'] === 1 ? 'r1' : '' }}">{{ $h['ranking'] }}</span></td>
                            <td><div class="nama-foto">@include('partials.foto', ['alt' => $alternatifs[$altId], 'kelas' => 'foto-xs']) {{ $alternatifs[$altId]->kode }} - {{ $alternatifs[$altId]->nama }}</div></td>
                            <td>
                                <div class="skor-bar">
                                    <div class="ctrack"><div class="cfill {{ $h['ranking'] === 1 ? 'c-juara' : 'c0' }}" style="width: {{ round($h['skor'] * 100) }}%"></div></div>
                                </div>
                            </td>
                            <td class="num">{{ number_format($h['skor'], 4, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Matriks skor (1-5)</h2>
        <p class="muted">C1 dan C2 diambil dari data destinasi Ketua (sudah dikonversi ke skor), C3-C5 dari penilaian Anda.</p>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Destinasi</th>
                        @foreach ($kriterias as $kri)
                            <th class="heat">{{ $kri->kode }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alternatifs as $alt)
                        <tr>
                            <td>{{ $alt->nama }}</td>
                            @foreach ($kriterias as $kri)
                                <td class="heat"><span class="sk sk{{ $matriks[$alt->id][$kri->id] }}">{{ $matriks[$alt->id][$kri->id] }}</span></td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr>
                        <td><strong>Bobot</strong></td>
                        @foreach ($kriterias as $kri)
                            <td class="heat"><strong>{{ number_format($kri->bobot, 2, ',', '.') }}</strong></td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Langkah 1: Normalisasi (r)</h2>
        <p class="muted">r = nilai / akar(jumlah kuadrat nilai pada kolom kriteria yang sama).</p>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Destinasi</th>
                        @foreach ($kriterias as $kri)
                            <th class="num">r {{ $kri->kode }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alternatifs as $alt)
                        <tr>
                            <td>{{ $alt->nama }}</td>
                            @foreach ($kriterias as $kri)
                                <td class="num">{{ number_format($hasil[$alt->id]['r'][$kri->id], 4, ',', '.') }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Langkah 2: Normalisasi terbobot (y) dan solusi ideal</h2>
        <p class="muted">y = bobot x r. Solusi ideal positif (A+) adalah nilai y terbesar tiap kriteria, solusi ideal negatif (A-) adalah yang terkecil.</p>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Destinasi</th>
                        @foreach ($kriterias as $kri)
                            <th class="num">y {{ $kri->kode }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alternatifs as $alt)
                        <tr>
                            <td>{{ $alt->nama }}</td>
                            @foreach ($kriterias as $kri)
                                <td class="num">{{ number_format($hasil[$alt->id]['y'][$kri->id], 4, ',', '.') }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr class="juara">
                        <td><strong>A+ (ideal positif)</strong></td>
                        @foreach ($kriterias as $kri)
                            <td class="num"><strong>{{ number_format($ideal['plus'][$kri->id], 4, ',', '.') }}</strong></td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><strong>A- (ideal negatif)</strong></td>
                        @foreach ($kriterias as $kri)
                            <td class="num"><strong>{{ number_format($ideal['min'][$kri->id], 4, ',', '.') }}</strong></td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Langkah 3: Jarak dan nilai preferensi (V)</h2>
        <p class="muted">D+ = jarak ke A+, D- = jarak ke A-, V = D- / (D+ + D-). Makin dekat ke solusi ideal positif, makin besar V.</p>
        <div class="scroll">
            <table>
                <thead>
                    <tr><th>Destinasi</th><th class="num">D+</th><th class="num">D-</th><th class="num">V</th><th class="num">Peringkat</th></tr>
                </thead>
                <tbody>
                    @foreach ($alternatifs as $alt)
                        <tr class="{{ $hasil[$alt->id]['ranking'] === 1 ? 'juara' : '' }}">
                            <td>{{ $alt->nama }}</td>
                            <td class="num">{{ number_format($hasil[$alt->id]['d_plus'], 4, ',', '.') }}</td>
                            <td class="num">{{ number_format($hasil[$alt->id]['d_min'], 4, ',', '.') }}</td>
                            <td class="num"><strong>{{ number_format($hasil[$alt->id]['skor'], 4, ',', '.') }}</strong></td>
                            <td class="num">{{ $hasil[$alt->id]['ranking'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <a class="btn secondary" style="margin-left: 0" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
@endif
@endsection
