# Laporan Kesesuaian Web Ruang Klaim terhadap Data Klien

Tanggal: 18 Desember 2026
Web yang dinilai: https://ariefrachmanf-dev.github.io/ruang-klaim/?v=20261218kartu10
Alur pembanding: alur resmi 10 langkah Arief.

## Kesimpulan jujur

Web **sudah sesuai arah dan alur kerja** yang diminta klien: verifikasi kepesertaan dan penyakit/tindakan terhadap regulasi BPJS sebelum hasilnya disampaikan dokter/admin ke pasien, manusia yang memutuskan, hasil Ditanggung/Bersyarat/Tidak ditanggung, dan umpan balik hasil BPJS.

Web **belum sesuai penuh sebagai sistem regulasi/grouping produksi**. Isi aturan, kamus kode, grouping INA-CBG/iDRG, tarif, dan AI-nya masih contoh/demo terbatas. Jadi untuk pitching sebagai demo alur dan bukti konsep: layak. Untuk dijanjikan sebagai sistem yang sudah menguasai regulasi klien: belum.

Voice note 24 menit berhasil ditranskrip lokal dengan Whisper, tetapi kualitas audio membuat banyak kata tidak pasti. Inti yang terbaca: klien menginginkan sistem verifikasi apakah penyakit/tindakan ditanggung BPJS atau tidak, dokter menyampaikan hasil ke pasien, target ketepatan sekitar 95% disebut sebagai harapan, perangkat lunak PC, AI yang belajar dari materi regulasi, cloud sebagai langkah awal dan lokal di rumah sakit sebagai tujuan akhir. Nama dan istilah dalam transkrip tidak dijadikan fakta karena tidak jelas.

## Per dokumen

### 1. Overview Sistem Case-Mix (68 halaman)
Isi: konsep case-mix, Minimum Data Set (identitas, jejak admisi, inti klinis), diagnosis utama/sekunder maksimal 29, prosedur ICD-9-CM, logic grouping INA-CBG, CMG, severity, transisi iDRG, ICD-IM versi 01_2025, Indonesian Coding Standard, struktur iDRG (MDC/DC/PTD/CL), formula tarif, contoh kode IM, kode also, kode spesifik, omit code, dan contoh simulasi iDRG.

Sudah sesuai: alur berkas estafet, diagnosis utama/sekunder, prosedur, mode INA-CBG/iDRG, peringatan dagger/asterisk, contoh pilot, audit dan umpan balik.
Sebagian: MDS belum lengkap sebagai dataset produksi (mis. jejak admisi, lama rawat, cara pulang, berat badan lahir neonatus belum menjadi gerbang utuh); severity/kompleksitas belum dihitung dari diagnosis sekunder; grouping belum menghasilkan kode INA-CBG/iDRG final dari grouper resmi.
Belum: kamus ICD-10/ICD-9-CM + IM lengkap, aturan kode IM/al so/omit/spesifik sebagai mesin aturan penuh, formula tarif (cost weight, national base rate, adjustment, KRIS, regionalisasi), dan 1.363 kelompok iDRG.

### 2. Overview INA-CBG-iDRG (42 halaman)
Isi sebagian besar sama dengan bagian transisi iDRG pada dokumen 1: alasan iDRG, perbandingan INA-CBG vs iDRG, tugas dokter/koder, kriteria diagnosis, ICD-IM, ICS, lateralitas gigi, struktur iDRG, tarif, dan contoh simulasi.

Penilaian sama dengan dokumen 1. Web sudah menunjukkan pilihan mode INA-CBG/iDRG dan istilah transisinya, tetapi belum menjalankan grouper iDRG sungguhan, belum memakai kode IM sebagai kamus, dan belum menghitung tarif.

### 3. Koding ICD-10 + Indonesia Modification (120 halaman)
Isi: kaidah koding ICD-10, diagnosis utama/sekunder, dagger/asterisk, MDC iDRG termasuk MDC baru 31/32/34/35/90, kompleksitas, dan contoh kasus.

Sudah sesuai: koder mengunci kode, verifikator memeriksa, dagger/asterisk M01.3 tidak boleh berdiri sendiri, hasil bersyarat wajib alasan.
Sebagian: aturan koding yang berjalan baru contoh terbatas, bukan seluruh kaidah bab per bab.
Belum: kamus ICD-10 Indonesia Modification resmi, pencarian indeks Volume 3 lalu verifikasi Volume 1 (includes/excludes/spesifisitas) sebagai alur AI/koder yang nyata, dan pemetaan MDC/kompleksitas iDRG.

### 4. Kaidah Koding ICD-9-CM INA-CBG/iDRG (57 halaman)
Isi: struktur dan bab prosedur ICD-9-CM, kaidah pengodean tindakan.

