@props(['judul' => null, 'penuh' => false])
@php
    $menu = match (auth()->user()?->peran) {
        \App\Enums\Peran::Admin => ['admin.ringkasan' => 'Ringkasan', 'admin.pengguna.index' => 'Pengguna', 'admin.desa.index' => 'Desa', 'profil' => 'Profil'],
        \App\Enums\Peran::Petani => ['petani.ringkasan' => 'Ringkasan', 'profil' => 'Profil'],
        \App\Enums\Peran::Pembeli => ['pembeli.ringkasan' => 'Ringkasan', 'profil' => 'Profil'],
        default => [],
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f3524">
    <title>{{ $judul ? "$judul · Lumbung Muda" : 'Lumbung Muda' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col">
    <a href="#isi" class="tombol tombol-padi sr-only focus:not-sr-only focus:absolute focus:z-10">Langsung ke isi</a>

    <header class="bg-daun-900 text-white">
        <div class="mx-auto flex min-h-16 max-w-5xl items-center justify-between gap-3 px-4">
            <a href="{{ route('beranda') }}"><x-logo /></a>
            @auth
                <form method="POST" action="{{ route('keluar') }}">
                    @csrf
                    <button class="tombol px-3 hover:bg-white/10">Keluar</button>
                </form>
            @else
                <a href="{{ route('masuk') }}" class="tombol px-3 hover:bg-white/10">Masuk</a>
            @endauth
        </div>
        @if ($menu)
            <nav class="mx-auto flex max-w-5xl overflow-x-auto px-2" aria-label="Menu utama">
                @foreach ($menu as $rute => $nama)
                    @php($dipilih = request()->routeIs(str_replace('.index', '.*', $rute)))
                    <a href="{{ route($rute) }}" @if ($dipilih) aria-current="page" @endif
                        @class(['flex min-h-12 items-center border-b-4 px-3 font-semibold whitespace-nowrap',
                            'border-padi-400' => $dipilih, 'border-transparent text-white/80 hover:text-white' => ! $dipilih])>{{ $nama }}</a>
                @endforeach
            </nav>
        @endif
    </header>

    <main id="isi" @class(['flex-1', 'mx-auto w-full max-w-5xl px-4 py-8' => ! $penuh])>
        @if (session('sukses'))
            <p role="status" class="mb-6 rounded-lg bg-daun-100 px-4 py-3 font-semibold text-daun-900">{{ session('sukses') }}</p>
        @endif
        {{ $slot }}
    </main>

    <footer class="border-t border-garis px-4 py-6 text-center text-redup">
        Lumbung Muda, hasil tani dan ternak desa
    </footer>
</body>
</html>
