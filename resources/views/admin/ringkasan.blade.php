<x-layout judul="Ringkasan admin">
    <h1 class="text-3xl">Ringkasan</h1>

    <dl class="mt-6 grid grid-cols-3 divide-x divide-garis rounded-xl border border-garis bg-white text-center">
        @foreach (['Petani aktif' => $jumlahPetani, 'Pembeli aktif' => $jumlahPembeli, 'Desa' => $jumlahDesa] as $nama => $jumlah)
            <div class="flex flex-col-reverse justify-end px-2 py-4"><dt class="text-redup">{{ $nama }}</dt><dd class="text-3xl font-bold tabular-nums">{{ $jumlah }}</dd></div>
        @endforeach
    </dl>

    @if ($jumlahDesa === 0)
        <div class="mt-6 rounded-lg bg-padi-100 px-4 py-3 text-padi-900">
            Petani belum bisa mendaftar karena belum ada desa. <a href="{{ route('admin.desa.index') }}" class="font-semibold underline">Tambah desa</a>
        </div>
    @endif

    <section class="mt-8">
        <h2 class="text-xl">Petani menunggu dicek ({{ $jumlahMenunggu }})</h2>
        @if ($menunggu->isEmpty())
            <p class="mt-3 text-redup">Tidak ada yang menunggu.</p>
        @else
            <ul class="mt-3 divide-y divide-garis rounded-xl border border-garis bg-white">
                @foreach ($menunggu as $user)
                    <li>
                        <a href="{{ route('admin.pengguna.tampil', $user) }}" class="flex items-center justify-between gap-4 px-4 py-3 hover:bg-daun-50">
                            <span><span class="block font-semibold">{{ $user->name }}</span><span class="block text-redup">{{ $user->profilPetani?->desa->nama }}, daftar {{ $user->created_at->diffForHumans() }}</span></span>
                            <span class="font-semibold text-daun-700">Cek</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            @if ($jumlahMenunggu > $menunggu->count())
                <p class="mt-4"><a href="{{ route('admin.pengguna.index', ['status' => 'menunggu']) }}" class="tautan">Lihat semua yang menunggu</a></p>
            @endif
        @endif
    </section>
</x-layout>
