<?php

namespace App\Support;

/**
 * Penetapan dan pengajuan klaim tahap 09: petugas berwenang
 * menetapkan klaim dan mengajukannya lewat e-Klaim/INA-CBG
 * (SIMULASI berlabel jelas — bukan VClaim/e-Klaim sungguhan),
 * dengan nomor SEP dari tahap 01 dan grouping final dari
 * tahap 07. Manusia yang menetapkan dan mengajukan, bukan
 * sistem dan bukan AI.
 *
 * Kejujuran demo: demo sesi/lokal, BPJS/SEP/e-Klaim simulasi
 * belum tersambung; konektor disediakan tim pengembang dan
 * kredensial dipasang RS; jangan unggah data pasien asli
 * teridentifikasi; AI demo bukan AI sungguhan; kamus ICD-IM
 * resmi syarat Fase 0. Kelengkapan dinilai server (panel +
 * gerbang lanjut ke tahap 10) dan dicerminkan JS sejak input.
 */
class PenetapanKlaim
{
    public const KEPUTUSAN = [
        'Tetapkan dan ajukan klaim',
        'Tahan — jangan ajukan dulu',
    ];

    public const KONFIRMASI_AJUKAN = [
        'Sudah diajukan manusia lewat e-Klaim (simulasi)',
        'Belum diajukan',
    ];

    /**
     * Contoh pilot berlabel (bukan berkas aktif): selisih
     * grouping bronchopneumonia anak karena antibiotik
     * injeksi <5 hari. Hanya contoh belajar, bukan tarif
     * berkas yang sedang dikerjakan.
     */
    public const CONTOH_PILOT = [
        'label' => 'Contoh pilot bronchopneumonia anak — bukan berkas aktif',
        'sebelum' => 'J-4-16-I · Rp4.911.300',
        'sesudah' => 'J-4-21-I · Rp3.803.900',
        'selisih' => 'Rp1.107.400',
        'sebab' => 'Antibiotik injeksi <5 hari membuat grouping turun kelas; contoh pilot untuk belajar, bukan berkas aktif dan bukan keputusan tarif berkas ini.',
    ];

    /** Contoh bawaan fiktif: lengkap mengikuti contoh tahap 01-08. */
    public const CONTOH = [
        'keputusan_penetapan' => 'Tetapkan dan ajukan klaim',
        'catatan_penetapan' => 'Konfirmasi manusia tahap 08 lengkap dan hasil sudah disampaikan ke pasien/keluarga. Petugas berwenang menetapkan klaim dengan grouping final tahap 07 dan mengajukan lewat e-Klaim (simulasi); manusia yang mengajukan, bukan sistem.',
        'konfirmasi_ajukan' => 'Sudah diajukan manusia lewat e-Klaim (simulasi)',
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
        if (! in_array($r['keputusan_penetapan'], self::KEPUTUSAN, true)) {
            $r['keputusan_penetapan'] = '';
        }
        if (! in_array($r['konfirmasi_ajukan'], self::KONFIRMASI_AJUKAN, true)) {
            $r['konfirmasi_ajukan'] = '';
        }

        return $r;
    }

    /**
     * Nilai gerbang tahap 09 dari data sesi + hasil gerbang
     * konfirmasi manusia tahap 08.
     *
     * @param  array<string,mixed>  $sesi
     * @param  array{lengkap:bool,alasan:array<int,string>}  $hasilKonfirmasi
     * @return array{lengkap:bool,alasan:array<int,string>,status:string}
     */
    public static function nilaiKelengkapan(array $sesi, array $hasilKonfirmasi): array
    {
        $d = self::nilai($sesi);
        $alasan = [];

        if (! $hasilKonfirmasi['lengkap']) {
            $alasan[] = 'Konfirmasi manusia tahap 08 belum lengkap: '
                .implode(' ', $hasilKonfirmasi['alasan'])
                .' Berkas ditahan sampai tahap 08 beres.';
        }
        if ($d['keputusan_penetapan'] === '') {
            $alasan[] = 'Keputusan penetapan petugas berwenang belum dipilih.';
        } elseif ($d['keputusan_penetapan'] === self::KEPUTUSAN[1]) {
            $alasan[] = 'Petugas berwenang menahan penetapan — klaim jangan diajukan dulu sampai catatan penetapan beres.';
        }
        if ($d['catatan_penetapan'] === '') {
            $alasan[] = 'Catatan penetapan wajib diisi (dasar penetapan/penahanan petugas berwenang).';
        }
        if ($d['konfirmasi_ajukan'] === '') {
            $alasan[] = 'Konfirmasi pengajuan manusia belum dipilih.';
        } elseif ($d['konfirmasi_ajukan'] === self::KONFIRMASI_AJUKAN[1]) {
            $alasan[] = 'Klaim belum diajukan manusia lewat e-Klaim (simulasi) — berkas belum bisa lanjut ke audit tahap 10.';
        }

        $lengkap = $alasan === [];

        return [
            'lengkap' => $lengkap,
            'alasan' => $alasan,
            'status' => $lengkap
                ? 'Ditetapkan dan diajukan (simulasi) — siap audit tahap 10'
                : 'Belum ditetapkan/diajukan — berkas ditahan di tahap 09',
        ];
    }
}
