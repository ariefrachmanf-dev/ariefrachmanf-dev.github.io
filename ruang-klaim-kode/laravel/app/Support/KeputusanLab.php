<?php

namespace App\Support;

/**
 * Keputusan pemeriksaan lab tahap 03: penilaian dokter, diagnosis
 * kerja, dan keputusan perlu/tidak perlu lab beserta alasannya.
 * Kelengkapan dinilai server (panel + gerbang serah-terima) dan
 * dicerminkan JS sejak input. Order lab terstruktur tampil di
 * tahap 04; alasan tanpa lab tampil di jalur analisis tanpa lab.
 */
class KeputusanLab
{
    public const PEMERIKSAAN = [
        'Darah lengkap', 'CRP', 'Gula darah sewaktu',
        'Fungsi ginjal (ureum & kreatinin)',
        'Fungsi hati (SGOT & SGPT)', 'Elektrolit', 'Urinalisis',
        'Tes kehamilan (bila relevan)', 'Kultur / mikrobiologi',
        'Analisis gas darah',
    ];

    public const PRIORITAS = ['Rutin', 'Segera (cito)'];

    /** Contoh bawaan fiktif: perlu lab, lengkap. */
    public const CONTOH = [
        'penilaian_dokter' => 'Keluhan dan tanda vital sudah ditinjau. Demam 3 hari dengan suhu 38,1 °C perlu penunjang untuk menilai ada tidaknya infeksi dan derajatnya.',
        'diagnosis_kerja' => 'Demam akut — dugaan infeksi, penyebab belum pasti',
        'diagnosis_banding' => 'Infeksi saluran napas atas; demam berdarah dengue tahap awal',
        'keputusan' => 'perlu',
        'pemeriksaan' => ['Darah lengkap', 'CRP'],
        'pemeriksaan_lain' => '',
        'indikasi_lab' => 'Menilai infeksi dan membantu membedakan penyebab demam sebelum terapi lanjutan.',
        'prioritas_lab' => 'Rutin',
        'persiapan_lab' => 'Tidak perlu puasa',
        'catatan_lab' => 'Ambil sampel sebelum antibiotik bila antibiotik akan diberikan.',
        'alasan_tanpa_lab' => '',
        'rencana_pemantauan' => '',
        'tanda_bahaya_kembali' => '',
    ];

    /**
     * Nilai keputusan dari sesi, dilengkapi contoh bawaan untuk
     * field yang belum pernah disimpan.
     *
     * @param  array<string,mixed>  $sesi
     * @return array<string,mixed>
     */
    public static function nilai(array $sesi): array
    {
        $k = array_merge(self::CONTOH, array_intersect_key($sesi, self::CONTOH));
        foreach ($k as $key => $v) {
            if ($key === 'pemeriksaan') {
                $k[$key] = is_array($v)
                    ? array_values(array_intersect(self::PEMERIKSAAN, $v)) : [];
            } else {
                $k[$key] = trim((string) $v);
            }
        }
        if (! in_array($k['keputusan'], ['perlu', 'tidak'], true)) {
            $k['keputusan'] = '';
        }
        if (! in_array($k['prioritas_lab'], self::PRIORITAS, true)) {
            $k['prioritas_lab'] = '';
        }

        return $k;
    }

    /**
     * Nilai kelengkapan keputusan lab.
     *
     * @param  array<string,mixed>  $sesi
     * @return array{lengkap:bool,alasan:string[],perlu:bool,tidak:bool,daftar:string[]}
     */
    public static function nilaiKelengkapan(array $sesi): array
    {
        $k = self::nilai($sesi);
        $alasan = [];
        if ($k['penilaian_dokter'] === '') {
            $alasan[] = 'Penilaian dokter belum terisi.';
        }
        if ($k['diagnosis_kerja'] === '') {
            $alasan[] = 'Diagnosis kerja / dugaan awal belum terisi.';
        }
        if ($k['keputusan'] === '') {
            $alasan[] = 'Keputusan pemeriksaan lab belum dipilih.';
        }
        if ($k['keputusan'] === 'perlu') {
            if ($k['pemeriksaan'] === [] && $k['pemeriksaan_lain'] === '') {
                $alasan[] = 'Jenis pemeriksaan lab belum dipilih — pilih minimal satu atau tulis pemeriksaan lain.';
            }
            if ($k['indikasi_lab'] === '') {
                $alasan[] = 'Indikasi / alasan pemeriksaan lab belum terisi.';
            }
            if ($k['prioritas_lab'] === '') {
                $alasan[] = 'Prioritas pemeriksaan belum dipilih.';
            }
        }
        if ($k['keputusan'] === 'tidak') {
            if ($k['alasan_tanpa_lab'] === '') {
                $alasan[] = 'Alasan tidak perlu pemeriksaan lab belum terisi.';
            }
            if ($k['rencana_pemantauan'] === '') {
                $alasan[] = 'Rencana pemantauan / tindak lanjut belum terisi.';
            }
            if ($k['tanda_bahaya_kembali'] === '') {
                $alasan[] = 'Tanda bahaya untuk segera kembali belum terisi.';
            }
        }
        $daftar = $k['pemeriksaan'];
        if ($k['pemeriksaan_lain'] !== '') {
            $daftar[] = $k['pemeriksaan_lain'];
        }

        return [
            'lengkap' => $alasan === [],
            'alasan' => $alasan,
            'perlu' => $k['keputusan'] === 'perlu',
            'tidak' => $k['keputusan'] === 'tidak',
            'daftar' => $daftar,
        ];
    }
}
