# Dokumentasi Proyek UAS Pemrograman CMS

## RINJANI — Ruang Inventaris Jurusan dan Instalasi Laboratorium

**Rendi Putra Risqi · 240631100082 · Pendidikan Informatika UTM · Gasal 2026/2027**

---

## 1. Deskripsi Masalah

Barang di laboratorium dan ruang jurusan (komputer, perangkat jaringan, kit mikrokontroler,
proyektor, furnitur, alat tulis) biasanya dicatat di buku atau spreadsheet yang tersebar di
beberapa orang. Akibatnya:

- sulit mengetahui **berapa jumlah** suatu barang dan **di ruang mana** barang itu berada;
- barang yang **rusak** tidak terpantau sehingga praktikum terganggu;
- pencarian data lambat karena tidak ada satu tempat penyimpanan yang terpusat.

## 2. Tujuan Aplikasi

1. Menyediakan satu tempat terpusat untuk mencatat inventaris jurusan dan laboratorium.
2. Memudahkan laboran/pengurus untuk menambah, melihat, mengubah, dan menghapus data barang.
3. Menampilkan ringkasan kondisi aset (jumlah unit, persentase kondisi baik, barang rusak).
4. Mempermudah pencarian barang berdasarkan nama, kode, kategori, lokasi, dan kondisi.

**Calon pengguna:** laboran, pengurus himpunan/jurusan, dan dosen pengampu praktikum.

## 3. Fitur

| Fitur | Keterangan |
|---|---|
| Halaman utama | Nama & identitas aplikasi, statistik, rekap per kategori, barang terbaru |
| Daftar data (Read) | Tabel barang dari MySQL, pencarian, filter, pagination 8 data per halaman |
| Tambah data (Create) | Form dengan validasi kolom wajib, kode unik, angka, tanggal |
| Ubah data (Update) | Form terisi data lama, validasi sama seperti tambah |
| Hapus data (Delete) | Modal konfirmasi; penghapusan hanya lewat metode POST |
| Pesan ke pengguna | Notifikasi sukses (toast) setelah tambah, ubah, hapus |
| Responsif | Bootstrap 5: navbar menyusut jadi tombol menu, tabel bisa digeser di ponsel |
| Login & buat akun | Admin dan mahasiswa; buat akun dengan NIM 12 digit; login dengan username atau NIM; tombol lihat password |
| Kode barang otomatis | Kode terisi sesuai kategori (mis. `KOM-004`) lewat `Inventaris::kode_berikutnya()` |
| Cetak / PDF | Laporan daftar barang siap cetak sesuai filter (`inventaris/cetak`) |
| Peminjaman | Mahasiswa mengajukan, admin menyetujui/menolak dan menandai pengembalian; stok tersedia dihitung otomatis |
| Tambahan (opsional) | Pencarian, filter, pagination, animasi saat scroll, loading screen |

## 4. Struktur Tabel

**Database:** `db_rinjani` **Tabel:** `inventaris`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_barang` | INT(11) UNSIGNED, AUTO_INCREMENT | **Primary key** |
| `kode_barang` | VARCHAR(20), UNIQUE | Kode inventaris, mis. `KOM-001` |
| `nama_barang` | VARCHAR(100) | Nama barang |
| `kategori` | VARCHAR(40) | Komputer & Laptop, Jaringan, Multimedia, dll. |
| `lokasi` | VARCHAR(60) | Lab / ruang penyimpanan |
| `jumlah` | INT(11) UNSIGNED | Jumlah barang |
| `satuan` | VARCHAR(20) | unit, set, buah, roll, rim, pak |
| `kondisi` | ENUM('Baik','Rusak Ringan','Rusak Berat') | Kondisi barang |
| `tanggal_masuk` | DATE | Tanggal barang diterima |
| `keterangan` | TEXT, NULL | Catatan tambahan (opsional) |
| `created_at` | DATETIME | Waktu data dibuat |
| `updated_at` | DATETIME, NULL | Waktu data terakhir diubah |

### Tabel `users` (untuk login)

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_user` | INT(11) UNSIGNED, AUTO_INCREMENT | **Primary key** |
| `username` | VARCHAR(50), UNIQUE | Nama pengguna |
| `nim` | VARCHAR(20), UNIQUE, NULL | NIM mahasiswa (diisi saat buat akun; akun admin dan contoh boleh kosong) |
| `password` | VARCHAR(255) | Hash dari `password_hash()`, bukan password asli |
| `nama` | VARCHAR(100) | Nama tampilan |
| `role` | ENUM('admin','mahasiswa') | Hak akses |

