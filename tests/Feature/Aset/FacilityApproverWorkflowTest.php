<?php

namespace Tests\Feature\Aset;

use App\Enums\Aset\StatusAset;
use App\Livewire\Aset\ApprovalPeminjamanIndex;
use App\Livewire\Aset\PeminjamanAsetIndex;
use App\Livewire\Aset\PengalihanAsetIndex;
use App\Livewire\Distribusi\ApprovalPermintaanIndex;
use App\Livewire\Master\UnitIndex;
use App\Models\Aset\Aset;
use App\Models\Aset\PermintaanPeminjaman;
use App\Models\Distribusi\PermintaanDistribusi;
use App\Models\Master\Barang;
use App\Models\Master\Gudang;
use App\Models\Master\Unit;
use App\Models\Pengadaan\PermintaanPengadaan;
use App\Models\Persediaan\StokBatch;
use App\Models\User;
use App\Services\Aset\PengalihanAsetService;
use App\Services\Notifikasi\PenerimaResolver;
use App\Services\Persediaan\PengalihanBarangService;
use App\Support\Auth\FacilityApprover;
use App\Support\Auth\PengalihanAccess;
use App\Support\Generator\CodeGenerator;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use InvalidArgumentException;
use Livewire\Livewire;
use Tests\TestCase;

class FacilityApproverWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    protected Unit $unitIgd;
    protected Unit $unitIpsrs;
    protected Unit $unitDireksi;
    protected Barang $barangAset;

    protected function setUp(): void
    {
        parent::setUp();

        $this->unitIgd = Unit::where('kode', 'IGD')->firstOrFail();
        $this->unitIpsrs = Unit::where('kode', 'IPSRS')->firstOrFail();
        $this->unitDireksi = Unit::where('kode', 'DIREKSI')->firstOrFail();
        $this->barangAset = Barang::where('tipe', 'ASET')->where('status', 'AKTIF')->firstOrFail();
    }

    public function test_unit_without_active_approver_is_excluded_and_blocked_for_asset_loan(): void
    {
        $asetDireksi = Aset::create([
            'barang_id'         => $this->barangAset->id,
            'unit_id'           => $this->unitDireksi->id,
            'kode_aset'         => 'AST-NOAPP-' . uniqid(),
            'nomor_seri'        => 'SN-NOAPP-1',
            'tanggal_perolehan' => now()->toDateString(),
            'nilai_perolehan'   => 1000000,
            'kondisi'           => 'BAIK',
            'status'            => StatusAset::Tersedia->value,
        ]);

        $karuIgd = User::where('username', 'kepalaunit')->firstOrFail();
        $this->actingAs($karuIgd);

        // 1. DIREKSI tidak boleh muncul sebagai penyedia peminjaman
        $component = Livewire::test(PeminjamanAsetIndex::class)
            ->set('selected_barang_id', $this->barangAset->id);

        $providers = $component->instance()->getPenyediaAsetList();
        $this->assertFalse(
            collect($providers)->contains(fn ($p) => $p['key'] === "RUANGAN_{$this->unitDireksi->id}"),
            'Unit tanpa kepala_unit/kepala_teknisi aktif tidak boleh muncul sebagai penyedia pinjaman.'
        );

        // 2. Pengajuan langsung via Web ditolak validasi
        Livewire::test(PeminjamanAsetIndex::class)
            ->set('selected_barang_id', $this->barangAset->id)
            ->set('selected_penyedia_key', "RUANGAN_{$this->unitDireksi->id}")
            ->set('tipe_penyedia', 'RUANGAN')
            ->set('unit_penyedia_id', $this->unitDireksi->id)
            ->set('quantity', 1)
            ->set('tanggal_pinjam', now()->toDateString())
            ->set('tanggal_kembali_rencana', now()->addDays(3)->toDateString())
            ->set('keperluan', 'Uji guard approver')
            ->call('savePinjam')
            ->assertHasErrors(['selected_penyedia_key']);

        // 3. Pengajuan langsung via API ditolak 422
        $this->postJson('/api/v1/aset/peminjaman', [
            'aset_id'                 => $asetDireksi->id,
            'tanggal_pinjam'          => now()->toDateString(),
            'tanggal_kembali_rencana' => now()->addDays(3)->toDateString(),
            'keperluan'               => 'Uji guard approver API',
        ])->assertStatus(422);
    }

    public function test_unit_without_active_approver_is_blocked_for_asset_transfer(): void
    {
        $asetDireksi = Aset::create([
            'barang_id'         => $this->barangAset->id,
            'unit_id'           => $this->unitDireksi->id,
            'kode_aset'         => 'AST-NOAPP-TRF-' . uniqid(),
            'nomor_seri'        => 'SN-NOAPP-TRF',
            'tanggal_perolehan' => now()->toDateString(),
            'nilai_perolehan'   => 1000000,
            'kondisi'           => 'BAIK',
            'status'            => StatusAset::Tersedia->value,
        ]);

        $karuIgd = User::where('username', 'kepalaunit')->firstOrFail();
        $this->actingAs($karuIgd);

        $response = $this->getJson('/api/v1/aset/pengalihan/komoditas-tersedia')->assertOk();
        $allProviderKeys = collect($response->json('data'))
            ->flatMap(fn ($item) => collect($item['penyedia'] ?? [])->pluck('key'));
        $this->assertFalse($allProviderKeys->contains("RUANGAN_{$this->unitDireksi->id}"));

        $this->expectException(InvalidArgumentException::class);
        app(PengalihanAsetService::class)->ajukanPengalihan([
            'tipe_asal'          => 'RUANGAN',
            'unit_asal_id'       => $this->unitDireksi->id,
            'tipe_tujuan'        => 'RUANGAN',
            'unit_tujuan_id'     => $this->unitIgd->id,
            'tanggal_pengalihan' => now()->toDateString(),
            'alasan'             => 'Uji blokir unit tanpa approver',
            'diajukan_oleh'      => $karuIgd->id,
            'aset_ids'           => [$asetDireksi->id],
        ]);
    }

    public function test_kepala_teknisi_ipsrs_can_approve_asset_transfer_amprah_and_pr_and_receive_notifications(): void
    {
        $karuIpsrs = User::where('username', 'karu_ipsrs')->firstOrFail();
        $karuIgd = User::where('username', 'kepalaunit')->firstOrFail();
        $gudang = Gudang::where('status', 'AKTIF')->firstOrFail();

        // 1. Notifikasi pimpinan unit mencakup kepala_teknisi
        $this->assertContains($karuIpsrs->id, app(PenerimaResolver::class)->karuUnit($this->unitIpsrs->id));

        // 2. Pengalihan aset dari IPSRS dapat diotorisasi oleh karu_ipsrs
        $asetIpsrs = Aset::create([
            'barang_id'         => $this->barangAset->id,
            'unit_id'           => $this->unitIpsrs->id,
            'kode_aset'         => 'AST-IPSRS-' . uniqid(),
            'nomor_seri'        => 'SN-IPSRS-1',
            'tanggal_perolehan' => now()->toDateString(),
            'nilai_perolehan'   => 1500000,
            'kondisi'           => 'BAIK',
            'status'            => StatusAset::Tersedia->value,
        ]);

        $transfer = app(PengalihanAsetService::class)->ajukanPengalihan([
            'tipe_asal'          => 'RUANGAN',
            'unit_asal_id'       => $this->unitIpsrs->id,
            'tipe_tujuan'        => 'RUANGAN',
            'unit_tujuan_id'     => $this->unitIgd->id,
            'tanggal_pengalihan' => now()->toDateString(),
            'alasan'             => 'Relokasi aset dari IPSRS ke IGD',
            'diajukan_oleh'      => $karuIgd->id,
            'aset_ids'           => [$asetIpsrs->id],
        ]);

        $this->assertTrue(PengalihanAccess::boleh($karuIpsrs, $transfer, 'otorisasi', PengalihanAccess::ENTITAS_ASET));

        $this->actingAs($karuIpsrs);
        Livewire::test(PengalihanAsetIndex::class)
            ->call('openApprovalModal', $transfer->id, 'APPROVE')
            ->call('executeApproval')
            ->assertOk();
        $this->assertSame('DISETUJUI', $transfer->fresh()->status);

        // 3. Approval Amprah Meja 1 (Web & API) dari unit IPSRS dapat disetujui karu_ipsrs
        $amprahWeb = PermintaanDistribusi::create([
            'kode'               => CodeGenerator::generate('REQ', PermintaanDistribusi::class, 'kode', 'Ym', 3),
            'unit_id'            => $this->unitIpsrs->id,
            'gudang_id'          => $gudang->id,
            'tanggal_permintaan' => now()->toDateString(),
            'urgensi'            => 'REGULER',
            'status'             => 'DIAJUKAN',
            'diajukan_oleh'      => User::where('username', 'teknisi')->value('id') ?? $karuIgd->id,
        ]);

        Livewire::test(ApprovalPermintaanIndex::class)
            ->call('approveKaru', $amprahWeb->id)
            ->assertOk();
        $this->assertSame('DISETUJUI_KARU', $amprahWeb->fresh()->status);

        $amprahApi = PermintaanDistribusi::create([
            'kode'               => CodeGenerator::generate('REQ', PermintaanDistribusi::class, 'kode', 'Ym', 3),
            'unit_id'            => $this->unitIpsrs->id,
            'gudang_id'          => $gudang->id,
            'tanggal_permintaan' => now()->toDateString(),
            'urgensi'            => 'REGULER',
            'status'             => 'DIAJUKAN',
            'diajukan_oleh'      => User::where('username', 'teknisi')->value('id') ?? $karuIgd->id,
        ]);

        $this->postJson("/api/v1/approval/amprah/{$amprahApi->id}", ['aksi' => 'setujui'])
            ->assertOk();
        $this->assertSame('DISETUJUI_KARU', $amprahApi->fresh()->status);

        // 4. Approval PR via API mobile dari unit IPSRS dapat disetujui karu_ipsrs
        $prIpsrs = PermintaanPengadaan::create([
            'kode'               => CodeGenerator::generatePr(),
            'unit_id'            => $this->unitIpsrs->id,
            'diajukan_oleh'      => User::where('username', 'teknisi')->value('id') ?? $karuIgd->id,
            'tanggal_permintaan' => now()->toDateString(),
            'urgensi'            => 'REGULER',
            'status'             => 'DIAJUKAN',
        ]);

        $this->postJson("/api/v1/approval/pr/{$prIpsrs->id}", ['aksi' => 'setujui'])
            ->assertOk();
        $this->assertSame('DITERUSKAN_KE_PENGADAAN', $prIpsrs->fresh()->status);
    }

    public function test_warehouse_without_active_kepala_gudang_is_blocked_for_goods_transfer(): void
    {
        $gudangTanpaKagud = Gudang::create([
            'kode'   => 'GUD-NOAPP-' . uniqid(),
            'nama'   => 'Gudang Uji Tanpa Approver',
            'jenis'  => 'TRANSIT',
            'status' => 'AKTIF',
        ]);
        $gudangTujuan = Gudang::where('status', 'AKTIF')->where('id', '!=', $gudangTanpaKagud->id)->firstOrFail();
        $barangBhp = Barang::where('tipe', 'HABIS_PAKAI')->where('status', 'AKTIF')->firstOrFail();
        $batch = StokBatch::create([
            'barang_id'           => $barangBhp->id,
            'gudang_id'           => $gudangTanpaKagud->id,
            'nomor_batch'         => 'BAT-NOAPP-' . uniqid(),
            'tanggal_kedaluwarsa' => now()->addYear()->toDateString(),
            'jumlah'              => 10,
            'harga_satuan'        => 10000,
            'status'              => 'AKTIF',
        ]);

        $admin = User::where('username', 'superadmin')->firstOrFail();

        $this->expectException(InvalidArgumentException::class);
        app(PengalihanBarangService::class)->ajukanPengalihan([
            'tipe_asal'          => 'GUDANG',
            'gudang_asal_id'     => $gudangTanpaKagud->id,
            'tipe_tujuan'        => 'GUDANG',
            'gudang_tujuan_id'   => $gudangTujuan->id,
            'tanggal_pengalihan' => now()->toDateString(),
            'alasan'             => 'Uji blokir gudang tanpa kepala gudang',
            'diajukan_oleh'      => $admin->id,
            'items'              => [
                ['barang_id' => $barangBhp->id, 'stok_batch_id' => $batch->id, 'jumlah' => 2],
            ],
        ]);
    }

    public function test_unit_index_and_approval_modal_show_approver_and_read_only_indicators(): void
    {
        $admin = User::where('username', 'superadmin')->firstOrFail();
        $this->actingAs($admin);

        $this->assertFalse(FacilityApprover::unitHasApprover($this->unitDireksi->id));
        $this->assertTrue(FacilityApprover::unitHasApprover($this->unitIpsrs->id));

        Livewire::test(UnitIndex::class)
            ->assertOk()
            ->assertSee('Tanpa Approver');

        $manajemen = User::where('username', 'manajemen')->firstOrFail();
        $pinj = PermintaanPeminjaman::create([
            'kode'                    => CodeGenerator::generatePinj(),
            'tipe_penyedia'           => 'RUANGAN',
            'unit_penyedia_id'        => $this->unitIgd->id,
            'unit_id'                 => $this->unitIpsrs->id,
            'diajukan_oleh'           => User::where('username', 'karu_ipsrs')->value('id'),
            'tanggal_pinjam'          => now()->toDateString(),
            'tanggal_kembali_rencana' => now()->addDays(2)->toDateString(),
            'keperluan'               => 'Uji info read only',
            'status'                  => 'DIAJUKAN',
        ]);

        $this->actingAs($manajemen);
        Livewire::test(ApprovalPeminjamanIndex::class)
            ->call('showDetail', $pinj->id)
            ->assertSee('Kepala Unit:')
            ->assertSee('dr. Pratama, Sp.EM')
            ->assertSee('Mode lihat saja')
            ->assertDontSee('Setujui Permintaan');

        $karuIpsrs = User::where('username', 'karu_ipsrs')->firstOrFail();
        $this->actingAs($karuIpsrs);
        Livewire::test(PeminjamanAsetIndex::class)
            ->call('openDetail', $pinj->id)
            ->assertSee('Kepala Unit:')
            ->assertSee('dr. Pratama, Sp.EM');
    }
}
