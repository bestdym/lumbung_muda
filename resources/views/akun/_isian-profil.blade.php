{{-- Dipakai di halaman daftar dan profil. Butuh: $peran, $daftarDesa, $profil (boleh null) --}}
@if ($peran === \App\Enums\Peran::Petani)
    <x-pilihan nama="desa_id" label="Desa" kosong="Pilih desa" :nilai="$profil?->desa_id" required
        :opsi="$daftarDesa->mapWithKeys(fn ($desa) => [$desa->id => $desa->namaLengkap()])" />
    <x-pilihan nama="jenis_usaha" label="Usaha" :nilai="$profil?->jenis_usaha->value" required
        :opsi="collect(\App\Enums\JenisUsahaTani::cases())->mapWithKeys(fn ($j) => [$j->value => $j->label()])" />
    <x-isian nama="hasil_utama" label="Hasil utama" :nilai="$profil?->hasil_utama" maxlength="150" required
        bantuan="Contoh: cabai, padi, telur ayam, kambing" />
@elseif ($peran === \App\Enums\Peran::Pembeli)
    <x-pilihan nama="jenis" label="Membeli untuk" :nilai="$profil?->jenis->value" required
        :opsi="collect(\App\Enums\JenisPembeli::cases())->mapWithKeys(fn ($j) => [$j->value => $j->label()])" />
    <x-isian nama="nama_usaha" label="Nama usaha (boleh kosong)" :nilai="$profil?->nama_usaha" maxlength="100" />
    <x-isian nama="alamat" label="Alamat" :nilai="$profil?->alamat" maxlength="255" autocomplete="street-address" required />
@endif
