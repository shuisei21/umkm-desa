@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'linkHref' => null,
    'linkLabel' => 'Lihat semua',
    'dark' => false,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end justify-between gap-3']) }}>
    <div class="space-y-1 min-w-0">
        <h2 class="font-display text-2xl sm:text-3xl font-medium leading-tight {{ $dark ? 'text-[#F5EEDF]' : 'text-[#1B1A17]' }}">
            {{ $title }}
        </h2>
        @if($subtitle)
            <p class="text-sm sm:text-[15px] {{ $dark ? 'text-[#F5EEDF]/80' : 'text-[#1B1A17]/70' }}">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if($linkHref)
        <a href="{{ $linkHref }}"
           class="he-underline-link text-sm font-semibold self-start sm:self-end shrink-0 min-h-[44px] {{ $dark ? 'text-[#F5EEDF]' : 'text-[#0E1F16]' }}">
            {{ $linkLabel }}
        </a>
    @endif
</div>
