<div class="space-y-6">
    {{-- Header & Quick Navigation Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <flux:heading size="xl" level="1" class="font-semibold tracking-tight">Pusat Kendali Eksekutif &amp; Manajemen Direksi</flux:heading>
            <flux:subheading class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                Ringkasan valuasi persediaan, serapan pagu belanja, kelaikan sarana IPSRS, dan kepatuhan audit
            </flux:subheading>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:button href="/manajemen/realisasi-anggaran" wire:navigate variant="outline" size="sm" icon="banknotes">
                Pagu Anggaran
            </flux:button>
            <flux:button href="/manajemen/master-rekanan" wire:navigate variant="outline" size="sm" icon="building-storefront">
                Evaluasi Rekanan
            </flux:button>
            <flux:button href="/manajemen/audit-trail" wire:navigate variant="outline" size="sm" icon="shield-check">
                Audit Trail
            </flux:button>
        </div>
    </div>

    {{-- 4 Kartu KPI Makro Eksekutif --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- KPI 1: Valuasi Persediaan Fisik --}}
        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Valuasi persediaan</div>
            <div class="text-xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                Rp {{ number_format($valuasiPersediaan, 0, ',', '.') }}
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Nilai aset barang aktif di rak gudang</div>
        </flux:card>

        {{-- KPI 2: Serapan Pagu Belanja (Moment Utama) --}}
        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between text-zinc-500 dark:text-zinc-400">
                <span class="text-xs font-medium">Serapan pagu TA 2026</span>
                <span class="text-xs font-medium font-mono tabular-nums {{ $serapanPersen > 75 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400' }}">{{ $serapanPersen }}%</span>
            </div>
            <div class="w-full bg-zinc-100 dark:bg-zinc-800 rounded-full h-2 overflow-hidden">
                <div class="h-2 rounded-full {{ $serapanPersen > 75 ? 'bg-amber-500' : 'bg-blue-600' }}" style="width: {{ min(100, $serapanPersen) }}%"></div>
            </div>
            <div class="text-[11px] text-zinc-500 dark:text-zinc-400 flex justify-between font-mono tabular-nums">
                <span>Beban: Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</span>
                <span>Pagu: Rp {{ number_format($totalPagu, 0, ',', '.') }}</span>
            </div>
            <div class="text-[11px] text-zinc-500 dark:text-zinc-400 flex justify-between pt-1 border-t border-zinc-100 dark:border-zinc-800 font-mono tabular-nums">
                <span>Amprah: Rp {{ number_format($totalDistribusi ?? 0, 0, ',', '.') }}</span>
                <span>Sparepart: Rp {{ number_format($totalSparepart ?? 0, 0, ',', '.') }}</span>
            </div>
        </flux:card>

        {{-- KPI 3: Indeks Kelaikan Sarana IPSRS --}}
        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between text-zinc-500 dark:text-zinc-400">
                <span class="text-xs font-medium">Kelaikan sarana IPSRS</span>
                <span class="text-xs font-medium font-mono tabular-nums text-zinc-700 dark:text-zinc-300">{{ $indeksKelaikan }}%</span>
            </div>
            <div class="text-xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $asetBaik }} / {{ $totalAset }} aset baik
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Kondisi fisik sarana rumah sakit</div>
        </flux:card>

        {{-- KPI 4: Tata Kelola & Closing Rate Audit --}}
        <flux:card class="space-y-2 p-5 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between text-zinc-500 dark:text-zinc-400">
                <span class="text-xs font-medium">Closing rate CAPA</span>
                <span class="text-xs font-medium font-mono tabular-nums text-emerald-600 dark:text-emerald-400">{{ $closingRate }}%</span>
            </div>
            <div class="text-xl font-medium font-mono text-zinc-900 dark:text-zinc-100 tabular-nums">
                {{ $closedTemuan }} / {{ $totalTemuan }} kasus selesai
            </div>
            <div class="text-xs text-zinc-500 dark:text-zinc-400">Tingkat kepatuhan tindak lanjut SPI</div>
        </flux:card>
    </div>

    {{-- Early Warning Panels (Papan Peringatan Dini) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Panel 1: Batch Persediaan Menjelang Kedaluwarsa --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <flux:heading size="base" class="font-medium">Peringatan Kedaluwarsa Kritis (&le; 90 Hari)</flux:heading>
                    <flux:subheading class="text-xs text-zinc-500 dark:text-zinc-400">Potensi risiko kedaluwarsa persediaan di rak gudang</flux:subheading>
                </div>
                <flux:badge size="sm" :color="$batchKritis->count() > 0 ? 'amber' : 'emerald'" class="tabular-nums">
                    {{ $batchKritis->count() }} batch
                </flux:badge>
            </div>

            <div tabindex="0" role="region" aria-label="Tabel batch persediaan menjelang kedaluwarsa" class="overflow-x-auto max-h-72 rounded-lg border border-zinc-200/80 dark:border-zinc-800">
                <table class="w-full text-xs text-left border-separate border-spacing-0">
                    <thead class="sticky top-0 z-10 bg-zinc-50 dark:bg-zinc-900 text-zinc-500 dark:text-zinc-400">
                        <tr>
                            <th scope="col" class="py-2 px-3 font-medium border-b border-zinc-200 dark:border-zinc-700">Barang</th>
                            <th scope="col" class="py-2 px-3 font-medium border-b border-zinc-200 dark:border-zinc-700">Batch</th>
                            <th scope="col" class="py-2 px-3 text-center font-medium border-b border-zinc-200 dark:border-zinc-700">Kedaluwarsa</th>
                            <th scope="col" class="py-2 px-3 text-right font-medium border-b border-zinc-200 dark:border-zinc-700">Saldo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse ($batchKritis as $b)
                            <tr>
                                <td class="py-2 px-3 font-medium text-zinc-900 dark:text-zinc-100">{{ $b->barang?->nama ?? '-' }}</td>
                                <td class="py-2 px-3 font-mono text-zinc-600 dark:text-zinc-400">{{ $b->nomor_batch }}</td>
                                <td class="py-2 px-3 text-center font-mono tabular-nums text-rose-600 dark:text-rose-400 font-medium">
                                    {{ $b->tanggal_kedaluwarsa ? $b->tanggal_kedaluwarsa->format('d/m/Y') : '-' }}
                                </td>
                                <td class="py-2 px-3 text-right font-mono tabular-nums font-medium">{{ $b->jumlah }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-zinc-500 text-xs">
                                    Tidak ada persediaan yang mendekati batas kedaluwarsa kritis
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-1 text-right">
                <a href="/manajemen/monitoring-fefo" wire:navigate class="text-xs text-blue-600 dark:text-blue-400 hover:underline font-medium inline-flex items-center gap-1">
                    <span>Buka monitoring FEFO lengkap</span>
                    <flux:icon name="arrow-right" class="size-3" />
                </a>
            </div>
        </flux:card>

        {{-- Panel 2: SPK Pemeliharaan IPSRS Prioritas CITO / Tinggi --}}
        <flux:card class="space-y-4 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <flux:heading size="base" class="font-medium">Servis IPSRS Mendesak (CITO / Tinggi)</flux:heading>
                    <flux:subheading class="text-xs text-zinc-500 dark:text-zinc-400">Sarana ruangan yang membutuhkan penanganan segera</flux:subheading>
                </div>
                <flux:badge size="sm" :color="$spkMendesak->count() > 0 ? 'rose' : 'emerald'" class="tabular-nums">
                    {{ $spkMendesak->count() }} kasus
                </flux:badge>
            </div>

            <div tabindex="0" role="region" aria-label="Tabel servis IPSRS mendesak" class="overflow-x-auto max-h-72 rounded-lg border border-zinc-200/80 dark:border-zinc-800">
                <table class="w-full text-xs text-left border-separate border-spacing-0">
                    <thead class="sticky top-0 z-10 bg-zinc-50 dark:bg-zinc-900 text-zinc-500 dark:text-zinc-400">
                        <tr>
                            <th scope="col" class="py-2 px-3 font-medium border-b border-zinc-200 dark:border-zinc-700">Tiket</th>
                            <th scope="col" class="py-2 px-3 font-medium border-b border-zinc-200 dark:border-zinc-700">Nama Sarana Aset</th>
                            <th scope="col" class="py-2 px-3 font-medium border-b border-zinc-200 dark:border-zinc-700">Ruangan</th>
                            <th scope="col" class="py-2 px-3 text-center font-medium border-b border-zinc-200 dark:border-zinc-700">Prioritas</th>
                            <th scope="col" class="py-2 px-3 text-center font-medium border-b border-zinc-200 dark:border-zinc-700">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse ($spkMendesak as $spk)
                            <tr>
                                <td class="py-2 px-3 font-mono font-medium">{{ $spk->kode }}</td>
                                <td class="py-2 px-3 font-medium text-zinc-900 dark:text-zinc-100">{{ $spk->aset?->nama ?? '-' }}</td>
                                <td class="py-2 px-3 text-zinc-600 dark:text-zinc-400">{{ $spk->unit?->nama ?? '-' }}</td>
                                <td class="py-2 px-3 text-center">
                                    <flux:badge size="xs" :color="$spk->prioritas === 'CITO' ? 'rose' : 'amber'">{{ $spk->prioritas }}</flux:badge>
                                </td>
                                <td class="py-2 px-3 text-center">
                                    <flux:badge size="xs" color="zinc">{{ str_replace('_', ' ', $spk->status) }}</flux:badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-zinc-500 text-xs">
                                    Tidak ada tiket servis prioritas CITO yang tertunda
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-1 text-right">
                <a href="/manajemen/spk" wire:navigate class="text-xs text-blue-600 dark:text-blue-400 hover:underline font-medium inline-flex items-center gap-1">
                    <span>Buka daftar SPK IPSRS</span>
                    <flux:icon name="arrow-right" class="size-3" />
                </a>
            </div>
        </flux:card>
    </div>
</div>
