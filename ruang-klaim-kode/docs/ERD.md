# ERD Data Mengalir — Blueprint v4 AI Klaim BPJS Rumah Sakit

Prinsip: AI menyiapkan bukti, manusia memutuskan. Tidak ada auto-submit, tidak ada kode tanpa bukti.

```mermaid
erDiagram
    PASIEN ||--o{ EPISODE_RAWAT : "menjalani"
    EPISODE_RAWAT ||--o{ DOKUMEN_REKAM_MEDIS : "memiliki"
    DOKUMEN_REKAM_MEDIS ||--o{ BUKTI_KLINIS : "menghasilkan"
    EPISODE_RAWAT ||--o{ USULAN_KODE_AI : "diusulkan"
    BUKTI_KLINIS ||--o{ USULAN_KODE_AI : "mendukung"
    KAMUS_ICD_RULE ||--o{ USULAN_KODE_AI : "memeriksa"
    EPISODE_RAWAT ||--o{ QUERY_DPJP : "membutuhkan"
    USULAN_KODE_AI ||--o{ VERIFIKASI_KODE : "dinilai"
    EPISODE_RAWAT ||--o{ PEMERIKSAAN_OBAT : "diperiksa"
    EPISODE_RAWAT ||--|| KLAIM : "menjadi"
    KLAIM ||--o{ HASIL_VERIFIKASI_BPJS : "mendapat"
    PENGGUNA_PERAN ||--o{ VERIFIKASI_KODE : "mengunci"
    PENGGUNA_PERAN ||--o{ QUERY_DPJP : "menjawab"
    PENGGUNA_PERAN ||--o{ PEMERIKSAAN_OBAT : "memeriksa"
    PENGGUNA_PERAN ||--o{ KLAIM : "menyetujui"
    EPISODE_RAWAT ||--o{ AUDIT_TRAIL : "tercatat"
```

Alur data:
1. DPJP menulis rekam medis, data masuk dari SIMRS atau unggah berkas berversi.
2. Dokumen scan melewati skor kualitas dan OCR.
3. AI menyiapkan map bukti A jelas, B ragu, C tidak ditemukan, plus usulan kode dari encoder dan kamus.
4. Rule engine memeriksa aturan INA-CBG/ICD, LLM lokal hanya ekstraksi dan draf query.
5. Query ke DPJP maksimal 2 per episode bila bukti kurang.
6. Koder mengunci kode, verifikator kedua memeriksa kasus berisiko.
7. Apoteker memeriksa obat, casemix menyetujui klaim.
8. Klaim dikirim manusia lewat e-Klaim, hasil verifikasi BPJS kembali sebagai umpan balik.
9. Semua keputusan tercatat di audit trail append-only.
