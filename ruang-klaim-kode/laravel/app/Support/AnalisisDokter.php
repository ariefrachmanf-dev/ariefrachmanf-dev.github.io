<?php

namespace App\Support;

/**
 * Analisis dokter tahap 05: analisis, diagnosis utama/sekunder,
 * terapi, tindakan, tindak lanjut, dan sikap dokter atas usulan
 * kode AI demo. Usulan kode hanya pencocokan kata kunci ke kamus
 * demo kecil, berlabel demo dan bukan kode final; koder yang
 * memeriksa bukti dan mengunci kode di tahap 07. Kelengkapan
 * dinilai server (panel + gerbang serah ke verifikator tahap 06)
 * dan dicerminkan JS sejak input.
 */
class AnalisisDokter
{
    /** Pilihan rujuk lab (ulang) opsional dari tahap 05. */
    public const KEPUTUSAN_RUJUK = ['tidak', 'ya'];

    public const SIKAP = [
        'Setuju diteruskan ke koder',
        'Perlu koreksi koder sebelum dikunci',
        'Tidak ada usulan yang cocok — koder menilai dari resume',
    ];

    /** Contoh bawaan fiktif: lengkap, usulan J06.9. */
    public const CONTOH = [
        'analisis_dokter' => 'Demam hari ke-3 dengan suhu 38,1 °C. Leukosit 12,4 dan CRP 48 di atas nilai rujukan mendukung proses infeksi/inflamasi; tanda vital lain stabil dan tidak ada sesak. Fokus infeksi paling sesuai saluran napas atas, belum ada bukti komplikasi.',
        'diagnosis_utama' => 'Infeksi saluran napas atas akut',
        'diagnosis_sekunder' => 'Tidak ada diagnosis sekunder yang ditegakkan saat ini',
        'terapi' => 'Parasetamol bila demam, cairan cukup, istirahat. Antibiotik belum diberikan karena fokus bakteri belum pasti; evaluasi ulang bila demam menetap atau memburuk.',
        'tindakan' => 'Tidak ada tindakan prosedural; observasi dan edukasi tanda bahaya',
        'tindak_lanjut' => 'Kontrol 2 hari, atau segera kembali bila sesak, demam di atas 39 °C menetap, muntah terus, atau kesadaran menurun.',
        'sikap_usulan' => 'Setuju diteruskan ke koder',
        // Opsional: penyakit memburuk, rujuk lab dulu sebelum
        // ringkasan tahap 06. Bawaan tidak (jalur normal).
        'keputusan_rujuk_lab' => 'tidak',
        'alasan_memburuk' => '',
        'pemeriksaan_rujuk' => [],
        'pemeriksaan_rujuk_lain' => '',
        'indikasi_rujuk' => '',
        'prioritas_rujuk' => '',
        'persiapan_rujuk' => '',
        'catatan_rujuk' => '',
    ];

    /**
     * Kamus usulan kode AI demo: kata kunci diagnosis/tindakan.
     *
     * @var array<int,array{kata:string[],kode:string,nama:string,jenis:string}>
     */
    public const USULAN = [
        ['kata' => ['bronkopneumonia'], 'kode' => 'J18.0', 'nama' => 'Bronkopneumonia', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['pneumonia'], 'kode' => 'J18.9', 'nama' => 'Pneumonia, organisme tidak spesifik', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['infeksi saluran napas atas', 'ispa'], 'kode' => 'J06.9', 'nama' => 'Infeksi saluran napas atas akut, tidak spesifik', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['diabetes'], 'kode' => 'E11.9', 'nama' => 'Diabetes melitus tipe 2 tanpa komplikasi', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['dengue', 'demam berdarah'], 'kode' => 'A97.9', 'nama' => 'Dengue, tidak spesifik', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['infeksi saluran kemih', 'isk'], 'kode' => 'N39.0', 'nama' => 'Infeksi saluran kemih', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['hipertensi'], 'kode' => 'I10', 'nama' => 'Hipertensi esensial', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['asma'], 'kode' => 'J45.9', 'nama' => 'Asma, tidak spesifik', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['gastritis'], 'kode' => 'K29.7', 'nama' => 'Gastritis, tidak spesifik', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['apendisitis'], 'kode' => 'K35.8', 'nama' => 'Apendisitis akut lainnya', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['gagal jantung'], 'kode' => 'I50.9', 'nama' => 'Gagal jantung, tidak spesifik', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['sepsis'], 'kode' => 'A41.9', 'nama' => 'Sepsis, organisme tidak spesifik', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['ppok'], 'kode' => 'J44.9', 'nama' => 'PPOK, tidak spesifik', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['anemia'], 'kode' => 'D64.9', 'nama' => 'Anemia, tidak spesifik', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['ginjal kronik', 'gagal ginjal kronik'], 'kode' => 'N18.9', 'nama' => 'Penyakit ginjal kronik, tidak spesifik', 'jenis' => 'ICD-10 diagnosis'],
        ['kata' => ['apendektomi'], 'kode' => '47.09', 'nama' => 'Apendektomi lainnya', 'jenis' => 'ICD-9-CM tindakan'],
        ['kata' => ['sectio', 'sesar'], 'kode' => '74.1', 'nama' => 'Sectio caesarea segmen bawah', 'jenis' => 'ICD-9-CM tindakan'],
    ];

