# Ruang Klaim — Demo Verifikasi Klaim BPJS Rumah Sakit

Repo tim untuk demo Ruang Klaim (Medical Go): alur estafet 10 tahap
verifikasi klaim BPJS, dari verifikasi pasien sampai audit dan umpan balik.

**Status: DEMO / SIMULASI.** Bukan sistem produksi.

- Data pasien di repo ini contoh fiktif. **Jangan masukkan data pasien
  asli teridentifikasi** ke demo, repo, atau web publik.
- BPJS / SEP / e-Klaim / VClaim **belum tersambung**; pengajuan di demo
  adalah simulasi berlabel. Konektor disediakan tim, kredensial dipasang
  rumah sakit pada fase produksi.
- Usulan kode "AI demo" adalah pencocokan kata kunci, bukan AI sungguhan
  dan bukan kode final. Manusia (dokter, koder, verifikator, petugas
  berwenang) yang memutuskan.
- Kamus resmi ICD-10 / ICD-9-CM / ICD-IM dan grouper resmi INA-CBG/iDRG
  belum terhubung; itu syarat Fase 0 bersama rumah sakit.
- Pending bukan uang hilang. Tidak ada janji selisih klaim hilang.

## Isi repo

- `web/index.html` — demo web satu berkas (versi live di GitHub Pages:
  https://ariefrachmanf-dev.github.io/ruang-klaim/ )
- `laravel/` — paket Laravel 12 demo (tanpa `vendor/` dan tanpa `.env`;
  salin `.env.example` menjadi `.env`, lalu `composer install` dan
  `php artisan key:generate` di mesin sendiri)
- `docs/` — panduan presentasi, panduan uji coba manual satu episode,
  laporan kesesuaian klien, ERD, dan audit referensi

## Alur 10 tahap

1. Verifikasi pasien dan kepesertaan — Admin
2. Pencatatan klinis awal — Petugas klinis/perawat
3. Keputusan pemeriksaan penunjang — Dokter
4. Hasil penunjang — Petugas lab/radiologi
5. Analisis dan penetapan diagnosis — Dokter (dibantu AI demo)
6. Ringkasan/resume klaim — Verifikator/koder
7. Pencocokan regulasi dan grouping — Koder + verifikator
   (Ditanggung / Bersyarat / Tidak ditanggung)
8. Konfirmasi manusia sebelum pasien diberi tahu — Verifikator internal
9. Penetapan dan pengajuan klaim — Petugas berwenang (simulasi)
10. Audit log dan umpan balik — Sistem + tim klaim

## Akses tim

Repo ini privat. Anggota tim diundang sebagai collaborator oleh pemilik
repo (Settings → Collaborators → Add people, memakai username GitHub
masing-masing). Jangan membagikan kata sandi atau token lewat chat.
