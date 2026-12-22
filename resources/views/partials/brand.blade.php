@php
    // Taruh logo di public/images/ dengan nama logo.png (atau .svg / .webp / .jpg)
    $logo = collect(['png', 'svg', 'webp', 'jpg'])
        ->map(fn ($e) => "images/logo.$e")
        ->first(fn ($p) => file_exists(public_path($p)));
@endphp
<div class="brand {{ $kelas ?? '' }}">
    @if ($logo)
        <img src="{{ asset($logo) }}" alt="" class="brand-logo">
    @else
        <span class="brand-logo brand-logo-kosong" aria-hidden="true">W</span>
    @endif
    <span class="brand-nama">WanMoein <b>Space</b></span>
</div>