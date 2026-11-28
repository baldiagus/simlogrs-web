<?php

namespace Tests\Feature\Aset;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\Support\CreatesAssetReturnFixture;
use Tests\TestCase;

class AsetKatalogPenyediaApiTest extends TestCase
{
    use DatabaseTransactions, CreatesAssetReturnFixture;

    protected function setUp(): void
    {
        parent::setUp();
        $this->initializeReturnFixture();
    }

    public function test_detail_and_scan_keep_original_provider_after_real_handover(): void
    {
        foreach (['RUANGAN', 'GUDANG'] as $type) {
            $f = $this->fixtureLoan($type);
            Sanctum::actingAs($f['borrower']);
            $provider = $type === 'RUANGAN' ? $f['ownerUnit'] : $f['warehouse'];
            $this->assertDatabaseHas('aset', [
                'id' => $f['asset']->id, 'status' => 'DIPINJAM',
                'unit_id' => $f['borrowerUnit']->id, 'gudang_id' => null, 'lokasi_gudang_id' => null,
            ]);
            $this->assertBothEndpoints($f, [
                'tipe_penyedia' => $type, 'penyedia_id' => $provider->id, 'nama_penyedia' => $provider->nama,
                'unit_id' => $f['borrowerUnit']->id, 'gudang_id' => null, 'status' => 'DIPINJAM',
                'lokasi_tercatat' => $f['borrowerUnit']->nama, 'penanggung_jawab' => $f['borrowerUnit']->nama,
                'peminjaman_aktif.peminjaman_id' => $f['loan']->id,
                'peminjaman_aktif.peminjaman_detail_id' => $f['detail']->id,
                'is_sedang_diajukan' => false,
            ]);
        }
    }

    public function test_available_and_pending_assets_keep_location_based_provider(): void
    {
        foreach (['RUANGAN', 'GUDANG'] as $type) {
            foreach (['SELESAI', 'DIAJUKAN', 'DISETUJUI'] as $status) {
                $f = $this->fixtureLoan($type, false);
                $f['loan']->update(['status' => $status]);
                Sanctum::actingAs($f['borrower']);
                $provider = $type === 'RUANGAN' ? $f['ownerUnit'] : $f['warehouse'];
                $location = $type === 'RUANGAN' ? $provider->nama : $provider->nama . ' (Rak: ' . $f['rack']->nama . ')';
                $this->assertBothEndpoints($f, [
                    'tipe_penyedia' => $type, 'penyedia_id' => $provider->id, 'nama_penyedia' => $provider->nama,
                    'unit_id' => $type === 'RUANGAN' ? $provider->id : null,
                    'gudang_id' => $type === 'GUDANG' ? $provider->id : null,
                    'status' => 'TERSEDIA', 'lokasi_tercatat' => $location, 'penanggung_jawab' => $location,
                    'peminjaman_aktif' => null, 'is_sedang_diajukan' => $status !== 'SELESAI',
                    'status_sirkulasi' => $status === 'SELESAI' ? 'TERSEDIA' : $status,
                ]);
            }
        }
    }

    public function test_borrowed_asset_without_active_transaction_never_infers_provider_from_borrower(): void
    {
        $f = $this->fixtureLoan();
        $f['loan']->update(['status' => 'SELESAI']);
        Sanctum::actingAs($f['borrower']);
        $this->assertBothEndpoints($f, [
            'status' => 'DIPINJAM', 'unit_id' => $f['borrowerUnit']->id,
            'tipe_penyedia' => null, 'penyedia_id' => null, 'nama_penyedia' => '-',
            'lokasi_tercatat' => $f['borrowerUnit']->nama, 'peminjaman_aktif' => null,
        ]);
    }

    private function assertBothEndpoints(array $fixture, array $expected): void
    {
        $responses = [
            $this->getJson('/api/v1/aset/detail/' . $fixture['asset']->id),
            $this->postJson('/api/v1/aset/scan-qr', ['kode_aset' => $fixture['asset']->kode_aset]),
        ];
        foreach ($responses as $response) {
            $response->assertOk()->assertJsonPath('sukses', true);
            foreach ($expected as $path => $value) {
                $response->assertJsonPath('data.' . $path, $value);
            }
        }
    }
}
