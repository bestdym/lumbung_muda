# Lumbung Muda

Web app untuk petani dan peternak desa: catatan usaha, grup berbagi ilmu, dan harga pasar.
Rilis pertama hanya untuk petani/peternak dan admin. Jual beli dan pembeli ditunda ke tahap 7.
Baca `docs/RANCANGAN.md` sebelum menambah fitur: peran, aturan, tabel, dan urutan tahap ada di sana.

## Teknologi

Laravel 12 (PHP 8.2), Blade, Tailwind 4, MySQL dari XAMPP (database `lumbung_muda`).
Livewire dipasang saat fitur yang membutuhkannya dikerjakan (chat grup, tahap 3).

## Perintah

- Jalankan: `php artisan serve` dan `npm run dev`
- Tes: `php artisan test` (memakai SQLite di memori, tidak menyentuh MySQL)
- Rapikan kode: `vendor/bin/pint`
- Data contoh (hanya lokal): `php artisan migrate:fresh --seed`. **Menghapus semua data.**
- Buat admin sungguhan: `php artisan admin:buat`

## Aturan kode

- Nama tabel, kolom, rute, dan tampilan berbahasa Indonesia. Tabel tidak dijamakkan, jadi model
  selain `User` perlu `protected $table`.
- Logika utama di `app/Actions`; controller hanya validasi dan respons. Nanti dipakai ulang oleh API.
- Peran dan status memakai enum di `app/Enums`.
- Halaman per peran dijaga middleware `peran:petani`, `peran:pembeli`, atau `peran:admin`.
- Pendaftaran pembeli ditutup lewat `lumbung.pendaftaran_pembeli` (`PENDAFTARAN_PEMBELI` di `.env`).
  Kode pembeli jangan dihapus, dan akun pembeli lama harus tetap bisa masuk.
- Tampilan tidak boleh menjanjikan fitur yang belum ada.
- `peran`, `status`, dan kolom verifikasi tidak boleh masuk `$fillable`.
- Setiap fitur punya tes, termasuk tes akses ditolak untuk peran lain.

## Aturan tampilan

- Utamakan layar HP. Teks isi minimal 16px, tombol dan isian minimal tinggi 48px.
- Kalimat singkat dan sehari-hari, tanpa istilah teknis.
- Pakai kelas yang ada di `resources/css/app.css` (`tombol`, `isian`, `kartu`, `lencana`).
