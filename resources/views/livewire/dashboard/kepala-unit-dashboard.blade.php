<div class="space-y-6">
    {{-- Header Dashboard --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <flux:heading size="xl" level="1" class="font-semibold tracking-tight">Dashboard Kepala Unit / Ruangan</flux:heading>
            <flux:subheading class="text-sm text-zinc-500 dark:text-zinc-400">Otorisasi amprah rutin, permohonan pinjam aset, dan pengawasan fasilitas unit kerja</flux:subheading>
        </div>
        <div class="flex items-center gap-2">
            <flux:badge size="sm" color="zinc">Kepala Ruangan</flux:badge>
            <x-ui.status-badge status="AKTIF" />
        </div>
    </div>

    {{-- Grid 4 KPI Metrik Operasional --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Approval amprah</div>
            <div class="text-2xl font-medium font-mono text-blue-600 dark:text-blue-400 tabular-nums">
                {{ $totalAntreanAmprah }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Amprah menunggu persetujuan Karu</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Izin pinjam aset</div>
            <div class="text-2xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $totalAntreanPinjam }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Permohonan pinjam alat ruangan</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Servis fasilitas aktif</div>
            <div class="text-2xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $totalServisAktif }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Tiket perbaikan alat dalam proses IPSRS</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Katalog stok BHP</div>
            <div class="text-2xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $totalStokRuangan }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Jenis barang persediaan lokal unit</div>
        </flux:card>
    </div>

    {{-- 2 Kolom Panel Operasional --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Panel Kiri: Antrean Approval Amprah Karu --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between pb-2 border-b border-zinc-100 dark:border-zinc-800">
                <div class="flex items-center gap-2">
                    <flux:icon name="clipboard-document-check" class="size-4 text-zinc-400" />
                    <flux:heading size="md" class="font-medium">Otorisasi Permintaan Amprah (Meja 1)</flux:heading>
                </div>
                <a href="/kepala-unit/approval-permintaan" wire:navigate class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                    Buka approval &rarr;
                </a>
            </div>

            <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                @forelse ($antreanAmprah as $item)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-zinc-100 font-mono">{{ $item->kode }}</div>
                            <div class="text-xs text-zinc-500 dark:text-zinc-400">
                                Pengaju: {{ $item->pengaju?->nama ?? '-' }} &bull; Tujuan Gudang: {{ $item->gudang?->nama ?? 'Sentral' }}
                            </div>
                            <div class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5 tabular-nums">{{ $item->detail->count() }} komoditas barang diajukan</div>
                        </div>
                        <div class="text-right">
                            <flux:badge size="xs" color="amber">Menunggu Karu</flux:badge>
                            <div class="text-[11px] text-zinc-400 font-mono tabular-nums mt-0.5">{{ $item->dibuat_pada?->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500">
                        Tidak ada antrean amprah barang yang menunggu persetujuan Karu
                    </div>
                @endforelse
            </div>
        </flux:card>

        {{-- Panel Kanan: Permohonan Pinjam Aset Ruangan --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between pb-2 border-b border-zinc-100 dark:border-zinc-800">
                <div class="flex items-center gap-2">
                    <flux:icon name="arrows-right-left" class="size-4 text-zinc-400" />
                    <flux:heading size="md" class="font-medium">Permohonan Pinjam Alat Ruangan</flux:heading>
                </div>
                <a href="/kepala-unit/approval-peminjaman" wire:navigate class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                    Buka pinjaman &rarr;
                </a>
            </div>

            <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                @forelse ($antreanPinjam as $pinjam)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-zinc-100 font-mono">{{ $pinjam->kode }}</div>
                            <div class="text-xs text-zinc-500 dark:text-zinc-400">
                                Peminjam: {{ $pinjam->unitPeminjam?->nama ?? '-' }} &bull; Pemohon: {{ $pinjam->pengaju?->nama ?? '-' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <flux:badge size="xs" color="blue">Diajukan</flux:badge>
                            <div class="text-[11px] text-zinc-400 font-mono tabular-nums mt-0.5">{{ $pinjam->tanggal_pinjam?->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500">
                        Tidak ada permohonan pinjam alat ruangan yang aktif
                    </div>
                @endforelse
            </div>
        </flux:card>
    </div>

    {{-- Akses Cepat Operasional --}}
    <flux:card class="space-y-4 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
        <flux:heading size="md" class="font-medium">Pintasan Wewenang Kepala Ruangan</flux:heading>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <a href="/kepala-unit/approval-permintaan" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="clipboard-document-check" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Approval Amprah</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Otorisasi Meja 1 Karu</div>
                </div>
            </a>
            <a href="/kepala-unit/approval-peminjaman" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="key" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Izin Pinjam Aset</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Persetujuan pinjam fasilitas</div>
                </div>
            </a>
            <a href="/kepala-unit/stok-ruangan" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="cube" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Persediaan Ruangan</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Stok lokal BHP &amp; aset</div>
                </div>
            </a>
            <a href="/kepala-unit/lapor-servis" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="wrench" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Lapor Servis</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Pemeliharaan alat rusak</div>
                </div>
            </a>
        </div>
    </flux:card>
</div>
