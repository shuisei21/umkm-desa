@props([
    'caption' => null,
])

<div {{ $attributes->merge(['class' => 'he-table-wrap']) }}>
    <table class="he-table">
        @if($caption)
            <caption class="sr-only">{{ $caption }}</caption>
        @endif
        {{ $slot }}
    </table>
</div>
