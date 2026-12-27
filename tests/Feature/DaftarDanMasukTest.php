<?php

namespace Tests\Feature;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\Desa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DaftarDanMasukTest extends TestCase
{
    use RefreshDatabase;

    private function isianPetani(array $ubah = []): array
    {
        $desa = Desa::create(['nama' => 'Sukamaju', 'kecamatan' => 'A', 'kabupaten' => 'B', 'provinsi' => 'C']);

        return [
            'name' => 'Pak Tani', 'no_hp' => '0812-3456-7890',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'desa_id' => $desa->id, 'jenis_usaha' => 'tani', 'hasil_utama' => 'Cabai',
            ...$ubah,
        ];
    }

    private function isianPembeli(): array
    {
        return [
            'name' => 'Bu Warung', 'no_hp' => '+62 812 3456 7890',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'jenis' => 'warung', 'nama_usaha' => '', 'alamat' => 'Jl. Pasar 1',
        ];
    }

    public function test_halaman_depan_untuk_petani_dan_tidak_menawarkan_jual_beli(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Untuk petani dan peternak desa.')
            ->assertDontSeeText('jual')
            ->assertDontSeeText('pembeli');
    }

    public function test_halaman_masuk_menyebut_perangkat(): void
    {
        $this->get('/masuk')->assertSee('Tetap masuk di perangkat ini')->assertDontSee('Tetap masuk di HP ini');
    }

    public function test_ringkasan_petani_aktif_tidak_menjanjikan_fitur_jual(): void
    {
        $this->actingAs(User::factory()->petani()->create())->get('/petani')
            ->assertOk()->assertSee('Akun sudah disetujui')->assertDontSee('jual produk');
    }

    public function test_halaman_umum_terbuka(): void
    {
        foreach (['/', '/daftar/petani', '/masuk'] as $alamat) {
            $this->get($alamat)->assertOk();
        }
    }

    public function test_petani_mendaftar_dan_menunggu_dicek(): void
    {
        $this->post('/daftar/petani', $this->isianPetani())->assertRedirect('/petani');

        $user = User::sole();
        $this->assertSame('6281234567890', $user->no_hp);
        $this->assertSame(Peran::Petani, $user->peran);
        $this->assertSame(StatusAkun::Menunggu, $user->status);
        $this->assertSame('Sukamaju', $user->profilPetani->desa->nama);
        $this->assertAuthenticatedAs($user);
        $this->get('/petani')->assertOk()->assertSee('Akun sedang dicek admin desa');
    }

    public function test_pendaftaran_pembeli_ditutup(): void
    {
        config(['lumbung.pendaftaran_pembeli' => false]);

        $this->get('/daftar')->assertRedirect('/daftar/petani');
        $this->get('/daftar/pembeli')->assertNotFound();
        $this->post('/daftar/pembeli', $this->isianPembeli())->assertNotFound();
        $this->assertSame(0, User::count());
        $this->assertGuest();

        foreach (['/', '/daftar/petani', '/masuk'] as $alamat) {
            $this->get($alamat)->assertOk()->assertDontSee('/daftar/pembeli');
        }
    }

    public function test_pembeli_lama_tetap_bisa_masuk_saat_pendaftaran_ditutup(): void
    {
        config(['lumbung.pendaftaran_pembeli' => false]);
        $user = User::factory()->create();

        $this->post('/masuk', ['no_hp' => $user->no_hp, 'password' => 'password'])->assertRedirect('/pembeli');
        $this->get('/pembeli')->assertOk();
        $this->get('/profil')->assertOk();
    }

    public function test_pendaftaran_pembeli_dibuka(): void
    {
        config(['lumbung.pendaftaran_pembeli' => true]);

        $this->get('/daftar')->assertOk()->assertSee('/daftar/petani')->assertSee('/daftar/pembeli');
        $this->get('/daftar/pembeli')->assertOk();
        $this->get('/')->assertSee('/daftar/pembeli');
        $this->get('/daftar/petani')->assertSee('/daftar/pembeli');
    }

    public function test_pembeli_mendaftar_dan_langsung_aktif_saat_dibuka(): void
    {
        config(['lumbung.pendaftaran_pembeli' => true]);

        $this->post('/daftar/pembeli', $this->isianPembeli())->assertRedirect('/pembeli');

        $this->assertSame(StatusAkun::Aktif, User::sole()->status);
        $this->get('/pembeli')->assertOk();
    }

    public function test_peran_dan_status_tidak_bisa_disisipkan_lewat_formulir(): void
    {
        $this->post('/daftar/petani', $this->isianPetani(['peran' => 'admin', 'status' => 'aktif']));

        $this->assertSame(Peran::Petani, User::sole()->peran);
        $this->assertSame(StatusAkun::Menunggu, User::sole()->status);
    }

    public function test_tidak_ada_halaman_daftar_admin(): void
    {
        $this->get('/daftar/admin')->assertNotFound();
        $this->post('/daftar/admin', $this->isianPetani())->assertNotFound();
    }

    public function test_nomor_sama_dengan_penulisan_berbeda_ditolak(): void
    {
        User::factory()->create(['no_hp' => '6281234567890']);

        $this->post('/daftar/petani', $this->isianPetani())
            ->assertSessionHasErrors(['no_hp' => 'Nomor HP ini sudah terdaftar. Silakan masuk.']);
        $this->assertSame(1, User::count());
    }

    /** @return array<string, array{string}> */
    public static function nomorSalah(): array
    {
        return ['terlalu pendek' => ['0812'], 'telepon rumah' => ['0274123456'], 'bukan angka' => ['abc']];
    }

    #[DataProvider('nomorSalah')]
    public function test_nomor_hp_salah_ditolak(string $nomor): void
    {
        $this->post('/daftar/petani', $this->isianPetani(['no_hp' => $nomor]))->assertSessionHasErrors('no_hp');
    }

    /** @return array<string, array{string}> */
    public static function penulisanNomor(): array
    {
        return [['081234567890'], ['+6281234567890'], ['0812 3456 7890'], ['81234567890']];
    }

    #[DataProvider('penulisanNomor')]
    public function test_masuk_dengan_berbagai_penulisan_nomor(string $nomor): void
    {
        $user = User::factory()->create(['no_hp' => '6281234567890']);

        $this->post('/masuk', ['no_hp' => $nomor, 'password' => 'password'])->assertRedirect('/pembeli');
        $this->assertAuthenticatedAs($user);
    }

    public function test_kata_sandi_salah_ditolak_lalu_dibatasi(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/masuk', ['no_hp' => $user->no_hp, 'password' => 'salah'])
                ->assertSessionHasErrors(['no_hp' => 'Nomor HP atau kata sandi salah.']);
        }

        $this->post('/masuk', ['no_hp' => $user->no_hp, 'password' => 'password'])->assertSessionHasErrors('no_hp');
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_masuk_dan_sesinya_dihentikan(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/pembeli')->assertOk();

        $user->forceFill(['status' => StatusAkun::Nonaktif])->save();

        $this->get('/pembeli')->assertRedirect('/masuk');
        $this->assertGuest();
        $this->post('/masuk', ['no_hp' => $user->no_hp, 'password' => 'password'])->assertSessionHasErrors('no_hp');
        $this->assertGuest();
    }

    public function test_keluar(): void
    {
        $this->actingAs(User::factory()->create())->post('/keluar')->assertRedirect('/');
        $this->assertGuest();
    }
}
