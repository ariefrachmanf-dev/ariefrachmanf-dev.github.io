# Ruang Klaim — AI Klaim BPJS Rumah Sakit

Demo web alur klaim BPJS rumah sakit 10 tahap estafet jobdesk (Medical Go),
sesuai alur resmi 10 langkah. Satu berkas yang sama berjalan dari peran ke peran:
01 kepesertaan/KYC anti-duplikat, 02 klinis awal, 03 keputusan lab,
04 hasil lab, 05 analisis dokter, 06 ringkasan, 07 pencocokan regulasi
dan grouping (Ditanggung/Bersyarat/Tidak ditanggung), 08 konfirmasi
manusia sebelum pasien diberi tahu, 09 penetapan dan pengajuan klaim,
10 audit log dan umpan balik.

Prinsip: AI menyiapkan bukti, manusia memutuskan. Tidak ada auto-submit
ke e-Klaim, gerbang merah tidak bisa di-override, gerbang kuning wajib
dua kunci plus alasan tertulis, audit trail hash-chain tahap 01–10, hasil verifikasi BPJS simulasi
(disetujui/pending/dikoreksi) masuk sebagai umpan balik, perubahan
aturan/model hanya lewat peninjauan, validasi, dan rilis berversi.

Live: https://ariefrachmanf-dev.github.io/ruang-klaim/?v=20261218tahap10

## Menjalankan

Buka `index.html` di browser, atau aktifkan GitHub Pages dari branch
`main` folder root. Login demo per jobdesk (kata sandi `demo123`, ketuk
akunnya di halaman login). Manual book ada di tombol **?**.

## Batas jujur demo

Data contoh fiktif, demo lokal/sesi. BPJS/SEP/e-Klaim masih simulasi,
belum tersambung VClaim sungguhan: konektor disediakan tim, kredensial
resmi dipasang rumah sakit. AI demo bukan AI sungguhan, kamus ICD-IM
resmi adalah syarat Fase 0. Jangan unggah data pasien asli teridentifikasi
ke demo publik ini. Paket backend Laravel 12 ada di repo kerja terpisah.
Diagram ERD ada di `ERD.md`.
