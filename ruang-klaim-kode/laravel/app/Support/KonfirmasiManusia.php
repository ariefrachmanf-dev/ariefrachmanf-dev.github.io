<?php

namespace App\Support;

/**
 * Konfirmasi manusia tahap 08: sebelum pasien diberi tahu,
 * coder/verifikator internal mengonfirmasi hasil pencocokan
 * regulasi + grouping tahap 07 (Ditanggung / Bersyarat /
 * Tidak ditanggung). Konfirmasi ini wajib terutama untuk
 * hasil Bersyarat dan Tidak ditanggung. AI tidak memutuskan
 * sendiri; sesudah konfirmasi, admin/dokter yang menyampaikan
 * hasil ke pasien/keluarga — bukan sistem, bukan AI.
 *
 * Kejujuran demo: demo sesi/lokal, simulasi berlabel, belum
 * VClaim/e-Klaim sungguhan, jangan unggah data pasien asli
 * teridentifikasi, AI demo bukan AI sungguhan, kamus ICD-IM
 * resmi syarat Fase 0. Kelengkapan dinilai server (panel +
 * gerbang lanjut ke tahap 09) dan dicerminkan JS sejak input.
 */
class KonfirmasiManusia
{
    public const KEPUTUSAN = [
        'Konfirmasi — hasil boleh disampaikan',
        'Tahan — jangan sampaikan dulu',
    ];

    public const PENYAMPAI = [
        'Admin',
        'Dokter',
    ];

    public const PENYAMPAIAN = [
        'Sudah disampaikan admin/dokter ke pasien/keluarga',
        'Belum disampaikan',
    ];

    /** Contoh bawaan fiktif: lengkap mengikuti contoh tahap 01-07. */
    public const CONTOH = [
        'keputusan_konfirmasi' => 'Konfirmasi — hasil boleh disampaikan',
        'catatan_konfirmasi' => 'Hasil tahap 07 AMAN (Ditanggung): kode terkunci koder, verifikator menyetujui, tidak ada pemicu yang menahan. Konfirmasi manusia internal selesai; AI tidak memutuskan sendiri. Hasil boleh disampaikan admin ke pasien/keluarga.',
        'penyampai' => 'Admin',
        'penyampaian' => 'Sudah disampaikan admin/dokter ke pasien/keluarga',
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
        if (! in_array($r['keputusan_konfirmasi'], self::KEPUTUSAN, true)) {
            $r['keputusan_konfirmasi'] = '';
        }
        if (! in_array($r['penyampai'], self::PENYAMPAI, true)) {
            $r['penyampai'] = '';
        }
        if (! in_array($r['penyampaian'], self::PENYAMPAIAN, true)) {
            $r['penyampaian'] = '';
        }

        return $r;
    }

    /**
     * Nilai gerbang tahap 08 dari data sesi + hasil gerbang
     * pencocokan regulasi tahap 07.
     *
     * @param  array<string,mixed>  $sesi
     * @param  array{lengkap:bool,alasan:array<int,string>,status:string}  $hasilRegulasi
     * @return array{lengkap:bool,alasan:array<int,string>,status:string}
     */
    public static function nilaiKelengkapan(array $sesi, array $hasilRegulasi): array
    {
        $d = self::nilai($sesi);
        $alasan = [];

        if (! $hasilRegulasi['lengkap']) {
            $alasan[] = 'Pencocokan regulasi tahap 07 belum lengkap: '
                .implode(' ', $hasilRegulasi['alasan'])
                .' Berkas ditahan sampai tahap 07 beres.';
        }
        if ($d['keputusan_konfirmasi'] === '') {
            $alasan[] = 'Keputusan konfirmasi manusia belum dipilih.';
        } elseif ($d['keputusan_konfirmasi'] === self::KEPUTUSAN[1]) {
            $alasan[] = 'Konfirmasi manusia menahan penyampaian — hasil jangan disampaikan ke pasien/keluarga dulu sampai catatan konfirmasi beres.';
        }
        if ($d['catatan_konfirmasi'] === '') {
            $alasan[] = 'Catatan konfirmasi wajib diisi (dasar konfirmasi/penahanan internal, terutama untuk hasil Bersyarat/Tidak ditanggung).';
        }
        if ($d['penyampai'] === '') {
            $alasan[] = 'Penyampai ke pasien/keluarga belum dipilih (Admin atau Dokter).';
        }
        if ($d['penyampaian'] === '') {
            $alasan[] = 'Status penyampaian ke pasien/keluarga belum dipilih.';
        } elseif ($d['penyampaian'] === self::PENYAMPAIAN[1]) {
            $alasan[] = 'Hasil belum disampaikan admin/dokter ke pasien/keluarga — berkas belum bisa lanjut ke penetapan tahap 09.';
        }

        $lengkap = $alasan === [];

        return [
            'lengkap' => $lengkap,
            'alasan' => $alasan,
            'status' => $lengkap
                ? 'Terkonfirmasi manusia — sudah disampaikan, siap penetapan tahap 09'
                : 'Belum terkonfirmasi / belum disampaikan — berkas ditahan di tahap 08',
        ];
    }
}
