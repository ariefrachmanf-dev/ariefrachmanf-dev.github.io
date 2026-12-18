<?php

namespace App\Support;

/**
 * Ringkasan klasifikasi tahap 06: verifikator menyusun resume
 * terstruktur dari tahap 01-05, memeriksa kelengkapan bukti tiap
 * tahap, lalu memutuskan lengkap atau ditahan. Berkas hanya lanjut
 * ke pencocokan regulasi tahap 07 bila bukti lengkap, keputusan
 * verifikator lengkap, dan resume tersimpan terkunci. Resume tidak
 * mengubah data tahap sebelumnya dan tidak mengunci kode; koder
 * memeriksa bukti dan mengunci kode di tahap 07. Kelengkapan
 * dinilai server (panel + gerbang lanjut) dan dicerminkan JS
 * sejak input.
 */
class ResumeKlaim
{
    public const KEPUTUSAN = [
        'Lengkap — lanjut pencocokan regulasi',
        'Belum lengkap — tahan, lengkapi bukti dulu',
    ];

    /** Contoh bawaan fiktif: lengkap mengikuti contoh tahap 01-05. */
    public const CONTOH = [
        'ringkasan_kasus' => 'Pasien demam dan mudah lelah 3 hari, suhu 38,1 °C, tanda vital lain stabil. Dokter memerintahkan darah lengkap dan CRP; leukosit 12,4 dan CRP 48 di atas nilai rujukan, laporan LAB-0248 sudah disahkan. Diagnosis utama infeksi saluran napas atas akut, terapi parasetamol dan cairan, tanpa tindakan prosedural, kontrol 2 hari. Usulan kode AI demo J06.9 diteruskan ke koder untuk diperiksa terhadap bukti di tahap 07.',
        'catatan_kekurangan' => 'Tidak ada kekurangan bukti yang menghalangi pencocokan regulasi.',
        'keputusan_resume' => 'Lengkap — lanjut pencocokan regulasi',
    ];

    /**
     * Nilai resume dari sesi, dilengkapi contoh bawaan untuk field
     * yang belum pernah disimpan.
     *
     * @param  array<string,mixed>  $sesi
     * @return array<string,string>
     */
    public static function nilai(array $sesi): array
    {
        $r = array_merge(self::CONTOH, array_intersect_key($sesi, self::CONTOH));
        foreach ($r as $key => $v) {
            $r[$key] = trim((string) $v);
        }
        if (! in_array($r['keputusan_resume'], self::KEPUTUSAN, true)) {
            $r['keputusan_resume'] = '';
        }

        return $r;
    }

    /**
     * Data tahap 01 untuk cek bukti resume: snapshot berkas yang
     * sudah diserahkan dari tahap 01 bila ada; bila belum ada
     * snapshot di sesi ini, contoh demo tahap 01 (ditandai contoh,
     * sama seperti contoh bawaan tahap 02-05) agar alur demo per
     * peran tetap bisa dicoba apa adanya.
     *
     * @param  array<string,mixed>|null  $snapshot
     * @return array{pasien:array<string,mixed>,kepesertaan:array<string,mixed>,mode:string,contoh:bool}
     */
    public static function dataTahap1(?array $snapshot): array
    {
        if (is_array($snapshot) && ! empty($snapshot['nomor_berkas'])) {
            return [
                'pasien' => array_merge(VerifikasiDokumen::PASIEN_KOSONG, $snapshot['pasien'] ?? []),
                'kepesertaan' => VerifikasiDokumen::kepesertaan($snapshot['kepesertaan'] ?? []),
                'mode' => $snapshot['mode_dokumen'] ?? 'lengkap',
                'contoh' => false,
            ];
        }

        return [
            'pasien' => VerifikasiDokumen::PASIEN_CONTOH,
            'kepesertaan' => VerifikasiDokumen::KEPESERTAAN_CONTOH,
            'mode' => 'lengkap',
            'contoh' => true,
        ];
    }

