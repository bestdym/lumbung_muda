<?php

namespace App\Actions;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PerbaruiProfil
{
    /**
     * @param  array{name: string}  $akun
     * @param  array<string, mixed>  $profil
     */
    public function jalankan(User $user, array $akun, array $profil): User
    {
        return DB::transaction(function () use ($user, $akun, $profil) {
            $user->fill($akun);

            // Petani yang ditolak otomatis diajukan lagi setelah memperbaiki profilnya.
            if ($user->status === StatusAkun::Ditolak) {
                $user->status = StatusAkun::Menunggu;
                $user->alasan_status = null;
            }

            $user->save();

            match ($user->peran) {
                Peran::Petani => $user->profilPetani->update($profil),
                Peran::Pembeli => $user->profilPembeli->update($profil),
                Peran::Admin => null,
            };

            return $user;
        });
    }
}
