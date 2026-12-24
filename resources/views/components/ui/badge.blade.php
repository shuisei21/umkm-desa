@props([
    'tone' => 'netral',
])

@php
    $classes = match ($tone) {
        'sukses', 'leaf', 'success' => 'he-badge-sukses',
        'tunggu', 'warning' => 'he-badge-tunggu',
        'terakota', 'terracotta', 'promo' => 'he-badge-terakota',
        'gagal', 'danger' => 'he-badge-gagal',
        'aksen', 'emas', 'turmeric', 'forest' => 'he-badge-aksen',
        default => 'he-badge-netral',
    };
@endphp

<span {{ $attributes->merge(['class' => "he-badge {$classes}"]) }}>
    {{ $slot }}
</span>
