# Ruang Klaim — Medical Go (Frontend Laravel Blade)

Portal verifikasi klaim BPJS rumah sakit dengan alur resmi **10 tahap**:
01 verifikasi pasien (administrasi), 02 pencatatan klinis awal (petugas
klinis/perawat), 03 keputusan pemeriksaan penunjang (dokter: perlu/tidak
perlu lab), 04 hasil penunjang laboratorium, 05 analisis dan diagnosis
dokter dibantu AI demo, 06 ringkasan/resume verifikator/coder, 07
pencocokan regulasi dan grouping (Ditanggung/Bersyarat/Tidak
ditanggung), 08 konfirmasi manusia sebelum pasien diberi tahu, 09
penetapan dan pengajuan klaim e-Klaim simulasi (petugas berwenang), 10
audit log dan umpan balik. Desain mengikuti frame Figma **"Medical Go"**
(Lo-fi): sidebar/panel
navy `#0A1628`, aksen mint `#B8F0D8`, tombol teal `#007A6E`, latar
`#F4F8F7`, kartu putih radius 12–16, eyebrow teal uppercase.

Ini paket **frontend** (Laravel 12 + Blade, tanpa build step: CSS/JS polos
di `public/`). Data pasien, angka, dan berkas di dalamnya adalah
**simulasi demo** — jangan masukkan data pasien asli teridentifikasi.

## Pemetaan frame Figma → route

| # | Frame Figma | Route | View Blade |
|---|---|---|---|
| 1 | Landing page | `GET /` | `landing.blade.php` |
| 2 | Masuk rumah sakit | `GET /masuk` | `auth/login.blade.php` |
| 3 | Registrasi rumah sakit | `GET /daftar` | `auth/register.blade.php` |
| 4 | Pendaftaran tercatat | `GET /daftar/tercatat` | `auth/registered.blade.php` |
| 5 | Dashboard | `GET /dashboard` | `dashboard.blade.php` |
| 6 | Profil rumah sakit | `GET /profil-rumah-sakit` | `hospital/profile.blade.php` |
| 9 | Verifikasi pasien (01) | `GET /tahap/verifikasi-pasien` | `stages/show.blade.php` |
| 10 | Pencatatan gejala (02) | `GET /tahap/pencatatan-gejala` | `stages/show.blade.php` |
| 11 | Keputusan pemeriksaan lab (03) | `GET /tahap/keputusan-lab` | `stages/show.blade.php` |
| 12 | Hasil laboratorium (04) | `GET /tahap/hasil-laboratorium` | `stages/show.blade.php` |
| 13 | Analisis dokter (05) | `GET /tahap/analisis-dokter` | `stages/show.blade.php` |
| 14 | Ringkasan klasifikasi (06) | `GET /tahap/ringkasan-klasifikasi` | `stages/show.blade.php` |
| 15 | Pencocokan regulasi BPJS (07) | `GET /tahap/pencocokan-regulasi` | `stages/show.blade.php` |
| 16 | Konfirmasi manusia (08) | `GET /tahap/konfirmasi-manusia` | `stages/show.blade.php` |
| 17 | Penetapan dan pengajuan klaim (09) | `GET /tahap/penetapan-dan-klaim` | `stages/show.blade.php` |
| 18 | Audit log dan umpan balik (10) | `GET /tahap/audit-umpan-balik` | `stages/show.blade.php` |
| — | Jalur tanpa laboratorium | `GET /tahap/jalur-tanpa-laboratorium` | `stages/show.blade.php` (varian tahap 05) |
| — | Tinjauan manual | `GET /tahap/tinjauan-manual` | `stages/show.blade.php` (varian tahap 07) |
| — | Pengajuan klaim tercatat | `GET /tahap/pengajuan-tercatat` | `stages/show.blade.php` (varian tahap 10) |

Isi dan teks tiap tahap/varian didefinisikan satu tempat di
`app/Support/DemoData.php` (judul sidebar/kartu/landing yang berbeda
antarframe, panel, isian contoh, penanggung jawab, tombol aksi).

### Alur 10 tahap

- Landing → **Masuk** / **Daftar akun** / **Ajukan akses** (→ registrasi).
- Registrasi → **Ajukan pendaftaran** → Pendaftaran tercatat →
  **Kembali ke halaman masuk**.
- Masuk → Dashboard. Akun contoh per peran alur Figma (kata sandi semua `demo123`): `administrasi@contoh.invalid` Petugas administrasi (01), `klinis@contoh.invalid` Petugas klinis (02), `dokter@contoh.invalid` Dokter pemeriksa (03 & 05), `lab@contoh.invalid` Petugas laboratorium (04), `verifikator@contoh.invalid` Verifikator klaim (06, 07 & 08), `berwenang@contoh.invalid` Petugas berwenang (09 & 10). Peran aktif tampil di kanan atas, dashboard, dan Profil rumah sakit.
- Dashboard → **Buka tahap saya** (tahap 01: isi data pasien + upload dokumen + verifikasi, satu pintu)
  atau kartu/sidebar sepuluh tahap; **Lanjutkan tinjauan** → tahap 07.
