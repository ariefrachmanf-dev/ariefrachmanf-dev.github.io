<?php

namespace App\Support;

/**
 * Pencocokan regulasi tahap 07: koder mengunci kode dari resume
 * tahap 06, mesin aturan demo memeriksa empat lapis (kamus
 * ICD-10/ICD-9-CM, kaidah INA-CBG/iDRG, kriteria bukti,
 * BA Kemenkes-BPJS 2024), lalu verifikator memeriksa keputusan
 * koder. Peringkat kepercayaan sumber: 1 BA resmi/peraturan,
 * 2 kamus standar, 3 materi workshop, 4 penuntun pribadi.
 * Aturan lapis 3-4 hanya HATI-HATI (kuning) sampai divalidasi
 * komite klaim; pelanggaran lapis 1-2 BERHENTI (merah).
 * Hasil dibaca manusia sebagai Ditanggung (AMAN), Bersyarat
 * (HATI-HATI), atau Tidak ditanggung (BERHENTI); pemetaan
 * istilah saja, logika gerbang tidak berubah. Gerbang ke
 * tahap 08 konfirmasi manusia: status bukan BERHENTI, koder mengunci,
 * verifikator setuju, formulir tersimpan terkunci; status
 * HATI-HATI wajib alasan verifikator (dua kunci). Demo sesi:
 * AI demo bukan AI sungguhan, kamus ICD-IM resmi belum ada
 * (syarat Fase 0), jangan unggah data pasien asli.
 * Kelengkapan dinilai server (panel + gerbang lanjut) dan
 * dicerminkan JS sejak input.
 */
class PencocokanRegulasi
{
    public const MODE_GROUPING = ['INA-CBG', 'iDRG + ICD-IM'];

    public const KEPUTUSAN_KODER = [
        'Kunci kode — bukti mendukung',
        'Tahan — bukti/pasangan kode belum cukup',
    ];

    public const KEPUTUSAN_VERIFIKATOR = [
        'Setuju — lanjut konfirmasi manusia tahap 08',
        'Tolak — kembalikan ke koder / tinjauan manual',
    ];

    /**
     * Pemetaan istilah hasil tahap 07 untuk dibaca manusia.
     * Hanya label; status gerbang tetap AMAN/HATI-HATI/BERHENTI.
     */
    public const ISTILAH = [
        'AMAN' => 'Ditanggung',
        'HATI-HATI' => 'Bersyarat',
        'BERHENTI' => 'Tidak ditanggung',
    ];

    /** Istilah manusia dari status gerbang tahap 07. */
    public static function istilah(string $status): string
    {
        return self::ISTILAH[$status] ?? '—';
    }

    /** Contoh bawaan fiktif: lengkap mengikuti contoh tahap 01-06. */
    public const CONTOH = [
        'kode_utama' => 'J06.9',
        'kode_sekunder' => '',
        'kode_tindakan' => '',
        'mode_grouping' => 'INA-CBG',
        'catatan_koder' => 'Diagnosis utama dokter infeksi saluran napas atas akut; usulan AI demo J06.9 cocok dengan diagnosis dan bukti resume. Tanpa tindakan prosedural, jadi tidak ada kode ICD-9-CM.',
        'keputusan_koder' => 'Kunci kode — bukti mendukung',
        'catatan_verifikator' => 'Kode terkunci koder sesuai resume tahap 06; tidak ada pemicu BA 2024. Kamus ICD-IM resmi tetap syarat Fase 0 sebelum produksi.',
        'keputusan_verifikator' => 'Setuju — lanjut konfirmasi manusia tahap 08',
    ];

