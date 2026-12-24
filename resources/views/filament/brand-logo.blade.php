@props(['subtitle' => 'Admin Desa'])

<div class="kopdes-brand">
    <img src="{{ asset('images/logo-kopdes.svg') }}"
         alt="Logo KOPDES"
         class="kopdes-brand-icon">
    <span class="kopdes-brand-text">
        <span class="kopdes-brand-title">KOPDES</span>
        <span class="kopdes-brand-sub">{{ $subtitle }}</span>
    </span>
</div>
