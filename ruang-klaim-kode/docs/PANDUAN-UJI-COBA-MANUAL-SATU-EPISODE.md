# Panduan Uji Coba Manual Satu Episode — Ruang Klaim

Web live: https://ariefrachmanf-dev.github.io/ruang-klaim/?v=20261218kartu10

Tujuan: menjalankan satu episode lengkap tahap 01–10 secara manual, berganti akun tiap peran, dan mencatat hasil tiap gerbang. Semua data di bawah **fiktif dan berlabel contoh**. Jangan memakai data pasien asli.

Episode contoh: pasien dewasa contoh dengan pneumonia dan gagal napas akut, sengaja dibuat **Bersyarat** di tahap 07 (kode J96.0 butuh bukti gas darah) supaya cabang Bersyarat ikut teruji.

## Akun demo (kata sandi semua: demo123)

| Peran | Email | Tahap |
|---|---|---|
| Petugas administrasi | administrasi@contoh.invalid | 01 |
| Petugas klinis/perawat | klinis@contoh.invalid | 02 |
| Dokter pemeriksa | dokter@contoh.invalid | 03, 05 |
| Petugas laboratorium | lab@contoh.invalid | 04 |
| Verifikator klaim | verifikator@contoh.invalid | 06, 07, 08 |
| Petugas berwenang | berwenang@contoh.invalid | 09, 10 |

Cara ganti peran: klik **Keluar** di kanan atas, lalu Masuk dengan akun peran berikutnya. Di halaman Masuk, klik akun contoh sesuai peran, email dan kata sandi terisi otomatis.

## Persiapan

1. Buka link web di atas (HP atau laptop).
2. Masuk sebagai administrasi, klik **Mulai verifikasi pasien baru**. Kartu tahap 01 harus kosong dengan nomor berkas baru (mis. MG-0256 atau berikutnya).
3. Siapkan lembar catatan hasil uji di akhir panduan ini.

## Tahap 01 — Verifikasi pasien (administrasi)

Ketik nilai contoh berikut, lalu klik **Simpan**:

- Dokumen yang dibawa: KTP + kartu BPJS
- Nomor kartu BPJS contoh: 0001234567890
- Nama contoh: Pasien Contoh Uji
- Tanggal lahir contoh: 1990-01-01
- NIK contoh: 3200000000000001
- Alamat contoh: Jl. Contoh No. 1
- Faskes: RS Contoh
- Tanggal kunjungan: hari ini
- Kepesertaan: Aktif, tunggakan 0 bulan
- Kelas rawat: Kelas 2
- Rujukan: Ada & sesuai, nomor rujukan contoh RJK-001, asal rujukan Puskesmas Contoh
- SEP: Sudah terbit, nomor SEP contoh SEP-001
- Poli tujuan: Poli Paru
- Keluhan awal: Sesak napas dan batuk berdahak 3 hari

Hasil diharapkan: panel **Layak lanjut**. Uji gerbang: kosongkan nomor rujukan sebentar, panel harus berubah **Bermasalah sejak awal** dan tombol lanjut terkunci; isi lagi, panel kembali layak.
Klik **Serahkan ke petugas klinis — tahap 02**. Kartu tahap 01 harus kosong lagi siap pasien berikutnya.

## Tahap 02 — Pencatatan klinis awal (klinis)

Keluar, masuk sebagai klinis, buka berkas dari antrean. Klik **Edit**, ketik, lalu **Simpan**:

- Keluhan utama: Sesak napas memberat sejak tadi malam
- Durasi: 3 hari
- Gejala penyerta: Batuk berdahak kuning, demam
- Riwayat singkat: Batuk 3 hari, sesak memberat hari ini
- Riwayat dahulu/komorbid: Tidak ada
- Alergi obat: Tidak ada
- Tanda vital: suhu 38,5 °C, nadi 110/menit, napas 32/menit, tekanan darah 120/80 mmHg, SpO2 90%, kesadaran Compos mentis
- Kelompok umur: Dewasa; tarikan dinding dada: Tidak ada

