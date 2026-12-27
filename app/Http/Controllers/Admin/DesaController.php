<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Desa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DesaController extends Controller
{
    public function index(): View
    {
        return view('admin.desa', ['daftarDesa' => Desa::withCount('petani')->orderBy('nama')->get()]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('desa')
                ->where('kecamatan', $request->input('kecamatan'))
                ->where('kabupaten', $request->input('kabupaten'))],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kabupaten' => ['required', 'string', 'max:100'],
            'provinsi' => ['required', 'string', 'max:100'],
        ], ['nama.unique' => 'Desa ini sudah ada di daftar.']);

        $desa = Desa::create($data);

        return redirect()->route('admin.desa.index')->with('sukses', "Desa {$desa->nama} ditambahkan.");
    }

    public function hapus(Desa $desa): RedirectResponse
    {
        if ($desa->petani()->exists()) {
            return back()->withErrors(['desa' => "Desa {$desa->nama} tidak bisa dihapus karena sudah dipakai petani."]);
        }

        $desa->delete();

        return redirect()->route('admin.desa.index')->with('sukses', "Desa {$desa->nama} dihapus.");
    }
}
