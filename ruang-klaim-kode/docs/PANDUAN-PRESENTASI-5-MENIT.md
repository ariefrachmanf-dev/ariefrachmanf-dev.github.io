# Panduan Presentasi Ruang Klaim (5–7 Menit) — versi final 18 Des 2026, demo 10 tahap lengkap

Untuk tim Arief yang presentasi ke orang rumah sakit, sekitar 18–19 Des 2026.
Panduan ini menggantikan versi tahap 03: sekarang alur 10 tahap resmi sudah isi
penuh semua, bukan rangka. Jangan pakai panduan lama.

## Link dan akun

- Web: https://ariefrachmanf-dev.github.io/ruang-klaim/?v=20261218tahap10
- Semua akun kata sandinya sama: `demo123`. Di halaman login, ketuk akunnya
  untuk mengisi email dan kata sandi, lalu masuk.
  - `administrasi@contoh.invalid` — Dewi Lestari, petugas administrasi (tahap 01)
  - `klinis@contoh.invalid` — Bimo Prasetyo, petugas klinis (tahap 02)
  - `dokter@contoh.invalid` — dr. Rahma Aditya, dokter pemeriksa (tahap 03 & 05)
  - `lab@contoh.invalid` — Andi Saputra, petugas laboratorium (tahap 04)
  - `verifikator@contoh.invalid` — Rani Putri, verifikator klaim (tahap 06, 07 & 08)
  - `berwenang@contoh.invalid` — Maya Kusuma, petugas berwenang (tahap 09 & 10)
- Tiap akun hanya membuka tahap sesuai tugasnya; tahap lain terkunci dan
  tertulis siapa penanggung jawabnya. Refresh tetap di dashboard/tahap yang
  sama. Tombol **Keluar** satu, di kanan atas. Penjelasan lengkap ada di
  tombol **?** (manual book).
- Satu berkas aktif berjalan estafet tahap 01–10, nama pasiennya nyambung,
  ditandai **BERKAS AKTIF** di antrean peran lain. Tahap 01 selalu mulai dari
  berkas baru kosong (contoh MG-0256); sesudah diserahkan, kartu kosong lagi
  dengan nomor berikutnya.
- **Anti-duplikat:** kunjungan sama (pasien + SEP sama, atau tanggal + poli
  sama) tidak bisa dikirim ulang; pasien yang sama tetap bisa berobat lagi
  sebagai kunjungan baru dengan SEP dan tanggal baru. Pemeriksaan instan.
- Data terkunci sesudah disimpan, pola **Edit/Simpan** di tiap tahap. Nomor
  kartu dan NIK tersensor, ikon mata untuk melihat/menyembunyikan.
- **Histori pekerjaan saya** ada di dashboard tiap akun.

## Alur presentasi

1. **Administrasi, tahap 01** (1,5 menit). Login administrasi, **Mulai
   verifikasi pasien baru**. Tiga langkah: foto dokumen identitas (unggah +
   pratinjau, OCR lokal di browser, wajib dikoreksi manusia), data pasien,
   kepesertaan & kunjungan (status aktif, tunggakan, kelas rawat, rujukan,
   SEP, poli, keluhan awal). Hasil **Layak lanjut** atau **Bermasalah sejak
   awal** dengan alasan; tombol lanjut terkunci kalau bermasalah. Tunjukkan
   mode KTP + kartu BPJS, **KTP saja** (nomor dicari dari NIK), dan **tidak
   ada BPJS** = pasien umum, ditandai bukan klaim BPJS, di luar ruang lingkup.
   Kalimat kunci: "Masalah kepesertaan ketahuan di pintu masuk, bukan
   setelah klaim ditolak."
2. **Klinis, tahap 02** (45 detik). Serahkan, keluar, login klinis. Berkas
   sama muncul bertanda BERKAS AKTIF, ringkasan tahap 01 hanya-baca di atas,
   pencatatan klinis awal dan tanda vital lengkap (anak: frekuensi napas
   menurut umur, tarikan dinding dada). Kosong langsung diperingatkan,
   serah ke dokter terkunci kalau belum lengkap.
3. **Dokter, tahap 03 keputusan lab** (45 detik). Login dokter. Penilaian
   dan diagnosis kerja (bukan diagnosis akhir/kode klaim), lalu **perlu lab**
   dengan order terstruktur (jenis, indikasi wajib, prioritas) atau **tanpa
   lab** dengan alasan, pemantauan, dan tanda bahaya wajib.
4. **Lab, tahap 04 + dokter tahap 05** (1 menit). Login lab: order tahap 03
   hanya-baca, hasil terstruktur dengan nilai rujukan dan flag
   abnormal/kritis. Login dokter lagi: analisis dari klinis + hasil lab,
   diagnosis utama/sekunder, terapi, tindakan, usulan kode AI demo berlabel
   jelas. Tekankan usulan AI bukan keputusan.
