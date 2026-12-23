@props([
    'size' => 'md',
    'showSub' => true,
    'sub' => 'Pasar UMKM Desa',
])

@php
    $emblemSize = match ($size) {
        'sm' => 'h-8 w-8',
        'lg' => 'h-11 w-11',
        default => 'h-9 w-9 sm:h-10 sm:w-10',
    };
    $titleSize = match ($size) {
        'sm' => 'text-sm sm:text-base',
        'lg' => 'text-lg sm:text-xl',
        default => 'text-base sm:text-lg',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 sm:gap-3 shrink-0']) }}>
    <img
        src="{{ asset('images/logo-kopdes.svg') }}"
        alt="Logo KOPDES"
        class="{{ $emblemSize }} shrink-0 rounded-[8px] shadow-[0_6px_18px_-8px_rgba(0,0,0,0.55)]"
    >
    <span class="flex flex-col leading-none">
        <span class="font-display {{ $titleSize }} font-medium tracking-[0.02em] whitespace-nowrap">
            KOPDES
        </span>
        @if($showSub)
            <span class="text-[10px] font-semibold uppercase tracking-[0.14em] opacity-75 mt-1 whitespace-nowrap">
                {{ $sub }}
            </span>
        @endif
    </span>
</span>
