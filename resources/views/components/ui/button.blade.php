@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $variantClass = match ($variant) {
        'secondary' => 'he-btn-secondary',
        'forest' => 'he-btn-forest',
        'outline-light' => 'he-btn-outline-light',
        'outline', 'outline-dark' => 'he-btn-outline',
        default => 'he-btn-primary',
    };
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "he-btn {$variantClass}"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "he-btn {$variantClass}"]) }}>
        {{ $slot }}
    </button>
@endif