- Tahap berjalan 01→10 berurutan; tombol lanjut hanya ke tahap
  berikutnya yang sah (target POST di luar urutan ditolak server) dan
  gerbang server menolak lanjut bila tahap ini/tahap sebelumnya belum
  lengkap atau keputusan menahan.
- Tahap 03 bercabang: **Perlu pemeriksaan lab** → tahap 04;
  **Tidak perlu pemeriksaan lab** → Jalur tanpa laboratorium.
- Tahap 07 hasil Ditanggung (AMAN) / Bersyarat (HATI-HATI, wajib alasan
  verifikator) / Tidak ditanggung (BERHENTI, berkas tertahan);
  **Tidak cocok / perlu verifikasi** → Tinjauan manual (catatan tindak
  lanjut + sumber resmi wajib tercatat sebelum kembali ke tahap 07).
- Tahap 08 konfirmasi manusia internal; hasil disampaikan admin/dokter
  ke pasien/keluarga sebelum lanjut.
- Tahap 09 penetapan dan pengajuan e-Klaim **simulasi** oleh petugas
  berwenang → tahap 10 audit log hash-chain dan umpan balik hasil BPJS
  simulasi (Disetujui/Pending/Dikoreksi) → Pengajuan klaim tercatat
  (referensi contoh SIM-MG-xxxx; tidak ada data terkirim ke BPJS).

Dua teks anotasi di pohon Figma ("tambah dashboard hasil laboratorium",
"harusnya dari dokter") adalah catatan perancang, bukan isi layar,
sehingga tidak ditampilkan.

### Perangkat yang dipertahankan (di luar frame Figma)

| Perangkat | Route | Keterangan |
|---|---|---|
| Panel Input Kode Manual | `/panel-kode-manual` | Cek format ICD-10/ICD-9-CM, dagger †/asterisk *, mode INA-CBG vs iDRG (POST `/panel-kode-manual/cek`) |
| AI demo | `/ai-demo` | Simulasi pencocokan regulasi, berlabel demo, bukan penetapan |
| Manual book | `/manual-book` | Panduan pemakaian (accordion) |
| Status database | `/api-status` | Proxy server-side ke backend demo `/api/health` |

Ketiganya tampil di sidebar bagian **PERANGKAT** beserta indikator status
database, agar tidak mengubah isi frame Figma.

**Backend demo:** indikator status database memeriksa Cloudflare Worker
demo yang sudah berjalan lewat `RUANG_KLAIM_API_URL` di `.env`
(default: `https://ruang-klaim-api.ariefrachmanf.workers.dev`). Bila
kosong, frontend berjalan penuh dengan data simulasi lokal. Tidak ada
secret di paket ini.

Struktur standar Laravel: `routes/web.php`, `app/Http/Controllers/`,
`app/Support/DemoData.php` (data simulasi + definisi tahap/varian),
`resources/views/` (Blade), `public/css/medical-go.css`,
`public/js/medical-go.js`, `config/ruang-klaim.php`, `.env.example`,
`composer.json`.

## Cara menjalankan

Syarat: PHP ≥ 8.2 dan Composer.

### Opsi A — langsung dari paket ini (disarankan)

```bash
cd ruang-klaim-laravel
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
php artisan serve
```

Buka <http://localhost:8000>. Login demo: pilih satu akun contoh per peran
di halaman masuk (kata sandi `demo123`); peran ditentukan dari akun itu. Registrasi demo
langsung menuju halaman Pendaftaran tercatat.

Database tidak wajib untuk demo (sesi & cache memakai file). Bila ingin
migrasi standar Laravel:

```bash
# buat file kosong database/database.sqlite, lalu:
php artisan migrate
```

### Opsi B — XAMPP (Windows)

1. Salin folder `ruang-klaim-laravel` ke `C:\xampp\htdocs\`.
2. Jalankan `composer install`, salin `.env.example` menjadi `.env`, lalu
   `php artisan key:generate` dari terminal di folder itu
   (pastikan `php` XAMPP ada di PATH, mis. `C:\xampp\php`).
3. Nyalakan Apache di XAMPP Control Panel.
4. Buka `http://localhost/ruang-klaim-laravel/public`
   (document root Laravel adalah folder `public/`; `.htaccess` sudah disertakan).
   Lebih rapi: buat VirtualHost dengan `DocumentRoot` ke folder `public`.

