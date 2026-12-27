<?php

namespace App\Http\Middleware;

use App\Enums\Peran;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanPendaftaranDibuka
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if(
            $request->route('peran') === Peran::Pembeli->value && ! config('lumbung.pendaftaran_pembeli'),
            404,
        );

        return $next($request);
    }
}
