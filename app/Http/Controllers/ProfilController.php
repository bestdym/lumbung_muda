<?php

namespace App\Http\Controllers;

use App\Actions\PerbaruiProfil;
use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Http\Requests\ProfilRequest;
use App\Models\Desa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function ubah(Request $request): View
    {
        $user = $request->user();

        return view('akun.profil', [
            'user' => $user,
            'daftarDesa' => $user->peran === Peran::Petani ? Desa::orderBy('nama')->get() : collect(),
        ]);
    }

    public function simpan(ProfilRequest $request, PerbaruiProfil $perbarui): RedirectResponse
    {
        $user = $request->user();
        $diajukanLagi = $user->status === StatusAkun::Ditolak;
        $data = $request->validated();

        $perbarui->jalankan($user, Arr::only($data, ['name']), Arr::except($data, ['name']));

        return back()->with('sukses', $diajukanLagi
            ? 'Profil disimpan dan dikirim lagi ke admin untuk dicek.'
            : 'Profil disimpan.');
    }

    public function gantiSandi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sandi_sekarang' => ['required', 'current_password'],
            'password' => ['required', 'string', 'confirmed', 'max:72', Password::min(8)],
        ]);

        // Perangkat lain ikut keluar lewat middleware auth.session.
        $request->user()->update(['password' => $data['password']]);

        return back()->with('sukses', 'Kata sandi diganti.');
    }
}
