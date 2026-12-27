<x-layout penuh>
    <section class="relative overflow-hidden bg-daun-900 text-white">
        <div class="relative z-1 mx-auto max-w-5xl px-4 pt-12 pb-44 sm:pt-20 sm:pb-64">
            <h1 class="max-w-2xl text-4xl font-extrabold sm:text-6xl">Untuk petani dan peternak desa.</h1>
            <p class="mt-5 max-w-xl text-lg text-white/85">Daftar dengan nomor HP, pilih desa Anda, lalu admin desa mengecek akunnya.</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                @auth
                    <a href="{{ route(auth()->user()->peran->beranda()) }}" class="tombol tombol-padi">Buka halaman saya</a>
                @else
                    <a href="{{ route('daftar.formulir', 'petani') }}" class="tombol tombol-padi">Daftar sebagai petani atau peternak</a>
                    @if (config('lumbung.pendaftaran_pembeli'))
                        <a href="{{ route('daftar.formulir', 'pembeli') }}" class="tombol border border-white/60 hover:bg-white/10">Daftar sebagai pembeli</a>
                    @endif
                @endauth
            </div>
        </div>
        {{-- Sawah bertingkat dengan lumbung di atasnya --}}
        <svg viewBox="0 0 1200 260" preserveAspectRatio="xMidYMax slice" class="absolute inset-x-0 bottom-0 h-40 w-full sm:h-60" aria-hidden="true">
            <path d="M0 120C200 70 420 150 640 105S1040 60 1200 100V260H0Z" fill="#1d5a3c" />
            <g transform="translate(770 8)">
                <path d="M55 0 112 42H-2Z" fill="#f4b92f" />
                <path d="M10 46h90L88 86H22Z" fill="#d5eadb" />
                <path d="M46 56h18v22H46z" fill="#0f3524" />
                <path d="M30 86h8v16h-8zM72 86h8v16h-8z" fill="#d5eadb" />
            </g>
            <path d="M0 165C240 115 460 195 700 150S1060 115 1200 145V260H0Z" fill="#26734d" />
            <path d="M0 205C260 165 480 232 740 192S1080 165 1200 188V260H0Z" fill="#7fae4e" />
            <path d="M0 238C280 206 520 256 780 226S1090 208 1200 222V260H0Z" fill="#f4b92f" />
        </svg>
    </section>

    <section class="mx-auto max-w-5xl px-4 py-14">
        <h2 class="text-2xl">Dibuat untuk warga desa yang bertani dan beternak</h2>
        <div class="mt-6 grid gap-8 sm:grid-cols-3">
            <div>
                <h3 class="text-xl">Cukup nomor HP</h3>
                <p class="mt-2 text-redup">Tidak perlu email. Masuk dengan nomor HP dan kata sandi.</p>
            </div>
            <div>
                <h3 class="text-xl">Tani dan ternak jadi satu</h3>
                <p class="mt-2 text-redup">Punya sawah sekaligus kandang? Cukup satu akun untuk keduanya.</p>
            </div>
            <div>
                <h3 class="text-xl">Dibantu admin desa</h3>
                <p class="mt-2 text-redup">Setiap akun petani dicek dulu. Kalau lupa kata sandi, admin bisa membuatkan yang baru.</p>
            </div>
        </div>
    </section>

    <section class="border-t border-garis bg-white">
        <div class="mx-auto max-w-5xl px-4 py-14">
            <h2 class="text-2xl">Cara bergabung</h2>
            <ol class="mt-6 grid list-inside list-decimal gap-6 marker:font-bold marker:text-daun-700 sm:grid-cols-3">
                <li>Isi nama, nomor HP, dan desa Anda.</li>
                <li>Tulis usaha dan hasil utamanya, misalnya cabai, padi, atau kambing.</li>
                <li>Tunggu admin desa mengecek. Kalau ada yang perlu diperbaiki, alasannya terlihat di akun Anda.</li>
            </ol>
        </div>
    </section>
</x-layout>
