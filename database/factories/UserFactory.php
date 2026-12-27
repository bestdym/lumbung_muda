<?php

namespace Database\Factories;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\Desa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * Bawaannya pembeli aktif.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'no_hp' => fake()->unique()->numerify('62812########'),
            'password' => static::$password ??= Hash::make('password'),
            'peran' => Peran::Pembeli,
            'status' => StatusAkun::Aktif,
            'remember_token' => Str::random(10),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (User $user) {
            if ($user->peran === Peran::Petani && ! $user->profilPetani()->exists()) {
                $user->profilPetani()->create([
                    'desa_id' => Desa::firstOrCreate(
                        ['nama' => 'Desa Contoh', 'kecamatan' => 'Contoh', 'kabupaten' => 'Kab. Contoh'],
                        ['provinsi' => 'Provinsi Contoh'],
                    )->id,
                    'jenis_usaha' => 'tani',
                    'hasil_utama' => 'Cabai, padi',
                ]);
            }

            if ($user->peran === Peran::Pembeli && ! $user->profilPembeli()->exists()) {
                $user->profilPembeli()->create(['jenis' => 'warung', 'alamat' => 'Jl. Contoh No. 1']);
            }
        });
    }

    public function petani(StatusAkun $status = StatusAkun::Aktif): static
    {
        return $this->state(['peran' => Peran::Petani, 'status' => $status]);
    }

    public function admin(): static
    {
        return $this->state(['peran' => Peran::Admin]);
    }
}
