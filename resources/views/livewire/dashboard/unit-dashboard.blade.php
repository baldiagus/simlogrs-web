<div class="space-y-6">
    {{-- Header Dashboard --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <flux:heading size="xl" level="1" class="font-semibold tracking-tight">Dashboard Petugas / Staf Ruangan</flux:heading>
            <flux:subheading class="text-sm text-zinc-500 dark:text-zinc-400">Pengajuan amprah barang, konfirmasi penerimaan distribusi, dan peminjaman fasilitas</flux:subheading>
        </div>
        <div class="flex items-center gap-2">
            <flux:badge size="sm" color="zinc">Staf Operasional Ruangan</flux:badge>
            <x-ui.status-badge status="AKTIF" />
        </div>
    </div>

    {{-- Grid 4 KPI Metrik Operasional --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Menunggu terima (RCV)</div>
            <div class="text-2xl font-medium font-mono text-blue-600 dark:text-blue-400 tabular-nums">
                {{ $totalAntreanRcv }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Paket SPPB tiba siap konfirmasi</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Amprah berjalan</div>
            <div class="text-2xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $totalAmprahBerjalan }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Dalam proses persetujuan / kirim</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Aset dipinjamkan</div>
            <div class="text-2xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $totalAsetDipinjam }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Unit alat dipakai ruangan lain</div>
        </flux:card>

        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Lapor servis</div>
            <div class="text-2xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $totalLaporServis }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Tiket perbaikan alat aktif</div>
        </flux:card>
    </div>

    {{-- 2 Kolom Panel Operasional --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Panel Kiri: Konfirmasi Penerimaan Distribusi (RCV) --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between pb-2 border-b border-zinc-100 dark:border-zinc-800">
                <div class="flex items-center gap-2">
                    <flux:icon name="inbox" class="size-4 text-zinc-400" />
                    <flux:heading size="md" class="font-medium">Paket Tiba Menunggu Terima (RCV)</flux:heading>
                </div>
                <a href="/petugas-unit/penerimaan-barang" wire:navigate class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                    Konfirmasi RCV &rarr;
                </a>
            </div>

            <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                @forelse ($antreanRcv as $sppb)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-zinc-100 font-mono">{{ $sppb->nomor_sppb ?? ('SPPB-' . $sppb->id) }}</div>
                            <div class="text-xs text-zinc-500 dark:text-zinc-400">
                                Asal: {{ $sppb->gudang?->nama ?? 'Gudang Sentral' }} &bull; Ref Amprah: {{ $sppb->permintaanDistribusi?->kode ?? '-' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <flux:badge size="xs" color="emerald">Tiba / Dikirim</flux:badge>
                            <div class="text-[11px] text-zinc-400 font-mono tabular-nums mt-0.5">{{ $sppb->tanggal_kirim?->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500">
                        Tidak ada pengiriman distribusi yang menunggu konfirmasi penerimaan
                    </div>
                @endforelse
            </div>
        </flux:card>

        {{-- Panel Kanan: Status Amprah Terakhir --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between pb-2 border-b border-zinc-100 dark:border-zinc-800">
                <div class="flex items-center gap-2">
                    <flux:icon name="document-text" class="size-4 text-zinc-400" />
                    <flux:heading size="md" class="font-medium">Permintaan Amprah Berjalan</flux:heading>
                </div>
                <a href="/petugas-unit/permintaan-barang" wire:navigate class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                    Daftar amprah &rarr;
                </a>
            </div>

            <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                @forelse ($amprahBerjalan as $amprah)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-zinc-100 font-mono">{{ $amprah->kode }}</div>
                            <div class="text-xs text-zinc-500 dark:text-zinc-400 tabular-nums">
                                Tujuan: {{ $amprah->gudang?->nama ?? '-' }} &bull; {{ $amprah->detail->count() }} jenis barang
                            </div>
                        </div>
                        <div class="text-right">
                            <flux:badge size="xs" color="blue">{{ str_replace('_', ' ', $amprah->status) }}</flux:badge>
                            <div class="text-[11px] text-zinc-400 font-mono tabular-nums mt-0.5">{{ $amprah->dibuat_pada?->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-zinc-500">
                        Tidak ada permohonan amprah yang sedang berjalan
                    </div>
                @endforelse
            </div>
        </flux:card>
    </div>

    {{-- Akses Cepat Operasional --}}
    <flux:card class="space-y-4 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
        <flux:heading size="md" class="font-medium">Pintasan Kerja Petugas Ruangan</flux:heading>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <a href="/petugas-unit/permintaan-barang" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="plus-circle" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Buat Amprah</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Pengajuan kebutuhan rutin</div>
                </div>
            </a>
            <a href="/petugas-unit/penerimaan-barang" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="inbox-arrow-down" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Konfirmasi Terima</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Terima paket kiriman gudang</div>
                </div>
            </a>
            <a href="/petugas-unit/peminjaman-aset" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="key" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Peminjaman Aset</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Pinjam alat antar ruangan</div>
                </div>
            </a>
            <a href="/petugas-unit/lapor-servis" wire:navigate class="p-4 border border-zinc-200 dark:border-zinc-800 rounded-xl hover:border-blue-500 hover:bg-zinc-50 dark:hover:bg-zinc-800/60 transition-colors flex items-center gap-3 group">
                <flux:icon name="wrench" class="size-5 text-zinc-400 group-hover:text-blue-600 transition-colors shrink-0" />
                <div>
                    <div class="text-xs font-medium text-zinc-900 dark:text-zinc-100">Lapor Kerusakan</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Lapor servis sarana IPSRS</div>
                </div>
            </a>
        </div>
    </flux:card>
</div>