5. **Verifikator, tahap 06 ringkasan + tahap 07 regulasi** (1,5 menit).
   Login verifikator. Tahap 06 resume terstruktur tahap 01–05 hanya-baca
   plus cek kelengkapan bukti. Tahap 07 mesin aturan empat lapis: kamus
   ICD-10/ICD-9-CM, kaidah INA-CBG/iDRG, kriteria bukti, BA Kemenkes–BPJS
   2024, dengan peringkat kepercayaan sumber. Koder mengunci kode,
   verifikator memeriksa; Hasilnya **Ditanggung** (gerbang AMAN), **Bersyarat** (HATI-HATI, wajib alasan verifikator/dua kunci), atau **Tidak ditanggung** (BERHENTI, tidak bisa dilewati). Contoh cepat di Input Kode
   Manual: ketik `M01.3` sendirian → berhenti, kode asterisk wajib pasangan
   penyebab; itu bukti sistem menahan, bukan meloloskan.
6. **Verifikator, tahap 08 konfirmasi manusia** (30 detik). Masih login
   verifikator. Hasil tahap 07 dikonfirmasi manusia internal sebelum pasien
   diberi tahu, wajib terutama untuk **Bersyarat/Tidak ditanggung**; AI
   tidak memutuskan sendiri. Catatan dasar wajib, lalu admin/dokter
   menyampaikan hasil ke pasien/keluarga dan penyampaian itu dicatat.
   Kalimat kunci: "Pasien tidak pernah menerima keputusan mentah AI."
7. **Petugas berwenang, tahap 09 penetapan dan pengajuan** (30 detik).
   Login berwenang. Ringkasan tahap 07+08 hanya-baca, klaim ditetapkan
   dengan catatan wajib, nomor SEP dan grouping final tampil, manusia
   mengajukan lewat e-Klaim **simulasi berlabel** (tidak ada auto-submit).
   Contoh pilot berlabel di halaman: bronchopneumonia anak grouping
   J-4-16-I Rp4.911.300 turun ke J-4-21-I Rp3.803.900, selisih
   Rp1.107.400 karena antibiotik injeksi <5 hari — contoh pilot dari
   klien, bukan data berkas aktif.
8. **Tahap 10 audit log dan umpan balik** (30 detik). Audit trail
   hash-chain tahap 01–10 tampil; hasil verifikasi BPJS simulasi
   **Disetujui/Pending/Dikoreksi** dimasukkan sebagai umpan balik dengan
   alasan dan tindak lanjut. Pending dinyatakan bukan uang hilang.
   Perubahan aturan/model hanya lewat peninjauan, validasi, dan rilis
   berversi — sistem tidak belajar otomatis tanpa kontrol.

## Kalimat kunci

- "AI menyiapkan bukti, manusia memutuskan. AI tidak menetapkan diagnosis,
  kode, atau klaim sendiri."
- "Status keaktifan peserta bukan ditebak AI. Produksi menyambung ke
  database BPJS lewat bridging resmi (VClaim): kami sediakan konektornya,
  tim IT rumah sakit memasang kredensial resminya."
- "Pasien umum tanpa BPJS di luar ruang lingkup; cukup ditandai bukan klaim
  BPJS dan diarahkan ke jalur umum rumah sakit."
- "Keputusan yang kami minta: Fase 0 untuk membuktikan angka di rumah sakit
  Bapak/Ibu, bukan janji selisih hilang."

## Batas jujur demo (jangan dilebihkan)

- Demo alur 10 tahap isi penuh dengan data contoh fiktif, lokal/sesi.
  Kepesertaan, SEP, dan e-Klaim masih simulasi, **belum terhubung
  BPJS/VClaim** — integrasi produksi Fase 0 lewat konektor di atas.
- AI demo adalah pencocokan kata kunci berlabel, bukan AI sungguhan. Kamus
  kode demo terbatas; kamus ICD-IM resmi dipasang Fase 0 lewat RS/Kemenkes.
- Akun demo publik, kata sandi diketahui; **jangan unggah dokumen pasien
  asli**. OCR lokal di browser, hasil wajib dikoreksi manusia.
- Paket backend Laravel 12 versi yang sama siap dan teruji boot kalau tim
  IT RS bertanya stack. Backend online publik belum dipasang.
- Syarat lanjut tertulis sebelum kerja produksi: bukti klien, kontrak,
  peran, bayaran dan pembayaran di muka; awal hanya Fase 0; hasil kerja
  milik tim sampai dibayar.

## Latihan sebelum hari H

- Latih alur sekali ujung-ke-ujung termasuk ganti akun administrasi →
  klinis → dokter → lab → dokter → verifikator → berwenang, pakai satu
  berkas yang sama.
- Buka link persis di atas di perangkat presentasi (penanda
  `?v=20261218tahap10`); penanda versi final: ada tahap 08 konfirmasi
  manusia, tahap 09 penetapan/pengajuan, tahap 10 audit dan umpan balik. Kalau belum tampil, itu
  cache, jangan presentasikan sebagai final dulu.
- Siapkan jawaban jujur "sudah nyambung BPJS belum?": belum, konektor kami
  sediakan, kredensial resmi dari rumah sakit.
