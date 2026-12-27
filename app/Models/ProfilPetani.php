<?php

namespace App\Models;

use App\Enums\JenisUsahaTani;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfilPetani extends Model
{
    protected $table = 'profil_petani';

    protected $fillable = ['desa_id', 'jenis_usaha', 'hasil_utama'];

    protected function casts(): array
    {
        return ['jenis_usaha' => JenisUsahaTani::class];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class);
    }
}
