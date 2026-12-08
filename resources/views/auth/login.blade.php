@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="auth">
    <div class="auth-hero">
        <a class="kembali" href="{{ route('publik') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg> Kembali ke halaman publik</a>
        <h1>Penilaian wisata <em>untuk perjalanan</em> kelompok.</h1>
        <p>Setiap decision maker memberi skor masing-masing destinasi dengan metode TOPSIS, lalu Ketua menggabungkannya lewat Borda Count menjadi keputusan bersama.</p>
        @if ($destinasi->isNotEmpty())
            <div class="collage">
                @foreach ($destinasi as $d)
                    <div class="tile">
                        @include('partials.foto', ['alt' => $d, 'kelas' => '', 'prioritas' => $loop->first])
                        <span class="cap">{{ $d->nama }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="card login">
        <h2>GDSS Wisata</h2>
        <p class="muted">Sistem pendukung keputusan kelompok: rekomendasi destinasi wisata dari Malang.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <label class="check"><input type="checkbox" name="remember"> Ingat saya</label>

            <button type="submit" class="btn" data-loading="Memproses...">Masuk</button>
        </form>
        <p class="kembali-bawah">Bukan decision maker? <a href="{{ route('publik') }}">Lihat hasil keputusan</a></p>
    </div>
</div>
@endsection
