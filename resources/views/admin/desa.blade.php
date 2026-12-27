<x-layout judul="Desa">
    <h1 class="text-3xl">Desa</h1>
    <p class="mt-2 text-redup">Petani hanya bisa mendaftar dari desa yang ada di daftar ini.</p>

    @error('desa')<p role="alert" class="mt-6 rounded-lg bg-bata-50 px-4 py-3 text-bata-800">{{ $message }}</p>@enderror

    <div class="mt-6 grid items-start gap-6 md:grid-cols-2">
        <form method="POST" action="{{ route('admin.desa.simpan') }}" class="kartu space-y-5">
            @csrf
            <h2 class="text-xl">Tambah desa</h2>
            <x-isian nama="nama" label="Nama desa" maxlength="100" required />
            <x-isian nama="kecamatan" label="Kecamatan" maxlength="100" required />
            <x-isian nama="kabupaten" label="Kabupaten atau kota" maxlength="100" required />
            <x-isian nama="provinsi" label="Provinsi" maxlength="100" required />
            <button class="tombol tombol-utama w-full">Tambah desa</button>
        </form>

        @if ($daftarDesa->isEmpty())
            <p class="kartu">Belum ada desa. Tambahkan desa pertama supaya petani bisa mendaftar.</p>
        @else
            <ul class="divide-y divide-garis rounded-xl border border-garis bg-white">
                @foreach ($daftarDesa as $desa)
                    <li class="flex items-center justify-between gap-4 px-4 py-3">
                        <span><span class="block font-semibold">{{ $desa->nama }}</span><span class="block text-redup">Kec. {{ $desa->kecamatan }}, {{ $desa->kabupaten }}, {{ $desa->petani_count }} petani</span></span>
                        @if ($desa->petani_count === 0)
                            <form method="POST" action="{{ route('admin.desa.hapus', $desa) }}">
                                @csrf
                                @method('DELETE')
                                <button class="tombol tombol-bahaya px-3" aria-label="Hapus {{ $desa->nama }}">Hapus</button>
                            </form>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-layout>
