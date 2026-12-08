@php($v = fn ($f, $def = '') => old($f, $alt->{$f} ?? $def))
<div class="form-grid">
    <div>
        <label for="nama">Nama destinasi</label>
        <input type="text" id="nama" name="nama" value="{{ $v('nama') }}" required maxlength="60">
        @error('nama')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
        <label for="moda">Moda transport dari Malang</label>
        <input type="text" id="moda" name="moda" value="{{ $v('moda') }}" required maxlength="60" placeholder="mis. Kereta, Pesawat via Juanda">
        @error('moda')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
        <label for="transport_pp">Transport PP (Rp / orang)</label>
        <input type="number" id="transport_pp" name="transport_pp" value="{{ $v('transport_pp') }}" required min="0" step="1">
        @error('transport_pp')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
        <label for="penginapan">Penginapan (Rp / orang)</label>
        <input type="number" id="penginapan" name="penginapan" value="{{ $v('penginapan') }}" required min="0" step="1">
        @error('penginapan')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
        <label for="tiket_masuk">Tiket masuk wisata (Rp / orang)</label>
        <input type="number" id="tiket_masuk" name="tiket_masuk" value="{{ $v('tiket_masuk') }}" required min="0" step="1">
        @error('tiket_masuk')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
        <label for="jam_tempuh">Jam tempuh door to door (jam)</label>
        <input type="number" id="jam_tempuh" name="jam_tempuh" value="{{ $v('jam_tempuh') }}" required min="0.1" max="99" step="0.01">
        @error('jam_tempuh')<div class="error">{{ $message }}</div>@enderror
    </div>
</div>
<div class="form-foto">
    <label for="foto">Foto destinasi (opsional; JPG, PNG, atau WebP, maks. 2 MB)</label>
    @if ($alt)
        <div class="foto-lama">
            @include('partials.foto', ['alt' => $alt, 'kelas' => 'foto-sm'])
            <span class="muted">Foto saat ini</span>
        </div>
    @endif
    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
    @error('foto')<div class="error">{{ $message }}</div>@enderror
    <div class="foto-baru" id="foto-baru" hidden>
        <img class="foto foto-sm" id="foto-pratinjau" alt="Pratinjau foto terpilih" width="68" height="52">
        <span class="muted">Foto terpilih (belum disimpan)</span>
    </div>
    @if ($alt && $alt->foto)
        <label class="check"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto unggahan ini (kembali ke foto bawaan atau gradasi)</label>
    @endif
</div>

<div class="pratinjau" id="pratinjau">
    <div><span class="l">Pratinjau skor otomatis</span><b id="pv-biaya">Rp0</b> <span class="l" style="display:inline">total biaya / orang</span></div>
    <div><span class="l">Skor C1 (biaya)</span><span class="sk" id="pv-sb">-</span></div>
    <div><span class="l">Skor C2 (jam tempuh)</span><span class="sk" id="pv-sj">-</span></div>
</div>
<p class="muted">Total biaya dan skor C1/C2 (1-5) dihitung otomatis oleh sistem.</p>

@push('scripts')
<script>
(function () {
    var skalaB = @json(config('gdss.skala_biaya'));
    var skalaJ = @json(config('gdss.skala_jam'));
    var kolom = function (id) { return document.getElementById(id); };
    var tp = kolom('transport_pp'), pg = kolom('penginapan'), tk = kolom('tiket_masuk'), jm = kolom('jam_tempuh');
    if (!tp || !pg || !tk || !jm) { return; }

    // Aturan sama dengan Skor::konversi di server: skor pertama yang batasnya >= nilai, selain itu 1.
    function skor(nilai, skala) {
        for (var i = 0; i < skala.length; i++) { if (nilai <= skala[i][0]) { return skala[i][1]; } }
        return 1;
    }
    function angka(el) { var n = parseFloat(el.value); return isNaN(n) ? null : n; }
    function pasang(el, s) { el.textContent = s === null ? '-' : s; el.className = 'sk' + (s === null ? '' : ' sk' + s); }

    function perbarui() {
        var a = angka(tp), b = angka(pg), c = angka(tk), j = angka(jm);
        var total = (a || 0) + (b || 0) + (c || 0);
        var punyaBiaya = a !== null || b !== null || c !== null;
        kolom('pv-biaya').textContent = 'Rp' + Math.round(total).toLocaleString('id-ID');
        pasang(kolom('pv-sb'), punyaBiaya ? skor(total, skalaB) : null);
        pasang(kolom('pv-sj'), j === null ? null : skor(j, skalaJ));
    }
    [tp, pg, tk, jm].forEach(function (el) { el.addEventListener('input', perbarui); });
    perbarui();

    // Pratinjau foto yang dipilih + batas ukuran 2 MB di sisi browser.
    var inputFoto = document.getElementById('foto');
    var kotakFoto = document.getElementById('foto-baru');
    var imgFoto = document.getElementById('foto-pratinjau');
    if (inputFoto && kotakFoto && imgFoto) {
        inputFoto.addEventListener('change', function () {
            var berkas = inputFoto.files && inputFoto.files[0];
            if (!berkas) { kotakFoto.hidden = true; return; }
            if (berkas.size > 2 * 1024 * 1024) {
                inputFoto.value = '';
                kotakFoto.hidden = true;
                if (window.tampilToast) { window.tampilToast('Ukuran foto maksimal 2 MB.', 'err'); }
                return;
            }
            imgFoto.src = URL.createObjectURL(berkas);
            kotakFoto.hidden = false;
        });
    }
})();
</script>
@endpush
