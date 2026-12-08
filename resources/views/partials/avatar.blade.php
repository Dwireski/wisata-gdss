{{-- Foto profil bulat; jika belum ada tampil gradasi berinisial. Param: $u (user), $kelas --}}
@php
    $avUrl = \App\Support\Avatar::url($u->foto ?? null);
    $avHue = \App\Support\Avatar::hue((string) $u->name);
    $avUkuran = match (trim((string) ($kelas ?? 'av-sm'))) {
        'av-xs' => 28,
        'av-md' => 52,
        'av-xl' => 128,
        default => 36,
    };
@endphp
@if ($avUrl)
    <img class="av {{ $kelas ?? 'av-sm' }}" src="{{ $avUrl }}" alt="Foto {{ $u->name }}" width="{{ $avUkuran }}" height="{{ $avUkuran }}">
@else
    <span class="av av-fallback {{ $kelas ?? 'av-sm' }}" style="--h: {{ $avHue }}" aria-hidden="true">{{ \App\Support\Avatar::inisial((string) $u->name) }}</span>
@endif
