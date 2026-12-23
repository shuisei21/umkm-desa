@props([
    'tone' => 'cream',
])

@php
    $classes = match ($tone) {
        'forest' => 'bg-[#0E1F16] text-[#F5EEDF]',
        'leaf' => 'bg-[#2F5D3A]/12 text-[#1E3F26]',
        'turmeric' => 'bg-[#D9A441] text-[#0E1F16]',
        'terracotta' => 'bg-[#B5532F]/12 text-[#8E3C1E]',
        default => 'bg-[#FBF7EE]/92 text-[#1B1A17] border border-[rgba(27,26,23,0.12)]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold tracking-[0.04em] {$classes}"]) }}>
    {{ $slot }}
</span>
