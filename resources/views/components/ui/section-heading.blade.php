@props([
    'eyebrow' => null,
    'title',
    'linkHref' => null,
    'linkLabel' => 'Lihat Semua',
    'dark' => false,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end justify-between gap-4']) }}>
    <div class="space-y-2">
        @if($eyebrow)
            <p class="he-eyebrow {{ $dark ? 'text-[#D9A441]' : 'text-[#B5532F]' }}">{{ $eyebrow }}</p>
        @endif
        <h2 class="font-display text-3xl sm:text-4xl font-medium leading-[1.12] {{ $dark ? 'text-[#F5EEDF]' : 'text-[#1B1A17]' }}">
            {{ $title }}
        </h2>
    </div>

    @if($linkHref)
        <a href="{{ $linkHref }}"
           class="he-underline-link text-sm font-semibold self-start sm:self-end {{ $dark ? 'text-[#F5EEDF]' : 'text-[#0E1F16]' }}">
            {{ $linkLabel }} &rarr;
        </a>
    @endif
</div>