Akun contoh: `admin` / `admin123` (mengelola barang dan peminjaman) dan `mahasiswa` (atau NIM `240631100001`) / `mahasiswa123` (melihat dan meminjam).

### Tabel `peminjaman`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_pinjam` | INT(11) UNSIGNED, AUTO_INCREMENT | **Primary key** |
| `id_barang` | INT(11) UNSIGNED | **Foreign key** ke `inventaris.id_barang` |
| `id_user` | INT(11) UNSIGNED | **Foreign key** ke `users.id_user` (peminjam) |
| `jumlah` | INT(11) UNSIGNED | Jumlah unit yang dipinjam |
| `tanggal_pinjam` | DATE | Tanggal mulai pinjam |
| `tanggal_kembali` | DATE | Rencana tanggal kembali (maks. 30 hari) |
| `keperluan` | VARCHAR(255) | Alasan peminjaman |
| `status` | ENUM('Menunggu','Dipinjam','Ditolak','Dikembalikan') | Alur persetujuan |
| `dikembalikan_pada` | DATETIME, NULL | Waktu admin menandai barang kembali |
| `created_at`, `updated_at` | DATETIME | Waktu dibuat / diubah |

Stok tersedia = `inventaris.jumlah` − jumlah peminjaman berstatus **Dipinjam**.

### Alur login

1. Semua controller halaman (`Home`, `Inventaris`, `Peminjaman`) mewarisi `application/core/MY_Controller.php`.
   Di konstruktornya dicek `session->userdata('login')`; jika belum login, diarahkan ke `login`.
2. `Auth::login()` memvalidasi form, lalu `User_model->cek_login()` mencari akun (jika yang diketik 12 digit angka dicari sebagai NIM, selain itu sebagai username) dan mencocokkan password dengan `password_verify()`.
3. Jika cocok, data `nama` dan `role` disimpan di session dan pengguna diarahkan ke beranda.
4. Method `tambah`, `simpan`, `edit`, `update`, `hapus` memanggil `hanya_admin()`; mahasiswa yang mencoba akan dikembalikan ke daftar dengan pesan peringatan. Tombol Tambah/Ubah/Hapus juga disembunyikan di view untuk mahasiswa.
5. `Auth::logout()` menghapus data session.
6. `Auth::daftar()` menampilkan form buat akun. Validasi: nama minimal 3 karakter, username unik (`is_unique[users.username]`), NIM wajib 12 digit angka dan belum terdaftar (`numeric|exact_length[12]|is_unique[users.nim]`), password minimal 6 karakter dan harus sama dengan konfirmasi (`matches[password]`). Akun baru disimpan dengan `password_hash()` dan peran `mahasiswa`.

## 5. Alur MVC

```
Browser ──► routes.php ──► CONTROLLER (Inventaris.php)
                               │  1. ambil input & validasi (form_validation)
                               │  2. panggil MODEL
                               ▼
                          MODEL (Inventaris_model.php) ──► MySQL (tabel inventaris)
                               │  3. hasil query dikembalikan
                               ▼
                          CONTROLLER kirim $data ──► VIEW (inventaris/index.php, form.php)
                                                        │
Browser ◄──────────────── HTML + Bootstrap ◄────────────┘
```

| Bagian | File | Tugas |
|---|---|---|
| **Model** | `models/Inventaris_model.php`, `models/Peminjaman_model.php`, `models/User_model.php` | Semua query: `get_all`, `count_all`, `get_by_id`, `insert`, `update`, `delete`, `statistik`, `rekap_kategori`, `kode_sudah_ada`, `kode_berikutnya`, `tersedia`, `ubah_status`, `cek_login` |
| **View** | `views/templates/*`, `views/home/index.php`, `views/inventaris/*`, `views/peminjaman/*`, `views/auth/*` | Hanya menampilkan data; tidak ada query di view |
| **Controller** | `controllers/Home.php`, `controllers/Inventaris.php`, `controllers/Peminjaman.php`, `controllers/Auth.php` | Menerima request, validasi, memanggil model, memilih view, membuat flashdata |

