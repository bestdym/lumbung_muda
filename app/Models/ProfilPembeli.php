<?php

namespace App\Models;

use App\Enums\JenisPembeli;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfilPembeli extends Model
{
    protected $table = 'profil_pembeli';

    protected $fillable = ['jenis', 'nama_usaha', 'alamat'];

    protected function casts(): array
    {
        return ['jenis' => JenisPembeli::class];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
