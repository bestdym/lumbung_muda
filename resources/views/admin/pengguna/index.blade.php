<x-layout judul="Pengguna">
    <h1 class="text-3xl">Pengguna</h1>

    <form method="GET" class="mt-6 grid items-end gap-3 sm:grid-cols-[2fr_1fr_1fr_auto]">
        <div><label for="cari" class="mb-1.5 block font-semibold">Cari</label><input id="cari" name="cari" type="search" value="{{ $cari }}" placeholder="Nama, nomor HP, atau desa" class="isian"></div>
        <div>
            <label for="peran" class="mb-1.5 block font-semibold">Peran</label>
            <select id="peran" name="peran" class="isian">
                <option value="">Semua</option>
                @foreach ([\App\Enums\Peran::Petani, \App\Enums\Peran::Pembeli] as $p)
                    <option value="{{ $p->value }}" @selected($peran === $p)>{{ $p->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="mb-1.5 block font-semibold">Status</label>
            <select id="status" name="status" class="isian">
                <option value="">Semua</option>
                @foreach (\App\Enums\StatusAkun::cases() as $s)
                    <option value="{{ $s->value }}" @selected($status === $s)>{{ $s->label() }}</option>
                @endforeach
            </select>
        </div>
        <button class="tombol tombol-utama">Cari</button>
    </form>

    @if ($pengguna->isEmpty())
        <p class="kartu mt-6">Tidak ada pengguna yang cocok. <a href="{{ route('admin.pengguna.index') }}" class="tautan">Tampilkan semua</a></p>
    @else
        <p class="mt-6 text-redup">{{ $pengguna->total() }} pengguna</p>
        <ul class="mt-2 divide-y divide-garis rounded-xl border border-garis bg-white">
            @foreach ($pengguna as $user)
                <li>
                    <a href="{{ route('admin.pengguna.tampil', $user) }}" class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 px-4 py-3 hover:bg-daun-50">
                        <span class="min-w-0"><span class="block font-semibold break-words">{{ $user->name }}</span><span class="block text-redup">{{ $user->peran->label() }}, {{ $user->profilPetani?->desa->nama ?? $user->profilPembeli?->jenis->label() }}</span></span>
                        <x-lencana-status :status="$user->status" />
                    </a>
                </li>
            @endforeach
        </ul>
        @if ($pengguna->hasPages())
            <nav class="mt-6 flex items-center justify-between" aria-label="Halaman">
                @if ($pengguna->onFirstPage())<span></span>@else<a href="{{ $pengguna->previousPageUrl() }}" class="tombol tombol-garis">Sebelumnya</a>@endif
                <span class="text-redup">Halaman {{ $pengguna->currentPage() }} dari {{ $pengguna->lastPage() }}</span>
                @if ($pengguna->hasMorePages())<a href="{{ $pengguna->nextPageUrl() }}" class="tombol tombol-garis">Berikutnya</a>@else<span></span>@endif
            </nav>
        @endif
    @endif
</x-layout>
