@props([
    'title',
    'subtitle' => null,
    'linkHref' => null,
    'linkLabel' => 'Lihat semua',
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end justify-between gap-3']) }}>
    <div class="space-y-1 min-w-0">
        <h2 class="font-display text-2xl sm:text-3xl font-medium leading-tight text-teks">
            {{ $title }}
        </h2>
        @if($subtitle)
            <p class="text-sm sm:text-[15px] text-redup">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if($linkHref)
        <a href="{{ $linkHref }}"
           class="he-underline-link text-sm font-semibold text-hijau self-start sm:self-end shrink-0 min-h-[44px]">
            {{ $linkLabel }}
        </a>
    @endif
</div>
