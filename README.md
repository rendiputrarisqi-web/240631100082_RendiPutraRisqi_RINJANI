# RINJANI — Ruang Inventaris Jurusan dan Instalasi Laboratorium

Aplikasi web untuk mencatat inventaris barang di laboratorium dan ruang jurusan Pendidikan Informatika
(kode, nama, kategori, lokasi, jumlah, satuan, kondisi, tanggal masuk, keterangan), lengkap dengan
login admin dan mahasiswa.

Proyek UAS **Pemrograman CMS** — Program Studi Pendidikan Informatika, Universitas Trunodjoyo Madura,
Gasal 2026/2027.

| | |
|---|---|
| Nama | Rendi Putra Risqi |
| NIM | 240631100082 |
| Kelas | 5C |
| Dosen | Krisna Raditya Pratama, M.Pd. |

**Demo online:** https://rinjani-pif.infinityfreeapp.com  
**Repositori:** https://github.com/rendiputrarisqi-web/240631100082_RendiPutraRisqi_RINJANI

> Hosting gratis (InfinityFree), jadi halaman pertama kadang perlu beberapa detik untuk dimuat.

![Halaman utama RINJANI](docs/screenshots/01-beranda.png)

## Teknologi

- **CodeIgniter 3** (3.1.13) — pola MVC
- **PHP** 7.4 – 8.2
- **MySQL / MariaDB** (lewat XAMPP / phpMyAdmin)
- **Bootstrap 5.3** + Bootstrap Icons (CDN), font Poppins (Google Fonts)

## Fitur

**Login dan hak akses** (tabel `users`, password disimpan sebagai hash `password_hash()`)

| Peran | Username | Password | Hak akses |
|---|---|---|---|
| Admin | `admin` | `admin123` | Mengelola barang (tambah, ubah, hapus) dan memproses peminjaman |
| Mahasiswa | `mahasiswa` atau NIM `240631100001` | `mahasiswa123` | Melihat, mencari, mencetak, dan mengajukan peminjaman |

- **Buat akun**: pengguna baru dapat mendaftar sendiri dengan **NIM (12 digit, unik)** dan otomatis
  berperan mahasiswa. Akun admin hanya dibuat langsung di database dan tidak memakai NIM.
- **Login** bisa memakai username atau NIM (khusus mahasiswa). Password dapat ditampilkan dengan tombol mata.
- Semua halaman wajib login; mahasiswa yang membuka alamat tambah/ubah/hapus ditolak.

**Pengelolaan inventaris (CRUD)**

- Halaman utama: statistik (jenis barang, total unit, % kondisi baik, jumlah lokasi),
  rekap per kategori dengan ikon, barang terbaru
- **Create** — form tambah barang
- **Read** — daftar barang dari database + pencarian, filter kategori/lokasi/kondisi, pagination
- **Update** — form ubah dengan data lama terisi otomatis
- **Delete** — modal konfirmasi sebelum menghapus (hapus hanya lewat POST)
- Validasi server: kolom wajib, kode barang unik, jumlah berupa angka, tanggal valid
- Pesan sukses/gagal setelah setiap aksi (flashdata)
- Lokasi sesuai lab Pendidikan Informatika: Lab SIP, Lab KOMJAR, Lab BEP, Ruang Jurusan, Gudang Jurusan
- Tampilan responsif (laptop & ponsel), logo dan ikon kategori buatan sendiri (Canva)
- **Kode barang otomatis**: saat kategori dipilih di form tambah, kode berikutnya terisi sendiri
  (mis. Komputer → `KOM-004`), tetap boleh diubah
- **Cetak / simpan PDF**: tombol *Cetak* di daftar barang membuka laporan siap cetak sesuai filter

**Peminjaman barang** (tabel `peminjaman`)

- Mahasiswa menekan *Pinjam* pada barang, mengisi jumlah, tanggal pinjam–kembali, dan keperluan
- Jumlah dibatasi stok tersedia (jumlah barang dikurangi yang sedang dipinjam); barang rusak berat tidak bisa dipinjam
- Admin menyetujui / menolak pengajuan, lalu menandai barang yang sudah dikembalikan
- Status: Menunggu → Dipinjam → Dikembalikan (atau Ditolak); yang lewat tanggal kembali diberi label *Terlambat*
- Mahasiswa dapat membatalkan pengajuan yang masih menunggu; barang yang masih dipinjam tidak bisa dihapus

## Struktur Folder (bagian yang dibuat)

```
application/
├── config/
│   ├── autoload.php          # memuat database, session, form_validation, helper
│   ├── config.php            # base_url
│   ├── database.php          # koneksi ke db_rinjani
│   └── routes.php            # default_controller = home, rute login, inventaris, peminjaman
├── core/
│   └── MY_Controller.php     # cek login, hanya_admin(), hanya_mahasiswa()
├── controllers/
│   ├── Auth.php              # login, buat akun, logout
│   ├── Home.php              # halaman utama
│   ├── Inventaris.php        # CRUD inventaris, cetak, kode otomatis
│   └── Peminjaman.php        # pengajuan, persetujuan, pengembalian
├── helpers/
│   └── format_helper.php     # tanggal_indo(), angka(), kelas_kondisi(), ikon_kategori()
├── models/
│   ├── Inventaris_model.php
│   ├── Peminjaman_model.php
│   └── User_model.php
└── views/
    ├── auth/login.php, daftar.php
    ├── templates/header.php, footer.php
    ├── home/index.php
    ├── inventaris/index.php, form.php, cetak.php
    └── peminjaman/index.php, form.php
assets/
├── css/style.css
├── js/app.js
└── img/                      # foto hero, logo, favicon, ikon kategori
database/
├── db_rinjani.sql            # tabel inventaris, users, peminjaman + data contoh (XAMPP)
└── db_rinjani_hosting.sql    # isi sama, tanpa CREATE DATABASE (untuk hosting)
docs/
├── DOKUMENTASI.md
└── screenshots/
system/                       # inti CodeIgniter 3 (tidak diubah)
index.php
```

