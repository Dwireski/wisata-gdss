@extends('layouts.app')

@section('title', 'Ubah Destinasi')

@section('content')
<h1>Ubah destinasi {{ $alt->kode }}</h1>
<p class="muted">Skor C1/C2 akan dihitung ulang otomatis setelah disimpan.</p>

@if ($errors->any())
    <div class="alert err">Data belum valid, periksa isian di bawah.</div>
@endif

<div class="card">
    <form method="POST" action="{{ route('destinasi.update', $alt) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('destinasi._form', ['alt' => $alt])
        <div class="aksi-form">
            <button type="submit" class="btn" data-loading="Menyimpan...">Simpan perubahan</button>
            <a class="btn secondary" href="{{ route('destinasi.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
