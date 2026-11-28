@props([
    'model' => '',
    'label' => '',
    'placeholder' => 'Pilih salah satu',
    'options' => [],
    'required' => false,
    'nullable' => true,
    'disabled' => false,
    'live' => false,
])

@php
    $normalizedOptions = collect($options)->map(function ($opt) {
        if (is_array($opt)) {
            $value = $opt['id'] ?? $opt['value'] ?? '';
            $label = $opt['nama'] ?? $opt['label'] ?? ($opt['barang']['nama'] ?? '');
            $sub   = $opt['sub'] ?? $opt['kode'] ?? $opt['kode_aset'] ?? $opt['nip'] ?? $opt['email'] ?? $opt['simbol'] ?? '';
        } elseif (is_object($opt)) {
            $value = $opt->id ?? $opt->value ?? '';
            $label = $opt->nama ?? $opt->label ?? ($opt->barang?->nama ?? '');
            $sub   = $opt->sub ?? $opt->kode ?? $opt->kode_aset ?? $opt->nip ?? $opt->email ?? $opt->simbol ?? '';
        } else {
            $value = $opt;
            $label = $opt;
            $sub   = '';
        }
        return [
            'value' => (string) $value,
            'label' => (string) $label,
            'sub'   => (string) $sub,
        ];
    })->values()->toArray();
@endphp

<div
    x-data="{
        open: false,
        search: '',
        activeIndex: -1,
        supportsPopover: typeof HTMLElement !== 'undefined' && Object.hasOwn(HTMLElement.prototype, 'popover'),
        value: @if($live) @entangle($model).live @else @entangle($model) @endif,
        options: {{ Js::from($normalizedOptions) }},
        get selectedOption() {
            if (!this.value && this.value !== 0) return null;
            return this.options.find(o => String(o.value) === String(this.value)) || null;
        },
        get filteredOptions() {
            if (!this.search.trim()) return this.options;
            let q = this.search.toLowerCase();
            return this.options.filter(o =>
                o.label.toLowerCase().includes(q) ||
                (o.sub && o.sub.toLowerCase().includes(q))
            );
        },
        syncFallbackPosition() {
            if (typeof CSS !== 'undefined' && CSS.supports('position-area: block-end')) return;
            const rect = this.$refs.trigger.getBoundingClientRect();
            const spaceBelow = window.innerHeight - rect.bottom;
            const estHeight = Math.min(280, Math.max(120, this.filteredOptions.length * 40 + 52));
            const top = (spaceBelow < estHeight && rect.top > estHeight)
                ? Math.max(8, rect.top - estHeight - 4)
                : rect.bottom + 4;
            this.$refs.panel.style.setProperty('--ss-top', `${top}px`);
            this.$refs.panel.style.setProperty('--ss-left', `${Math.max(8, rect.left)}px`);
            this.$refs.panel.style.setProperty('--ss-width', `${rect.width}px`);
        },
        openPanel() {
            if ({{ $disabled ? 'true' : 'false' }}) return;
            if (this.supportsPopover) {
                this.syncFallbackPosition();
                try { this.$refs.panel.showPopover({ source: this.$refs.trigger }); } catch (_) { this.$refs.panel.showPopover(); }
            }
            this.open = true;
            this.activeIndex = -1;
            this.$nextTick(() => this.$refs.searchInput?.focus());
        },
        closePanel() {
            if (this.supportsPopover && this.$refs.panel?.matches(':popover-open')) {
                this.$refs.panel.hidePopover();
            }
            this.open = false;
            this.search = '';
            this.activeIndex = -1;
        },
        togglePanel() {
            this.open ? this.closePanel() : this.openPanel();
        },
        moveFocus(delta) {
            const len = this.filteredOptions.length;
            if (!len) return;
            this.activeIndex = (this.activeIndex + delta + len) % len;
            this.$nextTick(() => {
                const btns = this.$refs.optionsList?.querySelectorAll('[data-ss-option]');
                btns?.[this.activeIndex]?.scrollIntoView({ block: 'nearest' });
            });
        },
        selectActive() {
            if (this.activeIndex >= 0 && this.filteredOptions[this.activeIndex]) {
                this.select(this.filteredOptions[this.activeIndex].value);
            }
        },
        select(val) {
            this.value = val;
            this.closePanel();
            this.$nextTick(() => this.$refs.trigger?.focus());
        },
        clear() {
            this.value = null;
            this.closePanel();
            this.$nextTick(() => this.$refs.trigger?.focus());
        }
    }"
    x-effect="options = {{ Js::from($normalizedOptions) }}"
    x-id="['ss-trigger', 'ss-panel']"
    class="relative w-full"
    @click.outside="if (!supportsPopover && open) closePanel()"
    @keydown.escape.window="if (!supportsPopover && open) closePanel()"
