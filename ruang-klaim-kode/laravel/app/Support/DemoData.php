<?php

namespace App\Support;

/**
 * Data simulasi Ruang Klaim — persis frame Figma "Medical Go"
 * (19 frame Lo-fi). Semua nama, angka, dan berkas adalah data
 * contoh; jangan masukkan data pasien asli teridentifikasi.
 *
 * Struktur tiap tahap/varian:
 *  slug, number, sidebar, crumb, title, subtitle, panel_title,
 *  panel_sub, owner, owner_note, blocks[], back, actions[]
 *
 * Jenis block: fields | notice | choices | rows | labtable |
 * attachment | classbox | kv
 */
class DemoData
{
    /**
     * Akun contoh per peran pada alur Figma Medical Go.
     * Peran diambil dari penanggung jawab sepuluh tahap:
     * 01 administrasi, 02 klinis, 03 & 05 dokter, 04 lab,
     * 06, 07 & 08 verifikator, 09 & 10 petugas berwenang.
     * Kata sandi demo semua akun: demo123.
     */
    public static function accounts(): array
    {
        return [
            ['username' => 'administrasi', 'stages' => ['verifikasi-pasien'], 'tools' => [], 'email' => 'administrasi@contoh.invalid', 'password' => 'demo123', 'name' => 'Dewi Lestari', 'role_label' => 'Petugas administrasi', 'stage_label' => 'Tahap 01 · Verifikasi pasien', 'access' => 'Memverifikasi identitas dan kepesertaan pasien, mencatat pasien baru, dan membuka berkas klaim.'],
            ['username' => 'klinis', 'stages' => ['pencatatan-gejala'], 'tools' => [], 'email' => 'klinis@contoh.invalid', 'password' => 'demo123', 'name' => 'Bimo Prasetyo', 'role_label' => 'Petugas klinis', 'stage_label' => 'Tahap 02 · Pencatatan gejala', 'access' => 'Mencatat keluhan, riwayat singkat, dan hasil pemeriksaan awal pasien.'],
            ['username' => 'dokter', 'stages' => ['keputusan-lab', 'analisis-dokter', 'jalur-tanpa-laboratorium'], 'tools' => [], 'email' => 'dokter@contoh.invalid', 'password' => 'demo123', 'name' => 'dr. Rahma Aditya', 'role_label' => 'Dokter pemeriksa', 'stage_label' => 'Tahap 03 & 05 · Keputusan lab dan analisis dokter', 'access' => 'Memutuskan kebutuhan pemeriksaan laboratorium dan menyusun analisis serta klasifikasi awal.'],
            ['username' => 'lab', 'stages' => ['hasil-laboratorium'], 'tools' => [], 'email' => 'lab@contoh.invalid', 'password' => 'demo123', 'name' => 'Andi Saputra', 'role_label' => 'Petugas laboratorium', 'stage_label' => 'Tahap 04 · Hasil laboratorium', 'access' => 'Memasukkan dan melampirkan hasil laboratorium yang sudah disahkan.'],
            ['username' => 'verifikator', 'stages' => ['ringkasan-klasifikasi', 'pencocokan-regulasi', 'tinjauan-manual', 'konfirmasi-manusia'], 'tools' => ['code-panel', 'ai-demo'], 'email' => 'verifikator@contoh.invalid', 'password' => 'demo123', 'name' => 'Rani Putri', 'role_label' => 'Verifikator klaim', 'stage_label' => 'Tahap 06, 07 & 08 · Ringkasan, pencocokan regulasi, konfirmasi manusia', 'access' => 'Meninjau kelengkapan berkas, mencocokkan regulasi dan grouping, lalu mengonfirmasi hasil secara internal sebelum admin/dokter menyampaikannya ke pasien/keluarga. Catatan klinis dan hasil laboratorium dikelola petugas sesuai perannya.'],
            ['username' => 'berwenang', 'stages' => ['penetapan-dan-klaim', 'audit-umpan-balik', 'pengajuan-tercatat'], 'tools' => [], 'email' => 'berwenang@contoh.invalid', 'password' => 'demo123', 'name' => 'Maya Kusuma', 'role_label' => 'Petugas berwenang', 'stage_label' => 'Tahap 09 & 10 · Penetapan/pengajuan klaim dan audit/umpan balik', 'access' => 'Menetapkan dan mengajukan klaim lewat e-Klaim (simulasi), lalu mencatat audit log hash-chain dan umpan balik hasil BPJS simulasi. Perubahan aturan hanya lewat peninjauan berversi; tidak belajar otomatis.'],
        ];
    }


    /** Penanggung jawab tiap tahap/varian (username akun). */
    public static function stageOwners(): array
    {
        return [
            'verifikasi-pasien' => 'administrasi',
            'pencatatan-gejala' => 'klinis',
            'keputusan-lab' => 'dokter',
            'hasil-laboratorium' => 'lab',
            'analisis-dokter' => 'dokter',
            'jalur-tanpa-laboratorium' => 'dokter',
            'ringkasan-klasifikasi' => 'verifikator',
            'pencocokan-regulasi' => 'verifikator',
            'tinjauan-manual' => 'verifikator',
            'konfirmasi-manusia' => 'verifikator',
            'penetapan-dan-klaim' => 'berwenang',
            'audit-umpan-balik' => 'berwenang',
            'pengajuan-tercatat' => 'berwenang',
        ];
    }

    public static function accountByUsername(?string $username): ?array
    {
        foreach (self::accounts() as $account) {
            if ($account['username'] === $username) {
                unset($account['password']);
                return $account;
            }
        }
        return null;
    }

    /** Boleh membuka tahap ini? (ruang lingkup jobdesk) */
    public static function canAccessStage(?array $user, string $slug): bool
    {
        return $user !== null && in_array($slug, $user['stages'] ?? [], true);
    }

    /** Boleh memakai perangkat ini? patients|code-panel|ai-demo */
    public static function canUseTool(?array $user, string $tool): bool
    {
        return $user !== null && in_array($tool, $user['tools'] ?? [], true);
    }

    /** Label peran penanggung jawab tahap, untuk penjelasan kunci. */
    public static function stageOwnerLabel(string $slug): string
    {
        $owner = self::accountByUsername(self::stageOwners()[$slug] ?? null);
        return $owner['role_label'] ?? 'peran lain';
    }

    /** Tahap utama milik pengguna (tanpa varian), untuk dashboard. */
    public static function ownStages(?array $user): array
    {
        return array_values(array_filter(self::stages(),
            fn ($stage) => self::canAccessStage($user, $stage['slug'])));
    }

    public static function findAccount(string $identity, string $password): ?array
    {
        $identity = strtolower(trim($identity));
        foreach (self::accounts() as $account) {
            if (($account['email'] === $identity || $account['username'] === $identity)
                && hash_equals($account['password'], $password)) {
                unset($account['password']);
                return $account;
            }
        }
        return null;
    }

    /** Label stepper sepuluh tahap alur resmi. */
    public static function stepper(): array
    {
        return ['Identitas', 'Gejala', 'Keputusan lab', 'Hasil lab', 'Analisis', 'Ringkasan', 'Regulasi', 'Konfirmasi', 'Penetapan', 'Audit'];
    }

    /** Berkas baru yang tampil di rel kanan tahap 01 sebelum diisi. */
    public static function caseFile(): array
    {
        return [
            'id' => 'MG-0256',
            'patient' => 'Berkas baru — belum ada pasien',
            'meta' => 'Penerimaan berkas baru · tahap 01',
        ];
    }

