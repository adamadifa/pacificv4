<?php

namespace App\Services;

use App\Models\IzinApprovalConfig;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class IzinApprovalService
{
    public const TYPES = [
        'izinabsen' => ['table' => 'hrd_izinabsen', 'pk' => 'kode_izin', 'label' => 'Izin Absen'],
        'izinkeluar' => ['table' => 'hrd_izinkeluar', 'pk' => 'kode_izin_keluar', 'label' => 'Izin Keluar'],
        'izinpulang' => ['table' => 'hrd_izinpulang', 'pk' => 'kode_izin_pulang', 'label' => 'Izin Pulang'],
        'izinterlambat' => ['table' => 'hrd_izinterlambat', 'pk' => 'kode_izin_terlambat', 'label' => 'Izin Terlambat'],
        'izinsakit' => ['table' => 'hrd_izinsakit', 'pk' => 'kode_izin_sakit', 'label' => 'Izin Sakit'],
        'izincuti' => ['table' => 'hrd_izincuti', 'pk' => 'kode_izin_cuti', 'label' => 'Izin Cuti'],
        'izindinas' => ['table' => 'hrd_izindinas', 'pk' => 'kode_izin_dinas', 'label' => 'Izin Dinas'],
        'izinkoreksi' => ['table' => 'hrd_izinkoreksi', 'pk' => 'kode_izin_koreksi', 'label' => 'Izin Koreksi'],
    ];
    /**
     * Get configured approval role pipeline for an employee's org attributes.
     * Returns null if no dynamic config matches (caller may use legacy fallback).
     */
    public static function getApprovalFlow(?string $kode_dept, ?string $kode_cabang, ?string $kategori_jabatan = '', ?string $kode_jabatan = ''): ?array
    {
        $config = IzinApprovalConfig::where(function ($query) use ($kode_dept) {
            $query->where('kode_dept', $kode_dept)->orWhereNull('kode_dept');
        })
            ->where(function ($query) use ($kode_cabang) {
                $query->where('kode_cabang', $kode_cabang)->orWhereNull('kode_cabang');
            })
            ->where(function ($query) use ($kategori_jabatan) {
                $query->where('kategori_jabatan', $kategori_jabatan)->orWhereNull('kategori_jabatan');
            })
            ->where(function ($query) use ($kode_jabatan) {
                $query->where('kode_jabatan', $kode_jabatan)->orWhereNull('kode_jabatan');
            })
            ->orderByRaw('kode_jabatan DESC, kategori_jabatan DESC, kode_dept DESC, kode_cabang DESC')
            ->first();

        if ($config && !empty($config->roles)) {
            return array_values($config->roles);
        }

        return null;
    }

    /**
     * Get the first role in the pipeline when creating a new izin request.
     */
    public static function getInitialPosisi(?string $kode_dept, ?string $kode_cabang, ?string $kategori_jabatan = '', ?string $kode_jabatan = ''): ?string
    {
        $flow = self::getApprovalFlow($kode_dept, $kode_cabang, $kategori_jabatan, $kode_jabatan);
        return $flow[0] ?? null;
    }

    /**
     * Check whether the given user is allowed to approve the current layer.
     */
    public static function canUserApprove(object $record, User $user): bool
    {
        if (empty($record->posisi_ajuan)) {
            return true;
        }
        if ($user->hasRole('super admin')) {
            return true;
        }
        return $user->hasRole($record->posisi_ajuan);
    }

    /**
     * Advance a dynamic approval layer on an izin table.
     * Returns ['handled' => bool, 'is_final' => bool, 'next_role' => ?string].
     */
    public static function advanceLayer(string $table, string $pkCol, string $pkVal, object $record, User $user, ?string $catatan = null): array
    {
        $kategoriJabatan = $record->kategori_jabatan ?? '';
        $flow = self::getApprovalFlow($record->kode_dept ?? null, $record->kode_cabang ?? null, $kategoriJabatan, $record->kode_jabatan ?? null);

        if ($flow === null) {
            return ['handled' => false, 'is_final' => true, 'next_role' => null];
        }

        $currentRole = $record->posisi_ajuan ?: $flow[0];
        $currentIdx = array_search($currentRole, $flow, true);
        if ($currentIdx === false) {
            $userRole = $user->getRoleNames()->first();
            $currentIdx = array_search($userRole, $flow, true);
        }

        $history = is_string($record->approval_history ?? null)
            ? (json_decode($record->approval_history, true) ?? [])
            : ($record->approval_history ?? []);

        $history[] = [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role' => $currentRole,
            'action' => 'approved',
            'catatan' => $catatan,
            'timestamp' => now()->toDateTimeString(),
        ];

        $isFinal = ($currentIdx === false) || !isset($flow[$currentIdx + 1]);
        $nextRole = $isFinal ? null : $flow[$currentIdx + 1];

        $updateData = [
            'posisi_ajuan' => $nextRole,
            'approval_history' => json_encode($history),
        ];

        if ($isFinal) {
            $updateData['status'] = '1';
            if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'head')) {
                $updateData['head'] = '1';
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'hrd')) {
                $updateData['hrd'] = '1';
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'direktur')) {
                $updateData['direktur'] = '1';
            }
        } else {
            $updateData['status'] = '0';
        }

        DB::table($table)->where($pkCol, $pkVal)->update($updateData);

        return [
            'handled' => true,
            'is_final' => $isFinal,
            'next_role' => $nextRole,
        ];
    }

    /**
     * Cancel / step back approval on an izin table when dynamic config is active.
     */
    public static function cancelLayer(string $table, string $pkCol, string $pkVal, object $record, User $user): bool
    {
        $kategoriJabatan = $record->kategori_jabatan ?? '';
        $flow = self::getApprovalFlow($record->kode_dept ?? null, $record->kode_cabang ?? null, $kategoriJabatan, $record->kode_jabatan ?? null);

        if ($flow === null) {
            return false;
        }

        $history = is_string($record->approval_history ?? null)
            ? (json_decode($record->approval_history, true) ?? [])
            : ($record->approval_history ?? []);

        $history[] = [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role' => $user->getRoleNames()->first(),
            'action' => 'cancelled',
            'timestamp' => now()->toDateTimeString(),
        ];

        $updateData = [
            'status' => '0',
            'posisi_ajuan' => $flow[0],
            'approval_history' => json_encode($history),
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'head')) {
            $updateData['head'] = '0';
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'hrd')) {
            $updateData['hrd'] = '0';
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'direktur')) {
            $updateData['direktur'] = '0';
        }

        DB::table($table)->where($pkCol, $pkVal)->update($updateData);
        return true;
    }

    /**
     * Apply pending filter supporting both dynamic `posisi_ajuan` and legacy `head/hrd/direktur`.
     */
    public static function applyPendingFilter($query, string $table, string $role, array $levelHrd): void
    {
        $query->where(function ($q) use ($table, $role, $levelHrd) {
            $q->where(function ($dyn) use ($table, $role) {
                $dyn->whereNotNull("{$table}.posisi_ajuan")
                    ->where("{$table}.status", '0')
                    ->where("{$table}.posisi_ajuan", $role);
            })->orWhere(function ($leg) use ($table, $role, $levelHrd) {
                $leg->whereNull("{$table}.posisi_ajuan");
                if (in_array($role, $levelHrd)) {
                    $leg->where("{$table}.head", '1')->where("{$table}.hrd", 0);
                } elseif ($role == 'direktur') {
                    $leg->where("{$table}.forward_to_direktur", '1')->where("{$table}.direktur", 0);
                } else {
                    $leg->where("{$table}.head", '0');
                }
            });
        });
    }

    public static function applyListVisibility($query, string $table, string $role): void
    {
        if ($role == 'direktur') {
            $query->where(function ($q) use ($table) {
                $q->where("{$table}.forward_to_direktur", '1')
                    ->orWhere("{$table}.posisi_ajuan", 'direktur')
                    ->orWhereNotNull("{$table}.approval_history");
            });
        }
    }
}
