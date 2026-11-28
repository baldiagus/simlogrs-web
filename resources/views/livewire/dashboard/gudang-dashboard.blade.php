<div class="space-y-6">
    {{-- Header Dashboard --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <flux:heading size="xl" level="1" class="font-semibold tracking-tight">Dashboard Petugas Gudang</flux:heading>
            <flux:subheading class="text-sm text-zinc-500 dark:text-zinc-400">Pelaksanaan fisik inbound barang vendor, picking FEFO, dan penataan rak simpan</flux:subheading>
        </div>
        <div class="flex items-center gap-2">
            <flux:badge size="sm" color="zinc">Operasional Lapangan</flux:badge>
            <x-ui.status-badge status="AKTIF" />
        </div>
    </div>

    {{-- Grid 4 KPI Metrik Operasional --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Antrean picking</div>
            <div class="text-2xl font-medium font-mono text-blue-600 dark:text-blue-400 tabular-nums">
                {{ $totalAntreanPicking }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">SPPB siap proses packing FEFO</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Inbound PO vendor</div>
            <div class="text-2xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $totalInboundPo }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">PO kirim siap cek fisik &amp; terima</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">SPPB dalam kirim</div>
            <div class="text-2xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $totalSppbDikirim }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Paket bergerak menuju ruangan</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Batch di rak</div>
            <div class="text-2xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $totalBatchAktif }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Total batch fisik tersimpan</div>
        </flux:card>
    </div>

    {{-- 2 Kolom Panel Operasional --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Panel Kiri: Antrean Picking FEFO --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between pb-2 border-b border-zinc-100 dark:border-zinc-800">
                <div class="flex items-center gap-2">
                    <flux:icon name="queue-list" class="size-4 text-zinc-400" />
                    <flux:heading size="md" class="font-medium">Antrean Picking Distribusi (SPPB)</flux:heading>
                </div>
                <a href="/petugas-gudang/picking-distribusi" wire:navigate class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                    Buka picking &rarr;
                </a>
            </div>

            <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                @forelse ($antreanPicking as $item)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-zinc-100 font-mono">{{ $item->kode }}</div>
                            <div class="text-xs text-zinc-500 dark:text-zinc-400">
                                Tujuan: {{ $item->unit?->nama ?? 'Unit Umum' }} &bull; Pengaju: {{ $item->pengaju?->nama ?? '-' }}
                            </div>
                            <div class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5 tabular-nums">{{ $item->detail->count() }} komoditas disetujui</div>
                        </div>
                        <div class="text-right">
                            <flux:badge size="xs" color="emerald">Siap Picking</flux:badge>
                            <div class="text-[11px] text-zinc-400 font-mono tabular-nums mt-0.5">{{ $item->dibuat_pada?->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500">
                        Tidak ada antrean picking distribusi saat ini
                    </div>
                @endforelse
            </div>
        </flux:card>

        {{-- Panel Kanan: Inbound PO Vendor Menunggu Diterima --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between pb-2 border-b border-zinc-100 dark:border-zinc-800">
                <div class="flex items-center gap-2">
                    <flux:icon name="inbox-arrow-down" class="size-4 text-zinc-400" />
                    <flux:heading size="md" class="font-medium">Kedatangan Inbound PO Vendor</flux:heading>
                </div>
                <a href="/petugas-gudang/penerimaan-po" wire:navigate class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                    Penerimaan PO &rarr;
                </a>
            </div>

            <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                @forelse ($inboundPo as $po)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-zinc-100 font-mono">{{ $po->kode }}</div>
                            <div class="text-xs text-zinc-500 dark:text-zinc-400">
                                Rekanan: {{ $po->pemasok?->nama ?? 'Pemasok Rekanan' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <flux:badge size="xs" color="blue">{{ str_replace('_', ' ', $po->status) }}</flux:badge>
                            <div class="text-[11px] text-zinc-400 font-mono tabular-nums mt-0.5">{{ $po->tanggal_po?->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500">
                        Tidak ada jadwal kedatangan pengiriman PO vendor yang tertunda
                    </div>
                @endforelse
            </div>
        </flux:card>
    </div>

    {{-- Akses Cepat Operasional --}}
    <flux:card class="space-y-4 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
        <flux:heading size="md" class="font-medium">Pintasan Kerja Fisik Gudang</flux:heading>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <a href="/petugas-gudang/picking-distribusi" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="hand-raised" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Picking FEFO</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Pengambilan barang di rak</div>
                </div>
            </a>
            <a href="/petugas-gudang/penerimaan-po" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="arrow-down-tray" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Penerimaan PO</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Inbound cek fisik vendor</div>
                </div>
            </a>
            <a href="/petugas-gudang/stok-opname" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="calculator" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Hitung Opname Fisik</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Input lembar blind count</div>
                </div>
            </a>
            <a href="/petugas-gudang/lokasi-gudang" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="table-cells" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Lokasi Rak / Bin</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Peta bin &amp; lokasi simpan</div>
                </div>
            </a>
        </div>
    </flux:card>
</div>
