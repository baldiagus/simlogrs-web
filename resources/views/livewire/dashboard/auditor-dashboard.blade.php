<div class="space-y-6">
    {{-- Header Dashboard --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <flux:heading size="xl" level="1" class="font-semibold tracking-tight">Dashboard Auditor Internal (SPI)</flux:heading>
            <flux:subheading class="text-sm text-zinc-500 dark:text-zinc-400">Forensik audit trail, kepatuhan transaksi logistik, dan evaluasi penyelesaian CAPA</flux:subheading>
        </div>
        <div class="flex items-center gap-2">
            <flux:badge size="sm" color="zinc">Pengawas Internal SPI</flux:badge>
            <x-ui.status-badge status="AKTIF" />
        </div>
    </div>

    {{-- Grid 4 KPI Metrik Operasional --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Temuan CAPA aktif</div>
            <div class="text-2xl font-medium font-mono tabular-nums {{ $totalTemuanAktif > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-zinc-900 dark:text-zinc-100' }}">
                {{ $totalTemuanAktif }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Status In Progress / In Review</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Risiko mayor</div>
            <div class="text-2xl font-medium font-mono tabular-nums {{ $totalMayor > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-zinc-900 dark:text-zinc-100' }}">
                {{ $totalMayor }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Klausul kritis butuh atensi pimpinan</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Closing rate CAPA</div>
            <div class="text-2xl font-medium font-mono text-emerald-600 dark:text-emerald-400 tabular-nums">
                {{ $closingRate }}%
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Tingkat penyelesaian rekomendasi SPI</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Log forensik hari ini</div>
            <div class="text-2xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $totalLogHariIni }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Mutasi audit tercatat otomatis</div>
        </flux:card>
    </div>

    {{-- 2 Kolom Panel Operasional --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Panel Kiri: Register Temuan CAPA Aktif --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between pb-2 border-b border-zinc-100 dark:border-zinc-800">
                <div class="flex items-center gap-2">
                    <flux:icon name="clipboard-document-list" class="size-4 text-zinc-400" />
                    <flux:heading size="md" class="font-medium">Register Temuan Audit &amp; CAPA</flux:heading>
                </div>
                <a href="/auditor/temuan-capa" wire:navigate class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                    Daftar CAPA &rarr;
                </a>
            </div>

            <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                @forelse ($temuanAktif as $temuan)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-zinc-100 font-mono">{{ $temuan->kode ?? ('AUD-' . $temuan->id) }}</div>
                            <div class="text-xs text-zinc-500 dark:text-zinc-400">
                                Auditee: {{ $temuan->unit?->nama ?? 'Unit Logistik' }} &bull; Auditor: {{ $temuan->auditor?->nama ?? '-' }}
                            </div>
                            <div class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">{{ Str::limit($temuan->ringkasan ?? 'Uraian temuan kepatuhan', 50) }}</div>
                        </div>
                        <div class="text-right">
                            <flux:badge size="xs" color="{{ $temuan->status_capa === 'In Review' ? 'blue' : 'amber' }}">
                                {{ $temuan->status_capa }}
                            </flux:badge>
                            <div class="text-[11px] text-zinc-400 font-mono tabular-nums mt-0.5">Due: {{ $temuan->due_date_capa?->format('d/m/Y') ?? '-' }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500">
                        Tidak ada temuan audit yang berstatus aktif saat ini
                    </div>
                @endforelse
            </div>
        </flux:card>

        {{-- Panel Kanan: Log Audit Trail Forensik Digital Terbaru --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between pb-2 border-b border-zinc-100 dark:border-zinc-800">
                <div class="flex items-center gap-2">
                    <flux:icon name="finger-print" class="size-4 text-zinc-400" />
                    <flux:heading size="md" class="font-medium">Audit Trail Mutasi Terbaru</flux:heading>
                </div>
                <a href="/auditor/audit-trail" wire:navigate class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                    Buka forensik &rarr;
                </a>
            </div>

            <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                @forelse ($logTerbaru as $log)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-zinc-100 font-mono">{{ $log->aksi }}</div>
                            <div class="text-xs text-zinc-500 dark:text-zinc-400">
                                User: {{ $log->pengguna?->nama ?? 'Sistem' }} &bull; Peran: {{ $log->peran?->name ?? '-' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <flux:badge size="xs" color="zinc">{{ $log->referensi_jenis ?? 'Entitas' }}</flux:badge>
                            <div class="text-[11px] text-zinc-400 font-mono tabular-nums mt-0.5">{{ $log->dibuat_pada?->format('H:i:s d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500">
                        Belum ada jejak audit trail yang tercatat
                    </div>
                @endforelse
            </div>
        </flux:card>
    </div>

    {{-- Akses Cepat Operasional --}}
    <flux:card class="space-y-4 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
        <flux:heading size="md" class="font-medium">Pintasan Pengawasan SPI</flux:heading>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <a href="/auditor/temuan-capa" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="clipboard-document-check" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Register CAPA</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Evaluasi perbaikan temuan</div>
                </div>
            </a>
            <a href="/auditor/audit-trail" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="finger-print" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Forensik Digital</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Audit trail sebelum vs sesudah</div>
                </div>
            </a>
            <a href="/auditor/selisih-opname" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="scale" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Selisih Opname</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Pemeriksaan rekonsiliasi stok</div>
                </div>
            </a>
            <a href="/auditor/kepatuhan-pengadaan" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="document-magnifying-glass" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Kepatuhan Belanja</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Uji silang PO vs PR vendor</div>
                </div>
            </a>
        </div>
    </flux:card>
</div>