Sudah sesuai: prosedur/tindakan dicatat dokter, koder memasukkan kode tindakan, contoh rehabilitasi Z50.1/93.19 memicu cek dokumen BA.
Sebagian: cek format dan contoh aturan saja.
Belum: kamus prosedur lengkap, aturan code also/omit code/bundling, dan pembedaan prosedur OR/non-OR untuk grouping.

### 5. BA BPJS buat Panduan Klaim (22 halaman)
Isi: kriteria bukti diagnosis per SMF, misalnya J96.0 wajib BGA dengan ambang pO2/SaO2/PF ratio/pCO2, sepsis A41.9 SIRS + kultur darah + tata laksana, ISK, dispepsia, GEA, CKD, malnutrisi LLA, CHF echo EF <50%, dan banyak kriteria lain. Ini penuntun pribadi, bukan regulasi resmi itu sendiri.

Sudah sesuai sebagian: web punya contoh aturan bukti J96.0, A41.9, K29.7, N39.0, I50.9 dan menandainya sebagai peringkat sumber rendah yang hanya menghasilkan Bersyarat.
Belum: sebagian besar kriteria per SMF belum menjadi aturan terstruktur dengan ambang angka, durasi terapi, indikasi rawat inap, dan bukti wajib. Ini pekerjaan ekstraksi aturan Fase 0 yang besar dan harus divalidasi komite klaim rumah sakit.

### 6. Berita Acara Kesepakatan No. 3760 Tahun 2024 (7 halaman)
Isi resmi Kemenkes-BPJS: 4 kasus administrasi (rehabilitasi medik, konsul internal vs rujukan internal, obat kronis PRB, iterasi obat maksimal 2 kali), 3 kasus medis (soft tissue tumor, matriks penjaminan IGD, odontektomi), dan matriks IGD.

Sudah sesuai sebagian: web memakai BA 2024 sebagai lapis aturan dan contoh rehabilitasi menahan pengajuan bila dokumen kurang.
Belum: ketujuh kasus dan matriks IGD belum semuanya menjadi ceklis/gerbang terstruktur di web.

### 7. Tautan WHO ICD-10 M01.3
M01.3 adalah kode asterisk artritis pada penyakit bakteri lain; wajib berpasangan kode dagger penyebabnya.

Sudah sesuai: web menahan M01.3 sendirian dan memberi Bersyarat bila berpasangan. Ini contoh kecil yang benar, bukan bukti kamus WHO/ICD-IM lengkap sudah terpasang. WHO 2010 juga harus direkonsiliasi dengan ICD-10 Indonesia Modification yang dipakai JKN.

### 8. Voice note klien (24 menit)
Sudah sesuai: verifikasi ditanggung/tidak sebelum pasien diberi tahu (tahap 07-08), dokter/admin menyampaikan hasil, manusia memutuskan, demo PC/web mudah dioperasikan.
Belum: AI agent sungguhan yang belajar dari materi regulasi, target ketepatan sekitar 95% belum dibuktikan dengan data uji klien, data kasus anonim klien belum masuk, dan penerapan lokal di rumah sakit belum ada. Cloud publik saat ini hanya demo dengan data contoh; data pasien asli tidak boleh masuk.

## Prioritas perbaikan berikutnya

1. Minta contoh kasus anonim klien dan jadikan dataset uji; ukur ketepatan, jangan menjanjikan 95% sebelum terbukti.
2. Ekstrak aturan dari BA 3760/2024 dan panduan bukti menjadi aturan terstruktur berversi, divalidasi komite klaim.
3. Lengkapi MDS: admisi, lama rawat, cara pulang, kelas rawat, berat badan lahir, diagnosis sekunder/prosedur sampai 29.
4. Sambungkan kamus resmi ICD-10/ICD-9-CM + ICD-IM dan grouper resmi INA-CBG/iDRG melalui jalur rumah sakit; tampilkan grouping awal vs revisi dan selisih rupiah berisiko.
5. Bangun AI pengekstrak bukti dari resume/lab dengan kandidat kode + alasan + tingkat keyakinan, tetap manusia yang mengunci.
6. Siapkan mode lokal rumah sakit, akun pribadi, hak akses, audit server, dan integrasi SIMRS/e-Klaim/VClaim resmi.

## Kalimat aman untuk klien

Demo ini sudah mengikuti alur kerja dan titik keputusan yang Bapak/Ibu minta. Isi regulasi, kamus kode, grouping, dan tarifnya masih contoh terbatas dan kami nyatakan terbuka di web. Langkah berikutnya Fase 0: memakai contoh kasus anonim rumah sakit untuk membuktikan ketepatan dan melengkapi aturan resmi sebelum sistem dipakai produksi.
