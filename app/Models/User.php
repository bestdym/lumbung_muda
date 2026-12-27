<?php

namespace App\Models;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Peran dan status sengaja tidak ada di sini, supaya tidak bisa diisi dari formulir.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'no_hp',
        'password',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'peran' => Peran::class,
            'status' => StatusAkun::class,
            'diperiksa_pada' => 'datetime',
        ];
    }

    /** Ubah 0812..., +62812..., atau 62812... menjadi 62812... */
    public static function rapikanNoHp(string $noHp): string
    {
        $angka = preg_replace('/\D/', '', $noHp);

        return match (true) {
            str_starts_with($angka, '62') => $angka,
            str_starts_with($angka, '0') => '62'.substr($angka, 1),
            str_starts_with($angka, '8') => '62'.$angka,
            default => $angka,
        };
    }

    /** Bentuk yang biasa dibaca orang: 0812-3456-7890. */
    public function noHpTampil(): string
    {
        return rtrim(chunk_split('0'.substr($this->no_hp, 2), 4, '-'), '-');
    }

    public function profilPetani(): HasOne
    {
        return $this->hasOne(ProfilPetani::class);
    }

    public function profilPembeli(): HasOne
    {
        return $this->hasOne(ProfilPembeli::class);
    }

    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(self::class, 'diperiksa_oleh');
    }

    public function aktif(): bool
    {
        return $this->status === StatusAkun::Aktif;
    }
}
