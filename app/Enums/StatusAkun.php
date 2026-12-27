<?php

namespace App\Enums;

enum StatusAkun: string
{
    case Menunggu = 'menunggu';
    case Aktif = 'aktif';
    case Ditolak = 'ditolak';
    case Nonaktif = 'nonaktif';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu dicek',
            self::Aktif => 'Aktif',
            self::Ditolak => 'Perlu diperbaiki',
            self::Nonaktif => 'Nonaktif',
        };
    }

    public function kelasLencana(): string
    {
        return match ($this) {
            self::Menunggu => 'lencana-padi',
            self::Aktif => 'lencana-daun',
            self::Ditolak, self::Nonaktif => 'lencana-bata',
        };
    }
}