### Contoh alur "Tambah Barang"

1. Pengguna membuka `inventaris/tambah` → `Inventaris::tambah()` menampilkan `inventaris/form.php`.
2. Form dikirim (POST) ke `inventaris/simpan` → `Inventaris::simpan()`.
3. `_aturan_validasi()` memasang aturan; `form_validation->run()` memeriksa isian.
   - Gagal → form tampil lagi, isian lama dipertahankan oleh `set_value()`, pesan error oleh `form_error()`.
   - Berhasil → `Inventaris_model->insert()` menyimpan ke MySQL.
4. `session->set_flashdata('sukses', ...)` lalu `redirect('inventaris')`.
5. Halaman daftar menampilkan toast "Barang baru berhasil ditambahkan".

### Contoh alur "Hapus Barang"

1. Tombol tempat sampah membuka modal Bootstrap; `app.js` mengisi nama barang dan alamat form.
2. Klik **Ya, Hapus** mengirim POST ke `inventaris/hapus/{id}`.
3. `Inventaris::hapus()` menolak jika bukan POST, memastikan data ada, lalu memanggil `delete()`.

## 6. Tangkapan Layar

Tangkapan layar diambil dari aplikasi yang berjalan di XAMPP (login sebagai admin).

| Halaman | Gambar |
|---|---|
| Halaman utama | ![Beranda](screenshots/01-beranda.png) |
| Daftar data (Read) | ![Daftar](screenshots/02-daftar.png) |
| Form tambah (Create) | ![Tambah](screenshots/03-tambah.png) |
| Validasi gagal | ![Validasi](screenshots/04-validasi.png) |
| Form ubah (Update) | ![Ubah](screenshots/05-ubah.png) |
| Konfirmasi hapus (Delete) | ![Hapus](screenshots/06-hapus.png) |
| Pesan sukses | ![Sukses](screenshots/07-sukses.png) |
| Tampilan ponsel | ![Mobile](screenshots/08-mobile.png) |
| Halaman login | ![Login](screenshots/09-login.png) |
| Halaman buat akun | ![Buat akun](screenshots/10-daftar.png) |

## 7. Naskah Video Demonstrasi (± 5 menit)

| Waktu | Yang ditampilkan | Yang diucapkan (ringkas) |
|---|---|---|
| 0:00–0:25 | Halaman login | Perkenalan diri, judul RINJANI dan kepanjangannya, masalah yang diselesaikan |
| 0:25–0:55 | Buat akun → login sebagai mahasiswa | Akun baru otomatis mahasiswa; tombol Tambah/Ubah/Hapus tidak muncul |
| 0:55–1:10 | Mahasiswa membuka `inventaris/tambah` lewat alamat | Ditolak dengan pesan "Hanya admin…" |
| 1:10–1:30 | Keluar → login sebagai admin | Peran admin, nama & label di navbar |
| 1:30–1:55 | phpMyAdmin → tabel `inventaris` dan `users` | Primary key, kode unik, password tersimpan sebagai hash |
| 1:55–2:20 | Beranda, daftar, cari & filter | Read: data diambil dari MySQL lewat model |
| 2:20–2:55 | Tambah barang (sekali kosong, sekali benar) | Create + validasi + pesan sukses |
| 2:55–3:15 | Ubah barang | Update, data lama terisi |
| 3:15–3:35 | Hapus barang (Batal, lalu Ya) | Delete dengan konfirmasi |
| (tambahan) | Pilih kategori di form tambah, lalu tombol Cetak | Kode otomatis dan laporan siap cetak |
| (tambahan) | Mahasiswa pinjam barang → admin setujui → tandai kembali | Relasi tabel `peminjaman` ke `inventaris` dan `users`, stok tersedia |
| 3:35–4:40 | VS Code: routes → `MY_Controller` → controller → model → view | Alur MVC dan alur login |
| 4:40–5:00 | Mode ponsel (DevTools) | Tampilan responsif, penutup |

## 8. Sumber & Bantuan

Lihat bagian **Sumber & Bantuan** di `README.md` (CodeIgniter 3, Bootstrap 5, inspirasi tampilan,
serta pernyataan penggunaan bantuan AI).
