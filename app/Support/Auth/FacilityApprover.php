<?php

namespace App\Support\Auth;

use App\Models\Master\Gudang;
use App\Models\Master\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Satu sumber kebenaran untuk peran & keberadaan approver aktif pada Unit dan Gudang.
 *
 * - Pimpinan Unit (RUANGAN): role `kepala_unit` atau `kepala_teknisi`.
 * - Pimpinan Gudang (GUDANG): role `kepala_gudang`.
 */
class FacilityApprover
{
    /** @var list<string> */
    public const ROLE_KEPALA_UNIT = ['kepala_unit', 'kepala_teknisi'];

    /** @var list<string> */
    public const ROLE_KEPALA_GUDANG = ['kepala_gudang'];

    /**
     * Terapkan constraint query User agar hanya mencocokkan approver aktif dengan role (& permission opsional) yang sesuai.
     */
    public static function applyApproverConstraint(Builder $query, string $tipe, ?string $permission = null): Builder
    {
        $roles = $tipe === 'GUDANG' ? self::ROLE_KEPALA_GUDANG : self::ROLE_KEPALA_UNIT;

        $query->where('status', 'AKTIF')
            ->whereHas('roles', fn (Builder $r) => $r->whereIn('name', $roles));

        if ($permission) {
            $query->where(function (Builder $p) use ($permission) {
                $p->whereHas('permissions', fn (Builder $dp) => $dp->where('name', $permission))
                  ->orWhereHas('roles.permissions', fn (Builder $rp) => $rp->where('name', $permission));
            });
        }

        return $query;
    }

    /**
     * Periksa apakah unit aktif memiliki minimal 1 approver aktif.
     */
    public static function unitHasApprover(?int $unitId, ?string $permission = null): bool
    {
        if (! $unitId) {
            return false;
        }

        return Unit::whereKey($unitId)
            ->where('status', 'AKTIF')
            ->whereHas('pengguna', fn (Builder $q) => self::applyApproverConstraint($q, 'RUANGAN', $permission))
            ->exists();
    }

    /**
     * Periksa apakah gudang aktif memiliki minimal 1 approver aktif.
     */
    public static function gudangHasApprover(?int $gudangId, ?string $permission = null): bool
    {
        if (! $gudangId) {
            return false;
        }

        return Gudang::whereKey($gudangId)
            ->where('status', 'AKTIF')
            ->whereHas('pengguna', fn (Builder $q) => self::applyApproverConstraint($q, 'GUDANG', $permission))
            ->exists();
    }

    /**
     * Periksa apakah fasilitas penyedia/asal (RUANGAN atau GUDANG) memiliki approver aktif.
     */
    public static function facilityHasApprover(string $tipe, ?int $unitId, ?int $gudangId, ?string $permission = null): bool
    {
        return $tipe === 'GUDANG'
            ? self::gudangHasApprover($gudangId, $permission)
            : self::unitHasApprover($unitId, $permission);
    }

    /**
     * Batasi query Aset agar hanya memuat aset dari unit/gudang aktif yang memiliki approver aktif.
     */
    public static function scopeAsetProviderHasApprover(Builder $asetQuery, ?string $permission = null): Builder
    {
        return $asetQuery->where(function (Builder $loc) use ($permission) {
            $loc->whereHas('unit', function (Builder $u) use ($permission) {
                $u->where('status', 'AKTIF')
                  ->whereHas('pengguna', fn (Builder $q) => self::applyApproverConstraint($q, 'RUANGAN', $permission));
            })->orWhereHas('gudang', function (Builder $g) use ($permission) {
                $g->where('status', 'AKTIF')
                  ->whereHas('pengguna', fn (Builder $q) => self::applyApproverConstraint($q, 'GUDANG', $permission));
            });
        });
    }

    /**
     * Periksa apakah user memiliki role pimpinan fasilitas sesuai tipenya.
     */
    public static function hasLeaderRole(?User $user, string $tipe): bool
    {
        if (! $user) {
            return false;
        }

        return $user->hasRole($tipe === 'GUDANG' ? self::ROLE_KEPALA_GUDANG : self::ROLE_KEPALA_UNIT);
    }

    /**
     * Ambil daftar ID unit aktif yang memiliki approver aktif.
     *
     * @return list<int>
     */
    public static function unitIdsWithApprover(?string $permission = null): array
    {
        return Unit::where('status', 'AKTIF')
            ->whereHas('pengguna', fn (Builder $q) => self::applyApproverConstraint($q, 'RUANGAN', $permission))
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Ambil daftar ID gudang aktif yang memiliki approver aktif.
     *
     * @return list<int>
     */
    public static function gudangIdsWithApprover(?string $permission = null): array
    {
        return Gudang::where('status', 'AKTIF')
            ->whereHas('pengguna', fn (Builder $q) => self::applyApproverConstraint($q, 'GUDANG', $permission))
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Ambil daftar nama approver aktif pada fasilitas penyedia/asal (Kepala Unit / Kepala Teknisi / Kepala Gudang).
     *
     * @return list<string>
     */
    public static function approverNamesForFacility(
        string $tipe,
        ?int $unitId,
        ?int $gudangId,
        ?string $permission = null
    ): array {
        $column = $tipe === 'GUDANG' ? 'gudang_id' : 'unit_id';
        $facilityId = $tipe === 'GUDANG' ? $gudangId : $unitId;

        if (! $facilityId) {
            return [];
        }

        return User::query()
            ->where($column, $facilityId)
            ->tap(fn (Builder $q) => self::applyApproverConstraint($q, $tipe, $permission))
            ->orderBy('nama')
            ->pluck('nama')
            ->values()
            ->all();
    }
}