    /** Sepuluh tahap alur klaim resmi, urut. */
    public static function stages(): array
    {
        return [
            [
                'slug' => 'verifikasi-pasien',
                'number' => '01',
                'sidebar' => 'Verifikasi pasien',
                'icon' => 'shield',
                'card_title' => 'Verifikasi pasien',
                'card_sub' => 'Identitas & kepesertaan',
                'landing_title' => 'Verifikasi pasien',
                'landing_sub' => 'Periksa identitas dan kepesertaan.',
                'crumb' => 'Verifikasi pasien',
                'title' => 'Verifikasi pasien',
                'subtitle' => 'Periksa identitas dan kepesertaan sebelum membuka pemeriksaan klinis.',
                'panel_title' => 'Foto dokumen identitas',
                'panel_sub' => 'Satu pintu: isi data pasien, upload foto KTP / kartu BPJS contoh, verifikasi kecocokannya, lalu periksa kepesertaan & kunjungan di sini. Jangan upload dokumen pasien asli.',
                'owner' => 'Petugas administrasi',
                'owner_note' => 'Cocokkan data pada dokumen pasien, lalu pastikan kepesertaan aktif tanpa tunggakan, rujukan sesuai, dan SEP terbit sebelum serah-terima. Kunjungan yang sama tidak bisa dikirim dua kali; pasien yang sama boleh kembali pada kunjungan berikutnya dengan SEP dan tanggal baru.',
                'blocks' => [
                    ['type' => 'fields', 'items' => [
                        ['label' => 'Nama lengkap', 'value' => ''],
                        ['label' => 'Tanggal lahir', 'value' => ''],
                        ['label' => 'NIK', 'value' => ''],
                        ['label' => 'Nomor peserta BPJS', 'value' => ''],
                        ['label' => 'Fasilitas', 'value' => ''],
                        ['label' => 'Tanggal kunjungan', 'value' => ''],
                    ]],
                    ['type' => 'notice', 'title' => 'Penerimaan berkas baru',
                        'body' => 'Kartu mulai benar-benar kosong dalam mode edit, mode dokumen bawaan KTP + kartu BPJS, nomor berkas baru mulai MG-0256 dan naik tiap serah-terima. Panel hasil harus menampilkan ✓ Layak lanjut sebelum serah-terima.'],
                ],
                'back' => ['label' => 'Dashboard', 'route' => 'dashboard'],
                'actions' => [
                    ['label' => 'Verifikasi & lanjut', 'target' => 'pencatatan-gejala', 'primary' => true],
                ],
            ],
            [
                'slug' => 'pencatatan-gejala',
                'number' => '02',
                'sidebar' => 'Pencatatan gejala',
                'icon' => 'list',
                'card_title' => 'Pencatatan gejala',
                'card_sub' => 'Keluhan & riwayat',
                'landing_title' => 'Catat gejala',
                'landing_sub' => 'Masukkan keluhan dan riwayat singkat.',
                'crumb' => 'Pencatatan gejala',
                'title' => 'Pencatatan gejala',
                'subtitle' => 'Catat keluhan, riwayat, alergi obat, dan tanda vital lengkap sebelum berkas diserahkan ke dokter.',
                'panel_title' => 'Catatan pemeriksaan awal',
                'panel_sub' => 'Diisi oleh petugas klinis berdasarkan wawancara dan pemeriksaan. Tanda vital kosong ditandai sejak input; panel harus Lengkap sebelum serah-terima.',
                'owner' => 'Petugas klinis',
                'owner_note' => 'Catat keluhan, durasi, gejala penyerta, riwayat singkat, riwayat dahulu/komorbid, alergi obat, dan tanda vital lengkap (suhu, nadi, frekuensi napas, tekanan darah, SpO2, kesadaran) plus tarikan dinding dada. Napas cepat dinilai terhadap ambang WHO per kelompok umur.',
                'blocks' => [
                    ['type' => 'fields', 'items' => [
                        ['label' => 'Keluhan utama', 'value' => 'Demam dan mudah lelah'],
                        ['label' => 'Durasi keluhan', 'value' => '3 hari'],
                        ['label' => 'Gejala penyerta', 'value' => 'Batuk kering dan nyeri otot ringan'],
                        ['label' => 'Alergi obat', 'value' => 'Tidak ada alergi obat yang diketahui'],
                        ['label' => 'Suhu', 'value' => '38,1 °C'],
                        ['label' => 'Nadi', 'value' => '92 x/menit'],
                        ['label' => 'Frekuensi napas', 'value' => '20 x/menit'],
                        ['label' => 'Tekanan darah', 'value' => '120/80 mmHg'],
                        ['label' => 'SpO2', 'value' => '98%'],
                        ['label' => 'Kesadaran', 'value' => 'Compos mentis'],
                        ['label' => 'Riwayat singkat', 'span' => 2, 'textarea' => true,
                            'value' => 'Demam naik-turun sejak 3 hari, membaik sebentar setelah obat penurun panas, lalu naik lagi. Nafsu makan menurun.'],
                    ]],
                    ['type' => 'notice', 'title' => 'Tanda vital wajib lengkap sejak awal',
                        'body' => 'Aturan TKMKB Jatim: klaim pneumonia anak tanpa tanda vital tidak disetujui. Napas cepat menurut ambang WHO (<2 bulan ≥60, 2–12 bulan ≥50, 1–5 tahun ≥40, >5 tahun/dewasa ≥30 x/menit) dan tarikan dinding dada adalah tanda bahaya yang ditandai sejak input.'],
                ],
                'back' => ['label' => 'Kembali', 'target' => 'verifikasi-pasien'],
                'actions' => [
                    ['label' => 'Simpan & kirim ke dokter', 'target' => 'keputusan-lab', 'primary' => true],
                ],
            ],
            [
                'slug' => 'keputusan-lab',
                'number' => '03',
                'sidebar' => 'Keputusan lab',
                'icon' => 'doc',
                'card_title' => 'Keputusan pemeriksaan lab',
                'card_sub' => 'Evaluasi kebutuhan lab',
                'landing_title' => 'Tentukan kebutuhan lab',
                'landing_sub' => 'Dokter memutuskan perlu atau tidak.',
                'crumb' => 'Keputusan pemeriksaan lab',
                'title' => 'Keputusan pemeriksaan lab',
                'subtitle' => 'Dokter menilai keluhan dan memutuskan apakah pemeriksaan lab diperlukan.',
                'panel_title' => 'Keputusan dokter',
                'panel_sub' => 'Nilai ringkasan klinis awal, tulis diagnosis kerja, lalu putuskan perlu atau tidak perlu lab — selalu dengan alasan.',
                'owner' => 'Dokter pemeriksa',
                'owner_note' => 'Keputusan lab wajib disertai alasan agar dapat ditelusuri.',
                'blocks' => [
                    ['type' => 'fields', 'items' => [
                        ['label' => 'Catatan evaluasi', 'span' => 2, 'textarea' => true,
                            'value' => 'Keluhan sudah ditinjau. Pemeriksaan penunjang dipertimbangkan untuk melengkapi evaluasi.'],
                    ]],
                    ['type' => 'choices', 'items' => [
                        ['label' => 'Perlu pemeriksaan lab', 'body' => 'Lanjut ke pencatatan hasil laboratorium. →', 'target' => 'hasil-laboratorium'],
                        ['label' => 'Tidak perlu pemeriksaan lab', 'body' => 'Catat alasan dan lanjutkan analisis dokter. →', 'target' => 'jalur-tanpa-laboratorium'],
                    ]],
                    ['type' => 'notice', 'title' => 'Pemeriksaan lab bersifat kondisional',
                        'body' => 'Jika dilewati, alasan dokter tetap tersimpan di berkas.'],
                ],
                'back' => ['label' => 'Kembali', 'target' => 'pencatatan-gejala'],
                'actions' => [
                    ['label' => 'Serahkan ke laboratorium', 'target' => 'hasil-laboratorium', 'primary' => true],
                    ['label' => 'Lanjut analisis tanpa lab', 'target' => 'jalur-tanpa-laboratorium', 'primary' => false],
                ],
            ],
            [
                'slug' => 'hasil-laboratorium',
                'number' => '04',
                'sidebar' => 'Hasil laboratorium',
                'icon' => 'flask',
                'card_title' => 'Hasil laboratorium',
                'card_sub' => 'Input & lampiran hasil',
                'landing_title' => 'Input hasil laboratorium',
                'landing_sub' => 'Unggah atau masukkan hasil bila diperlukan.',
                'crumb' => 'Hasil laboratorium',
                'title' => 'Hasil laboratorium',
                'subtitle' => 'Tambahkan hasil laboratorium dan lampiran agar dokter dapat meninjaunya.',
                'panel_title' => 'Entri hasil laboratorium',
                'panel_sub' => 'Hasil yang dimasukkan akan muncul di berkas dokter.',
                'owner' => 'Petugas laboratorium',
                'owner_note' => 'Gunakan hasil yang sudah disahkan laboratorium.',
                'blocks' => [
                    ['type' => 'fields', 'items' => [
                        ['label' => 'Jenis pemeriksaan', 'value' => 'Darah lengkap'],
                        ['label' => 'Nomor laporan', 'value' => 'LAB-0248'],
                        ['label' => 'Tanggal hasil', 'value' => '17 Desember 2026'],
                        ['label' => 'Petugas lab', 'value' => 'Dina Safitri, A.Md.A.K.'],
                    ]],
                    ['type' => 'labtable', 'head' => ['Parameter', 'Hasil', 'Rujukan'], 'rows' => [
                        ['Hemoglobin', '12,6 g/dL', '12,0–15,5 g/dL'],
                        ['Leukosit', '7,8 × 10³/µL', '4,0–11,0 × 10³/µL'],
                    ]],
                    ['type' => 'attachment', 'name' => 'LAB-0248.pdf',
                        'body' => 'Lampiran contoh · laporan hasil', 'badge' => 'Terlampir'],
                ],
                'back' => ['label' => 'Kembali', 'target' => 'keputusan-lab'],
                'actions' => [
                    ['label' => 'Serahkan hasil ke dokter', 'target' => 'analisis-dokter', 'primary' => true],
                ],
            ],
            [
                'slug' => 'analisis-dokter',
                'number' => '05',
                'sidebar' => 'Analisis dokter',
                'icon' => 'list',
                'card_title' => 'Analisis dokter',
                'card_sub' => 'Temuan & klasifikasi awal',
                'landing_title' => 'Analisis dokter',
                'landing_sub' => 'Tinjau temuan dan catat klasifikasi awal.',
                'crumb' => 'Analisis dokter',
                'title' => 'Analisis dokter',
                'subtitle' => 'Dokter meninjau gejala dan hasil laboratorium untuk menyusun temuan serta klasifikasi awal.',
                'panel_title' => 'Penilaian klinis',
                'panel_sub' => 'Catatan dokter tetap menjadi sumber utama interpretasi.',
                'owner' => 'Dokter pemeriksa',
                'owner_note' => 'AI tidak menggantikan analisis dan catatan dokter.',
                'blocks' => [
                    ['type' => 'fields', 'items' => [
                        ['label' => 'Dokter pemeriksa', 'value' => 'dr. Rahma Aditya'],
                        ['label' => 'Bukti pendukung', 'value' => 'Catatan gejala · LAB-0248'],
                        ['label' => 'Analisis dokter', 'span' => 2, 'textarea' => true,
                            'value' => 'Catatan gejala dan laporan hasil darah lengkap telah ditinjau. Temuan dicatat sebagai dasar telaah kasus.'],
                        ['label' => 'Saran dokter', 'span' => 2, 'textarea' => true,
                            'value' => 'Pemantauan lanjutan sesuai evaluasi klinis yang dicatat di rekam medis.'],
                        ['label' => 'Klasifikasi awal', 'span' => 2, 'textarea' => true,
                            'value' => 'Kasus siap ditelaah untuk verifikasi administratif; kelas BPJS belum ditetapkan.'],
                    ]],
                ],
                'back' => ['label' => 'Kembali', 'target' => 'hasil-laboratorium'],
                'actions' => [
                    ['label' => 'Rujuk ke laboratorium — tahap 04', 'target' => 'hasil-laboratorium', 'primary' => false],
                    ['label' => 'Serahkan ke verifikator — ringkasan tahap 06', 'target' => 'ringkasan-klasifikasi', 'primary' => true],
                ],
            ],
            [
                'slug' => 'ringkasan-klasifikasi',
                'number' => '06',
                'sidebar' => 'Ringkasan klasifikasi',
                'icon' => 'doc',
                'card_title' => 'Ringkasan klasifikasi',
                'card_sub' => 'Telaah seluruh berkas',
                'landing_title' => 'Susun ringkasan',
                'landing_sub' => 'Gabungkan gejala, hasil lab, dan saran.',
                'crumb' => 'Ringkasan klasifikasi',
                'title' => 'Ringkasan klasifikasi',
                'subtitle' => 'Verifikator menyusun resume terstruktur tahap 01–05 dan memeriksa kelengkapan bukti sebelum pencocokan regulasi.',
                'panel_title' => 'Resume terstruktur tahap 01–05',
                'panel_sub' => 'Verifikator klaim: Rani Putri. Resume menggabungkan bukti tahap 01–05 apa adanya, hanya-baca. Perubahan data hanya oleh petugas tahap terkait; resume tidak mengubah diagnosis dan tidak mengunci kode.',
                'owner' => 'Verifikator klaim',
                'owner_note' => 'Bukti kurang menahan berkas di tahap 06; perhatian dicatat untuk tahap 07.',
                'blocks' => [],
                'back' => ['label' => 'Kembali', 'target' => 'analisis-dokter'],
                'actions' => [
                    ['label' => 'Lanjut pencocokan regulasi tahap 07', 'target' => 'pencocokan-regulasi', 'primary' => true],
                ],
            ],
            [
                'slug' => 'pencocokan-regulasi',
                'number' => '07',
                'sidebar' => 'Pencocokan regulasi',
                'icon' => 'spark',
                'card_title' => 'Pencocokan regulasi',
                'card_sub' => 'Mesin aturan, koder & verifikator',
                'landing_title' => 'Cocokkan regulasi',
                'landing_sub' => 'Kode dikunci koder, aturan diperiksa, verifikator menyetujui.',
                'crumb' => 'Pencocokan regulasi',
                'title' => 'Pencocokan regulasi BPJS',
                'subtitle' => 'Koder mengunci kode dari resume tahap 06, mesin aturan empat lapis memeriksa dan grouping dinilai, verifikator menyetujui. Hasil: Ditanggung (AMAN), Bersyarat (HATI-HATI), atau Tidak ditanggung (BERHENTI).',
                'panel_title' => 'Pencocokan regulasi dan kode',
                'panel_sub' => 'Koder mengunci kode, verifikator memeriksa. AI demo bukan AI sungguhan; kamus ICD-IM resmi belum ada (syarat Fase 0).',
                'owner' => 'Verifikator klaim',
                'owner_note' => 'BERHENTI (Tidak ditanggung) menahan berkas; HATI-HATI (Bersyarat) wajib alasan verifikator (dua kunci). Hasil belum disampaikan ke pasien sebelum konfirmasi manusia tahap 08.',
                'blocks' => [],
                'back' => ['label' => 'Kembali', 'target' => 'ringkasan-klasifikasi'],
                'actions' => [
                    ['label' => 'Tidak cocok / perlu verifikasi', 'target' => 'tinjauan-manual', 'primary' => false],
                    ['label' => 'Lanjut konfirmasi manusia tahap 08', 'target' => 'konfirmasi-manusia', 'primary' => true],
                ],
            ],
            [
                'slug' => 'konfirmasi-manusia',
                'number' => '08',
                'sidebar' => 'Konfirmasi manusia',
                'icon' => 'shield',
                'card_title' => 'Konfirmasi manusia',
                'card_sub' => 'Sebelum pasien diberi tahu',
                'landing_title' => 'Konfirmasi manusia',
                'landing_sub' => 'Coder/verifikator mengonfirmasi hasil sebelum disampaikan.',
                'crumb' => 'Konfirmasi manusia',
                'title' => 'Konfirmasi manusia sebelum pasien diberi tahu',
                'subtitle' => 'Coder/verifikator internal mengonfirmasi hasil tahap 07 (Ditanggung/Bersyarat/Tidak ditanggung), wajib terutama untuk Bersyarat dan Tidak ditanggung. AI tidak memutuskan sendiri; sesudah konfirmasi admin/dokter menyampaikan ke pasien/keluarga.',
                'panel_title' => 'Konfirmasi manusia',
                'panel_sub' => 'Konfirmasi internal dulu, penyampaian oleh admin/dokter sesudahnya. Hasil belum boleh disampaikan sebelum tahap ini lengkap.',
                'owner' => 'Verifikator klaim',
                'owner_note' => 'AI tidak memutuskan sendiri. Konfirmasi manusia wajib terutama untuk hasil Bersyarat/Tidak ditanggung; admin/dokter yang menyampaikan ke pasien/keluarga.',
                'blocks' => [],
                'back' => ['label' => 'Kembali', 'target' => 'pencocokan-regulasi'],
                'actions' => [
                    ['label' => 'Lanjut penetapan dan pengajuan tahap 09', 'target' => 'penetapan-dan-klaim', 'primary' => true],
                ],
            ],
            [
                'slug' => 'penetapan-dan-klaim',
                'number' => '09',
                'sidebar' => 'Penetapan dan pengajuan klaim',
                'icon' => 'check',
                'card_title' => 'Penetapan dan pengajuan klaim',
                'card_sub' => 'Petugas berwenang, e-Klaim simulasi',
                'landing_title' => 'Tetapkan & ajukan klaim',
                'landing_sub' => 'Petugas berwenang menetapkan dan mengajukan (simulasi).',
                'crumb' => 'Penetapan dan pengajuan klaim',
                'title' => 'Penetapan dan pengajuan klaim',
                'subtitle' => 'Petugas berwenang menetapkan klaim dan mengajukannya lewat e-Klaim/INA-CBG (simulasi berlabel), dengan nomor SEP tahap 01 dan grouping final tahap 07.',
                'panel_title' => 'Penetapan dan pengajuan klaim',
                'panel_sub' => 'Simulasi berlabel jelas: e-Klaim/INA-CBG belum tersambung, manusia yang menetapkan dan mengajukan.',
                'owner' => 'Petugas berwenang',
                'owner_note' => 'e-Klaim/INA-CBG di demo ini simulasi, belum tersambung. Manusia yang menetapkan dan mengajukan.',
                'blocks' => [],
                'back' => ['label' => 'Kembali', 'target' => 'konfirmasi-manusia'],
                'actions' => [
                    ['label' => 'Lanjut audit dan umpan balik tahap 10', 'target' => 'audit-umpan-balik', 'primary' => true],
                ],
            ],
            [
                'slug' => 'audit-umpan-balik',
                'number' => '10',
                'sidebar' => 'Audit dan umpan balik',
                'icon' => 'doc',
                'card_title' => 'Audit dan umpan balik',
                'card_sub' => 'Hash-chain, hasil BPJS simulasi',
                'landing_title' => 'Audit & umpan balik',
                'landing_sub' => 'Catat hasil simulasi; aturan tidak belajar otomatis.',
                'crumb' => 'Audit dan umpan balik',
                'title' => 'Audit log dan umpan balik',
                'subtitle' => 'Audit trail hash-chain tahap 01–10 dan hasil verifikasi BPJS simulasi (Disetujui/Pending/Dikoreksi) sebagai umpan balik. Perubahan aturan/model hanya lewat peninjauan, validasi, dan rilis berversi; tidak belajar otomatis.',
                'panel_title' => 'Audit log dan umpan balik',
                'panel_sub' => 'Hasil BPJS simulasi berlabel. Pending bukan uang hilang. Sistem tidak belajar otomatis dari umpan balik.',
                'owner' => 'Petugas berwenang',
                'owner_note' => 'Perubahan aturan/model hanya peninjauan, validasi, rilis berversi. Tidak ada pembelajaran otomatis.',
                'blocks' => [],
                'back' => ['label' => 'Kembali', 'target' => 'penetapan-dan-klaim'],
                'actions' => [
                    ['label' => 'Catat akhir pengajuan (simulasi)', 'target' => 'pengajuan-tercatat', 'primary' => true],
                ],
            ],
        ];
    }

