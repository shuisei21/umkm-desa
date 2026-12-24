@php
    $record = $getRecord();
@endphp
<div class="kopdes-avatar-cell">
    @if($record?->avatar_url)
        <img
            src="{{ $record->avatar_url }}"
            alt="{{ $record->name }}"
            class="kopdes-avatar-sm"
        >
    @else
        <span class="kopdes-avatar-sm kopdes-avatar-initials" aria-label="Inisial {{ $record?->initials }}">
            {{ $record?->initials ?? 'U' }}
        </span>
    @endif
</div>