Hasil diharapkan: peringatan **napas cepat** tampil (napas 32 ≥ 30), panel **Lengkap**. Uji gerbang: kosongkan SpO2, badge tanda vital kosong muncul dan tombol serah terkunci; isi lagi.
Klik **Serahkan ke dokter pemeriksa — tahap 03**.

## Tahap 03 — Keputusan pemeriksaan penunjang (dokter)

Masuk sebagai dokter, buka berkas. Kartu centang menampilkan klinis tahap 02 hanya-baca. Klik **Edit**:

- Penilaian dokter: Dugaan pneumonia dengan gagal napas akut
- Diagnosis kerja: Pneumonia komunitas
- Jalur: **Perlu pemeriksaan lab**
- Jenis pemeriksaan: centang darah lengkap dan gas darah arteri (atau tulis di pemeriksaan lain)
- Indikasi: Menilai infeksi dan gagal napas
- Prioritas: Segera (cito)

Klik **Simpan**. Hasil diharapkan panel **Lengkap**.
Klik **Serahkan ke petugas laboratorium — tahap 04**.

## Tahap 04 — Hasil laboratorium (lab)

Masuk sebagai lab, buka berkas. Order tahap 03 tampil hanya-baca. Klik **Edit**, isi hasil terstruktur contoh:

- Leukosit: 15.000 /µL (flag Abnormal diharapkan)
- CRP: 120 mg/L (flag Abnormal diharapkan)
- pH gas darah: 7,32; PaO2: 58 mmHg; PaCO2: 48 mmHg
- Nomor laporan contoh: LAB-001, tanggal hari ini, nama petugas: Petugas Lab Contoh
- Status: Sudah disahkan laboratorium
- Lampiran laporan: hasil-lab-contoh.pdf

Klik **Simpan**. Hasil diharapkan panel **Lengkap**, flag abnormal tampil.
Klik **Serahkan hasil ke dokter pemeriksa — tahap 05**.

## Tahap 05 — Analisis dokter (dokter)

Masuk sebagai dokter, buka berkas. Klinis dan hasil lab tampil hanya-baca. Klik **Edit**:

- Analisis: Bukti klinis dan lab mendukung pneumonia dengan gagal napas akut; gas darah menunjukkan hipoksemia.
- Diagnosis utama: Pneumonia (J18.9)
- Diagnosis sekunder: Gagal napas akut (J96.0)
- Terapi: Antibiotik injeksi, oksigen, pemantauan SpO2
- Tindakan: Tidak ada tindakan prosedural
- Tindak lanjut: Rawat inap, evaluasi ulang gas darah
- Sikap atas usulan kode AI demo: terima sebagai usulan, koder yang mengunci

Klik **Simpan**. Hasil diharapkan panel **Lengkap**.
Klik **Serahkan ke verifikator — ringkasan tahap 06**.

## Tahap 06 — Ringkasan klasifikasi (verifikator)

Masuk sebagai verifikator, buka berkas. Resume tahap 01–05 tampil sebagai kartu centang berurutan. Klik **Edit**:

- Ringkasan kasus: Pasien contoh pneumonia dengan gagal napas akut, bukti klinis dan gas darah lengkap.
- Catatan perhatian: J96.0 perlu dicek kriteria buktinya di tahap 07.
- Keputusan: **Lengkap — lanjut pencocokan regulasi**

Klik **Simpan**, lalu **Lanjut pencocokan regulasi tahap 07**.

## Tahap 07 — Pencocokan regulasi (koder + verifikator) — cabang Bersyarat

Klik **Edit** pada langkah koder mengunci kode:

- Kode diagnosis utama: J18.9
- Kode diagnosis sekunder: J96.0
- Kode tindakan: kosongkan
- Mode grouping: INA-CBG
- Catatan dasar kode: Sesuai resume dan bukti gas darah tahap 04.
- Keputusan koder: Mengunci

