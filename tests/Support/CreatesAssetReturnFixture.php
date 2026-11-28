<?php

namespace Tests\Support;

use App\Models\Aset\Aset;
use App\Models\Aset\PermintaanPeminjaman;
use App\Models\Aset\PermintaanPeminjamanDetail;
use App\Models\Master\Barang;
use App\Models\Master\Gudang;
use App\Models\Master\KategoriBarang;
use App\Models\Master\LokasiGudang;
use App\Models\Master\SatuanBarang;
use App\Models\Master\Unit;
use App\Models\User;
use App\Services\Aset\PeminjamanAsetService;
use App\Services\Notifikasi\FakePengirimPush;
use App\Services\Notifikasi\PengirimPush;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

trait CreatesAssetReturnFixture
{
    private int $fixtureSequence = 0;

    private function initializeReturnFixture(): void
    {
        Http::preventStrayRequests();
        Mail::fake();
        $this->app->instance(PengirimPush::class, new FakePengirimPush());
        $this->app->make(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (['create', 'update'] as $action) {
            Permission::findOrCreate($action . '_layanan_unit::pengembalian::aset', 'web');
        }
    }

    private function fixtureUser(?Unit $unit = null, ?Gudang $gudang = null, bool $permission = false): User
    {
        $name = 'return-user-' . ++$this->fixtureSequence;
        $user = User::create([
            'nama' => $name, 'username' => $name, 'email' => $name . '@example.test',
            'password' => 'fixture-password', 'status' => 'AKTIF', 'wajib_ganti_password' => false,
            'unit_id' => $unit?->id, 'gudang_id' => $gudang?->id,
        ]);
        if ($permission) {
            $user->givePermissionTo('create_layanan_unit::pengembalian::aset');
        }

        return $user;
    }

    private function fixtureLoan(string $type = 'RUANGAN', bool $handover = true): array
    {
        $code = 'return-fixture-' . ++$this->fixtureSequence;
        $ownerUnit = Unit::create(['kode' => $code . '-owner', 'nama' => 'Original provider ' . $code]);
        $borrowerUnit = Unit::create(['kode' => $code . '-borrower', 'nama' => 'Borrower ' . $code]);
        $warehouse = Gudang::create(['kode' => $code, 'nama' => 'Provider warehouse ' . $code]);
        $rack = LokasiGudang::create(['gudang_id' => $warehouse->id, 'kode' => $code, 'nama' => 'Rack ' . $code, 'status' => 'AKTIF']);
        $category = KategoriBarang::create(['kode' => $code, 'nama' => 'Fixture category']);
        $unit = SatuanBarang::create(['kode' => $code, 'nama' => 'Fixture piece']);
        $item = Barang::create(['kode' => $code, 'nama' => 'Fixture asset ' . $code, 'kategori_id' => $category->id, 'satuan_id' => $unit->id, 'tipe' => 'ASET']);
        $asset = Aset::create([
            'barang_id' => $item->id, 'kode_aset' => $code, 'nomor_seri' => $code . '-serial',
            'tanggal_perolehan' => '2026-01-01', 'nilai_perolehan' => 100000,
            'status' => 'TERSEDIA', 'kondisi' => 'BAIK',
            'unit_id' => $type === 'RUANGAN' ? $ownerUnit->id : null,
            'gudang_id' => $type === 'GUDANG' ? $warehouse->id : null,
            'lokasi_gudang_id' => $type === 'GUDANG' ? $rack->id : null,
        ]);
        $borrower = $this->fixtureUser($borrowerUnit, null, true);
        $owner = $this->fixtureUser($type === 'RUANGAN' ? $ownerUnit : null, $type === 'GUDANG' ? $warehouse : null, true);
        $loan = PermintaanPeminjaman::create([
            'kode' => $code, 'tipe_penyedia' => $type,
            'unit_penyedia_id' => $type === 'RUANGAN' ? $ownerUnit->id : null,
            'gudang_penyedia_id' => $type === 'GUDANG' ? $warehouse->id : null,
            'unit_id' => $borrowerUnit->id, 'diajukan_oleh' => $borrower->id,
            'tanggal_pinjam' => now()->toDateString(), 'tanggal_kembali_rencana' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Physical return regression', 'status' => 'DISETUJUI',
        ]);
        $detail = PermintaanPeminjamanDetail::create([
            'permintaan_peminjaman_id' => $loan->id, 'aset_id' => $asset->id, 'kondisi_saat_pinjam' => 'BAIK',
        ]);
        if ($handover) {
            $this->app->make(PeminjamanAsetService::class)->serahTerimaFisik($loan, $owner);
        }

        return compact('ownerUnit', 'borrowerUnit', 'warehouse', 'rack', 'asset', 'borrower', 'owner', 'loan', 'detail');
    }

    private function returnPayload(array $fixture): array
    {
        return [
            'peminjaman_id' => $fixture['loan']->id,
            'inspeksi' => [[
                'permintaan_peminjaman_detail_id' => $fixture['detail']->id,
                'aset_id' => $fixture['asset']->id, 'kondisi_saat_kembali' => 'BAIK',
                'catatan' => 'Inspected complete and working',
            ]],
            'catatan' => 'Physical return inspection',
        ];
    }
}
