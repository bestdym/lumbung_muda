@php($petani = $peran === \App\Enums\Peran::Petani)
<x-layout :judul="$petani ? 'Daftar petani' : 'Daftar pembeli'">
    <div class="mx-auto max-w-lg">
        <h1 class="text-3xl">{{ $petani ? 'Daftar sebagai petani atau peternak' : 'Daftar sebagai pembeli' }}</h1>
        @if (config('lumbung.pendaftaran_pembeli'))
            <p class="mt-2"><a href="{{ route('daftar.formulir', $petani ? 'pembeli' : 'petani') }}" class="tautan">{{ $petani ? 'Saya pembeli' : 'Saya petani atau peternak' }}</a></p>
        @endif

        @if ($petani && $daftarDesa->isEmpty())
            <p class="kartu mt-6">Belum ada desa yang dibuka. Pendaftaran petani bisa dilakukan setelah admin menambahkan desa Anda.</p>
        @else
            <form method="POST" action="{{ route('daftar.simpan', $peran->value) }}" class="kartu mt-6 space-y-5">
                @csrf
                <x-isian nama="name" label="Nama lengkap" maxlength="100" autocomplete="name" required />
                <x-isian nama="no_hp" label="Nomor HP" tipe="tel" inputmode="tel" autocomplete="tel" required bantuan="Contoh: 081234567890. Dipakai untuk masuk." />
                @include('akun._isian-profil', ['profil' => null])
                <x-isian nama="password" label="Kata sandi" tipe="password" autocomplete="new-password" required bantuan="Minimal 8 karakter" />
                <x-isian nama="password_confirmation" label="Ulangi kata sandi" tipe="password" autocomplete="new-password" required />
                <button class="tombol tombol-utama w-full">Daftar</button>
            </form>
        @endif
        <p class="mt-6">Sudah punya akun? <a href="{{ route('masuk') }}" class="tautan">Masuk</a></p>
    </div>
</x-layout>
