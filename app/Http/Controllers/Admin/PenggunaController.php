<?php

namespace App\Http\Controllers\Admin;

use App\Actions\AturUlangSandi;
use App\Actions\UbahStatusAkun;
use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        // Isian dari alamat web bisa berupa apa saja, jadi selain teks dianggap kosong.
        $teks = fn (string $kunci): string => is_string($request->query($kunci)) ? $request->query($kunci) : '';

        $peran = Peran::tryFrom($teks('peran'));
        $status = StatusAkun::tryFrom($teks('status'));
        $cari = mb_substr(trim($teks('cari')), 0, 100);
        $noHp = strlen(preg_replace('/\D/', '', $cari)) >= 4 ? User::rapikanNoHp($cari) : null;

        $pengguna = User::with(['profilPetani.desa', 'profilPembeli'])
            ->where('peran', '!=', Peran::Admin)
            ->when($peran, fn ($q) => $q->where('peran', $peran))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->whereLike('name', "%{$cari}%")
                ->when($noHp, fn ($q) => $q->orWhereLike('no_hp', "%{$noHp}%"))
                ->orWhereHas('profilPetani.desa', fn ($q) => $q->whereLike('nama', "%{$cari}%"))))
            ->latest()
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pengguna.index', compact('pengguna', 'peran', 'status', 'cari'));
    }

    public function tampil(User $user): View
    {
        abort_if($user->peran === Peran::Admin, 404);

        return view('admin.pengguna.tampil', [
            'user' => $user->load(['profilPetani.desa', 'profilPembeli', 'pemeriksa']),
        ]);
    }

    public function ubahStatus(Request $request, User $user, UbahStatusAkun $ubah): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['aktif', 'ditolak', 'nonaktif'])],
            'alasan' => ['nullable', 'required_unless:status,aktif', 'string', 'max:255'],
        ]);

        $tujuan = StatusAkun::from($data['status']);
        $ubah->jalankan($request->user(), $user, $tujuan, $data['alasan'] ?? null);

        return redirect()->route('admin.pengguna.tampil', $user)->with('sukses', match ($tujuan) {
            StatusAkun::Aktif => "Akun {$user->name} sekarang aktif.",
            StatusAkun::Ditolak => "{$user->name} diminta memperbaiki profilnya.",
            default => "Akun {$user->name} dinonaktifkan.",
        });
    }

    public function aturUlangSandi(User $user, AturUlangSandi $aturUlang): RedirectResponse
    {
        return redirect()->route('admin.pengguna.tampil', $user)->with('sandi_sementara', $aturUlang->jalankan($user));
    }
}
