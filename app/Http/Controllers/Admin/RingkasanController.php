<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Http\Controllers\Controller;
use App\Models\Desa;
use App\Models\User;
use Illuminate\View\View;

class RingkasanController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.ringkasan', [
            'menunggu' => User::with('profilPetani.desa')->where('status', StatusAkun::Menunggu)->oldest()->limit(5)->get(),
            'jumlahMenunggu' => User::where('status', StatusAkun::Menunggu)->count(),
            'jumlahPetani' => User::where('peran', Peran::Petani)->where('status', StatusAkun::Aktif)->count(),
            'jumlahPembeli' => User::where('peran', Peran::Pembeli)->where('status', StatusAkun::Aktif)->count(),
            'jumlahDesa' => Desa::count(),
        ]);
    }
}