## Instalasi

1. **Unduh repositori ini** (tombol *Code → Download ZIP*, atau `git clone`), lalu ekstrak.
2. **Ganti nama foldernya menjadi `rinjani`** dan pindahkan ke folder `htdocs` XAMPP:
   - Mac: `/Applications/XAMPP/xamppfiles/htdocs/rinjani`
   - Windows: `C:\xampp\htdocs\rinjani`
3. **Jalankan Apache dan MySQL** dari XAMPP.
4. **Import database**: buka <http://localhost/phpmyadmin> → tab **Impor** → pilih
   `database/db_rinjani.sql` → **Kirim**. Database `db_rinjani` beserta tabel `inventaris`, `users`, dan
   `peminjaman` akan terbuat.
5. **Cek koneksi** di `application/config/database.php` (default XAMPP: `root`, password kosong).
6. **Buka** <http://localhost/rinjani> lalu login dengan salah satu akun di atas.

> Jika nama folder bukan `rinjani`, ubah `$config['base_url']` di `application/config/config.php`.
> Bootstrap, ikon, dan font dimuat dari CDN, jadi komputer perlu terhubung ke internet.

### URL penting

| Halaman | URL |
|---|---|
| Login | `http://localhost/rinjani/index.php/login` |
| Buat akun | `http://localhost/rinjani/index.php/daftar` |
| Beranda | `http://localhost/rinjani/` |
| Daftar inventaris | `http://localhost/rinjani/index.php/inventaris` |
| Tambah barang (admin) | `http://localhost/rinjani/index.php/inventaris/tambah` |
| Ubah barang (admin) | `http://localhost/rinjani/index.php/inventaris/edit/{id}` |
| Cetak daftar barang | `http://localhost/rinjani/index.php/inventaris/cetak` |
| Peminjaman | `http://localhost/rinjani/index.php/peminjaman` |
| Ajukan pinjam (mahasiswa) | `http://localhost/rinjani/index.php/peminjaman/ajukan/{id_barang}` |
| Keluar | `http://localhost/rinjani/index.php/logout` |

## Pengujian

| No | Skenario | Hasil |
|---|---|---|
| 1 | Buka aplikasi tanpa login | Diarahkan ke halaman login |
| 2 | Login dengan password salah | Pesan "Username/NIM atau password salah." |
| 3 | Buat akun dengan username yang sudah ada | Ditolak: "Username sudah dipakai" |
| 4 | Buat akun dengan data benar, lalu login | Masuk sebagai mahasiswa |
| 5 | Mahasiswa membuka halaman tambah | Ditolak dengan pesan "Hanya admin…" |
| 6 | Admin menambah barang dengan data lengkap | Tersimpan, muncul pesan sukses |
| 7 | Admin menambah barang dengan kolom kosong | Pesan error di setiap kolom wajib |
| 8 | Admin menambah barang dengan kode yang sudah ada | Ditolak: "Kode barang sudah dipakai" |
| 9 | Admin mengubah data barang | Data lama terisi, perubahan tersimpan |
| 10 | Admin menghapus barang (Batal / Ya, Hapus) | Batal: data tetap. Ya: data terhapus |
| 11 | Cari & filter (mis. lokasi Lab KOMJAR) | Hanya baris yang cocok tampil |
| 12 | Buka di ukuran layar ponsel | Menu jadi tombol, tabel bisa digeser |
| 13 | Buat akun dengan NIM berhuruf / kurang dari 12 digit / sudah terdaftar | Ditolak dengan pesan sesuai |
| 14 | Login mahasiswa memakai NIM | Masuk seperti login dengan username |
| 15 | Pilih kategori di form tambah | Kode barang terisi otomatis (mis. `KOM-004`) |
| 16 | Tekan *Cetak* setelah memfilter | Laporan berisi baris yang cocok, siap cetak / PDF |
| 17 | Mahasiswa mengajukan pinjam melebihi stok / tanggal kembali sebelum tanggal pinjam | Ditolak dengan pesan |
| 18 | Admin menyetujui pengajuan | Status Dipinjam, stok tersedia berkurang |
| 19 | Admin menghapus barang yang sedang dipinjam | Ditolak: "masih dipinjam" |
| 20 | Admin menandai barang dikembalikan | Status Dikembalikan, stok tersedia pulih |

Dokumentasi lengkap (deskripsi masalah, struktur tabel, alur MVC dan login, tangkapan layar,
naskah video) ada di [`docs/DOKUMENTASI.md`](docs/DOKUMENTASI.md).

## Sumber & Bantuan

- Framework: CodeIgniter 3 (British Columbia Institute of Technology, lisensi MIT)
- Tampilan: Bootstrap 5.3 dan Bootstrap Icons (lisensi MIT), font Poppins (Google Fonts, OFL)
- Logo dan ikon kategori dibuat sendiri di Canva; foto gedung diambil sendiri.
- Inspirasi gaya tampilan: video TikTok "Website edukasi sampah" oleh Rizafi – Fullstack Developer
  (navbar kapsul, hero bergambar, kartu statistik). Tidak ada kode yang disalin dari sumber tersebut.
- **Bantuan AI**: kerangka kode dan dokumentasi disusun dengan bantuan Claude (Anthropic),
  kemudian dipelajari, diuji, dan disesuaikan oleh penulis. Penulis memahami dan dapat menjelaskan
  seluruh alur kode saat demonstrasi.
- Seluruh data di `db_rinjani.sql` adalah data contoh (dummy).
