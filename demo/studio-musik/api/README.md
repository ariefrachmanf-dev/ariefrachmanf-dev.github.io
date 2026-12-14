# Dashboard Admin StudioMusik — jalan di XAMPP

Dashboard admin (`admin/index.html`) sekarang **mode demo**: data contoh
tersimpan di browser (localStorage), belum terhubung MySQL. Folder `api/` ini
adalah jembatan ke database tugas CRUD kamu: XAMPP + phpMyAdmin + MySQL/MariaDB
`db_studio_musik`.

> File PHP **tidak jalan di GitHub Pages** — itu normal, GitHub Pages hanya
> menyajikan file statis. PHP jalan di laptop kamu lewat XAMPP.

## Cara jalan di laptop (XAMPP)

1. Buka XAMPP Control Panel, **Start** Apache dan MySQL.
2. Salin folder proyek ini (yang berisi `index.html`, `admin/`, dan `api/`)
   ke `C:\xampp\htdocs\studio-musik\`.
3. Buka `http://localhost/phpmyadmin`, buat database **`db_studio_musik`**,
   lalu tab **Import** → pilih `api/db_studio_musik.sql` → Go.
   (File SQL-nya juga sudah membuat database-nya sendiri kalau belum ada.)
4. Cek `api/koneksi.php`: sesuaikan `$DB_USER` / `$DB_PASS` dengan MySQL kamu
   (default XAMPP biasanya user `root`, password kosong).
   **Jangan commit password asli ke GitHub.**
5. Buka dashboard: `http://localhost/studio-musik/admin/`
6. Tes API-nya langsung di browser:
   `http://localhost/studio-musik/api/crud.php?tabel=alat_musik`
   Kalau muncul JSON berisi data alat, koneksi database sudah jalan.

## Endpoint CRUD (`api/crud.php`)

| Method | URL | Fungsi |
|---|---|---|
| GET | `api/crud.php?tabel=alat_musik` | Daftar semua |
| GET | `api/crud.php?tabel=member&id=1` | Satu baris |
| POST | `api/crud.php?tabel=studio` | Tambah (body JSON) |
| PUT | `api/crud.php?tabel=booking&id=1` | Ubah (body JSON) |
| DELETE | `api/crud.php?tabel=alat_musik&id=1` | Hapus |

Tabel yang tersedia: `alat_musik`, `member`, `studio`, `booking`.
Status booking: `Menunggu`, `Disetujui`, `Selesai`, `Batal`.

## Langkah berikutnya (belum dikerjakan)

- Sambungkan `admin/index.html` ke `api/crud.php` pakai `fetch()`
  (ganti localStorage), supaya CRUD di dashboard benar-benar menulis ke MySQL.
- Tambahkan login admin sebelum dashboard dipakai di luar laptop sendiri.