    /**
     * Nilai analisis dari sesi, dilengkapi contoh bawaan untuk
     * field yang belum pernah disimpan.
     *
     * @param  array<string,mixed>  $sesi
     * @return array<string,mixed>
     */
    public static function nilai(array $sesi): array
    {
        $a = array_merge(self::CONTOH, array_intersect_key($sesi, self::CONTOH));
        foreach ($a as $key => $v) {
            if ($key === 'pemeriksaan_rujuk') {
                $a[$key] = is_array($v)
                    ? array_values(array_intersect(KeputusanLab::PEMERIKSAAN, $v)) : [];
            } else {
                $a[$key] = trim((string) $v);
            }
        }
        if (! in_array($a['sikap_usulan'], self::SIKAP, true)) {
            $a['sikap_usulan'] = '';
        }
        if ($a['keputusan_rujuk_lab'] !== 'ya') {
            $a['keputusan_rujuk_lab'] = 'tidak';
        }
        if (! in_array($a['prioritas_rujuk'], KeputusanLab::PRIORITAS, true)) {
            $a['prioritas_rujuk'] = '';
        }

        return $a;
    }

    /**
     * Usulan kode AI demo dari diagnosis dan tindakan dokter.
     * Kata kunci terpanjang menang (bronkopneumonia tidak ikut
     * memicu pneumonia).
     *
     * @param  array<string,string>  $a  hasil nilai()
     * @return array<int,array{kode:string,nama:string,jenis:string,dasar:string}>
     */
    public static function usulan(array $a): array
    {
        $sumber = [
            'Diagnosis utama' => $a['diagnosis_utama'] ?? '',
            'Diagnosis sekunder' => $a['diagnosis_sekunder'] ?? '',
            'Tindakan' => $a['tindakan'] ?? '',
        ];
        $hasil = [];
        $sudah = [];
        foreach ($sumber as $label => $teks) {
            $teks = mb_strtolower(trim((string) $teks));
            if ($teks === '') {
                continue;
            }
            $cocok = [];
            foreach (self::USULAN as $u) {
                if (isset($sudah[$u['kode']])) {
                    continue;
                }
                foreach ($u['kata'] as $kata) {
                    if (str_contains($teks, $kata)) {
                        $cocok[] = ['u' => $u, 'kata' => $kata];
                        break;
                    }
                }
            }
            $cocok = array_values(array_filter($cocok, function ($c) use ($cocok) {
                foreach ($cocok as $o) {
                    if ($o !== $c && mb_strlen($o['kata']) > mb_strlen($c['kata'])
                        && str_contains($o['kata'], $c['kata'])) {
                        return false;
                    }
                }

                return true;
            }));
            foreach ($cocok as $c) {
                if (isset($sudah[$c['u']['kode']])) {
                    continue;
                }
                $sudah[$c['u']['kode']] = true;
                $hasil[] = [
                    'kode' => $c['u']['kode'],
                    'nama' => $c['u']['nama'],
                    'jenis' => $c['u']['jenis'],
                    'dasar' => $label.' menyebut "'.$c['kata'].'"',
                ];
            }
        }

        return $hasil;
    }