Alternatif tanpa Apache: tetap pakai `php artisan serve` seperti Opsi A —
paling bebas ribet untuk presentasi.

### Opsi C — menimpa proyek Laravel baru

```bash
composer create-project laravel/laravel ruang-klaim
# salin dari paket ini ke proyek baru: app/, routes/web.php,
# resources/views/, public/css/, public/js/, config/ruang-klaim.php
# tambahkan RUANG_KLAIM_API_URL ke .env, lalu:
php artisan serve
```

## Konfigurasi

Di `.env`:

```dotenv
RUANG_KLAIM_API_URL=https://ruang-klaim-api.ariefrachmanf.workers.dev
RUANG_KLAIM_DEMO_MODE=true
```

- `RUANG_KLAIM_API_URL` — backend demo untuk status database. Kosongkan
  untuk mode simulasi lokal penuh.
- Login saat ini **demo** (middleware `demo.auth`, sesi `demo_user`).
  Untuk produksi ganti dengan auth Laravel sungguhan dan simpan berkas
  lewat Eloquent/API; titik sambungnya ditandai komentar di controller.
- AI demo adalah simulasi lokal berlabel demo. AI membantu menandai
  kecocokan regulasi; penetapan kelas dan pengajuan klaim tetap oleh
  petugas berwenang.

## Batasan jobdesk per peran

Dashboard dibatasi sesuai ruang lingkup jobdesk tiap akun: menu tahap lain tidak ditampilkan, dan membuka URL tahap lain langsung ditolak (web live: halaman "di luar jobdesk"; Laravel: 403). Tombol lanjut ke tahap peran lain menjadi serah-terima berkas, bukan membuka tahap itu.

| Akun | Terbuka | Terkunci |
|---|---|---|
| administrasi@contoh.invalid | 01 Verifikasi pasien (isi data + upload + verifikasi) | 02–10, panel kode, AI demo |
| klinis@contoh.invalid | 02 Pencatatan gejala | 01, 03–10, panel kode, AI demo |
| dokter@contoh.invalid | 03 Keputusan lab, 05 Analisis dokter, jalur tanpa lab | 01, 02, 04, 06–10, panel kode, AI demo |
| lab@contoh.invalid | 04 Hasil laboratorium | 01–03, 05–10, panel kode, AI demo |
| verifikator@contoh.invalid | 06 Ringkasan, 07 Pencocokan regulasi, 08 Konfirmasi manusia, tinjauan manual, panel kode manual, AI demo | 01–05, 09–10 |
| berwenang@contoh.invalid | 09 Penetapan dan pengajuan klaim, 10 Audit dan umpan balik, pengajuan tercatat | 01–08, panel kode, AI demo |

Dashboard, profil rumah sakit, dan manual book terbuka untuk semua akun yang masuk. Kata sandi semua akun contoh: `demo123`.

## Verifikasi KYC dokumen (tahap 01)

Tahap 01 adalah penerimaan berkas baru: kartu mulai benar-benar
kosong dan siap input mode edit, mode dokumen bawaan lengkap
(KTP + kartu BPJS), nomor berkas baru mulai `MG-0256` dan naik satu
setiap serah-terima berhasil. Sesudah serah, kartu langsung kosong
lagi untuk pasien berikutnya; berkas yang diserahkan masuk antrean
petugas klinis dan histori dengan nomor dan nama pasiennya sendiri,
dan snapshot ringkasannya tampil di tahap berikutnya. Sesi tahap 01
lama dibersihkan sekali saat pertama dibuka sesudah pembaruan ini,
agar data contoh lama tidak muncul kembali.

Seperti pembukaan akun bank: petugas administrasi mengisi & menyimpan
data pasien dan mengunggah foto/PDF dokumen di tahap 01
dokumen identitas. Tulisan dibaca OCR lokal gratis di browser
(Tesseract.js untuk foto, pdf.js untuk PDF; foto tidak dikirim ke
layanan AI) atau diketik manual. Kolom **Data terbaca dari dokumen**
(nama, tanggal lahir, NIK, nomor BPJS, tanggal kunjungan) bisa diubah
sewaktu-waktu bila OCR salah membaca; setiap perubahan langsung
memperbarui panel banding (Sama/Beda/Belum terbaca per field) dan
gerbangnya. Tombol **Verifikasi & lanjut** hanya aktif bila dokumen
ada dan semua field wajib Sama; server menegakkan gerbang yang sama.
Dokumen unggahan tersimpan di `storage/app/dokumen-demo` (sesi demo,
pratinjau hanya akun administrasi). Jangan unggah dokumen pasien asli
di demo; produksi wajib penyimpanan terenkripsi + retensi resmi.
