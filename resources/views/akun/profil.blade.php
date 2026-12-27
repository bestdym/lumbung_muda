<x-layout judul="Profil">
    <div class="mx-auto max-w-lg space-y-8">
        <div>
            <h1 class="text-3xl">Profil</h1>
            <p class="mt-2 text-redup">{{ $user->peran->label() }}, {{ $user->noHpTampil() }}</p>
        </div>

        @if ($user->status === \App\Enums\StatusAkun::Ditolak)
            <p class="rounded-lg bg-bata-50 px-4 py-3 text-bata-800"><strong>Perlu diperbaiki:</strong> {{ $user->alasan_status }}</p>
        @endif

        <form method="POST" action="{{ route('profil.simpan') }}" class="kartu space-y-5">
            @csrf
            @method('PUT')
            <x-isian nama="name" label="Nama lengkap" :nilai="$user->name" maxlength="100" autocomplete="name" required />
            @include('akun._isian-profil', ['peran' => $user->peran, 'profil' => $user->profilPetani ?? $user->profilPembeli])
            <button class="tombol tombol-utama w-full">{{ $user->status === \App\Enums\StatusAkun::Ditolak ? 'Simpan dan ajukan lagi' : 'Simpan profil' }}</button>
        </form>

        <form method="POST" action="{{ route('profil.sandi') }}" class="kartu space-y-5">
            @csrf
            @method('PUT')
            <h2 class="text-xl">Ganti kata sandi</h2>
            <x-isian nama="sandi_sekarang" label="Kata sandi sekarang" tipe="password" autocomplete="current-password" required />
            <x-isian nama="password" label="Kata sandi baru" tipe="password" autocomplete="new-password" required bantuan="Minimal 8 karakter" />
            <x-isian nama="password_confirmation" label="Ulangi kata sandi baru" tipe="password" autocomplete="new-password" required />
            <button class="tombol tombol-garis w-full">Ganti kata sandi</button>
        </form>
    </div>
</x-layout>