    /**
     * Nilai rujuk lab (ulang) opsional dari tahap 05: bila dokter
     * memilih ya karena penyakit memburuk, alasan memburuk, order
     * pemeriksaan, indikasi, dan prioritas wajib lengkap sebelum
     * berkas boleh diarahkan ke laboratorium tahap 04.
     *
     * @param  array<string,mixed>  $sesi
     * @return array{ya:bool,lengkap:bool,alasan:string[],daftar:string[]}
     */
    public static function nilaiRujuk(array $sesi): array
    {
        $a = self::nilai($sesi);
        $ya = $a['keputusan_rujuk_lab'] === 'ya';
        $alasan = [];
        if ($ya) {
            if ($a['analisis_dokter'] === '') {
                $alasan[] = 'Analisis dokter belum terisi — tulis dulu keadaan memburuknya di langkah 1.';
            }
            if ($a['diagnosis_utama'] === '') {
                $alasan[] = 'Diagnosis utama / dugaan saat ini belum terisi.';
            }
            if ($a['alasan_memburuk'] === '') {
                $alasan[] = 'Alasan penyakit memburuk belum terisi.';
            }
            if ($a['pemeriksaan_rujuk'] === [] && $a['pemeriksaan_rujuk_lain'] === '') {
                $alasan[] = 'Jenis pemeriksaan lab rujukan belum dipilih — pilih minimal satu atau tulis pemeriksaan lain.';
            }
            if ($a['indikasi_rujuk'] === '') {
                $alasan[] = 'Indikasi / alasan rujuk lab belum terisi.';
            }
            if ($a['prioritas_rujuk'] === '') {
                $alasan[] = 'Prioritas pemeriksaan rujukan belum dipilih.';
            }
        }
        $daftar = $a['pemeriksaan_rujuk'];
        if ($a['pemeriksaan_rujuk_lain'] !== '') {
            $daftar[] = $a['pemeriksaan_rujuk_lain'];
        }

        return [
            'ya' => $ya,
            'lengkap' => $ya && $alasan === [],
            'alasan' => $alasan,
            'daftar' => $daftar,
        ];
    }

    /**
     * Nilai kelengkapan analisis dokter.
     *
     * @param  array<string,mixed>  $sesi
     * @return array{lengkap:bool,alasan:string[],usulan:array<int,array{kode:string,nama:string,jenis:string,dasar:string}>}
     */
    public static function nilaiKelengkapan(array $sesi): array
    {
        $a = self::nilai($sesi);
        $alasan = [];
        $wajib = [
            'analisis_dokter' => 'Analisis dokter',
            'diagnosis_utama' => 'Diagnosis utama',
            'terapi' => 'Terapi',
            'tindakan' => 'Tindakan (tulis “tidak ada tindakan prosedural” bila memang tidak ada)',
            'tindak_lanjut' => 'Rencana tindak lanjut / saran dokter',
        ];
        foreach ($wajib as $key => $label) {
            if ($a[$key] === '') {
                $alasan[] = $label.' belum terisi.';
            }
        }
        if ($a['sikap_usulan'] === '') {
            $alasan[] = 'Sikap dokter atas usulan kode AI demo belum dipilih.';
        }
        // Rujuk lab dulu (penyakit memburuk) mengunci serah ke
        // verifikator: berkas ke laboratorium tahap 04 dengan
        // order baru, hasil baru lengkap, lalu dokter meninjau
        // ulang di tahap 05 dan mengubah pilihan menjadi tidak.
        $rujuk = self::nilaiRujuk($sesi);
        if ($rujuk['ya']) {
            $alasan[] = 'Dokter memilih rujuk lab dulu karena penyakit memburuk — berkas belum boleh ke verifikator. '
                .($rujuk['lengkap']
                    ? 'Klik Rujuk ke laboratorium — tahap 04, hasil baru diisi petugas lab, lalu dokter meninjau ulang di tahap 05 dan mengubah pilihan ini menjadi Tidak.'
                    : 'Lengkapi order rujukan dulu: '.implode(' ', $rujuk['alasan']));
        }

        return [
            'lengkap' => $alasan === [],
            'alasan' => $alasan,
            'usulan' => self::usulan($a),
            'rujuk' => $rujuk,
        ];
    }
}
