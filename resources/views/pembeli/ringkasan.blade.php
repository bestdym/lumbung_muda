@php($user = auth()->user()->load('profilPembeli'))
<x-layout judul="Ringkasan">
    <div class="mx-auto max-w-2xl space-y-6">
        <h1 class="text-3xl">Halo, {{ $user->name }}</h1>

        <section class="kartu space-y-3">
            <x-lencana-status :status="$user->status" />
            <h2 class="text-xl">Akun siap dipakai</h2>
            <p class="text-redup">Etalase hasil desa sedang disiapkan. Begitu siap, Anda bisa memesan dari halaman ini.</p>
        </section>

        <section class="kartu">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div><dt class="text-redup">Membeli untuk</dt><dd class="font-semibold">{{ $user->profilPembeli->jenis->label() }}</dd></div>
                @if ($user->profilPembeli->nama_usaha)
                    <div><dt class="text-redup">Nama usaha</dt><dd class="font-semibold">{{ $user->profilPembeli->nama_usaha }}</dd></div>
                @endif
                <div><dt class="text-redup">Alamat</dt><dd class="font-semibold">{{ $user->profilPembeli->alamat }}</dd></div>
                <div><dt class="text-redup">Nomor HP</dt><dd class="font-semibold">{{ $user->noHpTampil() }}</dd></div>
            </dl>
            <p class="mt-5"><a href="{{ route('profil') }}" class="tautan">Ubah profil</a></p>
        </section>
    </div>
</x-layout>
