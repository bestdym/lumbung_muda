<?php

namespace Tests\Feature;

use App\Enums\StatusAkun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_peran_bisa_membuka_profil(): void
    {
        foreach ([User::factory()->petani(), User::factory(), User::factory()->admin()] as $pabrik) {
            $this->actingAs($pabrik->create())->get('/profil')->assertOk();
        }
    }

    public function test_petani_ditolak_memperbaiki_profil_lalu_menunggu_lagi(): void
    {
        $petani = User::factory()->petani(StatusAkun::Ditolak)->create(['alasan_status' => 'Nama belum lengkap']);
        $this->actingAs($petani)->get('/petani')->assertSee('Nama belum lengkap');

        $this->put('/profil', [
            'name' => 'Budi Santoso', 'desa_id' => $petani->profilPetani->desa_id,
            'jenis_usaha' => 'ternak', 'hasil_utama' => 'Kambing', 'status' => 'aktif',
        ])->assertSessionHasNoErrors();

        $petani->refresh();
        $this->assertSame(StatusAkun::Menunggu, $petani->status);
        $this->assertNull($petani->alasan_status);
        $this->assertSame('Kambing', $petani->profilPetani->hasil_utama);
    }

    public function test_ubah_profil_petani_aktif_tidak_mengubah_status(): void
    {
        $petani = User::factory()->petani()->create();

        $this->actingAs($petani)->put('/profil', [
            'name' => 'Nama Baru', 'desa_id' => $petani->profilPetani->desa_id, 'jenis_usaha' => 'tani', 'hasil_utama' => 'Padi',
        ])->assertSessionHasNoErrors();

        $this->assertSame(StatusAkun::Aktif, $petani->refresh()->status);
    }

    public function test_ganti_kata_sandi_butuh_kata_sandi_sekarang(): void
    {
        $user = User::factory()->create();
        $baru = ['password' => 'sandibaru1', 'password_confirmation' => 'sandibaru1'];

        $this->actingAs($user)->put('/profil/sandi', ['sandi_sekarang' => 'salah', ...$baru])->assertSessionHasErrors('sandi_sekarang');
        $this->put('/profil/sandi', ['sandi_sekarang' => 'password', ...$baru])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('sandibaru1', $user->refresh()->password));
        $this->get('/profil')->assertOk();
    }
}
