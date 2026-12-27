<x-layout penuh>
    <section class="relative overflow-hidden bg-daun-900 text-white">
        <div class="relative z-1 mx-auto max-w-5xl px-4 pt-12 pb-44 sm:pt-20 sm:pb-64">
            <h1 class="max-w-2xl text-4xl font-extrabold sm:text-6xl">Hasil tani dan ternak desa, langsung dari pemiliknya.</h1>
            <p class="mt-5 max-w-xl text-lg text-white/85">Petani dan peternak menjual sendiri hasilnya. Pembeli tahu barangnya datang dari siapa.</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                @auth
                    <a href="{{ route(auth()->user()->peran->beranda()) }}" class="tombol tombol-padi">Buka halaman saya</a>
                @else
                    <a href="{{ route('daftar.formulir', 'petani') }}" class="tombol tombol-padi">Daftar sebagai petani</a>
                    <a href="{{ route('daftar.formulir', 'pembeli') }}" class="tombol border border-white/60 hover:bg-white/10">Daftar sebagai pembeli</a>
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

    <section class="mx-auto grid max-w-5xl gap-10 px-4 py-14 sm:grid-cols-2">
        <div>
            <h2 class="text-2xl">Untuk petani dan peternak</h2>
            <p class="mt-3 text-redup">Daftar dengan nomor HP, pilih desa, lalu tunggu admin desa mengecek akun. Pengecekan ini menjaga supaya penjualnya benar-benar warga desa.</p>
        </div>
        <div>
            <h2 class="text-2xl">Untuk pembeli</h2>
            <p class="mt-3 text-redup">Warung, katering, restoran, atau rumah tangga bisa mendaftar dan akunnya langsung aktif.</p>
        </div>
    </section>
</x-layout>