    /**
     * Cek kelengkapan bukti tahap 01-05 dari data yang benar-benar
     * tercatat. Status per pemeriksaan: ok (lengkap), warn
     * (perhatian, dicatat untuk tahap 07, tidak menghalangi), bad
     * (kurang, menghalangi lanjut sampai dilengkapi tahap terkait).
     *
     * @param  array{pasien:array<string,mixed>,kepesertaan:array<string,mixed>,mode:string,contoh:bool}  $tahap1
     * @param  array<string,mixed>  $klinisSesi
     * @param  array<string,mixed>  $keputusanSesi
     * @param  array<string,mixed>  $hasilSesi
     * @param  array<string,mixed>  $analisisSesi
     * @return array{items:array<int,array{tahap:string,label:string,status:string,detail:string}>,lengkap:bool,alasan:string[],perhatian:int}
     */
    public static function cekBukti(array $tahap1, array $klinisSesi, array $keputusanSesi, array $hasilSesi, array $analisisSesi): array
    {
        $items = [];
        $item = function (string $tahap, string $label, string $status, string $detail) use (&$items) {
            $items[] = ['tahap' => $tahap, 'label' => $label, 'status' => $status, 'detail' => $detail];
        };

        $k = $tahap1['kepesertaan'];
        $suffixContoh = ! empty($tahap1['contoh'])
            ? ' (data contoh demo tahap 01 — belum ada snapshot serah-terima di sesi ini)' : '';
        if (($tahap1['mode'] ?? 'lengkap') === 'umum') {
            $hu = VerifikasiDokumen::nilaiKepesertaan($k, true, 'umum');
            if ($hu['layak']) {
                // Berkas umum sah untuk pelayanan, tetapi bukan
                // klaim BPJS: ditahan di tahap 06 agar tidak
                // masuk pencocokan regulasi/pengajuan e-Klaim.
                $item('01', 'Verifikasi pasien & kepesertaan', 'bad',
                    'Pasien umum / mandiri — bukan klaim BPJS. Identitas, poli tujuan, dan keluhan awal tercatat, tetapi berkas ini tidak lanjut ke pencocokan regulasi BPJS tahap 07 dan pengajuan e-Klaim. Selesaikan sebagai pasien umum di luar alur klaim BPJS.'.$suffixContoh);
            } else {
                $item('01', 'Verifikasi pasien & kepesertaan', 'bad',
                    'Pasien umum belum layak: '.implode(' ', $hu['alasan']).$suffixContoh);
            }
        } else {
            $h1 = VerifikasiDokumen::nilaiKepesertaan($k, true, $tahap1['mode'] ?? 'lengkap');
            $alasan1 = $h1['alasan'];
            if (trim((string) ($tahap1['pasien']['nama_lengkap'] ?? '')) === '') {
                $alasan1[] = 'Nama pasien kosong.';
            }
            if ($alasan1 === []) {
                $item('01', 'Verifikasi pasien & kepesertaan', 'ok',
                    'Kepesertaan '.($k['status_kepesertaan'] ?: '—').', SEP '.($k['nomor_sep'] ?: '—')
                    .', rujukan '.($k['status_rujukan'] ?: '—').', '.($k['kelas_rawat'] ?: '—')
                    .', '.($k['poli_tujuan'] ?: '—').'.'.$suffixContoh);
            } else {
                $item('01', 'Verifikasi pasien & kepesertaan', 'bad',
                    implode(' ', $alasan1).$suffixContoh);
            }
        }

        $klinis = KlinisAwal::nilai($klinisSesi);
        $hk = KlinisAwal::nilaiKelengkapan($klinisSesi);
        if ($hk['lengkap']) {
            $item('02', 'Pencatatan klinis awal',
                ($hk['napas_cepat'] || $hk['tarikan']) ? 'warn' : 'ok',
                'Keluhan “'.$klinis['keluhan_utama'].'” dan tanda vital lengkap tercatat.'
                .($hk['tarikan'] ? ' ⚠ Tarikan dinding dada tercatat — pastikan sudah dinilai dokter.'
                    : ($hk['napas_cepat'] ? ' ⚠ Napas cepat tercatat — pastikan sudah dinilai dokter.' : '')));
        } else {
            $item('02', 'Pencatatan klinis awal', 'bad', implode(' ', $hk['alasan']));
        }

        $keputusan = KeputusanLab::nilai($keputusanSesi);
        $hd = KeputusanLab::nilaiKelengkapan($keputusanSesi);
        if ($hd['lengkap']) {
            $item('03', 'Keputusan pemeriksaan lab', 'ok', $hd['perlu']
                ? 'Perlu lab: '.implode(', ', $hd['daftar']).'. Indikasi dan prioritas tercatat.'
                : 'Tanpa lab: alasan, rencana pemantauan, dan tanda bahaya tercatat.');
        } else {
            $item('03', 'Keputusan pemeriksaan lab', 'bad', implode(' ', $hd['alasan']));
        }

        if ($hd['perlu']) {
            $hasil = HasilLab::nilai($hasilSesi);
            $hl = HasilLab::nilaiKelengkapan($hasilSesi, $keputusanSesi);
            if ($hl['lengkap']) {
                $item('04', 'Hasil laboratorium',
                    ($hl['kritis'] !== [] || $hl['abnormal'] !== []) ? 'warn' : 'ok',
                    'Laporan '.($hasil['nomor_laporan'] ?: '—').' sudah disahkan, lampiran '
                    .($hasil['lampiran'] ?: '—').'.'
                    .($hl['kritis'] !== [] ? ' 🚨 Nilai kritis: '.implode(', ', $hl['kritis'])
                        .' — sudah dilaporkan: '.$hasil['kritis_dilaporkan'].'.' : '')
                    .($hl['abnormal'] !== [] ? ' ⚠ Di luar rujukan: '.implode(', ', $hl['abnormal']).'.' : ''));
            } else {
                $item('04', 'Hasil laboratorium', 'bad', implode(' ', $hl['alasan']));
            }
        } elseif ($hd['tidak']) {
            $item('04', 'Hasil laboratorium', 'ok',
                'Dilewati — keputusan tanpa lab tahap 03 beserta alasannya tercatat, jadi tidak ada hasil lab yang wajib dilampirkan.');
        } else {
            $item('04', 'Hasil laboratorium', 'bad', 'Menunggu keputusan lab tahap 03 yang lengkap.');
        }

        $analisis = AnalisisDokter::nilai($analisisSesi);
        $ha = AnalisisDokter::nilaiKelengkapan($analisisSesi);
        if ($ha['lengkap']) {
            $item('05', 'Analisis dokter', 'ok',
                'Diagnosis utama “'.$analisis['diagnosis_utama'].'”, terapi, tindakan, dan tindak lanjut tercatat. Sikap atas usulan kode: '.$analisis['sikap_usulan'].'.');
        } else {
            $item('05', 'Analisis dokter', 'bad', implode(' ', $ha['alasan']));
        }

        $diagKerja = mb_strtolower(trim($keputusan['diagnosis_kerja']));
        $diagUtama = mb_strtolower(trim($analisis['diagnosis_utama']));
        if ($diagKerja !== '' && $diagUtama !== '' && $diagKerja !== $diagUtama) {
            $item('05', 'Konsistensi diagnosis', 'warn',
                'Diagnosis berkembang dari diagnosis kerja tahap 03 (“'.$keputusan['diagnosis_kerja']
                .'”) menjadi diagnosis utama tahap 05 (“'.$analisis['diagnosis_utama']
                .'”). Wajar bila bukti klinis/lab mendukung; verifikator mencatatnya, bukan mengubah diagnosis dokter.');
        }
        if ($ha['lengkap'] && $ha['usulan'] === []) {
            $item('05', 'Usulan kode AI demo', 'warn',
                'Tidak ada usulan kode AI demo yang cocok dengan kamus demo. Bukan kekurangan bukti — koder menilai dari resume dan kamus resmi di tahap 07.');
        }

        $bad = array_values(array_filter($items, fn ($i) => $i['status'] === 'bad'));

        return [
            'items' => $items,
            'lengkap' => $bad === [],
            'alasan' => array_map(
                fn ($i) => 'Tahap '.$i['tahap'].' '.$i['label'].': '.$i['detail'], $bad),
            'perhatian' => count(array_filter($items, fn ($i) => $i['status'] === 'warn')),
        ];
    }

