<?php

namespace App\Actions;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class UbahStatusAkun
{
    /** Status asal yang diperbolehkan untuk setiap status tujuan. */
    private const ASAL = [
        'aktif' => [StatusAkun::Menunggu, StatusAkun::Ditolak, StatusAkun::Nonaktif],
        'ditolak' => [StatusAkun::Menunggu],
        'nonaktif' => [StatusAkun::Aktif],
    ];

    public function jalankan(User $admin, User $user, StatusAkun $tujuan, ?string $alasan = null): User
    {
        if ($user->peran === Peran::Admin) {
            throw ValidationException::withMessages(['status' => 'Status akun admin tidak bisa diubah dari sini.']);
        }

        if (! in_array($user->status, self::ASAL[$tujuan->value] ?? [], true)) {
            throw ValidationException::withMessages([
                'status' => "Akun berstatus \"{$user->status->label()}\" tidak bisa diubah menjadi \"{$tujuan->label()}\".",
            ]);
        }

        $user->status = $tujuan;
        $user->alasan_status = $tujuan === StatusAkun::Aktif ? null : $alasan;
        $user->diperiksa_oleh = $admin->id;
        $user->diperiksa_pada = now();
        $user->save();

        return $user;
    }
}
