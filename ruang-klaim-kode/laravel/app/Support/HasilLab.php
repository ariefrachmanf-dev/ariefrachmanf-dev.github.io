<?php

namespace App\Support;

/**
 * Hasil laboratorium tahap 04: hasil terstruktur per parameter
 * sesuai order dokter tahap 03, nilai rujukan, flag
 * normal/abnormal/kritis, dan bukti wajib (nomor laporan,
 * tanggal, petugas, pengesahan, lampiran). Nilai kritis wajib
 * dicatat sudah dilaporkan ke dokter sebelum berkas lanjut.
 * Kelengkapan dinilai server (panel + gerbang serah-terima) dan
 * dicerminkan JS sejak input. Nilai rujukan di demo ini contoh —
 * rujukan resmi mengikuti laboratorium fasilitas.
 */
class HasilLab
{
    public const PENGESAHAN = [
        'Sudah disahkan laboratorium', 'Belum disahkan',
    ];

    /**
     * Katalog parameter per pemeriksaan tahap 03.
     * ref/kritis null berarti tidak ada batas di sisi itu.
     * Parameter teks dinilai dari daftar nilai normal.
     */
    public const PARAMETER = [
        'Darah lengkap' => [
            ['kunci' => 'hb', 'nama' => 'Hemoglobin', 'satuan' => 'g/dL', 'ref_rendah' => 12, 'ref_tinggi' => 15.5, 'kritis_rendah' => 7, 'kritis_tinggi' => 20, 'contoh' => '12,6'],
            ['kunci' => 'leukosit', 'nama' => 'Leukosit', 'satuan' => '×10³/µL', 'ref_rendah' => 4, 'ref_tinggi' => 11, 'kritis_rendah' => 2, 'kritis_tinggi' => 30, 'contoh' => '12,4'],
            ['kunci' => 'trombosit', 'nama' => 'Trombosit', 'satuan' => '×10³/µL', 'ref_rendah' => 150, 'ref_tinggi' => 450, 'kritis_rendah' => 50, 'kritis_tinggi' => 1000, 'contoh' => '238'],
            ['kunci' => 'hematokrit', 'nama' => 'Hematokrit', 'satuan' => '%', 'ref_rendah' => 36, 'ref_tinggi' => 46, 'kritis_rendah' => 20, 'kritis_tinggi' => 60, 'contoh' => '38'],
        ],
        'CRP' => [
            ['kunci' => 'crp', 'nama' => 'CRP', 'satuan' => 'mg/L', 'ref_rendah' => null, 'ref_tinggi' => 10, 'kritis_rendah' => null, 'kritis_tinggi' => 200, 'contoh' => '48'],
        ],
        'Gula darah sewaktu' => [
            ['kunci' => 'gula', 'nama' => 'Gula darah sewaktu', 'satuan' => 'mg/dL', 'ref_rendah' => 70, 'ref_tinggi' => 140, 'kritis_rendah' => 54, 'kritis_tinggi' => 400, 'contoh' => '118'],
        ],
        'Fungsi ginjal (ureum & kreatinin)' => [
            ['kunci' => 'ureum', 'nama' => 'Ureum', 'satuan' => 'mg/dL', 'ref_rendah' => 15, 'ref_tinggi' => 40, 'kritis_rendah' => null, 'kritis_tinggi' => 100, 'contoh' => '28'],
            ['kunci' => 'kreatinin', 'nama' => 'Kreatinin', 'satuan' => 'mg/dL', 'ref_rendah' => 0.6, 'ref_tinggi' => 1.1, 'kritis_rendah' => null, 'kritis_tinggi' => 4, 'contoh' => '0,9'],
        ],
        'Fungsi hati (SGOT & SGPT)' => [
            ['kunci' => 'sgot', 'nama' => 'SGOT', 'satuan' => 'U/L', 'ref_rendah' => 0, 'ref_tinggi' => 35, 'kritis_rendah' => null, 'kritis_tinggi' => 1000, 'contoh' => '24'],
            ['kunci' => 'sgpt', 'nama' => 'SGPT', 'satuan' => 'U/L', 'ref_rendah' => 0, 'ref_tinggi' => 41, 'kritis_rendah' => null, 'kritis_tinggi' => 1000, 'contoh' => '21'],
        ],
        'Elektrolit' => [
            ['kunci' => 'natrium', 'nama' => 'Natrium', 'satuan' => 'mmol/L', 'ref_rendah' => 135, 'ref_tinggi' => 145, 'kritis_rendah' => 120, 'kritis_tinggi' => 160, 'contoh' => '139'],
            ['kunci' => 'kalium', 'nama' => 'Kalium', 'satuan' => 'mmol/L', 'ref_rendah' => 3.5, 'ref_tinggi' => 5.1, 'kritis_rendah' => 2.8, 'kritis_tinggi' => 6.5, 'contoh' => '4,2'],
        ],
        'Urinalisis' => [
            ['kunci' => 'protein_urin', 'nama' => 'Protein urin', 'satuan' => '', 'teks' => true, 'normal' => ['Negatif', 'negatif', '-'], 'rujukan_teks' => 'Negatif', 'contoh' => 'Negatif'],
            ['kunci' => 'leukosit_urin', 'nama' => 'Leukosit urin', 'satuan' => '/LPB', 'ref_rendah' => 0, 'ref_tinggi' => 5, 'kritis_rendah' => null, 'kritis_tinggi' => null, 'contoh' => '2'],
        ],
        'Tes kehamilan (bila relevan)' => [
            ['kunci' => 'hcg', 'nama' => 'hCG urin', 'satuan' => '', 'teks' => true, 'normal' => ['Negatif', 'negatif'], 'rujukan_teks' => 'Negatif', 'contoh' => 'Negatif'],
        ],
        'Kultur / mikrobiologi' => [
            ['kunci' => 'kultur', 'nama' => 'Hasil kultur', 'satuan' => '', 'teks' => true, 'normal' => ['Tidak ada pertumbuhan', 'tidak ada pertumbuhan'], 'rujukan_teks' => 'Tidak ada pertumbuhan', 'contoh' => 'Tidak ada pertumbuhan'],
        ],
        'Analisis gas darah' => [
            ['kunci' => 'ph', 'nama' => 'pH darah', 'satuan' => '', 'ref_rendah' => 7.35, 'ref_tinggi' => 7.45, 'kritis_rendah' => 7.2, 'kritis_tinggi' => 7.6, 'contoh' => '7,40'],
        ],
    ];

