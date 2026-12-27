<x-layout judul="Daftar">
    <div class="mx-auto max-w-2xl">
        <h1 class="text-3xl">Anda mendaftar sebagai apa?</h1>
        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <a href="{{ route('daftar.formulir', 'petani') }}" class="kartu hover:border-daun-700 hover:bg-daun-50">
                <span class="block text-xl font-bold">Petani atau peternak</span>
                <span class="mt-2 block text-redup">Saya ingin menjual hasil tani atau ternak.</span>
            </a>
            <a href="{{ route('daftar.formulir', 'pembeli') }}" class="kartu hover:border-daun-700 hover:bg-daun-50">
                <span class="block text-xl font-bold">Pembeli</span>
                <span class="mt-2 block text-redup">Saya ingin membeli langsung dari desa.</span>
            </a>
        </div>
        <p class="mt-6">Sudah punya akun? <a href="{{ route('masuk') }}" class="tautan">Masuk</a></p>
    </div>
</x-layout>
