@php
    $pem = $hasil->first();
    $kedua = $hasil->get(1);
    $nDm = $kesepakatan['jumlah_dm'];
    $ks = $kesepakatan['per_alt'];
    $totalPoin = (int) $hasil->sum('total_borda');
    $sepakat = collect($ks)->filter(fn ($r) => $r['selisih'] === 0)->count();
    $pctSepakat = (int) round($sepakat / max(1, $hasil->count()) * 100);
    $pctJuara = $maksBorda > 0 ? (int) round($pem->total_borda / $maksBorda * 100) : 0;
    $selisihPoin = $kedua ? $pem->total_borda - $kedua->total_borda : $pem->total_borda;
    $pctUnggul = $pem->total_borda > 0 ? (int) round($selisihPoin / $pem->total_borda * 100) : 0;
    $level = fn (int $p) => $p >= 70 ? ['Tinggi', 'ok'] : ($p >= 40 ? ['Sedang', 'warn'] : ['Rendah', 'bad']);
    $lvSepakat = $level($pctSepakat);
    $lvJuara = $level($pctJuara);
    $lvUnggul = $pctUnggul >= 15 ? ['Jelas', 'ok'] : ['Tipis', 'warn'];
    $nama = fn ($n) => \Illuminate\Support\Str::before($n, ' (');
    $titik = fn ($v) => number_format((float) $v, 1, '.', '');
@endphp

<div class="dash-band">
    <div class="dash-stat">
        <span class="ik"><svg viewBox="0 0 24 24"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
        <div><div class="jd">Destinasi dinilai</div><div class="nilai">{{ $n }}</div></div>
    </div>
    <div class="dash-stat">
        <span class="ik"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.2a3.2 3.2 0 0 1 0 5.6M18 14.5c1.9.8 3 2.7 3 5.5"/></svg></span>
        <div><div class="jd">Decision maker</div><div class="nilai">{{ $nDm }}</div></div>
    </div>
    <div class="dash-stat">
        <span class="ik"><svg viewBox="0 0 24 24"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0z"/><path d="M17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/></svg></span>
        <div><div class="jd">Poin pemenang</div><div class="nilai">{{ $pem->total_borda }}<span class="pil">dari {{ $maksBorda }}</span></div></div>
    </div>
    <div class="dash-stat">
        <span class="ik"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12.5 3 3 5-6"/></svg></span>
        <div><div class="jd">Destinasi sepakat penuh</div><div class="nilai">{{ $sepakat }}<span class="pil">dari {{ $hasil->count() }}</span></div></div>
    </div>
</div>

