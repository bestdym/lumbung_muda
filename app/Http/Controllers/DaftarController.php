<?php

namespace App\Http\Controllers;

use App\Actions\DaftarkanPengguna;
use App\Enums\Peran;
use App\Http\Requests\DaftarRequest;
use App\Models\Desa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DaftarController extends Controller
{
    public function pilih(): View|RedirectResponse
    {
        if (! config('lumbung.pendaftaran_pembeli')) {
            return redirect()->route('daftar.formulir', Peran::Petani->value);
        }

        return view('akun.pilih-peran');
    }

    public function formulir(string $peran): View
    {
        return view('akun.daftar', [
            'peran' => Peran::from($peran),
            'daftarDesa' => $peran === Peran::Petani->value ? Desa::orderBy('nama')->get() : collect(),
        ]);
    }

    public function simpan(DaftarRequest $request, DaftarkanPengguna $daftarkan): RedirectResponse
    {
        $data = $request->validated();
        $kunciAkun = ['name', 'no_hp', 'password'];

        $user = $daftarkan->jalankan($request->peran(), Arr::only($data, $kunciAkun), Arr::except($data, $kunciAkun));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->peran->beranda());
    }
}
