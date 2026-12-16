@props(['subtitle' => 'Admin Desa'])

<div class="kopdes-brand">
    <span class="kopdes-brand-mark">
        <img src="{{ asset('images/logo-kopdes.png') }}"
             alt="Logo KOPDES"
             style="height: 30px; width: auto; max-height: 30px; display: block; object-fit: contain;">
    </span>
    <span class="kopdes-brand-text">
        <span class="kopdes-brand-title">KOPDES UMKM</span>
        <span class="kopdes-brand-sub">{{ $subtitle }}</span>
    </span>
</div>