    /**
     * Frame varian di luar sepuluh tahap utama:
     * jalur tanpa laboratorium, tinjauan manual, pengajuan tercatat.
     */
    public static function variants(): array
    {
        return [
            [
                'slug' => 'jalur-tanpa-laboratorium',
                'number' => '05',
                'sidebar_active' => 'analisis-dokter',
                'crumb' => 'Analisis dokter',
                'title' => 'Analisis tanpa laboratorium',
                'subtitle' => 'Simpan alasan klinis ketika pemeriksaan lab tidak diperlukan.',
                'panel_title' => 'Analisis tanpa pemeriksaan lab',
                'panel_sub' => 'Jalur alternatif bila dokter memutuskan bahwa lab tidak diperlukan.',
                'owner' => 'Dokter pemeriksa',
                'owner_note' => 'Laboratorium yang dilewati bukan berarti data hilang.',
                'blocks' => [
                    ['type' => 'fields', 'items' => [
                        ['label' => 'Dokter pemeriksa', 'value' => 'dr. Rahma Aditya'],
                        ['label' => 'Status pemeriksaan lab', 'value' => 'Tidak diperlukan'],
                        ['label' => 'Alasan melewati lab', 'span' => 2, 'textarea' => true,
                            'value' => 'Contoh: dokter mencatat bahwa evaluasi awal tidak memerlukan pemeriksaan penunjang.'],
                        ['label' => 'Saran dokter', 'span' => 2, 'textarea' => true,
                            'value' => 'Pantau keluhan dan evaluasi ulang sesuai catatan dokter.'],
                    ]],
                    ['type' => 'notice', 'title' => 'Berkas tidak memuat hasil lab',
                        'body' => 'Pada jalur ini alasan dokter menggantikan lampiran hasil lab dalam ringkasan.'],
                ],
                'back' => ['label' => 'Kembali', 'target' => 'keputusan-lab'],
                'actions' => [
                    ['label' => 'Rujuk ke laboratorium — tahap 04', 'target' => 'hasil-laboratorium', 'primary' => false],
                    ['label' => 'Serahkan ke verifikator — ringkasan tahap 06', 'target' => 'ringkasan-klasifikasi', 'primary' => true],
                    ['label' => 'Kembali ke dashboard', 'route' => 'dashboard', 'primary' => false],
                ],
            ],
            [
                'slug' => 'tinjauan-manual',
                'number' => '07',
                'sidebar_active' => 'pencocokan-regulasi',
                'crumb' => 'Pencocokan regulasi',
                'title' => 'Tinjauan manual regulasi',
                'subtitle' => 'Tunda konfirmasi manusia jika hasil pencocokan belum dapat dikonfirmasi.',
                'panel_title' => 'Berkas tertahan untuk tinjauan',
                'panel_sub' => 'Konfirmasi dan penetapan belum dapat dilakukan dari hasil pencocokan ini.',
                'owner' => 'Verifikator klaim',
                'owner_note' => 'Dokumentasikan selisih sebelum melanjutkan.',
                'blocks' => [
                    ['type' => 'notice', 'title' => 'Kecocokan belum terkonfirmasi',
                        'body' => 'Rujukan setempat belum terverifikasi. Jangan konfirmasi kelas atau mengajukan klaim.'],
                    ['type' => 'rows', 'items' => [
                        ['title' => 'Rujukan kebijakan wilayah', 'body' => 'Periksa sumber resmi, nomor aturan, dan tanggal berlakunya.', 'badge' => 'Belum diverifikasi', 'tone' => 'warn'],
                    ]],
                    ['type' => 'fields', 'items' => [
                        ['label' => 'Catatan tindak lanjut', 'span' => 2, 'textarea' => true,
                            'value' => 'Verifikator perlu mengecek rujukan resmi dan merekam hasil konfirmasi sebelum membuka konfirmasi manusia tahap 08.'],
                    ]],
                ],
                'back' => ['label' => 'Dashboard', 'route' => 'dashboard'],
                'actions' => [
                    ['label' => 'Kembali ke hasil pencocokan', 'target' => 'pencocokan-regulasi', 'primary' => true],
                ],
            ],
            [
                'slug' => 'pengajuan-tercatat',
                'number' => '10',
                'sidebar_active' => 'audit-umpan-balik',
                'crumb' => 'Pengajuan tercatat',
                'title' => 'Pengajuan klaim tercatat',
                'subtitle' => 'Simulasi pengajuan selesai. Tidak ada data yang dikirim ke BPJS.',
                'panel_title' => 'Ringkasan pengajuan simulasi',
                'panel_sub' => 'Nomor referensi contoh: SIM-MG-0248.',
                'owner' => 'Petugas berwenang',
                'owner_note' => 'e-Klaim/BPJS di demo ini simulasi, belum tersambung. Manusia yang mengirim.',
                'blocks' => [],
                'back' => ['label' => 'Kembali', 'target' => 'audit-umpan-balik'],
                'actions' => [
                    ['label' => 'Kembali ke dashboard', 'route' => 'dashboard', 'primary' => true],
                ],
            ],
        ];
    }

