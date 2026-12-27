@php
    use App\Enums\StatusAkun;
    $data = $user->profilPetani
        ? ['Desa' => $user->profilPetani->desa->namaLengkap(), 'Usaha' => $user->profilPetani->jenis_usaha->label(), 'Hasil utama' => $user->profilPetani->hasil_utama]
        : ['Membeli untuk' => $user->profilPembeli?->jenis->label(), 'Nama usaha' => $user->profilPembeli?->nama_usaha ?? '-', 'Alamat' => $user->profilPembeli?->alamat];
@endphp
<x-layout :judul="$user->name">
    <div class="mx-auto max-w-2xl space-y-6">
        <p><a href="{{ route('admin.pengguna.index') }}" class="tautan">Semua pengguna</a></p>
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-3xl break-words">{{ $user->name }}</h1>
            <x-lencana-status :status="$user->status" />
        </div>

        @if (session('sandi_sementara'))
            <div role="status" class="rounded-lg bg-padi-100 px-4 py-3 text-padi-900">
                <p>Kata sandi sementara:</p>
                <p class="my-1 font-mono text-2xl font-bold select-all">{{ session('sandi_sementara') }}</p>
                <p>Catat sekarang, karena hanya tampil sekali. Minta {{ $user->name }} menggantinya di halaman Profil.</p>
            </div>
        @endif

        @error('status')<p role="alert" class="rounded-lg bg-bata-50 px-4 py-3 text-bata-800">{{ $message }}</p>@enderror

        <section class="kartu">
            <dl class="grid gap-4 sm:grid-cols-2">
                @foreach (['Peran' => $user->peran->label(), 'Nomor HP' => $user->noHpTampil(), ...$data, 'Mendaftar' => $user->created_at->translatedFormat('j F Y')] as $nama => $isi)
                    <div><dt class="text-redup">{{ $nama }}</dt><dd class="font-semibold break-words">{{ $isi }}</dd></div>
                @endforeach
            </dl>
            @if ($user->alasan_status)<p class="mt-5"><span class="text-redup">Alasan:</span> {{ $user->alasan_status }}</p>@endif
            @if ($user->diperiksa_pada)<p class="mt-2 text-redup">Terakhir diperiksa {{ $user->pemeriksa?->name ?? 'admin' }}, {{ $user->diperiksa_pada->translatedFormat('j F Y H:i') }}</p>@endif
        </section>

        <section class="kartu space-y-5">
            @if ($user->status !== StatusAkun::Aktif)
                <form method="POST" action="{{ route('admin.pengguna.status', $user) }}">
                    @csrf
                    <input type="hidden" name="status" value="aktif">
                    <button class="tombol tombol-utama w-full">{{ $user->status === StatusAkun::Nonaktif ? 'Aktifkan lagi' : 'Setujui akun' }}</button>
                </form>
            @endif

            @if (in_array($user->status, [StatusAkun::Menunggu, StatusAkun::Aktif], true))
                @php($menunggu = $user->status === StatusAkun::Menunggu)
                <form method="POST" action="{{ route('admin.pengguna.status', $user) }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="status" value="{{ $menunggu ? 'ditolak' : 'nonaktif' }}">
                    <x-isian nama="alasan" :label="$menunggu ? 'Apa yang perlu diperbaiki?' : 'Alasan menonaktifkan'" maxlength="255" required
                        :bantuan="$menunggu ? 'Alasan ini dibaca petani.' : 'Pengguna langsung keluar dan tidak bisa masuk lagi sampai diaktifkan.'" />
                    <button class="tombol tombol-bahaya w-full">{{ $menunggu ? 'Minta diperbaiki' : 'Nonaktifkan akun' }}</button>
                </form>
            @endif
        </section>

        <section class="kartu">
            <h2 class="text-xl">Lupa kata sandi</h2>
            <p class="mt-2 text-redup">Pastikan yang meminta benar-benar pemilik akun. Kata sandi lama langsung tidak berlaku.</p>
            <form method="POST" action="{{ route('admin.pengguna.sandi', $user) }}" class="mt-4">
                @csrf
                <button class="tombol tombol-garis w-full" onclick="return confirm('Buat kata sandi baru untuk akun ini?')">Buat kata sandi sementara</button>
            </form>
        </section>
    </div>
</x-layout>
