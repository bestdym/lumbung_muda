<?php

namespace App\Enums;

enum JenisUsahaTani: string
{
    case Tani = 'tani';
    case Ternak = 'ternak';
    case Keduanya = 'keduanya';

    public function label(): string
    {
        return match ($this) {
            self::Tani => 'Bertani',
            self::Ternak => 'Beternak',
            self::Keduanya => 'Bertani dan beternak',
        };
    }
}
