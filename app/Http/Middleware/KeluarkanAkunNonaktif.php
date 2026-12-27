<?php

namespace App\Http\Middleware;

use App\Enums\StatusAkun;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class KeluarkanAkunNonaktif
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->status === StatusAkun::Nonaktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('masuk')->withErrors([
                'no_hp' => 'Akun ini sedang dinonaktifkan. Hubungi admin desa.',
            ]);
        }

        return $next($request);
    }
}