    /** Kamus demo kecil (sama dengan panel Input Kode Manual). */
    public const KAMUS = [
        'J06.9' => 'Infeksi saluran napas atas akut, tidak spesifik',
        'J18.9' => 'Pneumonia, organisme tidak spesifik',
        'J18.0' => 'Bronkopneumonia',
        'E11.9' => 'Diabetes melitus tipe 2 tanpa komplikasi',
        'E11.5' => 'Diabetes tipe 2 dengan komplikasi sirkulasi perifer',
        'A97.9' => 'Dengue, tidak spesifik',
        'J96.0' => 'Gagal napas akut',
        'N39.0' => 'Infeksi saluran kemih',
        'A41.9' => 'Sepsis, organisme tidak spesifik',
        'I50.9' => 'Gagal jantung, tidak spesifik',
        'I10' => 'Hipertensi esensial',
        'K35.8' => 'Apendisitis akut lainnya',
        '47.09' => 'Apendektomi lainnya (ICD-9-CM)',
        'Z50.1' => 'Perawatan rehabilitasi fisik lainnya',
        'S72.9' => 'Fraktur femur, bagian tidak spesifik',
        '79.35' => 'Reduksi terbuka fraktur femur (ICD-9-CM)',
        'O33.9' => 'Disproporsi sefalopelvik',
        '74.1' => 'Sectio caesarea segmen bawah (ICD-9-CM)',
        'K29.7' => 'Gastritis, tidak spesifik',
        'L03.1' => 'Selulitis tungkai',
        'J45.9' => 'Asma, tidak spesifik',
        'K40.9' => 'Hernia inguinalis unilateral',
        '53.00' => 'Perbaikan hernia inguinalis (ICD-9-CM)',
        'I69.3' => 'Sekuele infark serebral',
        '93.19' => 'Latihan rehabilitasi lain (ICD-9-CM)',
        'I63.9' => 'Infark serebral, tidak spesifik',
        'J44.9' => 'PPOK, tidak spesifik',
        'N18.9' => 'Penyakit ginjal kronik, tidak spesifik',
        'D64.9' => 'Anemia, tidak spesifik',
        'M01.3' => 'Artritis pada penyakit bakteri lain (asterisk, wajib pasangan dagger)',
    ];

    /** Kriteria bukti lapis 3-4 (penuntun/workshop): hanya kuning. */
    public const KRITERIA_BUKTI = [
        'J96.0' => 'gagal napas akut wajib bukti gas darah memenuhi ambang (mis. pO2 <60 mmHg, SpO2 <91%, rasio P/F <300) — penuntun klaim per SMF, peringkat 4',
        'A41.9' => 'sepsis wajib SIRS, fokus infeksi, kultur darah/bakteremia, dan tatalaksana sepsis/antibiotik — penuntun klaim per SMF, peringkat 4',
        'K29.7' => 'gastritis wajib bukti endoskopi — penuntun klaim per SMF, peringkat 4',
        'N39.0' => 'infeksi saluran kemih wajib gejala plus leukosit urine >10/LPB atau kultur urine positif — penuntun klaim per SMF, peringkat 4',
        'I50.9' => 'gagal jantung wajib ekokardiografi EF <50% plus tatalaksana spesifik — penuntun klaim per SMF, peringkat 4',
    ];

    /** Pemicu BA Kemenkes-BPJS 2024 lapis 1 (resmi): merah. */
    public const PEMICU_BA = [
        'Z50.1' => 'rehabilitasi medik: protokol terapi, reassessment Sp.KFR minimal tiap 2 minggu, bukti pemeriksaan sebelum/sesudah, dan bukti supervisi wajib ada — BA Kesepakatan 2024, peringkat 1',
        '93.19' => 'rehabilitasi medik: protokol terapi, reassessment Sp.KFR minimal tiap 2 minggu, bukti pemeriksaan sebelum/sesudah, dan bukti supervisi wajib ada — BA Kesepakatan 2024, peringkat 1',
    ];

    /**
     * @param  array<string,mixed>  $sesi
     * @return array<string,string>
     */
    public static function nilai(array $sesi): array
    {
        $r = array_merge(self::CONTOH, array_intersect_key($sesi, self::CONTOH));
        foreach ($r as $key => $v) {
            $r[$key] = trim((string) $v);
        }
        foreach (['kode_utama', 'kode_sekunder', 'kode_tindakan'] as $key) {
            $r[$key] = strtoupper($r[$key]);
        }
        if (! in_array($r['mode_grouping'], self::MODE_GROUPING, true)) {
            $r['mode_grouping'] = '';
        }
        if (! in_array($r['keputusan_koder'], self::KEPUTUSAN_KODER, true)) {
            $r['keputusan_koder'] = '';
        }
        if (! in_array($r['keputusan_verifikator'], self::KEPUTUSAN_VERIFIKATOR, true)) {
            $r['keputusan_verifikator'] = '';
        }

        return $r;
    }

    /** @return array{jenis:string,kode:string} */
    public static function formatKode(string $k): array
    {
        $k = str_replace(['*', '†', '+'], '', strtoupper(trim($k)));
        if (preg_match('/^[A-Z]\d{2}(\.\d{1,2})?$/', $k)) {
            return ['jenis' => 'ICD-10', 'kode' => $k];
        }
        if (preg_match('/^\d{2}(\.\d{1,2})?$/', $k)) {
            return ['jenis' => 'ICD-9-CM', 'kode' => $k];
        }

        return ['jenis' => '', 'kode' => $k];
    }

