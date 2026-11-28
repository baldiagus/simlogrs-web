@props(['urgency' => 'REGULER'])

@php
$normalized = strtoupper($urgency ?? 'REGULER');
$isCito = $normalized === 'CITO';
$color = match ($normalized) {
    'CITO' => 'red',
    'MENDESAK', 'TINGGI' => 'amber',
    'SEDANG' => 'blue',
    default => 'zinc',
};
$label = match ($normalized) {
    'CITO' => 'CITO',
    default => ucfirst(strtolower(str_replace('_', ' ', $normalized))),
};
@endphp

<flux:badge size="sm" :color="$color" :class="$isCito ? 'font-semibold' : 'font-medium'" {{ $attributes }}>
    @if ($isCito)
        <span class="size-1.5 rounded-full bg-current me-1.5" aria-hidden="true"></span>
    @endif
    {{ $label }}
</flux:badge>