    /**
     * Nilai kelengkapan resume tahap 06: ringkasan kasus dan
     * keputusan wajib; keputusan lengkap hanya bila bukti tahap
     * 01-05 lengkap; keputusan ditahan wajib catatan kekurangan
     * dan mengunci lanjut ke tahap 07.
     *
     * @param  array<string,mixed>  $sesi
     * @param  array{pasien:array<string,mixed>,kepesertaan:array<string,mixed>,mode:string,contoh:bool}  $tahap1
     * @param  array<string,mixed>  $klinisSesi
     * @param  array<string,mixed>  $keputusanSesi
     * @param  array<string,mixed>  $hasilSesi
     * @param  array<string,mixed>  $analisisSesi
     * @return array{lengkap:bool,alasan:string[],bukti:array{items:array<int,array{tahap:string,label:string,status:string,detail:string}>,lengkap:bool,alasan:string[],perhatian:int}}
     */
    public static function nilaiKelengkapan(array $sesi, array $tahap1, array $klinisSesi, array $keputusanSesi, array $hasilSesi, array $analisisSesi): array
    {
        $r = self::nilai($sesi);
        $bukti = self::cekBukti($tahap1, $klinisSesi, $keputusanSesi, $hasilSesi, $analisisSesi);
        $alasan = [];
        if ($r['ringkasan_kasus'] === '') {
            $alasan[] = 'Ringkasan kasus verifikator belum terisi.';
        }
        if ($r['keputusan_resume'] === '') {
            $alasan[] = 'Keputusan kelengkapan resume belum dipilih.';
        }
        if ($r['keputusan_resume'] === self::KEPUTUSAN[0] && ! $bukti['lengkap']) {
            $alasan[] = 'Keputusan “lengkap” belum bisa dipilih karena bukti masih kurang — '
                .implode(' ', $bukti['alasan']);
        }
        if ($r['keputusan_resume'] === self::KEPUTUSAN[1]) {
            $alasan[] = 'Keputusan verifikator: belum lengkap — berkas ditahan di tahap 06 sampai bukti dilengkapi tahap terkait.';
            if ($r['catatan_kekurangan'] === '') {
                $alasan[] = 'Catatan kekurangan wajib diisi bila resume ditahan.';
            }
        }

        return [
            'lengkap' => $alasan === [],
            'alasan' => $alasan,
            'bukti' => $bukti,
        ];
    }
}
