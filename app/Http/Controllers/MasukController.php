<?php

namespace App\Http\Controllers;

use App\Enums\StatusAkun;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MasukController extends Controller
{
    private const BATAS_COBA = 5;

    public function formulir(): View
    {
        return view('akun.masuk');
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string'],
        ]);

        $noHp = User::rapikanNoHp($data['no_hp']);
        $kunci = 'masuk:'.$noHp.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, self::BATAS_COBA)) {
            throw ValidationException::withMessages([
                'no_hp' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($kunci).' detik.',
            ]);
        }

        if (! Auth::validate(['no_hp' => $noHp, 'password' => $data['password']])) {
            RateLimiter::hit($kunci);

            throw ValidationException::withMessages(['no_hp' => 'Nomor HP atau kata sandi salah.']);
        }

        RateLimiter::clear($kunci);
        $user = User::where('no_hp', $noHp)->firstOrFail();

        if ($user->status === StatusAkun::Nonaktif) {
            throw ValidationException::withMessages(['no_hp' => 'Akun ini sedang dinonaktifkan. Hubungi admin desa.']);
        }

        Auth::login($user, $request->boolean('ingat'));
        $request->session()->regenerate();

        return redirect()->intended(route($user->peran->beranda()));
    }

    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
