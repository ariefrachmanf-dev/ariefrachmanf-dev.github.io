<?php

namespace App\Support;

/**
 * Pencatatan klinis awal tahap 02: keluhan, riwayat, alergi, dan
 * tanda vital lengkap. Kelengkapan dinilai server (panel + gerbang
 * serah-terima) dan dicerminkan JS sejak input. Napas cepat dinilai
 * terhadap ambang WHO per kelompok umur; tarikan dinding dada dan
 * napas cepat adalah tanda bahaya yang wajib ditandai sejak awal.
 */
class KlinisAwal
{
    public const KELOMPOK_UMUR = [
        'Dewasa', '<2 bulan', '2-12 bulan', '1-5 tahun', '>5 tahun (anak)',
    ];

    /** Ambang napas cepat WHO (x/menit) per kelompok umur. */
    public const AMBANG_NAPAS_CEPAT = [
        '<2 bulan' => 60,
        '2-12 bulan' => 50,
        '1-5 tahun' => 40,
        '>5 tahun (anak)' => 30,
        'Dewasa' => 30,
    ];

    public const KESADARAN = [
        'Compos mentis', 'Apatis', 'Somnolen', 'Sopor', 'Koma',
    ];

    public const TARIKAN_DINDING_DADA = ['Tidak ada', 'Ada'];

    /** Label tampilan tiap field, urut sesuai formulir. */
    public const LABEL = [
        'keluhan_utama' => 'Keluhan utama',
        'durasi_keluhan' => 'Durasi keluhan',
        'gejala_penyerta' => 'Gejala penyerta',
        'riwayat_singkat' => 'Riwayat singkat keluhan',
        'riwayat_dahulu_komorbid' => 'Riwayat penyakit dahulu / komorbid',
        'alergi_obat' => 'Alergi obat',
        'kelompok_umur' => 'Kelompok umur',
        'suhu' => 'Suhu (°C)',
        'nadi' => 'Nadi (x/menit)',
        'frekuensi_napas' => 'Frekuensi napas (x/menit)',
        'td_sistolik' => 'Tekanan darah sistolik (mmHg)',
        'td_diastolik' => 'Tekanan darah diastolik (mmHg)',
        'spo2' => 'SpO2 (%)',
        'kesadaran' => 'Kesadaran',
        'tarikan_dinding_dada' => 'Tarikan dinding dada',
    ];

    /** Field tanda vital: kosong = peringatan sejak input. */
    public const TANDA_VITAL = [
        'suhu', 'nadi', 'frekuensi_napas',
        'td_sistolik', 'td_diastolik', 'spo2', 'kesadaran',
    ];

    /** Contoh bawaan fiktif dewasa yang lengkap. */
    public const CONTOH = [
        'keluhan_utama' => 'Demam dan mudah lelah',
        'durasi_keluhan' => '3 hari',
        'gejala_penyerta' => 'Batuk kering dan nyeri otot ringan',
        'riwayat_singkat' => 'Demam naik-turun sejak 3 hari, membaik sebentar setelah obat penurun panas, lalu naik lagi. Nafsu makan menurun.',
        'riwayat_dahulu_komorbid' => 'Tidak ada riwayat penyakit dahulu / komorbid yang diketahui',
        'alergi_obat' => 'Tidak ada alergi obat yang diketahui',
        'kelompok_umur' => 'Dewasa',
        'suhu' => '38,1',
        'nadi' => '92',
        'frekuensi_napas' => '20',
        'td_sistolik' => '120',
        'td_diastolik' => '80',
        'spo2' => '98',
        'kesadaran' => 'Compos mentis',
        'tarikan_dinding_dada' => 'Tidak ada',
    ];

    /**
     * Nilai klinis dari sesi, dilengkapi contoh bawaan untuk field
     * yang belum pernah disimpan. Nilai kosong yang sengaja disimpan
     * tetap kosong (menandai belum lengkap).
     *
     * @param  array<string,mixed>  $sesi
     * @return array<string,string>
     */
    public static function nilai(array $sesi): array
    {
        $k = array_merge(self::CONTOH, array_intersect_key($sesi, self::CONTOH));
        foreach ($k as $key => $v) {
            $k[$key] = trim((string) $v);
        }
        if (! in_array($k['kelompok_umur'], self::KELOMPOK_UMUR, true)) {
            $k['kelompok_umur'] = 'Dewasa';
        }
        if (! in_array($k['kesadaran'], self::KESADARAN, true)) {
            $k['kesadaran'] = '';
        }
        if (! in_array($k['tarikan_dinding_dada'], self::TARIKAN_DINDING_DADA, true)) {
            $k['tarikan_dinding_dada'] = '';
        }

        return $k;
    }

    /** Angka dari isian (koma desimal diterima), null bila bukan angka. */
    public static function angka(string $v): ?float
    {
        $v = str_replace(',', '.', trim($v));
        if ($v === '' || ! is_numeric($v)) {
            return null;
        }

        return (float) $v;
    }

