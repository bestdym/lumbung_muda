# Rancangan Lumbung Muda

Web app untuk petani dan peternak desa: mencatat usaha, berbagi ilmu, dan melihat harga pasar.
Mulai dari satu desa, lalu diperluas. Acuan konsep: Tani Muda. Bedanya, Lumbung Muda
mencakup peternak dan sumber ilmunya dari sesama petani, bukan penyuluh.

**Rilis pertama hanya untuk petani/peternak dan admin.** Jual beli dan pembeli ditunda sampai
aplikasi sudah dirilis dan responnya baik (lihat syarat tahap 7 di bagian 8).

## 1. Peran

| Peran | Yang bisa dilakukan |
|---|---|
| Petani/peternak | Catat usaha, ikut grup, simpan Catatan Ilmu, lihat harga pasar |
| Admin | Verifikasi akun, kelola desa dan grup, isi harga pasar, tangani laporan |
| Pembeli (tahap 7) | Cari produk, pesan, beri ulasan |

Mulai tahap 7, petani juga bisa menjual hasil dan menerima pesanan, dan admin mengecek produk.

- Tidak ada peran penyuluh.
- Pembeli tidak bisa masuk grup petani.
- Admin tidak bisa dibuat lewat halaman daftar.

## 2. Halaman

Rilis pertama:

- **Umum:** beranda, harga pasar, daftar, masuk
- **Petani:** ringkasan, catatan usaha, grup, Catatan Ilmu, profil
- **Admin:** ringkasan, pengguna, desa, grup, laporan, harga pasar

Tahap 7:

- **Umum:** etalase, detail produk
- **Petani:** produk saya, pesanan masuk
- **Pembeli:** etalase, pesanan saya, ulasan, profil
- **Admin:** produk, pesanan

## 3. Aturan akun

- Masuk dengan nomor HP dan kata sandi. OTP WhatsApp menyusul.
- Nomor HP disimpan dalam bentuk `628...`.
- Petani baru berstatus **menunggu** sampai disetujui admin.
- Pendaftaran pembeli **ditutup** sampai tahap 7, diatur di `config/lumbung.php`
  (`PENDAFTARAN_PEMBELI` di `.env`). Saat ditutup, `/daftar` langsung ke formulir petani dan
  `/daftar/pembeli` menjawab 404. Akun pembeli yang sudah ada tetap bisa masuk.
- Saat dibuka, pembeli baru langsung **aktif**.
- Petani yang **ditolak** melihat alasannya. Setelah profil diperbaiki, statusnya kembali menunggu.
- Akun **nonaktif** tidak bisa masuk, dan sesi yang sedang berjalan dihentikan.
- Petani memilih desa dari daftar yang diisi admin.
- Lupa kata sandi: admin membuat kata sandi sementara, lalu pengguna menggantinya di Profil.

## 4. Grup berbagi ilmu

Grup dibagi per topik (Padi, Cabai, Sapi, Kambing) dan per desa.

1. Petani bertanya dengan teks atau foto, petani lain membalas.
2. Jawaban yang bagus disimpan ke **Catatan Ilmu** supaya mudah dicari.
3. Petani lain menandai "Sudah saya coba: berhasil / tidak".
4. Pesan yang salah atau berbahaya bisa dilaporkan ke admin.

## 5. Alur jual beli (tahap 7)

1. Petani memasang produk, admin mengecek, produk tayang.
2. Pembeli memesan, petani menerima atau menolak.
3. Barang disiapkan, lalu diambil atau dikirim.
4. Pembeli mengonfirmasi dan memberi ulasan.

Pembayaran langsung ke petani (COD atau transfer). Aplikasi tidak menahan uang.

## 6. Database

| Bagian | Tabel |
|---|---|
| Akun | `users`, `desa`, `profil_petani`, `profil_pembeli` |
| Catatan usaha | dirancang di awal tahap 2 |
| Grup | `grup`, `anggota_grup`, `pesan_grup`, `catatan_ilmu`, `hasil_coba` |
| Pengawasan | `laporan`, `notifications` |
| Harga pasar | `komoditas`, `harga_pasar` |
| Jualan (tahap 7) | `produk`, `foto_produk` |
| Pesanan (tahap 7) | `pesanan`, `item_pesanan`, `riwayat_pesanan`, `ulasan` |

Satuan produk fleksibel: kg, ikat, ekor, liter, butir. Item pesanan menyimpan salinan
nama dan harga produk saat dipesan.

## 7. Persiapan aplikasi HP

Logika utama ditulis di `app/Actions`, bukan di controller atau tampilan, supaya bisa
dipakai ulang oleh API. Jalurnya: web, lalu PWA, lalu aplikasi Flutter lewat API.

## 8. Tahap pengerjaan

| Tahap | Isi |
|---|---|
| 1 | Akun dan persetujuan admin (**selesai**) |
| 2 | Catatan usaha tani dan ternak |
| 3 | Grup, Catatan Ilmu, laporan |
| 4 | Harga pasar |
| 5 | PWA, lalu rilis di desa |
| 6 | Jadwal pupuk dan vaksin, kalkulator modal |
| 7 | Jual beli: etalase, pembeli, pesanan |
| 8 | API dan aplikasi Android |

**Sebelum rilis (tahap 5):** kebijakan privasi, HTTPS, dan backup harian harus sudah ada.

**Syarat membuka tahap 7:** sekitar 30 petani memakai aplikasi tiap minggu selama 2 bulan,
dan ada yang meminta fitur jualan.
