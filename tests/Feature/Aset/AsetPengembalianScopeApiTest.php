<?php

namespace Tests\Feature\Aset;

use App\Models\Master\Unit;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\Support\CreatesAssetReturnFixture;
use Tests\TestCase;

class AsetPengembalianScopeApiTest extends TestCase
{
    use DatabaseTransactions, CreatesAssetReturnFixture;

    protected function setUp(): void
    {
        parent::setUp();
        $this->initializeReturnFixture();
    }

    public function test_borrower_with_return_permission_cannot_inspect_or_mutate_return(): void
    {
        foreach (['RUANGAN', 'GUDANG'] as $type) {
            $f = $this->fixtureLoan($type);
            Sanctum::actingAs($f['borrower']);
            $this->postJson('/api/v1/aset/kembalikan', $this->returnPayload($f))->assertForbidden();
            $this->assertLoanUnchanged($f);
        }
    }

    public function test_other_unit_with_permission_cannot_inspect_return(): void
    {
        foreach (['RUANGAN', 'GUDANG'] as $type) {
            $f = $this->fixtureLoan($type);
            $other = Unit::create(['kode' => 'other-' . $f['loan']->id, 'nama' => 'Unrelated unit']);
            Sanctum::actingAs($this->fixtureUser($other, null, true));
            $this->postJson('/api/v1/aset/kembalikan', $this->returnPayload($f))->assertForbidden();
            $this->assertLoanUnchanged($f);
        }
    }

    public function test_original_provider_requires_return_permission(): void
    {
        foreach (['RUANGAN', 'GUDANG'] as $type) {
            $f = $this->fixtureLoan($type);
            $ownerWithoutPermission = $this->fixtureUser(
                $type === 'RUANGAN' ? $f['ownerUnit'] : null,
                $type === 'GUDANG' ? $f['warehouse'] : null,
            );
            Sanctum::actingAs($ownerWithoutPermission);
            $this->postJson('/api/v1/aset/kembalikan', $this->returnPayload($f))->assertForbidden();
            $this->assertLoanUnchanged($f);
        }
    }

    public function test_original_provider_with_permission_returns_asset_to_original_location(): void
    {
        foreach (['RUANGAN', 'GUDANG'] as $type) {
            $f = $this->fixtureLoan($type);
            Sanctum::actingAs($f['owner']);
            $this->postJson('/api/v1/aset/kembalikan', $this->returnPayload($f))
                ->assertOk()->assertJsonPath('data.status_transaksi', 'SELESAI');
            $this->assertReturned($f, $type, $f['owner']->id);
        }
    }

    public function test_existing_global_admin_roles_keep_cross_provider_access_without_permission(): void
    {
        foreach (['super_admin', 'admin_logistik'] as $roleName) {
            foreach (['RUANGAN', 'GUDANG'] as $type) {
                $f = $this->fixtureLoan($type);
                $admin = $this->fixtureUser();
                $admin->assignRole(Role::findOrCreate($roleName, 'web'));
                Sanctum::actingAs($admin);
                $this->postJson('/api/v1/aset/kembalikan', $this->returnPayload($f))
                    ->assertOk()->assertJsonPath('data.status_transaksi', 'SELESAI');
                $this->assertReturned($f, $type, $admin->id);
            }
        }
    }

    private function assertLoanUnchanged(array $f): void
    {
        $this->assertDatabaseMissing('pengembalian_peminjaman', ['permintaan_peminjaman_id' => $f['loan']->id]);
        $this->assertDatabaseMissing('pengembalian_peminjaman_detail', ['aset_id' => $f['asset']->id]);
        $this->assertDatabaseHas('permintaan_peminjaman', ['id' => $f['loan']->id, 'status' => 'DIPINJAM']);
        $this->assertDatabaseHas('aset', [
            'id' => $f['asset']->id, 'status' => 'DIPINJAM', 'kondisi' => 'BAIK',
            'unit_id' => $f['borrowerUnit']->id, 'gudang_id' => null, 'lokasi_gudang_id' => null,
        ]);
    }

    private function assertReturned(array $f, string $type, int $inspectorId): void
    {
        $this->assertDatabaseHas('permintaan_peminjaman', ['id' => $f['loan']->id, 'status' => 'SELESAI']);
        $this->assertDatabaseHas('pengembalian_peminjaman', [
            'permintaan_peminjaman_id' => $f['loan']->id, 'diperiksa_oleh' => $inspectorId,
        ]);
        $this->assertDatabaseHas('pengembalian_peminjaman_detail', [
            'permintaan_peminjaman_detail_id' => $f['detail']->id, 'aset_id' => $f['asset']->id, 'kondisi_saat_kembali' => 'BAIK',
        ]);
        $this->assertDatabaseHas('aset', [
            'id' => $f['asset']->id, 'status' => 'TERSEDIA', 'kondisi' => 'BAIK',
            'unit_id' => $type === 'RUANGAN' ? $f['ownerUnit']->id : null,
            'gudang_id' => $type === 'GUDANG' ? $f['warehouse']->id : null,
            'lokasi_gudang_id' => $type === 'GUDANG' ? $f['rack']->id : null,
        ]);
    }
}
