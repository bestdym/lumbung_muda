<?php

namespace App\Enums;

enum Peran: string
{
    case Petani = 'petani';
    case Pembeli = 'pembeli';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Petani => 'Petani/peternak',
            self::Pembeli => 'Pembeli',
            self::Admin => 'Admin',
        };
    }

    /** Nama rute halaman pertama setelah masuk. */
    public function beranda(): string
    {
        return match ($this) {
            self::Petani => 'petani.ringkasan',
            self::Pembeli => 'pembeli.ringkasan',
            self::Admin => 'admin.ringkasan',
        };
    }
}