Baca mesin aturan empat lapis. Hasil diharapkan: **Bersyarat** (gerbang HATI-HATI), karena J96.0 termasuk contoh kriteria bukti yang wajib alasan verifikator.
Uji gerbang: coba lanjut tanpa alasan verifikator, tombol harus terkunci. Lalu isi catatan verifikator: Bukti gas darah PaO2 58 mmHg ada di tahap 04, kriteria terpenuhi untuk contoh uji. Pilih menyetujui, klik **Simpan**.
Klik **Lanjut konfirmasi manusia tahap 08**.

## Tahap 08 — Konfirmasi manusia (verifikator)

Ringkasan tahap 07 tampil hanya-baca. Klik **Edit**:

- Catatan dasar konfirmasi: Hasil Bersyarat sudah diperiksa manusia, bukti lengkap.
- Keputusan: **Konfirmasi — hasil boleh disampaikan**
- Penyampai: Dokter
- Status penyampaian: Sudah disampaikan admin/dokter

Klik **Simpan**, lalu **Serahkan ke petugas berwenang — penetapan tahap 09**.

## Tahap 09 — Penetapan dan pengajuan klaim (berwenang)

Keluar, masuk sebagai berwenang, buka berkas. Nomor SEP contoh dan grouping tampil dari berkas, tidak diisi ulang. Klik **Edit**:

- Catatan penetapan: Ditetapkan sesuai konfirmasi tahap 08, contoh uji manual.
- Keputusan: **Tetapkan dan ajukan**
- Status pengajuan: Sudah diajukan manusia lewat e-Klaim (simulasi)

Klik **Simpan**, lalu **Lanjut audit & umpan balik tahap 10**. Perhatikan label simulasi: belum tersambung BPJS sungguhan.

## Tahap 10 — Audit log dan umpan balik (berwenang)

Klik **Edit**:

- Hasil verifikasi BPJS simulasi: **Pending** (sengaja, untuk menguji tindak lanjut)
- Alasan hasil: BPJS simulasi meminta kelengkapan bukti gas darah.
- Tindak lanjut: Lampirkan hasil gas darah tahap 04 dan ajukan koreksi.
- Status aturan: Tidak ada perubahan aturan

Klik **Simpan**, periksa audit trail hash-chain tahap 01–10, lalu klik **Catat audit & umpan balik (simulasi)**.
Hasil diharapkan: halaman Pengajuan tercatat menampilkan ringkasan tahap 07–10, status akhir Pending, nomor referensi contoh SIM-, dan rantai audit 01–10. Berkas keluar dari antrean, histori tercatat di dashboard.

## Lembar catatan hasil uji

Isi sesudah tiap tahap. Berhasil = hasil sesuai harapan panduan.

| Tahap | Peran | Berhasil/Gagal | Catatan (tampilan, tombol, gerbang) |
|---|---|---|---|
| 01 Verifikasi pasien | Administrasi |  |  |
| 02 Klinis awal | Klinis |  |  |
| 03 Keputusan lab | Dokter |  |  |
| 04 Hasil lab | Lab |  |  |
| 05 Analisis dokter | Dokter |  |  |
| 06 Ringkasan | Verifikator |  |  |
| 07 Regulasi (Bersyarat) | Koder+Verifikator |  |  |
| 08 Konfirmasi manusia | Verifikator |  |  |
| 09 Penetapan/pengajuan | Berwenang |  |  |
| 10 Audit/umpan balik | Berwenang |  |  |

Catatan umum (HP/laptop, browser, lama uji): 

## Batas jujur demo

Demo lokal/sesi dengan data contoh, AI demo bukan AI sungguhan, e-Klaim/BPJS simulasi belum tersambung, kamus ICD-IM resmi syarat Fase 0. Jangan memasukkan data pasien asli.