<div class="dash-row">
    <div class="card">
        <h2>Grafik total Borda</h2>
        <div class="dn-isi">
            <div class="dn-panel">
                <div class="lbl">Total poin Borda</div>
                <div class="angka">{{ $totalPoin }}</div>
                <div class="lbl kecil">dibagi ke {{ $hasil->count() }} destinasi</div>
                <ul class="dn-leg" id="dn-leg">
                    @foreach ($hasil as $i => $k)
                        @php $pctItem = $totalPoin > 0 ? (int) round($k->total_borda / $totalPoin * 100) : 0; @endphp
                        <li data-seg="{{ $i }}">
                            <button type="button" class="dn-leg-btn" data-seg="{{ $i }}" data-nama="{{ $nama($k->alternatif->nama) }}" data-sub="{{ $pctItem }}% &middot; {{ $k->total_borda }} poin">
                                <span><i class="sw tm{{ $i % 6 }}" aria-hidden="true"></i>{{ $nama($k->alternatif->nama) }}</span><b>{{ $pctItem }}%</b>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="dn-wrap">
                <svg viewBox="0 0 42 42" class="dn" id="dn-svg" role="img" aria-label="Pembagian poin Borda per destinasi">
                    <circle class="trk" cx="21" cy="21" r="15.9155"/>
                    @php $kum = 0; @endphp
                    @foreach ($hasil as $i => $k)
                        @php
                            $bagian = $totalPoin > 0 ? $k->total_borda / $totalPoin * 100 : 0;
                            $isi = max(0, $bagian - 1.2);
                            $pctItem = $totalPoin > 0 ? (int) round($bagian) : 0;
                        @endphp
                        <circle class="seg st{{ $i % 6 }}" tabindex="0" role="button"
                                aria-label="{{ $nama($k->alternatif->nama) }}: {{ $pctItem }}% ({{ $k->total_borda }} poin Borda)"
                                data-seg="{{ $i }}" data-nama="{{ $nama($k->alternatif->nama) }}" data-sub="{{ $pctItem }}% ({{ $k->total_borda }} poin)"
                                cx="21" cy="21" r="15.9155" pathLength="100"
                                stroke-dasharray="{{ $titik($isi) }} {{ $titik(100 - $isi) }}" stroke-dashoffset="{{ $titik(-$kum) }}"/>
                        @php $kum += $bagian; @endphp
                    @endforeach
                </svg>
                <div class="dn-tengah" id="dn-tengah" data-judul="{{ $nama($pem->alternatif->nama) }}" data-sub="peringkat 1"><div><b>{{ $nama($pem->alternatif->nama) }}</b><span>peringkat 1</span></div></div>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Grafik nilai preferensi TOPSIS per decision maker</h2>
        <div class="legend">
            @foreach ($dms as $i => $dm)
                <span><i class="sw tm{{ $i % 6 }}"></i>{{ $dm->name }}</span>
            @endforeach
        </div>
        <div class="vb">
            @foreach ($hasil as $k)
                <div class="vb-grup">
                    @foreach ($dms as $i => $dm)
                        @php $sk = $skor[$dm->id][$k->alternatif_id] ?? null; @endphp
                        @if ($sk !== null)
                            <button type="button" class="vb-bar tm{{ $i % 6 }}" style="height: {{ $titik(max(1, min(100, $sk * 100))) }}%"
                                    aria-label="{{ $dm->name }} pada {{ $nama($k->alternatif->nama) }}: nilai preferensi {{ number_format($sk, 4, ',', '.') }}"
                                    data-dm="{{ $dm->name }}"
                                    data-dest="{{ $nama($k->alternatif->nama) }}"
                                    data-skor="{{ number_format($sk, 4, ',', '.') }}"
                                    title="{{ $dm->name }}: {{ number_format($sk, 4, ',', '.') }}">
                                <span>{{ number_format($sk, 2, ',', '.') }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
        <div class="vb-label">
            @foreach ($hasil as $k)<div>{{ $nama($k->alternatif->nama) }}</div>@endforeach
        </div>
        <p class="muted" style="margin: 10px 0 0; font-size: 12.5px">Nilai preferensi (V) berkisar 0 sampai 1. Makin tinggi batang, makin baik.</p>
    </div>
</div>

<div class="gauge-row">
    <div class="card gauge">
        <div>
            <div class="jd">Tingkat kesepakatan</div>
            <span class="badge {{ $lvSepakat[1] }}">{{ $lvSepakat[0] }}</span>
            <div class="info">{{ $sepakat }} dari {{ $hasil->count() }} destinasi sepakat penuh</div>
            <div class="info">{{ $ks[$pem->alternatif_id]['peringkat1'] ?? 0 }} dari {{ $nDm }} DM memilih {{ $nama($pem->alternatif->nama) }}</div>
        </div>
        <div class="dial" data-dial="{{ $pctSepakat }}"><svg viewBox="0 0 42 42"><circle class="trk" cx="21" cy="21" r="15.9155"/><circle class="isi st0" cx="21" cy="21" r="15.9155" pathLength="100" stroke-dasharray="{{ $pctSepakat }} {{ 100 - $pctSepakat }}"/></svg><b>{{ $pctSepakat }}%</b></div>
    </div>
    <div class="card gauge">
        <div>
            <div class="jd">Poin pemenang</div>
            <span class="badge {{ $lvJuara[1] }}">{{ $lvJuara[0] }}</span>
            <div class="info">{{ $pem->total_borda }} dari {{ $maksBorda }} poin maksimum</div>
            <div class="info">Pemenang: {{ $nama($pem->alternatif->nama) }}</div>
        </div>
        <div class="dial" data-dial="{{ $pctJuara }}"><svg viewBox="0 0 42 42"><circle class="trk" cx="21" cy="21" r="15.9155"/><circle class="isi st1" cx="21" cy="21" r="15.9155" pathLength="100" stroke-dasharray="{{ $pctJuara }} {{ 100 - $pctJuara }}"/></svg><b>{{ $pctJuara }}%</b></div>
    </div>
    <div class="card gauge">
        <div>
            <div class="jd">Keunggulan pemenang</div>
            <span class="badge {{ $lvUnggul[1] }}">{{ $lvUnggul[0] }}</span>
            <div class="info">Unggul {{ $selisihPoin }} poin dari peringkat 2</div>
            @if ($kedua)<div class="info">Peringkat 2: {{ $nama($kedua->alternatif->nama) }}</div>@endif
        </div>
        <div class="dial" data-dial="{{ $pctUnggul }}"><svg viewBox="0 0 42 42"><circle class="trk" cx="21" cy="21" r="15.9155"/><circle class="isi st3" cx="21" cy="21" r="15.9155" pathLength="100" stroke-dasharray="{{ $pctUnggul }} {{ 100 - $pctUnggul }}"/></svg><b>{{ $pctUnggul }}%</b></div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    /* Interaksi Donut Total Borda */
    var svg = document.getElementById('dn-svg');
    var leg = document.getElementById('dn-leg');
    var tengah = document.getElementById('dn-tengah');
    if (svg && leg && tengah) {
        var bEl = tengah.querySelector('b');
        var sEl = tengah.querySelector('span');
        var defJudul = tengah.getAttribute('data-judul') || '';
        var defSub = tengah.getAttribute('data-sub') || '';

        function sorot(idx, judul, sub) {
            svg.classList.add('ada-sorot');
            svg.querySelectorAll('circle.seg').forEach(function (c) {
                c.classList.toggle('aktif', c.getAttribute('data-seg') === idx);
            });
            leg.querySelectorAll('li').forEach(function (li) {
                li.classList.toggle('aktif', li.getAttribute('data-seg') === idx);
            });
            if (bEl) { bEl.textContent = judul; }
            if (sEl) { sEl.textContent = sub; }
        }
        function resetSorot() {
            svg.classList.remove('ada-sorot');
            svg.querySelectorAll('circle.seg.aktif').forEach(function (c) { c.classList.remove('aktif'); });
            leg.querySelectorAll('li.aktif').forEach(function (li) { li.classList.remove('aktif'); });
            if (bEl) { bEl.textContent = defJudul; }
            if (sEl) { sEl.textContent = defSub; }
        }

        function pasangInteraksi(el) {
            var aktif = function () {
                sorot(el.getAttribute('data-seg'), el.getAttribute('data-nama'), el.getAttribute('data-sub'));
            };
            el.addEventListener('mouseenter', aktif);
            el.addEventListener('focus', aktif);
            el.addEventListener('click', aktif);
            el.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); aktif(); }
            });
            el.addEventListener('mouseleave', resetSorot);
            el.addEventListener('blur', resetSorot);
        }

        svg.querySelectorAll('circle.seg').forEach(pasangInteraksi);
        leg.querySelectorAll('.dn-leg-btn').forEach(pasangInteraksi);
    }

    /* Tooltip melayang untuk grafik batang TOPSIS */
    var bars = document.querySelectorAll('.vb-bar[data-dm]');
    if (bars.length) {
        var tip = document.createElement('div');
        tip.className = 'chart-tip';
        tip.setAttribute('role', 'tooltip');
        tip.innerHTML = '<b></b><span></span>';
        document.body.appendChild(tip);
        var tipB = tip.querySelector('b');
        var tipS = tip.querySelector('span');

        var barAktif = null;
        function tampilTip(bar) {
            var r = bar.getBoundingClientRect();
            tipB.textContent = bar.getAttribute('data-dm') + ' · ' + bar.getAttribute('data-dest');
            tipS.textContent = 'Nilai preferensi (V): ' + bar.getAttribute('data-skor');
            tip.style.left = Math.max(90, Math.min(window.innerWidth - 90, r.left + r.width / 2)) + 'px';
            tip.style.top = r.top + 'px';
            tip.classList.add('tampil');
            barAktif = bar;
        }
        function tutupTip() { tip.classList.remove('tampil'); barAktif = null; }

        bars.forEach(function (bar) {
            bar.addEventListener('mouseenter', function () { tampilTip(bar); });
            bar.addEventListener('focus', function () { tampilTip(bar); });
            bar.addEventListener('click', function (e) {
                e.stopPropagation();
                if (barAktif === bar && tip.classList.contains('tampil')) { tutupTip(); } else { tampilTip(bar); }
            });
            bar.addEventListener('mouseleave', tutupTip);
            bar.addEventListener('blur', tutupTip);
        });
        document.addEventListener('click', function (e) {
            if (tip.classList.contains('tampil') && !e.target.closest('.vb-bar')) { tutupTip(); }
        });
        window.addEventListener('scroll', tutupTip, { passive: true });
    }
})();
</script>
@endpush
