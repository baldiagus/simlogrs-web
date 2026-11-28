@props([
    'variant' => 'default',
    'label' => 'Tab konten',
])

<div
    role="tablist"
    focusgroup="tablist nomemory"
    aria-label="{{ $label }}"
    x-data="{
        move(delta) {
            const tabs = [...this.$el.querySelectorAll('[role=tab]:not([disabled])')];
            const idx = tabs.indexOf(document.activeElement);
            if (idx === -1 || !tabs.length) return;
            const next = tabs[(idx + delta + tabs.length) % tabs.length];
            next.focus();
            next.scrollIntoView({ block: 'nearest', inline: 'nearest', container: 'nearest' });
        }
    }"
    @keydown.arrow-right.prevent="move(1)"
    @keydown.arrow-left.prevent="move(-1)"
    {{ $attributes->class('flex items-center gap-2 overflow-x-auto border-b border-zinc-200 dark:border-zinc-700') }}
>
    {{ $slot }}
</div>
