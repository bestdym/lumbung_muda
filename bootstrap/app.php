<?php

use App\Http\Middleware\KeluarkanAkunNonaktif;
use App\Http\Middleware\PastikanPendaftaranDibuka;
use App\Http\Middleware\PastikanPeran;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'peran' => PastikanPeran::class,
            'pendaftaran.dibuka' => PastikanPendaftaranDibuka::class,
            'bukan.nonaktif' => KeluarkanAkunNonaktif::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('masuk'));
        $middleware->redirectUsersTo(fn (Request $request) => route($request->user()->peran->beranda()));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
