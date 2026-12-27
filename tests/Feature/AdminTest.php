<?php

namespace Tests\Feature;

use App\Enums\StatusAkun;
use App\Models\Desa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_hanya_admin_yang_bisa_membuka_panel(): void
    {
        $sasaran = User::factory()->petani(StatusAkun::Menunggu)->create();
        $halaman = ['/admin', '/admin/pengguna', "/admin/pengguna/{$sasaran->id}", '/admin/desa'];

        foreach ($halaman as $alamat) {
            $this->get($alamat)->assertRedirect('/masuk');
        }

        foreach ([$sasaran, User::factory()->create()] as $user) {
            foreach ($halaman as $alamat) {
                $this->actingAs($user)->get($alamat)->assertForbidden();
            }
            $this->post("/admin/pengguna/{$sasaran->id}/status", ['status' => 'aktif'])->assertForbidden();
            $this->post("/admin/pengguna/{$sasaran->id}/sandi")->assertForbidden();
            $this->post('/admin/desa', ['nama' => 'X'])->assertForbidden();
        }

        $this->assertSame(StatusAkun::Menunggu, $sasaran->refresh()->status);

        foreach ($halaman as $alamat) {
            $this->actingAs($this->admin)->get($alamat)->assertOk();
        }
    }

    public function test_petani_dan_pembeli_tidak_bisa_saling_membuka_halaman(): void
    {
        $this->actingAs(User::factory()->petani()->create())->get('/pembeli')->assertForbidden();
        $this->actingAs(User::factory()->create())->get('/petani')->assertForbidden();
    }

    public function test_admin_menyetujui_petani(): void
    {
        $petani = User::factory()->petani(StatusAkun::Menunggu)->create();

        $this->actingAs($this->admin)->post("/admin/pengguna/{$petani->id}/status", ['status' => 'aktif'])->assertSessionHasNoErrors();

        $petani->refresh();
        $this->assertSame(StatusAkun::Aktif, $petani->status);
        $this->assertSame($this->admin->id, $petani->diperiksa_oleh);
        $this->assertNotNull($petani->diperiksa_pada);
    }

    public function test_menolak_wajib_memberi_alasan(): void
    {
        $petani = User::factory()->petani(StatusAkun::Menunggu)->create();
        $alamat = "/admin/pengguna/{$petani->id}/status";

        $this->actingAs($this->admin)->post($alamat, ['status' => 'ditolak'])->assertSessionHasErrors('alasan');
        $this->post($alamat, ['status' => 'ditolak', 'alasan' => 'Desa salah'])->assertSessionHasNoErrors();

        $this->assertSame(StatusAkun::Ditolak, $petani->refresh()->status);
        $this->assertSame('Desa salah', $petani->alasan_status);
    }

    public function test_perubahan_status_yang_tidak_masuk_akal_ditolak(): void
    {
        $petani = User::factory()->petani()->create();

        $this->actingAs($this->admin)->post("/admin/pengguna/{$petani->id}/status", ['status' => 'ditolak', 'alasan' => 'x'])->assertSessionHasErrors('status');
        $this->post("/admin/pengguna/{$this->admin->id}/status", ['status' => 'nonaktif', 'alasan' => 'x'])->assertSessionHasErrors('status');
        $this->assertSame(StatusAkun::Aktif, $this->admin->refresh()->status);
    }

    public function test_admin_membuat_kata_sandi_sementara(): void
    {
        $petani = User::factory()->petani()->create();

        $this->actingAs($this->admin)->post("/admin/pengguna/{$petani->id}/sandi");
        $sandi = session('sandi_sementara');

        $this->assertTrue(Hash::check($sandi, $petani->refresh()->password));
        $this->get("/admin/pengguna/{$petani->id}")->assertSee($sandi);
        $this->get("/admin/pengguna/{$petani->id}")->assertDontSee($sandi);

        $lama = $this->admin->password;
        $this->post("/admin/pengguna/{$this->admin->id}/sandi")->assertSessionHasErrors('status');
        $this->assertSame($lama, $this->admin->refresh()->password);
    }

    public function test_cari_dan_saring_pengguna(): void
    {
        User::factory()->petani()->create(['name' => 'Slamet', 'no_hp' => '6281211112222']);
        User::factory()->create(['name' => 'Ratna', 'no_hp' => '6281233334444']);
        $this->actingAs($this->admin);

        $this->get('/admin/pengguna?cari=slam')->assertSee('Slamet')->assertDontSee('Ratna');
        $this->get('/admin/pengguna?cari=0812-3333')->assertSee('Ratna')->assertDontSee('Slamet');
        $this->get('/admin/pengguna?peran=petani&status=aktif')->assertSee('Slamet')->assertDontSee('Ratna');
        $this->get('/admin/pengguna?peran=ngawur&cari[]=x')->assertOk();
    }

    public function test_desa_ditambah_tidak_boleh_ganda_dan_tidak_bisa_dihapus_bila_dipakai(): void
    {
        $desa = ['nama' => 'Sukamaju', 'kecamatan' => 'A', 'kabupaten' => 'B', 'provinsi' => 'C'];
        $this->actingAs($this->admin)->post('/admin/desa', $desa)->assertSessionHasNoErrors();
        $this->post('/admin/desa', $desa)->assertSessionHasErrors('nama');

        $kosong = Desa::sole();
        $this->delete("/admin/desa/{$kosong->id}")->assertSessionHasNoErrors();
        $this->assertModelMissing($kosong);

        $dipakai = User::factory()->petani()->create()->profilPetani->desa;
        $this->delete("/admin/desa/{$dipakai->id}")->assertSessionHasErrors('desa');
        $this->assertModelExists($dipakai);
    }
}
