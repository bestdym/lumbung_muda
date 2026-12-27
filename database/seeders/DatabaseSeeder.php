<?php

namespace Database\Seeders;

use App\Enums\StatusAkun;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/** Akun contoh untuk mencoba di laptop. Semua kata sandinya: password */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Data contoh hanya boleh dipakai di lingkungan lokal.');
        }

        User::factory()->admin()->create(['name' => 'Admin Contoh', 'no_hp' => '6281200000001']);
        User::factory()->petani()->create(['name' => 'Petani Aktif', 'no_hp' => '6281200000002']);
        User::factory()->petani(StatusAkun::Menunggu)->create(['name' => 'Petani Baru', 'no_hp' => '6281200000003']);
        User::factory()->create(['name' => 'Pembeli Contoh', 'no_hp' => '6281200000004']);
    }
}
