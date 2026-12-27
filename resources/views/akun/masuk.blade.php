<x-layout judul="Masuk">
    <div class="mx-auto max-w-lg">
        <h1 class="text-3xl">Masuk</h1>
        <form method="POST" action="{{ route('masuk.simpan') }}" class="kartu mt-6 space-y-5">
            @csrf
            <x-isian nama="no_hp" label="Nomor HP" tipe="tel" inputmode="tel" autocomplete="username" required />
            <x-isian nama="password" label="Kata sandi" tipe="password" autocomplete="current-password" required />
            <label class="flex min-h-12 items-center gap-3">
                <input type="checkbox" name="ingat" value="1" class="size-6 accent-daun-700"> Tetap masuk di perangkat ini
            </label>
            <button class="tombol tombol-utama w-full">Masuk</button>
        </form>
        <p class="mt-6">Belum punya akun? <a href="{{ route('daftar') }}" class="tautan">Daftar</a></p>
        <p class="mt-2 text-redup">Lupa kata sandi? Minta admin desa membuatkan yang baru.</p>
    </div>
</x-layout>