    public static function stage(string $slug): ?array
    {
        foreach (array_merge(self::stages(), self::variants()) as $stage) {
            if ($stage['slug'] === $slug) {
                return $stage;
            }
        }

        return null;
    }

    /** Berkas terbaru di dashboard (data simulasi, persis Figma). */
    public static function cases(): array
    {
        return [
            ['id' => 'MG-0256', 'patient' => 'Berkas baru — belum ada pasien', 'stage' => 'Verifikasi pasien', 'status' => 'Penerimaan berkas baru', 'tone' => 'warn'],
            ['id' => 'MG-0247', 'patient' => 'Bima Pratama', 'stage' => 'Verifikasi pasien', 'status' => 'Dalam proses', 'tone' => 'warn'],
            ['id' => 'MG-0246', 'patient' => 'Nadia Lestari', 'stage' => 'Penetapan dan klaim', 'status' => 'Siap diajukan', 'tone' => 'ok'],
        ];
    }

    public static function stats(): array
    {
        return [
            ['label' => 'Berkas aktif', 'value' => '24', 'icon' => 'doc'],
            ['label' => 'Menunggu tinjauan', 'value' => '08', 'icon' => 'clock'],
            ['label' => 'Siap diajukan', 'value' => '16', 'icon' => 'check'],
        ];
    }