    /**
     * Nilai gerbang tahap 07 dari data sesi + kelengkapan resume
     * tahap 06 yang sudah dihitung ResumeKlaim.
     *
     * @param  array<string,mixed>  $sesi
     * @param  array{lengkap:bool,alasan:array<int,string>}  $hasilResume
     * @return array{status:string,lengkap:bool,alasan:array<int,string>,temuan:array<int,array{lapis:int,status:string,judul:string,detail:string}>}
     */
    public static function nilaiKelengkapan(array $sesi, array $hasilResume): array
    {
        $d = self::nilai($sesi);
        $temuan = [];
        $t = function (int $lapis, string $status, string $judul, string $detail) use (&$temuan) {
            $temuan[] = ['lapis' => $lapis, 'status' => $status, 'judul' => $judul, 'detail' => $detail];
        };

        if ($hasilResume['lengkap']) {
            $t(0, 'ok', 'Resume tahap 06', 'Resume lengkap dan keputusan verifikator lanjut pencocokan regulasi.');
        } else {
            $t(0, 'bad', 'Resume tahap 06', 'Resume belum lengkap: '.implode(' ', $hasilResume['alasan']).' Berkas ditahan sampai tahap 06 beres.');
        }

        $utama = self::formatKode($d['kode_utama']);
        $sekunder = self::formatKode($d['kode_sekunder']);
        $tindakan = self::formatKode($d['kode_tindakan']);
        $daftar = [
            ['Diagnosis utama', $utama, true],
            ['Diagnosis sekunder', $sekunder, false],
            ['Tindakan', $tindakan, false],
        ];

        // Lapis 1 kamus.
        foreach ($daftar as [$label, $f, $wajib]) {
            if ($f['kode'] === '') {
                if ($wajib) {
                    $t(1, 'bad', $label, 'Kode '.strtolower($label).' belum diisi koder.');
                }
                continue;
            }
            if ($f['jenis'] === '') {
                $t(1, 'bad', $label.' '.$f['kode'], 'Format tidak dikenal. ICD-10 contoh J18.9, ICD-9-CM contoh 47.09 — kamus standar, peringkat 2.');
                continue;
            }
            if (isset(self::KAMUS[$f['kode']])) {
                $t(1, 'ok', $label.' '.$f['kode'], self::KAMUS[$f['kode']].' ('.$f['jenis'].', kamus demo).');
            } else {
                $t(1, 'warn', $label.' '.$f['kode'], 'Tidak ada di kamus demo. Bukan berarti salah — kamus ICD-IM resmi belum tersedia (syarat Fase 0); verifikasi ke kamus resmi sebelum dikunci.');
            }
        }
        if ($utama['kode'] === 'M01.3' || $sekunder['kode'] === 'M01.3') {
            $pasangan = $utama['kode'] === 'M01.3' ? $sekunder : $utama;
            if ($pasangan['jenis'] === 'ICD-10' && $pasangan['kode'] !== '' && $pasangan['kode'] !== 'M01.3') {
                $t(1, 'warn', 'Pasangan dagger/asterisk M01.3', 'M01.3 asterisk berpasangan dengan '.$pasangan['kode'].'. Pastikan kode pasangan adalah etiologi bakterinya dan terbukti di resume — kamus standar, peringkat 2.');
            } else {
                $t(1, 'bad', 'Pasangan dagger/asterisk M01.3', 'M01.3 adalah kode asterisk (manifestasi) dan tidak boleh berdiri sendiri; kode dagger etiologi wajib ada. Jangan mengarang penyebab — query DPJP. Kamus standar, peringkat 2.');
            }
        }

        // Lapis 2 kaidah grouping.
        if ($d['mode_grouping'] === '') {
            $t(2, 'bad', 'Mode grouping', 'Mode grouping belum dipilih koder.');
        } else {
            $t(2, 'ok', 'Mode grouping '.$d['mode_grouping'], $d['mode_grouping'] === 'INA-CBG'
                ? 'ICD-10 WHO + ICD-9-CM; jangan masukkan kode ICD-IM ke grouping INA-CBG.'
                : 'Kode ICD-IM sesuai kamus resmi Kemenkes; jangan campur ke grouping INA-CBG. Kamus ICD-IM resmi belum ada di demo (syarat Fase 0).');
        }
        if ($utama['jenis'] !== '' && $utama['jenis'] !== 'ICD-10') {
            $t(2, 'bad', 'Diagnosis utama harus ICD-10', 'Kode tindakan ICD-9-CM tidak boleh jadi diagnosis utama — kaidah koding, peringkat 3, tetapi formatnya pelanggaran kamus peringkat 2.');
        }
        if ($sekunder['jenis'] !== '' && $sekunder['jenis'] !== 'ICD-10') {
            $t(2, 'bad', 'Diagnosis sekunder harus ICD-10', 'Kode tindakan tidak boleh dicatat sebagai diagnosis sekunder.');
        }
        if ($tindakan['jenis'] !== '' && $tindakan['jenis'] !== 'ICD-9-CM') {
            $t(2, 'bad', 'Tindakan harus ICD-9-CM', 'Kode diagnosis ICD-10 tidak boleh dicatat sebagai tindakan.');
        }
        if ($utama['kode'] !== '' && $utama['kode'] === $sekunder['kode']) {
            $t(2, 'bad', 'Kode duplikat', 'Diagnosis utama dan sekunder sama ('.$utama['kode'].'); sekunder harus komorbiditas/komplikasi yang dievaluasi atau diobati, bukan pengulangan.');
        }
        if ($tindakan['kode'] === '') {
            $t(2, 'ok', 'Tanpa kode tindakan', 'Tidak ada kode ICD-9-CM. Pastikan memang tidak ada tindakan prosedural di resume; bila ada, koder wajib mengkodekannya.');
        }

        // Lapis 3 kriteria bukti (kuning).
        foreach ([$utama, $sekunder, $tindakan] as $f) {
            if ($f['kode'] !== '' && isset(self::KRITERIA_BUKTI[$f['kode']])) {
                $t(3, 'warn', 'Kriteria bukti '.$f['kode'], 'HATI-HATI: '.self::KRITERIA_BUKTI[$f['kode']].'. Aturan peringkat 3-4 hanya peringatan kuning sampai divalidasi komite klaim ke sumber resmi; verifikator wajib mencatat bukti yang ditemukan.');
            }
        }

        // Lapis 4 BA 2024 (merah).
        foreach ([$utama, $sekunder, $tindakan] as $f) {
            if ($f['kode'] !== '' && isset(self::PEMICU_BA[$f['kode']])) {
                $catatan = strtolower($d['catatan_koder'].' '.$d['catatan_verifikator']);
                if (preg_match('/reassessment|sp\.kfr|protokol terapi|supervisi/', $catatan)) {
                    $t(4, 'warn', 'BA 2024 '.$f['kode'], 'Pemicu BA Kesepakatan 2024 terdeteksi dan dokumen wajib dinyatakan ada di catatan. Verifikator tetap memeriksa dokumen aslinya: '.self::PEMICU_BA[$f['kode']].'.');
                } else {
                    $t(4, 'bad', 'BA 2024 '.$f['kode'], 'BERHENTI: '.self::PEMICU_BA[$f['kode']].'. Dokumen wajib belum dinyatakan ada di catatan koder/verifikator.');
                }
            }
        }
        if (! collect($temuan)->contains(fn ($x) => $x['lapis'] === 4)) {
            $t(4, 'ok', 'BA Kemenkes–BPJS 2024', 'Tidak ada pemicu BA 2024 terdeteksi dari kode terkunci (rehabilitasi medik, konsul vs rujukan internal, PRB/iterasi obat maks 2 kali, soft tissue tumor, matriks IGD, odontektomi tetap diperiksa verifikator dari berkas).');
        }

        $status = collect($temuan)->contains(fn ($x) => $x['status'] === 'bad')
            ? 'BERHENTI'
            : (collect($temuan)->contains(fn ($x) => $x['status'] === 'warn') ? 'HATI-HATI' : 'AMAN');

        $alasan = [];
        if ($status === 'BERHENTI') {
            $alasan[] = 'Gerbang BERHENTI: '.collect($temuan)->where('status', 'bad')->pluck('judul')->implode('; ').'.';
        }
        if ($d['keputusan_koder'] === '') {
            $alasan[] = 'Keputusan koder belum dipilih.';
        } elseif ($d['keputusan_koder'] === self::KEPUTUSAN_KODER[1]) {
            $alasan[] = 'Koder menahan kode — berkas belum bisa lanjut sampai bukti/pasangan dilengkapi.';
        }
        if ($d['catatan_koder'] === '') {
            $alasan[] = 'Catatan koder wajib diisi (dasar kode dari resume).';
        }
        if ($d['keputusan_verifikator'] === '') {
            $alasan[] = 'Keputusan verifikator belum dipilih.';
        } elseif ($d['keputusan_verifikator'] === self::KEPUTUSAN_VERIFIKATOR[1]) {
            $alasan[] = 'Verifikator menolak — kembalikan ke koder / tinjauan manual.';
        }
        if ($status === 'HATI-HATI' && $d['catatan_verifikator'] === '') {
            $alasan[] = 'Status HATI-HATI wajib alasan verifikator (dua kunci: koder mengunci + verifikator menyetujui dengan alasan tercatat).';
        }

        return [
            'status' => $status,
            'lengkap' => $alasan === [],
            'alasan' => $alasan,
            'temuan' => $temuan,
        ];
    }
}
