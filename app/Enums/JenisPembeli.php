<?php

namespace App\Enums;

enum JenisPembeli: string
{
    case RumahTangga = 'rumah_tangga';
    case Warung = 'warung';
    case Katering = 'katering';
    case Restoran = 'restoran';
    case Toko = 'toko';
    case Koperasi = 'koperasi';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::RumahTangga => 'Rumah tangga',
            self::Warung => 'Warung makan',
            self::Katering => 'Katering',
            self::Restoran => 'Restoran',
            self::Toko => 'Toko atau pedagang',
            self::Koperasi => 'Koperasi atau BUMDes',
            self::Lainnya => 'Lainnya',
        };
    }
}
