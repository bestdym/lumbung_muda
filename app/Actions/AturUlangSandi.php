<?php

namespace App\Actions;

use App\Enums\Peran;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AturUlangSandi
{
    /** Ganti kata sandi dengan yang sementara, lalu kembalikan teks aslinya untuk ditampilkan sekali. */
    public function jalankan(User $user): string
    {
        if ($user->peran === Peran::Admin) {
            throw ValidationException::withMessages(['status' => 'Kata sandi admin tidak bisa diatur ulang dari sini.']);
        }

        $sementara = Str::password(10, symbols: false);

        // Token diganti supaya perangkat yang memakai "ingat saya" ikut keluar.
        $user->forceFill(['password' => $sementara, 'remember_token' => Str::random(60)])->save();

        return $sementara;
    }
}
