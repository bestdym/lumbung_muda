<?php

namespace App\Actions;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DaftarkanPengguna
{
    /**
     * @param  array{name: string, no_hp: string, password: string}  $akun
     * @param  array<string, mixed>  $profil
     */
    public function jalankan(Peran $peran, array $akun, array $profil): User
    {
        if ($peran === Peran::Admin) {
            throw new InvalidArgumentException('Admin tidak bisa mendaftar sendiri.');
        }

        return DB::transaction(function () use ($peran, $akun, $profil) {
            $user = new User($akun);
            $user->peran = $peran;
            $user->status = $peran === Peran::Petani ? StatusAkun::Menunggu : StatusAkun::Aktif;
            $user->save();

            $peran === Peran::Petani
                ? $user->profilPetani()->create($profil)
                : $user->profilPembeli()->create($profil);

            return $user;
        });
    }
}
