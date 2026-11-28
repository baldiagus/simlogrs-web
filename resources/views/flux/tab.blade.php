@props([
    'name' => null,
    'badge' => null,
    'icon' => null,
    'current' => false,
])

<button
    type="button"
    role="tab"
    aria-selected="{{ $current ? 'true' : 'false' }}"
    @if ($current) focusgroupstart @else tabindex="-1" @endif
    {{ $attributes->merge([
        'class' => 'relative flex-none flex items-center gap-2 px-3.5 py-2.5 text-xs font-medium whitespace-nowrap transition-colors text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200 aria-selected:text-blue-600 dark:aria-selected:text-blue-400 aria-selected:after:content-[\'\'] aria-selected:after:absolute aria-selected:after:inset-x-0 aria-selected:after:bottom-0 aria-selected:after:border-b-2 aria-selected:after:border-current',
    ]) }}
>
    @if ($icon)
        <flux:icon :name="$icon" class="size-4 shrink-0" />
    @endif

    <span>{{ $slot }}</span>

    @if ($badge !== null)
        <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-xs font-mono font-medium tabular-nums {{ $current ? 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300' : 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400' }}">
            {{ $badge }}
        </span>
    @endif
</button>
