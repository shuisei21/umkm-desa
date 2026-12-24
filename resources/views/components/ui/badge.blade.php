@props([
    'tone' => 'netral',
])

@php
    $classes = match ($tone) {
        'sukses', 'leaf', 'success' => 'he-badge-sukses',
        'tunggu', 'warning', 'terracotta' => 'he-badge-tunggu',
        'gagal', 'danger' => 'he-badge-gagal',
        'aksen', 'turmeric', 'forest' => 'he-badge-aksen',
        default => 'he-badge-netral',
    };
@endphp

<span {{ $attributes->merge(['class' => "he-badge {$classes}"]) }}>
    {{ $slot }}
</span>