    /** Contoh bawaan fiktif: bukti lengkap, leukosit+CRP abnormal. */
    public const CONTOH = [
        'nomor_laporan' => 'LAB-0248',
        'tanggal_hasil' => '18 Desember 2026',
        'petugas_lab' => 'Andi Saputra, A.Md.A.K.',
        'pengesahan' => 'Sudah disahkan laboratorium',
        'lampiran' => 'LAB-0248.pdf',
        'catatan_hasil' => 'Sampel cukup, tidak hemolisis. Leukosit dan CRP di atas rujukan, sudah ditandai untuk dokter.',
        'kritis_dilaporkan' => '',
        'hasil' => [],
    ];

    /** @return array<string,string> nilai contoh semua parameter */
    public static function contohHasil(): array
    {
        $out = [];
        foreach (self::PARAMETER as $params) {
            foreach ($params as $pr) {
                $out[$pr['kunci']] = $pr['contoh'];
            }
        }

        return $out;
    }

    /**
     * Nilai hasil dari sesi, dilengkapi contoh bawaan untuk
     * field yang belum pernah disimpan.
     *
     * @param  array<string,mixed>  $sesi
     * @return array<string,mixed>
     */
    public static function nilai(array $sesi): array
    {
        $k = array_merge(self::CONTOH, array_intersect_key($sesi, self::CONTOH));
        foreach ($k as $key => $v) {
            if ($key !== 'hasil') {
                $k[$key] = trim((string) $v);
            }
        }
        if (! in_array($k['pengesahan'], self::PENGESAHAN, true)) {
            $k['pengesahan'] = '';
        }
        $hasil = is_array($sesi['hasil'] ?? null) ? $sesi['hasil'] : [];
        $k['hasil'] = self::contohHasil();
        foreach ($hasil as $kunci => $v) {
            if (is_string($kunci)) {
                $k['hasil'][$kunci] = trim((string) $v);
            }
        }

        return $k;
    }

    /**
     * Parameter dari order tahap 03 (pemeriksaan terpilih +
     * pemeriksaan lain sebagai baris teks bebas).
     *
     * @param  array<string,mixed>  $keputusanSesi
     * @return array<int,array<string,mixed>>
     */
    public static function parameterOrder(array $keputusanSesi): array
    {
        $order = KeputusanLab::nilaiKelengkapan($keputusanSesi);
        $out = [];
        foreach ($order['daftar'] as $nama) {
            foreach (self::PARAMETER[$nama] ?? [] as $pr) {
                $out[] = $pr + ['pemeriksaan' => $nama];
            }
        }
        $lain = KeputusanLab::nilai($keputusanSesi)['pemeriksaan_lain'];
        if ($lain !== '') {
            $out[] = [
                'kunci' => 'pemeriksaan_lain_hasil', 'nama' => $lain,
                'satuan' => '', 'teks' => true, 'normal' => [],
                'rujukan_teks' => 'sesuai laporan laboratorium',
                'contoh' => '', 'pemeriksaan' => $lain,
            ];
        }

        return $out;
    }

