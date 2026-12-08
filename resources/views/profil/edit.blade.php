@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<h1>Edit Profil</h1>
<p class="muted">Anda dapat mengubah nama, NIM, dan foto. Email, jabatan, dan level tidak dapat diubah dari halaman ini.</p>

<form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
    @csrf
    <div class="card edit-grid">
        <div class="edit-foto">
            <div id="av-lama">@include('partials.avatar', ['u' => $user, 'kelas' => 'av-xl'])</div>
            <img class="av av-xl" id="av-live" alt="Pratinjau foto terpilih" width="128" height="128" hidden>
            <label class="btn secondary pilih-foto" for="foto" style="margin-left: 0">Pilih foto</label>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" hidden>
            <p class="muted kecil">JPG, PNG, atau WebP, maks. 2 MB</p>
            @error('foto')<div class="error">{{ $message }}</div>@enderror
            @if ($user->foto)
                <label class="check"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto saya</label>
            @endif
        </div>

        <div class="edit-form">
            <div class="form-grid">
                <div>
                    <label for="nama">Nama lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $user->name) }}" required maxlength="60">
                    @error('nama')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="nim">NIM (opsional)</label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim', $user->nim) }}" maxlength="20" placeholder="mis. 240601110000">
                    @error('nim')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="email">Email</label>
                    <input type="text" id="email" value="{{ $user->email }}" disabled>
                </div>
                <div>
                    <label for="jabatan">Jabatan</label>
                    <input type="text" id="jabatan" value="{{ ucfirst($user->role) }} (level {{ $user->level }})" disabled>
                </div>
            </div>
            <p class="muted kecil">Email, jabatan, dan level dikunci karena menentukan siapa yang memegang keputusan.</p>

            <div class="aksi-form">
                <button type="submit" class="btn" data-loading="Menyimpan...">Simpan perubahan</button>
                <a class="btn secondary" href="{{ route('profil.show') }}">Batal</a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    var input = document.getElementById('foto');
    var lama = document.getElementById('av-lama');
    var live = document.getElementById('av-live');
    if (!input || !lama || !live) { return; }

    function pulihkan() { live.hidden = true; lama.hidden = false; }

    input.addEventListener('change', function () {
        var berkas = input.files && input.files[0];
        if (!berkas) { pulihkan(); return; }
        if (berkas.size > 2 * 1024 * 1024) {
            input.value = '';
            pulihkan();
            if (window.tampilToast) { window.tampilToast('Ukuran foto maksimal 2 MB.', 'err'); }
            return;
        }
        live.src = URL.createObjectURL(berkas);
        live.hidden = false;
        lama.hidden = true;
    });
})();
</script>
@endpush
