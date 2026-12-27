<?php

namespace App\Console\Commands;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class BuatAdmin extends Command
{
    protected $signature = 'admin:buat';

    protected $description = 'Buat akun admin baru';

    public function handle(): int
    {
        $data = [
            'name' => $this->ask('Nama admin'),
            'no_hp' => User::rapikanNoHp((string) $this->ask('Nomor HP (contoh: 081234567890)')),
            'password' => $this->secret('Kata sandi (minimal 10 karakter, tidak tampil saat diketik)'),
            'password_confirmation' => $this->secret('Ulangi kata sandi'),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'regex:/^628\d{7,11}$/', 'unique:users,no_hp'],
            'password' => ['required', 'string', 'min:10', 'max:72', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $pesan) {
                $this->error($pesan);
            }

            return self::FAILURE;
        }

        $admin = new User($validator->safe()->only(['name', 'no_hp', 'password']));
        $admin->peran = Peran::Admin;
        $admin->status = StatusAkun::Aktif;
        $admin->save();

        $this->info("Admin {$admin->name} dibuat. Masuk lewat ".route('masuk'));

        return self::SUCCESS;
    }
}
