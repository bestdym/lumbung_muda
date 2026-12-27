<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Desa extends Model
{
    protected $table = 'desa';

    protected $fillable = ['nama', 'kecamatan', 'kabupaten', 'provinsi'];

    public function petani(): HasMany
    {
        return $this->hasMany(ProfilPetani::class);
    }

    public function namaLengkap(): string
    {
        return "{$this->nama}, Kec. {$this->kecamatan}, {$this->kabupaten}";
    }
}
