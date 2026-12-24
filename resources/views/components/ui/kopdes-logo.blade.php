@props([
    'size' => 'md',
    'showSub' => true,
    'sub' => 'Pasar UMKM Desa',
    'dark' => true,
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
    $titleColor = $dark ? 'text-teks-terang' : 'text-teks';
    $subColor = $dark ? 'text-[var(--teks-terang-redup)]' : 'text-redup';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 sm:gap-3 shrink-0']) }}>
    <img
        src="{{ asset('images/logo-kopdes.svg') }}"
        alt="Logo KOPDES"
        class="{{ $emblemSize }} shrink-0 rounded-[8px]"
    >
    <span data-logo-text class="flex flex-col leading-tight">
        <span class="font-display {{ $titleSize }} font-medium {{ $titleColor }} whitespace-nowrap">
            KOPDES
        </span>
        @if($showSub)
            <span class="text-xs {{ $subColor }} whitespace-nowrap">
                {{ $sub }}
            </span>
        @endif
    </span>
</span>
