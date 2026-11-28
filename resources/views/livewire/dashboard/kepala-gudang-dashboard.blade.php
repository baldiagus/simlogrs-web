<div class="space-y-6">
    {{-- Header Dashboard --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <flux:heading size="xl" level="1" class="font-semibold tracking-tight">Dashboard Kepala Gudang Logistik</flux:heading>
            <flux:subheading class="text-sm text-zinc-500 dark:text-zinc-400">Pengawasan integritas batch FEFO, otorisasi opname fisik, dan tata letak penyimpanan</flux:subheading>
        </div>
        <div class="flex items-center gap-2">
            <flux:badge size="sm" color="zinc">Operasional Gudang</flux:badge>
            <x-ui.status-badge status="AKTIF" />
        </div>
    </div>

    {{-- Grid 4 KPI Metrik Operasional --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Kedaluwarsa kritis</div>
            <div class="text-2xl font-medium font-mono tabular-nums {{ $totalBatchKritis > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-zinc-900 dark:text-zinc-100' }}">
                {{ $totalBatchKritis }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Batch kedaluwarsa &le; 90 hari</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Opname berjalan</div>
            <div class="text-2xl font-medium font-mono text-blue-600 dark:text-blue-400 tabular-nums">
                {{ $totalOpnameBerjalan }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Sesi hitung fisik sedang aktif</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Otorisasi selisih</div>
            <div class="text-2xl font-medium font-mono tabular-nums {{ $totalPenyesuaianMenunggu > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-zinc-900 dark:text-zinc-100' }}">
                {{ $totalPenyesuaianMenunggu }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Varians opname menunggu persetujuan</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Total batch aktif</div>
            <div class="text-2xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $totalBatchAktif }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Batch fisik dalam fasilitas simpan</div>
        </flux:card>
    </div>

    {{-- 2 Kolom Panel Operasional --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Panel Kiri: Varians Selisih Menunggu Approval --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between pb-2 border-b border-zinc-100 dark:border-zinc-800">
                <div class="flex items-center gap-2">
                    <flux:icon name="scale" class="size-4 text-zinc-400" />
                    <flux:heading size="md" class="font-medium">Otorisasi Penyesuaian Selisih</flux:heading>
                </div>
                <a href="/kepala-gudang/otorisasi-penyesuaian" wire:navigate class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                    Buka semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                @forelse ($penyesuaianMenunggu as $item)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-zinc-100 font-mono">{{ $item->kode ?? ('ADJ-' . $item->id) }}</div>
                            <div class="text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $item->gudang?->nama ?? 'Gudang' }} &bull; Pengaju: {{ $item->pengaju?->nama ?? '-' }}
                            </div>
                            <div class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">{{ Str::limit($item->alasan ?? 'Penyesuaian hasil opname', 45) }}</div>
                        </div>
                        <div class="text-right">
                            <flux:badge size="xs" color="amber">Menunggu Approval</flux:badge>
                            <div class="text-[11px] text-zinc-400 font-mono tabular-nums mt-0.5">{{ $item->dibuat_pada?->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500">
                        Tidak ada usulan penyesuaian selisih yang menunggu otorisasi
                    </div>
                @endforelse
            </div>
        </flux:card>

        {{-- Panel Kanan: Batch FEFO Kritis --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between pb-2 border-b border-zinc-100 dark:border-zinc-800">
                <div class="flex items-center gap-2">
                    <flux:icon name="clock" class="size-4 text-zinc-400" />
                    <flux:heading size="md" class="font-medium">Peringatan Dini FEFO (&le; 90 Hari)</flux:heading>
                </div>
                <a href="/kepala-gudang/monitoring-fefo" wire:navigate class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                    Buka FEFO &rarr;
                </a>
            </div>

            <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                @forelse ($batchKritis as $batch)
                    @php
                        $sisaHari = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($batch->tanggal_kedaluwarsa)->startOfDay(), false);
                    @endphp
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ $batch->barang?->nama ?? 'Barang' }}</div>
                            <div class="text-[11px] text-zinc-500 dark:text-zinc-400 font-mono tabular-nums">
                                Batch: {{ $batch->nomor_batch }} &bull; Sisa: {{ number_format($batch->jumlah) }} {{ $batch->barang?->satuan?->nama ?? 'Unit' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <flux:badge size="xs" color="{{ $sisaHari <= 30 ? 'rose' : 'amber' }}" class="tabular-nums">
                                {{ $sisaHari <= 0 ? 'Kedaluwarsa' : $sisaHari . ' hari lagi' }}
                            </flux:badge>
                            <div class="text-[11px] text-zinc-400 font-mono tabular-nums mt-0.5">Exp: {{ \Carbon\Carbon::parse($batch->tanggal_kedaluwarsa)->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500">
                        Seluruh batch logistik berada dalam rentang aman
                    </div>
                @endforelse
            </div>
        </flux:card>
    </div>

    {{-- Akses Cepat Operasional --}}
    <flux:card class="space-y-4 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
        <flux:heading size="md" class="font-medium">Pintasan Otoritas Kepala Gudang</flux:heading>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <a href="/kepala-gudang/stok-opname" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="clipboard-document-check" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Stock Opname</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Inisiasi siklus hitung fisik</div>
                </div>
            </a>
            <a href="/kepala-gudang/otorisasi-penyesuaian" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="adjustments-horizontal" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Otorisasi Selisih</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Persetujuan varians stok</div>
                </div>
            </a>
            <a href="/kepala-gudang/monitoring-fefo" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="clock" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Monitoring FEFO</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Pengawasan masa simpan</div>
                </div>
            </a>
            <a href="/kepala-gudang/lokasi-gudang" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="table-cells" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Lokasi Rak / Bin</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Manajemen rak penyimpanan</div>
                </div>
            </a>
        </div>
    </flux:card>
</div>
