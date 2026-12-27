<?php

namespace App\Http\Requests;

use App\Enums\JenisPembeli;
use App\Enums\JenisUsahaTani;
use App\Enums\Peran;
use Illuminate\Validation\Rule;

/** Aturan isian profil yang dipakai saat mendaftar dan saat mengubah profil. */
class AturanProfil
{
    /** @return array<string, mixed> */
    public static function untuk(Peran $peran): array
    {
        return match ($peran) {
            Peran::Petani => [
                'desa_id' => ['required', 'integer', 'exists:desa,id'],
                'jenis_usaha' => ['required', Rule::enum(JenisUsahaTani::class)],
                'hasil_utama' => ['required', 'string', 'max:150'],
            ],
            Peran::Pembeli => [
                'jenis' => ['required', Rule::enum(JenisPembeli::class)],
                'nama_usaha' => ['nullable', 'string', 'max:100'],
                'alamat' => ['required', 'string', 'max:255'],
            ],
            Peran::Admin => [],
        };
    }
}