>
    @if ($label)
        <label :for="$id('ss-trigger')" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">
            {{ $label }}@if($required)<span class="text-red-500 ml-0.5">*</span>@endif
        </label>
    @endif

    @php
        $isInvalid = $errors->has($model);
    @endphp

    <div class="relative w-full">
        {{-- Trigger Button --}}
        <button
            x-ref="trigger"
            :id="$id('ss-trigger')"
            :popovertarget="$id('ss-panel')"
            type="button"
            :aria-expanded="open ? 'true' : 'false'"
            @click.prevent="togglePanel()"
            @keydown.arrow-down.prevent="if (!open) openPanel(); else moveFocus(1)"
            {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->class([
                'w-full flex items-center justify-between text-left text-sm rounded-lg border py-2 ps-3 transition-colors shadow-2xs',
                $nullable ? 'pe-14' : 'pe-9',
                'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100',
                $isInvalid
                    ? 'border-red-500 dark:border-red-500 ring-1 ring-red-500/30 focus:border-red-500 focus:ring-red-500/30'
                    : 'border-zinc-300 dark:border-zinc-700 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500',
                'opacity-60 cursor-not-allowed' => $disabled,
            ]) }}
        >
            <span class="truncate" :class="selectedOption ? 'font-medium' : 'text-zinc-400 dark:text-zinc-500 text-xs'">
                <span x-show="selectedOption">
                    <span x-text="selectedOption ? selectedOption.label : ''"></span>
                    <span x-show="selectedOption && selectedOption.sub" class="text-zinc-500 dark:text-zinc-400 text-xs font-normal" x-text="selectedOption && selectedOption.sub ? ' (' + selectedOption.sub + ')' : ''"></span>
                </span>
                <span x-show="!selectedOption">{{ $placeholder }}</span>
            </span>
        </button>

        {{-- Sibling Clear Button & Chevron (not nested inside <button>) --}}
        <div class="absolute inset-y-0 end-0 flex items-center gap-1 pe-2.5 pointer-events-none text-zinc-400">
            @if ($nullable && ! $disabled)
                <button
                    x-show="selectedOption"
                    x-cloak
                    type="button"
                    @click.stop="clear()"
                    aria-label="Hapus pilihan"
                    title="Hapus pilihan"
                    class="pointer-events-auto hover:text-red-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40 cursor-pointer p-0.5 rounded transition-colors"
                >
                    <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor">
                        <path d="M5.28 4.22a.75.75 0 0 0-1.06 1.06L6.94 8l-2.72 2.72a.75.75 0 1 0 1.06 1.06L8 9.06l2.72 2.72a.75.75 0 1 0 1.06-1.06L9.06 8l2.72-2.72a.75.75 0 0 0-1.06-1.06L8 6.94 5.28 4.22Z"/>
                    </svg>
                </button>
            @endif

            <svg class="size-4 transition-transform duration-150" :class="open ? 'rotate-180' : ''" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor">
                <path fill-rule="evenodd" d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/>
            </svg>
        </div>
    </div>

    {{-- Top-Layer Popover Dropdown Panel --}}
    <div
        x-ref="panel"
        :id="$id('ss-panel')"
        popover="auto"
        @toggle="open = ($event.newState === 'open'); if (!open) { search = ''; activeIndex = -1; }"
        class="ss-popover bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-xl shadow-lg z-50 overflow-hidden p-0 text-zinc-900 dark:text-zinc-100"
    >
        {{-- Search Input Box --}}
        <div class="p-2 border-b border-zinc-100 dark:border-zinc-700/80 bg-zinc-50/70 dark:bg-zinc-900/40">
            <div class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 focus-within:ring-2 focus-within:ring-blue-500/30 focus-within:border-blue-500 shadow-2xs">
                <svg class="size-4 shrink-0 text-zinc-400 dark:text-zinc-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd"/>
                </svg>
                <input
                    x-ref="searchInput"
                    x-model="search"
                    @input="activeIndex = 0; syncFallbackPosition()"
                    @keydown.arrow-down.prevent="moveFocus(1)"
                    @keydown.arrow-up.prevent="moveFocus(-1)"
                    @keydown.enter.prevent="selectActive()"
                    type="search"
                    enterkeyhint="search"
                    aria-label="Cari pilihan"
                    placeholder="Cari..."
                    class="w-full bg-transparent border-0 p-0 text-xs text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-0 placeholder:text-zinc-400 dark:placeholder:text-zinc-500"
                />
            </div>
        </div>

        {{-- Options Scroll Area --}}
        <div x-ref="optionsList" class="max-h-56 overflow-y-auto p-1 text-xs">
            <template x-for="(item, idx) in filteredOptions" :key="item.value">
                <button
                    type="button"
                    data-ss-option
                    @click="select(item.value)"
                    @mouseenter="activeIndex = idx"
                    class="w-full flex items-center justify-between text-left px-3 py-2 rounded-lg cursor-pointer transition-colors"
                    :class="[
                        String(item.value) === String(value)
                            ? 'bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 font-medium'
                            : 'text-zinc-700 dark:text-zinc-300',
                        activeIndex === idx && String(item.value) !== String(value)
                            ? 'bg-zinc-100 dark:bg-zinc-700/60'
                            : 'hover:bg-zinc-100 dark:hover:bg-zinc-700/60'
                    ]"
                >
                    <span class="flex flex-col truncate pe-2">
                        <span x-text="item.label" class="truncate font-medium"></span>
                        <span x-show="item.sub" x-text="item.sub" class="text-xs text-zinc-500 dark:text-zinc-400 font-mono"></span>
                    </span>

                    <svg x-show="String(item.value) === String(value)" class="size-4 shrink-0 text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </template>

            {{-- Empty Search Results State --}}
            <template x-if="filteredOptions.length === 0">
                <div class="py-4 text-center text-xs text-zinc-500 dark:text-zinc-400">
                    Tidak ada opsi yang cocok dengan "<span x-text="search" class="font-medium text-zinc-700 dark:text-zinc-300"></span>"
                </div>
            </template>
        </div>
    </div>

    @error($model)
        <p class="mt-1.5 text-xs text-red-500 dark:text-red-400 flex items-center gap-1 font-medium">
            <svg class="size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor">
                <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14Zm.75-10.25a.75.75 0 0 0-1.5 0v4.5a.75.75 0 0 0 1.5 0v-4.5Zm-.75 8a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/>
            </svg>
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>
