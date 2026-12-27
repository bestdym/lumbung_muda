@php($user = auth()->user()->load('profilPetani.desa'))
<x-layout judul="Ringkasan">
    <div class="mx-auto max-w-2xl space-y-6">
        <h1 class="text-3xl">Halo, {{ $user->name }}</h1>

        <section class="kartu space-y-3">
            <x-lencana-status :status="$user->status" />
            @switch($user->status)
                @case(\App\Enums\StatusAkun::Menunggu)
                    <h2 class="text-xl">Akun sedang dicek admin desa</h2>
                    <p class="text-redup">Pastikan data di bawah benar supaya cepat disetujui.</p>
                    @break
                @case(\App\Enums\StatusAkun::Ditolak)
                    <h2 class="text-xl">Ada data yang perlu diperbaiki</h2>
                    <p>{{ $user->alasan_status }}</p>
                    <a href="{{ route('profil') }}" class="tombol tombol-utama">Perbaiki profil</a>
                    @break
                @default
                    <h2 class="text-xl">Akun sudah disetujui</h2>
                    <p class="text-redup">Fitur jual produk sedang disiapkan. Begitu siap, tombolnya muncul di halaman ini.</p>
            @endswitch
        </section>

        <section class="kartu">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div><dt class="text-redup">Desa</dt><dd class="font-semibold">{{ $user->profilPetani->desa->namaLengkap() }}</dd></div>
                <div><dt class="text-redup">Usaha</dt><dd class="font-semibold">{{ $user->profilPetani->jenis_usaha->label() }}</dd></div>
                <div><dt class="text-redup">Hasil utama</dt><dd class="font-semibold">{{ $user->profilPetani->hasil_utama }}</dd></div>
                <div><dt class="text-redup">Nomor HP</dt><dd class="font-semibold">{{ $user->noHpTampil() }}</dd></div>
            </dl>
            <p class="mt-5"><a href="{{ route('profil') }}" class="tautan">Ubah profil</a></p>
        </section>
    </div>
</x-layout>
