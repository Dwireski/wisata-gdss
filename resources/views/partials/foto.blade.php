{{-- Foto destinasi; jika belum ada, tampil ilustrasi bertema. Param: $alt, $kelas, $prioritas (opsional) --}}
@php
    $fotoUrl = $alt->foto_url;
    $hue = crc32((string) $alt->nama) % 360;
    $slug = \Illuminate\Support\Str::slug((string) $alt->nama);
    $scene = '';
    foreach (['bali' => 'bali', 'yogya' => 'yogyakarta', 'makassar' => 'makassar', 'labuan' => 'labuan', 'banyuwangi' => 'banyuwangi'] as $kunci => $nilai) {
        if (str_contains($slug, $kunci)) { $scene = $nilai; break; }
    }
    $prioritas = $prioritas ?? false;
    $dim = match (trim((string) ($kelas ?? ''))) {
        'foto-xs' => [38, 38],
        'foto-sm' => [68, 52],
        default => [400, 300],
    };
@endphp
@if ($fotoUrl)
    <img class="foto {{ $kelas ?? '' }}" src="{{ $fotoUrl }}" alt="Foto {{ $alt->nama }}" width="{{ $dim[0] }}" height="{{ $dim[1] }}" @if ($prioritas) fetchpriority="high" decoding="sync" @else loading="lazy" decoding="async" @endif>
@else
    <span class="foto foto-fallback sc-{{ $scene ?: 'umum' }} {{ $kelas ?? '' }}" style="--h: {{ $hue }}" role="img" aria-label="{{ $alt->nama }}">@include('partials.scene', ['scene' => $scene])</span>
@endif