    public static function rujukan(array $pr): string
    {
        if (! empty($pr['teks'])) {
            return $pr['rujukan_teks'];
        }
        $fmt = fn ($n) => str_replace('.', ',', (string) $n);
        $r = $pr['ref_rendah'] === null
            ? '< '.$fmt($pr['ref_tinggi'])
            : $fmt($pr['ref_rendah']).'–'.$fmt($pr['ref_tinggi']);

        return $r.($pr['satuan'] !== '' ? ' '.$pr['satuan'] : '');
    }

    /** @return array{flag:string,label:string} */
    public static function flag(array $pr, ?string $nilai): array
    {
        $v = trim((string) $nilai);
        if ($v === '') {
            return ['flag' => 'kosong', 'label' => 'belum terisi'];
        }
        if (! empty($pr['teks'])) {
            return in_array($v, $pr['normal'], true)
                ? ['flag' => 'normal', 'label' => 'Normal']
                : ['flag' => 'abnormal', 'label' => '⚠ Di luar rujukan'];
        }
        $n = filter_var(str_replace(',', '.', $v), FILTER_VALIDATE_FLOAT);
        if ($n === false) {
            return ['flag' => 'kosong', 'label' => 'bukan angka'];
        }
        if (($pr['kritis_rendah'] !== null && $n < $pr['kritis_rendah'])
            || ($pr['kritis_tinggi'] !== null && $n > $pr['kritis_tinggi'])) {
            return ['flag' => 'kritis', 'label' => '🚨 KRITIS'];
        }
        if (($pr['ref_rendah'] !== null && $n < $pr['ref_rendah'])
            || ($pr['ref_tinggi'] !== null && $n > $pr['ref_tinggi'])) {
            return ['flag' => 'abnormal', 'label' => '⚠ Abnormal'];
        }

        return ['flag' => 'normal', 'label' => 'Normal'];
    }

    /**
     * Nilai kelengkapan hasil lab terhadap order tahap 03.
     *
     * @param  array<string,mixed>  $sesi
     * @param  array<string,mixed>  $keputusanSesi
     * @return array{lengkap:bool,alasan:string[],abnormal:string[],kritis:string[],params:array}
     */
    public static function nilaiKelengkapan(array $sesi, array $keputusanSesi): array
    {
        $k = self::nilai($sesi);
        $alasan = [];
        $abnormal = [];
        $kritis = [];
        $order = KeputusanLab::nilaiKelengkapan($keputusanSesi);
        if (! $order['lengkap'] || ! $order['perlu']) {
            $alasan[] = 'Order tahap 03 belum lengkap / bukan jalur perlu lab.';
        }
        $params = self::parameterOrder($keputusanSesi);
        if ($order['perlu'] && $params === []) {
            $alasan[] = 'Tidak ada parameter hasil untuk pemeriksaan yang diminta.';
        }
        foreach ($params as $pr) {
            $v = $k['hasil'][$pr['kunci']] ?? '';
            $f = self::flag($pr, $v);
            $label = $pr['nama'].' '.trim($v).($pr['satuan'] !== '' ? ' '.$pr['satuan'] : '');
            if ($f['flag'] === 'kosong') {
                $alasan[] = 'Hasil '.$pr['nama'].' ('.$pr['pemeriksaan'].') '
                    .(trim($v) !== '' ? 'bukan angka yang valid' : 'belum terisi').'.';
            } elseif ($f['flag'] === 'kritis') {
                $kritis[] = $label;
            } elseif ($f['flag'] === 'abnormal') {
                $abnormal[] = $label;
            }
        }
        foreach ([
            'nomor_laporan' => 'Nomor laporan laboratorium',
            'tanggal_hasil' => 'Tanggal hasil',
            'petugas_lab' => 'Nama petugas laboratorium',
            'lampiran' => 'Lampiran laporan hasil (nama berkas)',
        ] as $key => $label) {
            if ($k[$key] === '') {
                $alasan[] = $label.' belum terisi.';
            }
        }
        if ($k['pengesahan'] !== 'Sudah disahkan laboratorium') {
            $alasan[] = 'Hasil belum disahkan laboratorium — hanya hasil yang sudah disahkan yang boleh diteruskan ke dokter.';
        }
        if ($kritis !== [] && $k['kritis_dilaporkan'] === '') {
            $alasan[] = 'Ada nilai KRITIS ('.implode(', ', $kritis)
                .') — wajib dicatat sudah dilaporkan ke dokter (nama dokter + jam) sebelum berkas lanjut.';
        }

        return [
            'lengkap' => $alasan === [],
            'alasan' => $alasan,
            'abnormal' => $abnormal,
            'kritis' => $kritis,
            'params' => $params,
        ];
    }
}
