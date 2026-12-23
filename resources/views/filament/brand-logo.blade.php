@props(['subtitle' => 'Admin Desa'])

<div class="kopdes-brand">
    <img src="{{ asset('images/logo-kopdes.svg') }}"
         alt="Logo KOPDES"
         style="height: 34px; width: 34px; border-radius: 8px; display: block; flex-shrink: 0;">
    <span class="kopdes-brand-text">
        <span class="kopdes-brand-title" style="letter-spacing: 0.04em;">KOPDES</span>
        <span class="kopdes-brand-sub">{{ $subtitle }}</span>
    </span>
</div>
