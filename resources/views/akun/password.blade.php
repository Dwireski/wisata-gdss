@extends('layouts.app')

@section('title', 'Ubah Password')

@section('content')
<h1>Ubah Password</h1>
<p class="muted">Ganti password bawaan sebelum website didemokan atau diunggah.</p>

<div class="card" style="max-width: 460px">
    <form method="POST" action="{{ route('akun.password.update') }}">
        @csrf
        <label for="password_lama">Password lama</label>
        <input type="password" id="password_lama" name="password_lama" required autocomplete="current-password">
        @error('password_lama')<div class="error">{{ $message }}</div>@enderror

        <label for="password">Password baru (minimal 8 karakter)</label>
        <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
        @error('password')<div class="error">{{ $message }}</div>@enderror

        <label for="password_confirmation">Ulangi password baru</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password">

        <div class="aksi-form" style="margin-top: 16px">
            <button type="submit" class="btn" data-loading="Menyimpan...">Simpan password</button>
            <a class="btn secondary" href="{{ route('dashboard') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
