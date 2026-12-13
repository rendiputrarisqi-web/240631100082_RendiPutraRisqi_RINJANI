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
| Admin | `admin` | `admin123` | Melihat, menambah, mengubah, menghapus |
| Mahasiswa | `mahasiswa` | `mahasiswa123` | Hanya melihat dan mencari |

- **Buat akun**: pengguna baru dapat mendaftar sendiri dan otomatis berperan mahasiswa.
  Akun admin hanya dibuat langsung di database.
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

## Struktur Folder (bagian yang dibuat)

```
application/
├── config/
│   ├── autoload.php          # memuat database, session, form_validation, helper
│   ├── config.php            # base_url
│   ├── database.php          # koneksi ke db_rinjani
│   └── routes.php            # default_controller = home, rute login/daftar/logout
├── core/
│   └── MY_Controller.php     # cek login + hanya_admin() untuk semua halaman
├── controllers/
│   ├── Auth.php              # login, buat akun, logout
│   ├── Home.php              # halaman utama
│   └── Inventaris.php        # CRUD inventaris
├── helpers/
│   └── format_helper.php     # tanggal_indo(), angka(), kelas_kondisi(), ikon_kategori()
├── models/
│   ├── Inventaris_model.php
│   └── User_model.php
└── views/
    ├── auth/login.php, daftar.php
    ├── templates/header.php, footer.php
    ├── home/index.php
    └── inventaris/index.php, form.php
assets/
├── css/style.css
├── js/app.js
└── img/                      # foto hero, logo, favicon, ikon kategori
database/
└── db_rinjani.sql            # tabel inventaris + users beserta data contoh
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
   `database/db_rinjani.sql` → **Kirim**. Database `db_rinjani` beserta tabel `inventaris` dan `users`
   akan terbuat.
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
| Keluar | `http://localhost/rinjani/index.php/logout` |

## Pengujian

| No | Skenario | Hasil |
|---|---|---|
| 1 | Buka aplikasi tanpa login | Diarahkan ke halaman login |
| 2 | Login dengan password salah | Pesan "Username atau password salah." |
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
