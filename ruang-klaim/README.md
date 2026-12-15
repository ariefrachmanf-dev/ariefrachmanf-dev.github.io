# Ruang Klaim — AI Klaim BPJS Rumah Sakit

Aplikasi web operasional klaim BPJS rumah sakit sesuai blueprint v4.

Prinsip: AI menyiapkan bukti dan abstain saat ragu, manusia memutuskan. Tidak ada auto-submit ke e-Klaim, tidak ada kode tanpa bukti, gate merah tidak bisa di-override, gate kuning wajib dua kunci plus alasan tertulis.

## Menjalankan

Buka `index.html` di browser, atau aktifkan GitHub Pages dari branch `main` folder root.

Fitur: layar masuk staf, dashboard operasional, antrean kerja per peran, episode pasien, dokumen dan map bukti A/B/C, query DPJP, verifikasi kode, pemeriksaan obat, persetujuan casemix, pencatatan pengiriman manual e-Klaim, hasil verifikasi BPJS, laporan, audit trail, integrasi, dan pengaturan.

Data yang tampil adalah data contoh realistis. Integrasi SIMRS, e-Klaim, VClaim, dan LIS/PACS belum terhubung ke sistem nyata. Diagram ERD ada di `ERD.md`.
