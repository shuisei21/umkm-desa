@props([
    'label' => null,
    'id' => null,
    'error' => null,
])

@php
    $inputId = $id ?? $attributes->get('name');
@endphp

<div class="space-y-1.5">
    @if($label)
        <label @if($inputId) for="{{ $inputId }}" @endif class="block text-sm font-medium text-teks">
            {{ $label }}
        </label>
    @endif
    <input @if($inputId) id="{{ $inputId }}" @endif {{ $attributes->merge(['class' => 'he-input']) }}>
    @if($error)
        <p class="text-xs font-medium text-[var(--status-gagal-teks)]">{{ $error }}</p>
    @endif
</div>