    /** Isi manual book produk (accordion). */
    public static function manualBook(): array
    {
        return [
            [
                'title' => 'Sampul dan status produk',
                'body' => 'Manual Book Medical Go · Panduan Pengguna · Versi demo 1.0 · 17 Desember 2026. Status produk: demo. Nama pasien, nomor berkas, kelas BPJS, dan hasil pemeriksaan adalah contoh simulasi. Jangan masukkan data pasien asli dan jangan unggah dokumen identitas asli. Portal demo tidak mengirim pengajuan ke BPJS.',
                'steps' => [],
            ],
            [
                'title' => 'Daftar isi',
                'body' => '1 Tentang Medical Go · 2 Mulai cepat · 3 Kebutuhan dan persiapan · 4 Akun dan peran · 5 Dashboard · 6 Panduan tahap 01–10 · 7 Input kode dan bantuan AI · 8 Keamanan dan privasi data · 9 Pertanyaan umum dan pemecahan masalah · 10 Glosarium · 11 Catatan versi dan batasan demo.',
                'steps' => [],
            ],
            [
                'title' => '1. Tentang Medical Go',
                'body' => 'Medical Go adalah portal kerja untuk menyiapkan dan memeriksa berkas klaim secara berurutan. Satu berkas berjalan seperti estafet melalui sepuluh tahap: 01 Verifikasi pasien/kepesertaan, 02 Klinis awal, 03 Keputusan penunjang dokter, 04 Hasil penunjang lab/radiologi, 05 Analisis dan diagnosis dokter dibantu AI, 06 Ringkasan/resume verifikator/coder, 07 Pencocokan regulasi dan grouping AI+coder (Ditanggung/Bersyarat/Tidak ditanggung), 08 Konfirmasi manusia sebelum pasien diberi tahu, 09 Penetapan dan pengajuan klaim petugas berwenang, 10 Audit log dan umpan balik. Setiap tahap mempunyai satu peran penanggung jawab. Sistem membantu menandai hal yang perlu diperiksa, tetapi keputusan klinis, kode, kelas, dan pengajuan tetap ditetapkan manusia yang berwenang.',
                'steps' => ['Satu berkas, satu alur: berkas bergerak maju tahap demi tahap.', 'Satu tahap, satu penanggung jawab: menu tahap peran lain tidak ditampilkan.', 'Antrean menunjukkan pekerjaan Anda.', 'Bantuan sistem bukan keputusan: hasil bacaan dokumen, cek kode, dan AI demo wajib ditinjau petugas.'],
            ],
            [
                'title' => '2. Mulai cepat',
                'body' => 'Gunakan satu berkas yang sama dan ganti akun mengikuti urutan tahap agar perpindahan antrean terlihat dari awal sampai pengajuan tercatat.',
                'steps' => ['Buka portal, lalu klik Masuk.', 'Klik akun contoh sesuai peran Anda. Email dan kata sandi terisi otomatis.', 'Klik Masuk. Anda diarahkan ke dashboard peran tersebut.', 'Petugas administrasi: klik Mulai verifikasi pasien baru (administrasi tidak punya antrean, pasien datang langsung dikerjakan). Peran lain: lihat angka Menunggu saya, lalu klik baris berkas yang akan dikerjakan.', 'Periksa atau isi data pada tahap Anda.', 'Klik tombol lanjut atau serah-terima di bagian bawah halaman.', 'Berkas berpindah ke antrean peran berikutnya. Untuk demo, keluar lalu masuk dengan akun peran berikutnya.'],
            ],
            [
                'title' => '3. Kebutuhan dan persiapan',
                'body' => 'Perangkat: komputer, laptop, tablet, atau ponsel dengan browser modern. Koneksi internet diperlukan untuk membuka portal, memeriksa status database demo, dan mengunduh mesin pembaca dokumen pada pemakaian pertama. Dokumen tahap 01 berupa foto atau PDF dokumen identitas contoh yang tegak, terang, tidak buram, dan seluruh tulisan terlihat.',
                'steps' => ['Pastikan Anda masuk dengan peran yang benar.', 'Jika menu tidak terlihat, kemungkinan tahap tersebut bukan pekerjaan peran Anda.', 'Kata sandi semua akun demo adalah demo123.'],
            ],
            [
                'title' => '4. Akun dan peran',
                'body' => 'Setiap akun hanya membuka tahap sesuai ruang lingkup pekerjaannya. Nama dan peran aktif tampil di kanan atas. Kata sandi semua akun demo: demo123. Akun ini hanya untuk demo dan tidak boleh dipakai sebagai akun produksi.',
                'steps' => ['Petugas administrasi — administrasi@contoh.invalid — Tahap 01 — memeriksa identitas dan kepesertaan.', 'Petugas klinis — klinis@contoh.invalid — Tahap 02 — mencatat keluhan, gejala, dan pemeriksaan awal.', 'Dokter pemeriksa — dokter@contoh.invalid — Tahap 03 & 05 — memutuskan kebutuhan lab dan menyusun analisis.', 'Petugas laboratorium — lab@contoh.invalid — Tahap 04 — memasukkan hasil laboratorium yang sudah disahkan.', 'Verifikator klaim — verifikator@contoh.invalid — Tahap 06, 07 & 08 — meninjau ringkasan, kode, pencocokan regulasi, dan konfirmasi manusia sebelum pasien diberi tahu.', 'Petugas berwenang — berwenang@contoh.invalid — Tahap 09 & 10 — menetapkan dan mengajukan klaim (simulasi), lalu audit log dan umpan balik.'],
            ],
            [
                'title' => '5. Dashboard',
                'body' => 'Dashboard administrasi tidak memakai antrean: pasien yang datang langsung diinput dan diverifikasi, jadi tombolnya Mulai verifikasi pasien baru. Dashboard peran lain adalah antrean berkas yang diserahkan peran sebelumnya, bukan daftar seluruh berkas rumah sakit. Berkas aktif yang berjalan estafet dari tahap 01 ditandai BERKAS AKTIF. Menunggu saya adalah berkas yang menunggu tindakan Anda. Selesai hari ini adalah pekerjaan tahap Anda yang sudah diselesaikan pada sesi demo. Diserahkan adalah berkas yang sudah diteruskan ke peran berikutnya.',
                'steps' => ['Klik satu baris pada Antrean saya untuk membuka tahap Anda.', 'Setelah serah-terima, berkas hilang dari antrean Anda dan muncul pada peran berikutnya. Itu normal, bukan hilang.', 'Berkas peran lain tidak ditampilkan.', 'Histori pekerjaan saya ada di dashboard utama akun Anda, bukan di halaman tahap: tabel berkas, pasien, tahap, petugas, waktu, dan status pekerjaan yang sudah Anda kerjakan dengan akun itu. Setiap tahap yang Anda selesaikan dan serahkan tercatat di situ.'],
            ],
            [
                'title' => '6. Tahap 01 — Verifikasi pasien · Petugas administrasi',
                'body' => 'Tahap ini adalah satu-satunya pintu masuk data pasien. Tidak ada menu Tambah pasien terpisah. Jangan memaksa lanjut bila identitas atau kepesertaan berbeda.',
                'steps' => ['Klik Mulai verifikasi pasien baru di dashboard. Kartu berkas baru tampil benar-benar kosong dalam mode edit, mode dokumen bawaan KTP + kartu BPJS, dengan nomor berkas baru mulai MG-0256 yang naik satu setiap serah-terima. Isi data pasien: nomor kartu, nama, alamat, tanggal lahir, NIK, faskes tingkat, nama klinik/puskesmas atau rumah sakitnya, dan tanggal kunjungan.', 'Unggah foto atau PDF dokumen identitas contoh. Pratinjau tampil di bagian atas.', 'Sistem membaca tulisan dokumen dan mengisi data terdeteksi di bawah pratinjau.', 'Kartu kosong siap diisi dalam mode edit. Sesudah data tersimpan, data terkunci; jika salah baca, klik Edit, betulkan, lalu klik Simpan. Data langsung terkunci lagi.', 'Nomor kartu dan NIK tersensor; klik ikon mata di kolomnya untuk melihat atau menyembunyikan, tanpa perlu klik Edit.', 'Periksa tanda pada setiap kolom: ✓ cocok dengan dokumen, ✓ terverifikasi petugas — diisi manual (terisi tetapi tidak terbaca dari dokumen; tetap terverifikasi dan tidak menghalangi), ✗ beda dengan dokumen, atau belum terisi.', 'Periksa bagian 3 Kepesertaan & kunjungan: status kepesertaan, tunggakan dan jumlah bulannya, kelas rawat, status, nomor, dan asal rujukan, status dan nomor SEP, poli tujuan, serta keluhan awal. Kartu berkas baru tidak mempunyai nilai bawaan; contoh isian yang layak: Aktif, Tidak ada tunggakan (0 bulan), Kelas 2, rujukan Ada & sesuai beserta nomor dan asal rujukannya, SEP Sudah terbit beserta nomornya, poli tujuan, dan keluhan awal terisi.', 'Pasien hanya membawa KTP? Pilih KTP saja pada Dokumen yang dibawa pasien. Nomor kartu BPJS boleh kosong karena dicari dari NIK, dan status kepesertaan dicek dari NIK. Demo belum terhubung ke BPJS/VClaim; hasil kepesertaan simulasi isian petugas dan wajib dicek ke kanal resmi BPJS sebelum SEP diterbitkan.', 'Tidak ada BPJS sama sekali? Pilih Tidak ada BPJS — pasien umum / mandiri. Hasilnya layak lanjut sebagai pasien umum, bukan klaim BPJS: nomor kartu, kepesertaan, rujukan, dan SEP BPJS tidak dipaksakan, berkas berlabel Umum / non-BPJS.', 'Panel hasil menampilkan ✓ Layak lanjut hanya bila semua kolom cocok dengan dokumen atau terverifikasi petugas (diisi manual), kepesertaan aktif, tidak ada tunggakan, rujukan sesuai atau tidak perlu (IGD/emergensi), SEP terbit dan nomornya terisi, serta kelas rawat, poli tujuan, dan keluhan awal terisi.', 'Bila ada yang tidak beres, panel hasil menampilkan ✗ Bermasalah sejak awal beserta daftar alasan spesifiknya, tombol Verifikasi & lanjut terkunci, dan serah-terima juga ditolak server. Betulkan lewat Edit lalu Simpan; jangan memaksa lanjut.', 'Anti duplikat/spam: kunjungan yang sama tidak bisa dikirim dua kali dari tahap 01. Duplikat artinya identitas pasien sama (NIK, nomor kartu, atau nama + tanggal lahir) dan nomor SEP sama, atau tanggal kunjungan + poli tujuan sama. Panel hasil menampilkan ✗ Kunjungan duplikat — sudah terkirim, tombol Verifikasi & lanjut terkunci, dan serah-terima juga diblokir server. Untuk pasien umum yang tidak punya SEP, yang dicek tanggal kunjungan + poli tujuan.', 'Pasien yang sama tetap boleh kembali di kemudian hari, untuk penyakit yang sama pun boleh: itu kunjungan berikutnya, bukan duplikat. Isi tanggal kunjungan baru dan, untuk pasien BPJS, nomor SEP baru, lalu Simpan sampai panel hasil ✓ Layak lanjut lagi.', 'Jika panel hasil ✓ Layak lanjut dan data tersimpan terkunci, klik Verifikasi & lanjut. Berkas diserahkan ke petugas klinis, kunjungan itu tercatat sebagai sudah terkirim jadi pengiriman ulangnya terblokir sebagai duplikat, dan kartu tahap 01 langsung benar-benar dikosongkan — foto dokumen, data pasien, dan kepesertaan bersih, mode dokumen kembali KTP + kartu BPJS, siap input mode edit untuk pasien berikutnya dengan nomor berkas baru berikutnya. Berkas yang diserahkan masuk antrean petugas klinis dan histori dengan nomor dan nama pasiennya sendiri, dan datanya tetap tampil sebagai ringkasan di tahap berikutnya.'],
            ],
            [
                'title' => '6. Tahap 02 — Pencatatan gejala · Petugas klinis',
                'body' => 'Tulis apa yang dilaporkan dan ditemukan; jangan menulis diagnosis akhir pada tahap ini. Pencatatan klinis awal harus lengkap — terutama tanda vital — sebelum berkas diserahkan ke dokter.',
                'steps' => ['Buka berkas dari antrean dan periksa identitas singkat berkas.', 'Data awalnya terkunci. Klik Edit untuk mengubah, lalu klik Simpan. Data langsung terkunci lagi.', 'Bagian 1 Keluhan & riwayat: isi keluhan utama, durasi keluhan, gejala penyerta, riwayat singkat keluhan, riwayat penyakit dahulu / komorbid, dan alergi obat. Bila tidak ada, tulis eksplisit, misalnya Tidak ada alergi obat yang diketahui.', 'Bagian 2 Tanda vital & pemeriksaan napas: pilih kelompok umur (Dewasa, <2 bulan, 2-12 bulan, 1-5 tahun, >5 tahun (anak)) dan tarikan dinding dada (Tidak ada/Ada), lalu isi suhu, nadi, frekuensi napas, tekanan darah sistolik dan diastolik, SpO2, dan kesadaran. Contoh bawaan dewasa lengkap: suhu 38,1 °C, nadi 92, napas 20, tekanan darah 120/80, SpO2 98%, compos mentis, tarikan dinding dada tidak ada.', 'Tanda vital yang kosong langsung ditandai ⚠ tanda vital kosong di kolomnya dan di panel peringatan sejak input, bukan menunggu klaim ditolak.', 'Periksa napas cepat terhadap ambang WHO per kelompok umur: <2 bulan ≥60, 2–12 bulan ≥50, 1–5 tahun ≥40, >5 tahun/dewasa ≥30 x/menit. Napas cepat dan tarikan dinding dada adalah tanda bahaya; keduanya bersama-sama adalah tanda bahaya pneumonia berat dan harus dinilai dokter segera.', 'Aturan TKMKB Jatim: klaim pneumonia anak tanpa tanda vital tidak disetujui. Bila pasien anak dan ada tanda vital kosong, peringatan itu muncul sejak input.', 'Panel kelengkapan menampilkan ✓ Lengkap hanya bila keluhan utama, durasi, gejala penyerta, riwayat, alergi, kelompok umur, tarikan dinding dada, dan semua tanda vital terisi angka wajar. Bila ✗ Belum lengkap, tombol Simpan & kirim ke dokter terkunci dan serah-terima juga ditolak server dengan daftar alasannya.', 'Jika panel ✓ Lengkap dan data tersimpan terkunci, klik Simpan & kirim ke dokter. Berkas diserahkan ke dokter pemeriksa untuk tahap 03 Keputusan pemeriksaan lab.'],
            ],
            [
                'title' => '6. Tahap 03 — Keputusan pemeriksaan lab · Dokter pemeriksa',
                'body' => 'Keputusan lab wajib disertai alasan agar dapat ditelusuri: order tanpa indikasi, atau melewati lab tanpa alasan dan rencana pemantauan, tidak bisa dilanjutkan.',
                'steps' => ['Buka berkas dari antrean. Bagian 1 menampilkan ringkasan klinis awal tahap 02 hanya-baca: keluhan, gejala, riwayat, alergi, kelompok umur, dan tanda vital, beserta peringatan napas cepat / tarikan dinding dada bila ada.', 'Data terkunci. Klik Edit untuk mengubah, lalu Simpan untuk mengunci lagi.', 'Bagian 2 Penilaian dokter: tulis penilaian dokter dan diagnosis kerja / dugaan awal (wajib), diagnosis banding bila ada. Diagnosis kerja bukan kode klaim dan bukan diagnosis akhir.', 'Bagian 3 Keputusan: pilih Perlu pemeriksaan lab atau Tidak perlu pemeriksaan lab.', 'Bila perlu lab: centang jenis pemeriksaan yang diminta (minimal satu) atau tulis pemeriksaan lain, isi indikasi / alasan dan prioritas (Rutin / Segera cito), persiapan pasien dan catatan untuk laboratorium bila ada. Order ini tampil hanya-baca di tahap 04 untuk petugas laboratorium.', 'Bila tidak perlu lab: isi alasan, rencana pemantauan / tindak lanjut, dan tanda bahaya untuk segera kembali. Keputusan ini tampil hanya-baca di jalur analisis tanpa laboratorium.', 'Panel hasil menampilkan ✓ Lengkap hanya bila penilaian, diagnosis kerja, keputusan, dan isian jalurnya lengkap. Bila ✗ Belum lengkap, tombol lanjut terkunci dan lanjut juga ditolak server dengan daftar kekurangannya.', 'Klik Serahkan ke laboratorium (jalur perlu lab) atau Lanjut analisis tanpa lab hanya bila pencatatan klinis awal tahap 02 lengkap, panel Lengkap, dan keputusan sudah tersimpan terkunci.'],
            ],
            [
                'title' => '6. Tahap 04 — Hasil laboratorium · Petugas laboratorium',
                'body' => 'Gunakan hanya hasil yang sudah disahkan laboratorium. Jangan mengubah nilai hasil agar terlihat sesuai diagnosis. Nilai rujukan di demo ini contoh — rujukan resmi mengikuti laboratorium fasilitas.',
                'steps' => ['Buka berkas dari antrean. Bagian 1 menampilkan order dokter tahap 03 hanya-baca: pemeriksaan yang diminta, indikasi, prioritas, dan catatan.', 'Data terkunci. Klik Edit untuk mengubah, lalu Simpan untuk mengunci lagi.', 'Bagian 2 Hasil terstruktur: isi satu baris per parameter dari pemeriksaan yang diminta. Angka boleh memakai koma desimal. Setiap baris menampilkan nilai rujukan dan flag otomatis: Normal, ⚠ Abnormal (di luar rujukan), atau 🚨 KRITIS.', 'Bagian 3 Bukti hasil wajib lengkap: nomor laporan, tanggal hasil, nama petugas, status Sudah disahkan laboratorium, dan lampiran laporan (nama berkas). Catatan laboratorium bila ada.', 'Bila ada nilai KRITIS, laporkan ke dokter segera dan isi kolom sudah dilaporkan ke dokter (nama + jam) — tanpa catatan itu berkas tidak bisa lanjut dan serah-terima ditolak server.', 'Panel hasil menampilkan ✓ Lengkap hanya bila semua parameter terisi, bukti lengkap, dan nilai kritis (bila ada) sudah dicatat dilaporkan. Bila ✗ Belum lengkap, tombol serah terkunci dengan daftar kekurangannya.', 'Klik Serahkan hasil ke dokter hanya bila panel Lengkap dan hasil sudah tersimpan terkunci. Ringkasan hasil beserta flag-nya tampil hanya-baca di tahap 05 untuk dokter.'],
            ],
            [
                'title' => '6. Tahap 05 — Analisis dokter · Dokter pemeriksa',
                'body' => 'Catatan dokter adalah sumber utama interpretasi klinis. Usulan kode AI demo tidak menegakkan diagnosis dan bukan kode klaim; jangan mengubah diagnosis agar cocok dengan usulan kode atau tarif.',
                'steps' => ['Buka berkas dari antrean. Ringkasan klinis awal tahap 02 dan hasil laboratorium tahap 04 (dengan flag abnormal/kritis), atau keputusan tanpa lab tahap 03 pada jalur tanpa lab, tampil hanya-baca.', 'Tulis analisis berdasarkan bukti, diagnosis utama yang ditegakkan, dan diagnosis sekunder bila ada.', 'Isi terapi, tindakan, dan rencana tindak lanjut wajib lengkap. Bila tidak ada tindakan prosedural, tulis apa adanya.', 'Periksa usulan kode AI demo berlabel DEMO — BUKAN KODE FINAL, lalu pilih sikap dokter atas usulan itu. Koder memeriksa bukti dan mengunci kode di tahap 07.', 'Panel ✓ Lengkap hanya bila analisis, diagnosis utama, terapi, tindakan, tindak lanjut, dan sikap atas usulan terisi; bila ✗ Belum lengkap tombol serah terkunci.', 'Langkah 4 opsional — penyakit memburuk, rujuk lab dulu: bawaan Tidak (lanjut ringkasan seperti biasa). Bila keadaan pasien memburuk dan dokter perlu hasil lab baru, pilih Ya, isi alasan memburuk, jenis pemeriksaan, indikasi, dan prioritas, klik Simpan, lalu Rujuk ke laboratorium — tahap 04. Berkas diarahkan ke petugas laboratorium dengan order baru; hasil lab lama tidak dipakai lagi dan tombol ke verifikator terkunci serta ditolak server. Sesudah hasil baru lengkap dan disahkan, dokter meninjau ulang analisis di tahap 05, mengubah pilihan rujuk menjadi Tidak, melengkapi terapi/tindakan/sikap, baru menyerahkan ke verifikator.', 'Klik Serahkan ke verifikator — ringkasan tahap 06 hanya bila jalurnya beres (perlu lab: hasil tahap 04 lengkap; tanpa lab: keputusan tanpa lab tahap 03 lengkap), panel Lengkap, pilihan rujuk lab Tidak, dan analisis sudah tersimpan terkunci.'],
            ],
            [
                'title' => '6. Tahap 06 — Ringkasan klasifikasi · Verifikator klaim',
                'body' => 'Resume tidak mengubah data tahap sebelumnya dan tidak mengunci kode. Pastikan tidak ada bukti penting yang kosong atau bertentangan sebelum pencocokan regulasi.',
                'steps' => ['Buka berkas dari antrean. Resume terstruktur menampilkan bukti tahap 02 klinis awal, tahap 03–04 keputusan dan hasil lab (atau alasan tanpa lab), dan tahap 05 analisis dokter — semuanya hanya-baca, di bawah ringkasan pasien & kepesertaan tahap 01.', 'Bagian Cek kelengkapan bukti tahap 01–05 menilai setiap tahap dari data yang tercatat: ✓ Lengkap, ⚠ Perhatian (misalnya nilai lab di luar rujukan atau diagnosis berkembang dari diagnosis kerja), atau ✗ Kurang. Berkas pasien umum/mandiri ditandai ✗ Kurang untuk alur klaim BPJS: sah untuk pelayanan, tetapi tidak lanjut ke pencocokan regulasi BPJS dan e-Klaim. Perhatian dicatat untuk tahap 07 dan tidak menghalangi; kekurangan menghalangi lanjut sampai dilengkapi petugas tahap terkait.', 'Data terkunci. Klik Edit, tulis ringkasan kasus dengan kata sendiri berdasarkan bukti, catatan kekurangan/perhatian, lalu pilih keputusan kelengkapan. Klik Simpan untuk mengunci lagi.', 'Keputusan Lengkap — lanjut pencocokan regulasi hanya bisa dipilih bila bukti tahap 01–05 lengkap. Bila memilih Belum lengkap — tahan, catatan kekurangan wajib diisi dan berkas ditahan di tahap 06.', 'Klik Lanjut pencocokan regulasi tahap 07 hanya bila panel Lengkap dan resume sudah tersimpan terkunci. Resume tampil hanya-baca di tahap 07.'],
            ],
            [
                'title' => '6. Tahap 07 — Pencocokan regulasi · Verifikator klaim',
                'body' => 'Koder mengunci kode dari resume, mesin aturan empat lapis memeriksa, verifikator menyetujui. AI demo bukan AI sungguhan; kamus ICD-IM resmi belum ada (syarat Fase 0). Pada Tinjauan manual, tulis catatan tindak lanjut dan sumber resmi yang harus dikonfirmasi, klik Simpan catatan; tombol kembali ke hasil pencocokan terkunci dan ditolak server bila catatan atau sumber resmi masih kosong.',
                'steps' => ['Baca resume tahap 06 hanya-baca dan usulan kode AI demo; usulan bukan kode final.', 'Koder klik Edit, isi kode diagnosis utama, sekunder, dan tindakan dari resume dan bukti, pilih mode grouping, tulis catatan dasar kode, lalu pilih keputusan mengunci atau menahan.', 'Baca temuan mesin aturan empat lapis: kamus ICD-10/ICD-9-CM, kaidah INA-CBG/iDRG, kriteria bukti, BA Kemenkes–BPJS 2024. Peringkat sumber 1 BA resmi, 2 kamus standar, 3 workshop, 4 penuntun pribadi; peringkat 3–4 hanya HATI-HATI sampai divalidasi, pelanggaran peringkat 1–2 BERHENTI.', 'Gunakan Input Kode Manual untuk cek cepat format dan dagger/asterisk; M01.3 tidak boleh berdiri sendiri.', 'Verifikator memeriksa kode terkunci terhadap resume dan dokumen asli, menulis catatan, lalu menyetujui atau menolak. HATI-HATI wajib alasan (dua kunci). Klik Simpan untuk mengunci.', 'Hasil tahap 07 dibaca: AMAN = Ditanggung, HATI-HATI = Bersyarat, BERHENTI = Tidak ditanggung. Klik Lanjut konfirmasi manusia tahap 08 hanya bila gerbang bukan BERHENTI, koder mengunci, verifikator menyetujui, dan formulir tersimpan terkunci. Hasil belum disampaikan ke pasien pada tahap ini.'],
            ],
            [
                'title' => '6. Tahap 08 — Konfirmasi manusia · Verifikator klaim (coder/verifikator internal)',
                'body' => 'Sebelum pasien diberi tahu, coder/verifikator internal mengonfirmasi hasil pencocokan regulasi dan grouping tahap 07: Ditanggung (AMAN), Bersyarat (HATI-HATI), atau Tidak ditanggung (BERHENTI). Konfirmasi manusia wajib terutama untuk hasil Bersyarat dan Tidak ditanggung. AI tidak memutuskan sendiri; sesudah konfirmasi, admin/dokter yang menyampaikan hasil ke pasien/keluarga.',
                'steps' => ['Buka berkas dari antrean. Baca ringkasan tahap 07 hanya-baca: kode terkunci koder, gerbang mesin aturan beserta istilahnya (Ditanggung/Bersyarat/Tidak ditanggung), keputusan verifikator. Tahap 07 belum lengkap menahan konfirmasi.', 'Klik Edit, tulis catatan konfirmasi (dasar konfirmasi/penahanan internal), pilih Konfirmasi — hasil boleh disampaikan atau Tahan — jangan sampaikan dulu. Penahanan menghentikan penyampaian ke pasien/keluarga.', 'Pilih penyampai Admin atau Dokter, lalu catat status penyampaiannya: Sudah disampaikan admin/dokter ke pasien/keluarga atau Belum disampaikan. Belum disampaikan menahan berkas di tahap 08.', 'Klik Simpan untuk mengunci, periksa panel gerbang, lalu klik Lanjut penetapan dan pengajuan tahap 09 hanya bila panel Lengkap. Berkas diserahkan ke petugas berwenang.'],
            ],
            [
                'title' => '6. Tahap 09 — Penetapan dan pengajuan klaim · Petugas berwenang',
                'body' => 'Demo lokal/sesi. Penetapan dan pengajuan lewat e-Klaim/INA-CBG di demo ini simulasi berlabel jelas, bukan VClaim/e-Klaim sungguhan: BPJS/SEP/e-Klaim belum tersambung, konektor disediakan tim pengembang dan kredensial dipasang rumah sakit. Jangan unggah data pasien asli teridentifikasi. AI demo bukan AI sungguhan; kamus ICD-IM resmi syarat Fase 0.',
                'steps' => ['Buka berkas dari antrean. Baca ringkasan tahap 07 dan konfirmasi manusia tahap 08 hanya-baca, nomor SEP dari tahap 01, dan grouping final (mode + kode utama tahap 07). Tahap 08 belum lengkap menahan penetapan.', 'Klik Edit, tulis catatan penetapan, pilih Tetapkan dan ajukan klaim atau Tahan — jangan ajukan dulu. Penahanan menghentikan pengajuan.', 'Manusia mengajukan klaim lewat e-Klaim; sistem tidak mengajukan sendiri dan tidak ada auto-submit. Di demo pengajuan hanya dicatat sebagai simulasi: Sudah diajukan manusia lewat e-Klaim (simulasi) atau Belum diajukan.', 'Contoh pilot bronchopneumonia anak yang tampil di halaman ini berlabel bukan berkas aktif: J-4-16-I Rp4.911.300 turun ke J-4-21-I Rp3.803.900, selisih Rp1.107.400, karena antibiotik injeksi <5 hari. Itu contoh belajar, bukan tarif berkas yang sedang dikerjakan.', 'Klik Simpan untuk mengunci, periksa panel gerbang, lalu klik Lanjut audit dan umpan balik tahap 10 hanya bila panel Lengkap.'],
            ],
            [
                'title' => '6. Tahap 10 — Audit log dan umpan balik · Petugas berwenang/tim klaim',
                'body' => 'Audit trail hash-chain tahap 01–10 dan hasil verifikasi BPJS simulasi dicatat sebagai umpan balik: Disetujui, Pending, atau Dikoreksi. Pending berarti diminta kelengkapan/konfirmasi, bukan uang hilang. Perubahan aturan/model hanya lewat peninjauan, validasi, dan rilis berversi; sistem tidak belajar otomatis dari umpan balik.',
                'steps' => ['Buka berkas dari antrean. Baca ringkasan penetapan tahap 09 hanya-baca. Tahap 09 belum lengkap menahan pencatatan akhir.', 'Klik Edit, catat hasil verifikasi BPJS simulasi: Disetujui, Pending, atau Dikoreksi. Alasan hasil dan tindak lanjut wajib untuk Pending/Dikoreksi.', 'Pilih status aturan: Tidak ada perubahan aturan, atau Usulan perubahan masuk peninjauan berversi (wajib catatan usulannya). Usulan tidak langsung mengubah aturan/model; harus ditinjau, divalidasi, dan dirilis berversi. Tidak ada pembelajaran otomatis.', 'Klik Simpan untuk mengunci, periksa status akhir berkas dan audit trail hash-chain tahap 01–10, lalu klik Catat akhir pengajuan (simulasi). Halaman Pengajuan tercatat menampilkan ringkasan tahap 07, 08, 09, 10, status akhir, dan rantai audit. Berkas keluar dari antrean.'],
            ],
            [
                'title' => '7. Input Kode Manual',
                'body' => 'Jangan mencampur kode INA-CBG dan ICD-IM dalam satu grouping. Kode asterisk seperti M01.3* tidak boleh berdiri sendiri; pasangan dagger harus ditemukan pada resume. Sistem tidak boleh mengarang penyebab penyakit. Kamus demo terbatas; kode yang tidak dikenal bukan otomatis salah. Kamus ICD-IM resmi belum tersedia di demo.',
                'steps' => ['Ketik kode diagnosis, misalnya J18.9, atau kode tindakan, misalnya 47.09.', 'Pilih mode INA-CBG atau iDRG + ICD-IM.', 'Klik Cek Kode atau tekan Enter.', 'Baca hasilnya: aman, hati-hati, atau berhenti, beserta alasannya.', 'Verifikasi ke kamus dan aturan resmi sebelum kode dikunci.'],
            ],
            [
                'title' => '7. Bantuan AI demo',
                'body' => 'AI demo membantu membaca dan menandai bukti, memeriksa kelengkapan, serta menunjukkan hal yang perlu ditinjau. AI tidak menetapkan diagnosis, tidak memilih kelas BPJS, tidak mengunci kode, dan tidak mengirim klaim. Setiap saran AI harus diperiksa terhadap berkas dan sumber resmi oleh petugas.',
                'steps' => [],
            ],
            [
                'title' => '8. Keamanan dan privasi data',
                'body' => 'Untuk pemakaian produksi, rumah sakit tetap memerlukan akun pribadi, hak akses resmi, penyimpanan terenkripsi, pencatatan audit, retensi dokumen, dan integrasi yang disetujui. Fitur produksi tersebut tidak diklaim tersedia pada demo ini.',
                'steps' => ['Gunakan data contoh selama demo. Jangan memasukkan data atau dokumen pasien asli.', 'Jangan membagikan kata sandi akun. Akun demo hanya untuk latihan dan presentasi.', 'Sensor NIK dan nomor BPJS mengurangi tampilan nomor lengkap, tetapi bukan pengganti pengendalian akses.', 'Periksa peran aktif di kanan atas sebelum mengerjakan berkas, terutama pada perangkat bersama.', 'Keluar dari portal setelah selesai.', 'Hasil bacaan dokumen dapat salah; petugas wajib membandingkannya dengan dokumen.'],
            ],
            [
                'title' => '9. Pertanyaan umum dan pemecahan masalah',
                'body' => 'Jawaban cepat untuk kendala yang paling sering ditemui saat demo.',
                'steps' => ['Menu tahap lain tidak terlihat? Portal hanya menampilkan tahap pekerjaan peran Anda. Masuk dengan akun peran yang sesuai untuk mencoba tahap lain.', 'Berkas hilang dari antrean? Berkas sudah diserahkan ke peran berikutnya atau pengajuannya tercatat.', 'Tombol lanjut tidak bisa diklik? Data belum cocok, dokumen belum diunggah, masih mode Edit, panel hasil ✗ Bermasalah sejak awal (misalnya kepesertaan tidak aktif, ada tunggakan, rujukan tidak sesuai/tidak ada, SEP belum terbit/bermasalah, atau poli/keluhan kosong), atau panel hasil ✗ Kunjungan duplikat — sudah terkirim. Baca daftar alasannya, betulkan lewat Edit, lalu klik Simpan sampai terkunci dan panel hasil ✓ Layak lanjut.', 'Muncul ✗ Kunjungan duplikat — sudah terkirim? Kunjungan yang sama (identitas pasien sama dan SEP sama, atau tanggal kunjungan + poli sama; pasien umum tanpa SEP dicek dari tanggal + poli) sudah pernah diserahkan dari tahap 01, jadi pengiriman ulang diblokir agar tidak duplikat/spam. Itu bukan berarti pasien tidak boleh berobat lagi: untuk kunjungan berikutnya, penyakit yang sama pun boleh, isi tanggal kunjungan baru dan SEP baru (pasien BPJS), lalu Simpan.', 'Hasil bacaan dokumen salah? Klik Edit, betulkan manual, lalu klik Simpan.', 'Foto tidak terbaca? Ambil ulang foto contoh yang terang dan tegak. Jika PDF tidak mempunyai teks, isi manual melalui Edit.', 'Database demo tidak tersambung? Alur demo tetap dapat dicoba dengan data lokal.', 'Kelas BPJS pada layar bukan keputusan resmi; kelas dan referensi pengajuan adalah simulasi.', 'AI tidak menentukan kode dan kelas; AI hanya memberi tanda dan saran pemeriksaan.'],
            ],
            [
                'title' => '10. Glosarium',
                'body' => 'Antrean: daftar berkas yang menunggu peran tertentu. Berkas: kumpulan data satu episode pasien. Kunjungan duplikat: pengiriman ulang kunjungan yang sama dari tahap 01 (identitas pasien sama dan SEP sama, atau tanggal kunjungan + poli sama) yang diblokir agar tidak spam; kunjungan berikutnya dengan SEP dan tanggal baru bukan duplikat. Dagger (†): kode penyebab penyakit pasangan asterisk. Asterisk (*): kode manifestasi yang tidak boleh berdiri sendiri. ICD-10: klasifikasi diagnosis. ICD-9-CM: klasifikasi tindakan/prosedur. ICD-IM: modifikasi Indonesia terkait iDRG; kamus resminya belum tersedia di demo. INA-CBG dan iDRG: sistem grouping klaim dengan aturan masing-masing. KYC: verifikasi identitas dengan membandingkan isian dan dokumen. OCR: membaca tulisan dari foto menjadi teks. Serah-terima: memindahkan berkas ke peran berikutnya. Tinjauan manual: penundaan konfirmasi karena bukti atau dasar aturan belum terkonfirmasi. Ditanggung/Bersyarat/Tidak ditanggung: istilah manusia untuk hasil tahap 07 AMAN/HATI-HATI/BERHENTI. Konfirmasi manusia: persetujuan internal coder/verifikator sebelum hasil disampaikan admin/dokter ke pasien/keluarga. Umpan balik: hasil verifikasi BPJS simulasi tahap 10 (Disetujui/Pending/Dikoreksi); perubahan aturan hanya peninjauan berversi, tidak belajar otomatis.',
                'steps' => [],
            ],
            [
                'title' => '11. Catatan versi dan batasan demo',
                'body' => 'Versi Demo 1.0 · 17 Desember 2026 · Manual book produk di dalam portal: alur sepuluh tahap, antrean per peran, verifikasi dokumen tahap 01, konfirmasi manusia tahap 08, penetapan/pengajuan simulasi tahap 09, audit/umpan balik tahap 10, input kode manual, AI demo, keamanan, FAQ, dan glosarium.',
                'steps' => ['Data pasien, berkas, kelas, dan referensi pengajuan adalah simulasi.', 'Portal demo tidak terhubung untuk mengirim klaim resmi ke BPJS.', 'Kamus kode demo terbatas dan kamus ICD-IM resmi belum tersedia.', 'Hasil OCR dan AI demo dapat salah dan wajib ditinjau manusia.', 'Akun contoh tidak boleh digunakan untuk data atau layanan produksi.'],
            ],
        ];
    }
}