    /**
     * Nilai kelengkapan pencatatan klinis awal: lengkap hanya bila
     * keluhan utama terisi, seluruh riwayat/alergi terisi, dan semua
     * tanda vital terisi angka wajar. Peringatan tanda bahaya
     * (napas cepat WHO, tarikan dinding dada, aturan TKMKB Jatim)
     * dikembalikan terpisah dan tidak menghalangi serah-terima,
     * tetapi wajib terlihat sejak input.
     *
     * @param  array<string,mixed>  $sesi
     * @return array{lengkap:bool,alasan:string[],kosong:string[],
     *     vital_kosong:string[],peringatan:string[],anak:bool,
     *     ambang_napas:int,napas_cepat:bool,tarikan:bool,
     *     terisi:int,total:int}
     */
    public static function nilaiKelengkapan(array $sesi): array
    {
        $k = self::nilai($sesi);
        $alasan = [];
        $kosong = [];

        foreach (self::LABEL as $key => $label) {
            if ($k[$key] === '') {
                $kosong[] = $label;
                $alasan[] = $key === 'keluhan_utama'
                    ? 'Keluhan utama belum terisi.'
                    : $label.' belum terisi.';
            }
        }

        // Angka tanda vital harus wajar, bukan sekadar terisi.
        $rentang = [
            'suhu' => [25, 45, 'Suhu (°C) harus angka wajar (25–45).'],
            'nadi' => [20, 300, 'Nadi (x/menit) harus angka wajar (20–300).'],
            'frekuensi_napas' => [1, 120, 'Frekuensi napas (x/menit) harus angka wajar (1–120).'],
            'td_sistolik' => [40, 300, 'Tekanan darah sistolik (mmHg) harus angka wajar (40–300).'],
            'td_diastolik' => [20, 200, 'Tekanan darah diastolik (mmHg) harus angka wajar (20–200).'],
            'spo2' => [1, 100, 'SpO2 (%) harus angka wajar (1–100).'],
        ];
        foreach ($rentang as $key => [$min, $max, $pesan]) {
            if ($k[$key] === '') {
                continue;
            }
            $n = self::angka($k[$key]);
            if ($n === null || $n < $min || $n > $max) {
                $alasan[] = $pesan;
            }
        }
        $sis = self::angka($k['td_sistolik']);
        $dia = self::angka($k['td_diastolik']);
        if ($sis !== null && $dia !== null && $dia >= $sis) {
            $alasan[] = 'Tekanan darah diastolik harus lebih kecil dari sistolik.';
        }

        $vitalKosong = [];
        foreach (self::TANDA_VITAL as $key) {
            if ($k[$key] === '') {
                $vitalKosong[] = self::LABEL[$key];
            }
        }

        $anak = $k['kelompok_umur'] !== 'Dewasa';
        $ambang = self::AMBANG_NAPAS_CEPAT[$k['kelompok_umur']];
        $napas = self::angka($k['frekuensi_napas']);
        $napasCepat = $napas !== null && $napas >= $ambang;
        $tarikan = $k['tarikan_dinding_dada'] === 'Ada';

        $peringatan = [];
        if ($vitalKosong !== []) {
            $peringatan[] = '⚠ Tanda vital belum lengkap: '.implode(', ', $vitalKosong)
                .' masih kosong. Lengkapi sejak awal — tanda vital kosong adalah alasan klaim ditolak.';
        }
        if ($anak && $vitalKosong !== []) {
            $peringatan[] = '⚠ Aturan TKMKB Jatim: klaim pneumonia anak tanpa tanda vital tidak disetujui. '
                .'Pasien anak ('.$k['kelompok_umur'].') dengan tanda vital kosong ('
                .implode(', ', $vitalKosong).') berisiko tidak disetujui — lengkapi sebelum serah-terima.';
        }
        if ($napasCepat) {
            $peringatan[] = '⚠ Napas cepat: frekuensi napas '.$k['frekuensi_napas']
                .' x/menit mencapai ambang WHO ≥'.$ambang.' x/menit untuk kelompok umur '
                .$k['kelompok_umur'].'. Tandai untuk penilaian dokter.';
        }
        if ($tarikan) {
            $peringatan[] = '⚠ Tarikan dinding dada ada — tanda bahaya. Tandai untuk penilaian dokter segera.';
        }
        if ($napasCepat && $tarikan) {
            $peringatan[] = '⚠ Napas cepat disertai tarikan dinding dada adalah tanda bahaya pneumonia berat — '
                .'pastikan dokter menilainya segera, jangan hanya dicatat.';
        }

        return [
            'lengkap' => $alasan === [],
            'alasan' => $alasan,
            'kosong' => $kosong,
            'vital_kosong' => $vitalKosong,
            'peringatan' => $peringatan,
            'anak' => $anak,
            'ambang_napas' => $ambang,
            'napas_cepat' => $napasCepat,
            'tarikan' => $tarikan,
            'terisi' => count(self::LABEL) - count($kosong),
            'total' => count(self::LABEL),
        ];
    }
}
