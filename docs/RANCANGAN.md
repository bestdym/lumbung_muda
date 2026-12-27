# Rancangan Lumbung Muda

Web app jual beli hasil tani dan ternak desa, dengan grup berbagi ilmu antar petani.
Mulai dari satu desa, lalu diperluas. Acuan konsep: Tani Muda. Bedanya, Lumbung Muda
mencakup peternak dan sumber ilmunya dari sesama petani, bukan penyuluh.

## 1. Peran

| Peran | Yang bisa dilakukan |
|---|---|
| Petani/peternak | Jual hasil, terima pesanan, lihat harga pasar, ikut grup |
| Pembeli | Cari produk, pesan, beri ulasan |
| Admin | Verifikasi akun, cek produk, isi harga pasar, tangani laporan |

- Tidak ada peran penyuluh.
- Pembeli tidak bisa masuk grup petani.
- Admin tidak bisa dibuat lewat halaman daftar.

## 2. Halaman

- **Umum:** beranda, etalase, detail produk, harga pasar, daftar, masuk
- **Petani:** ringkasan, produk saya, pesanan masuk, grup, Catatan Ilmu, profil
- **Pembeli:** etalase, pesanan saya, ulasan, profil
- **Admin:** ringkasan, pengguna, desa, produk, harga pasar, pesanan, laporan, grup

## 3. Aturan akun

- Masuk dengan nomor HP dan kata sandi. OTP WhatsApp menyusul.
- Nomor HP disimpan dalam bentuk `628...`.
- Petani baru berstatus **menunggu** sampai disetujui admin. Pembeli langsung **aktif**.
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

## 5. Alur jual beli

1. Petani memasang produk, admin mengecek, produk tayang.
2. Pembeli memesan, petani menerima atau menolak.
3. Barang disiapkan, lalu diambil atau dikirim.
4. Pembeli mengonfirmasi dan memberi ulasan.

Pembayaran langsung ke petani (COD atau transfer). Aplikasi tidak menahan uang.

## 6. Database

| Bagian | Tabel |
|---|---|
| Akun | `users`, `desa`, `profil_petani`, `profil_pembeli` |
| Jualan | `komoditas`, `produk`, `foto_produk`, `harga_pasar` |
| Pesanan | `pesanan`, `item_pesanan`, `riwayat_pesanan`, `ulasan` |
| Grup | `grup`, `anggota_grup`, `pesan_grup`, `catatan_ilmu`, `hasil_coba` |
| Pengawasan | `laporan`, `notifications` |

Satuan produk fleksibel: kg, ikat, ekor, liter, butir. Item pesanan menyimpan salinan
nama dan harga produk saat dipesan.

## 7. Persiapan aplikasi HP

Logika utama ditulis di `app/Actions`, bukan di controller atau tampilan, supaya bisa
dipakai ulang oleh API. Jalurnya: web, lalu PWA, lalu aplikasi Flutter lewat API.

## 8. Tahap pengerjaan

| Tahap | Isi |
|---|---|
| 1 | Akun, tiga peran, verifikasi admin |
| 2 | Etalase, foto produk, harga pasar |
| 3 | Pesanan dan ulasan |
| 4 | Grup, Catatan Ilmu, laporan |
| 5 | PWA, lalu uji coba di desa |
| 6 | Pesan sebelum tanam, kalkulator modal, catatan usaha |
| 7 | API dan aplikasi Android |

Sebelum uji coba (tahap 5): kebijakan privasi, HTTPS, dan backup harian harus sudah ada.
