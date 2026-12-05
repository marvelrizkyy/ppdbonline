# PPDB Online — SMK PGRI 2 PONOROGO

Aplikasi PPDB PHP native dengan PDO/MySQL. Jurusan yang tersedia hanya RPL dan TKJ; status pendaftaran adalah `Menunggu`, `Diterima`, dan `Ditolak`.

## Setup XAMPP

1. Letakkan folder proyek pada `C:\xampp\htdocs\ppdbonline` (atau gunakan folder XAMPP yang sesuai).
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih **Import**, lalu impor `database\database.sql`. Impor ulang akan menghapus dan membuat ulang tabel PPDB berikut datanya.
4. Konfigurasi bawaan `app\config\config.php`: host `127.0.0.1`, database `db_ppdb`, username MySQL `root`, password kosong, serta `BASE_URL` `/ppdbonline`. Ubah kredensial database jika instalasi lokal Anda berbeda.
5. Buka base URL **http://localhost/ppdbonline/**. URL admin **http://localhost/ppdbonline/admin/login.php**.

## Akun admin awal

- Username: `admin`
- Password: `12345678`

Password awal sudah disimpan sebagai hash `password_hash()` pada tabel `admin`. Ganti password sebelum penggunaan produksi dengan membuat hash PHP memakai `password_hash('password-baru', PASSWORD_DEFAULT)` lalu memperbarui kolom `admin.password` untuk akun tersebut.

## Fitur

- Halaman publik: beranda, informasi, jurusan, pengumuman dari database, pendaftaran, cek status, hasil, dan bukti cetak.
- Pendaftaran meminta tepat sembilan data wajib, mengonfirmasi data melalui modal sebelum penyimpanan, memvalidasi NISN unik 10 digit, dan mengunci baris kuota dalam transaksi sebelum insert.
- Admin: login/logout, dashboard statistik dan grafik, daftar pendaftar dengan pencarian/filter/paginasi, detail, edit, hapus, perubahan status, pengaturan kuota, dan CRUD pengumuman.
- Form admin dan publik memakai CSRF, PDO prepared statements, session cookies HttpOnly/SameSite, escaping HTML, dan password verification.

## Struktur

```text
admin/                 Halaman admin dan pengelolaan
app/config/            Konfigurasi dan PDO
app/includes/          Bootstrap sesi, fungsi bersama, header/footer
assets/css/            style.css, admin.css, print.css
assets/js/             script.js, validasi.js, admin.js
database/database.sql  Skema dan seed db_ppdb
```

## Pemeriksaan

Periksa seluruh file PHP dengan PowerShell:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Impor database membutuhkan server MySQL/MariaDB yang berjalan. Jalankan aplikasi pada jaringan tepercaya dan gunakan HTTPS serta kredensial database terbatas untuk deployment.
