<?php

namespace App\Support;

/**
 * Verifikasi KYC dokumen identitas (gaya pembukaan akun bank):
 * foto/PDF dokumen diunggah, tulisan terbaca OCR lokal di browser
 * atau diketik manual, lalu dicocokkan per field dengan dokumen.
 * Kolom terisi manual dihitung terverifikasi petugas; beda hanya
 * bila dokumen memuat nilai lain yang berbeda dari kolom.
 */
class VerifikasiDokumen
{
    public const PASIEN_CONTOH = [
        'nomor_kartu' => '0001 •••• ••48',
        'nama_lengkap' => 'Sari Wulandari',
        'alamat' => 'Jl. Melati No. 12, Beji, Depok',
        'tanggal_lahir' => '12 Mei 1989',
        'nik' => '3273 •••• •••• 5048',
        'faskes_tingkat' => 'Faskes Tingkat 2',
        'nama_faskes' => 'RS Tunas Sehat',
        'tanggal_kunjungan' => '17 Desember 2026',
    ];

    /** Kartu tahap 01 kosong, siap pasien berikutnya sesudah serah-terima. */
    public const PASIEN_KOSONG = [
        'nomor_kartu' => '', 'nama_lengkap' => '', 'alamat' => '',
        'tanggal_lahir' => '', 'nik' => '', 'faskes_tingkat' => '',
        'nama_faskes' => '', 'tanggal_kunjungan' => '',
    ];

    public const KEPESERTAAN_KOSONG = [
        'status_kepesertaan' => '', 'tunggakan' => '', 'tunggakan_bulan' => '',
        'kelas_rawat' => '', 'status_rujukan' => '', 'nomor_rujukan' => '',
        'asal_rujukan' => '', 'status_sep' => '', 'nomor_sep' => '',
        'poli_tujuan' => '', 'keluhan_awal' => '',
    ];

    public static function dokumenKosong(): array
    {
        return ['nama_file' => '', 'path' => '', 'teks' => '',
            'contoh' => false, 'fields' => [], 'mode_dokumen' => 'lengkap'];
    }

    public const STATUS_KEPESERTAAN = ['Aktif', 'Tidak aktif', 'Belum diketahui'];

    public const TUNGGAKAN = ['Tidak ada tunggakan', 'Ada tunggakan', 'Belum diketahui'];

    public const KELAS_RAWAT = ['Kelas 1', 'Kelas 2', 'Kelas 3'];

    public const STATUS_RUJUKAN = [
        'Ada & sesuai', 'Ada tapi tidak sesuai', 'Tidak ada',
        'Tidak perlu — IGD/emergensi',
    ];

    public const STATUS_SEP = ['Sudah terbit', 'Belum terbit', 'Bermasalah'];

    /** Kepesertaan & kunjungan contoh fiktif yang layak lanjut. */
    public const KEPESERTAAN_CONTOH = [
        'status_kepesertaan' => 'Aktif',
        'tunggakan' => 'Tidak ada tunggakan',
        'tunggakan_bulan' => 0,
        'kelas_rawat' => 'Kelas 2',
        'status_rujukan' => 'Ada & sesuai',
        'nomor_rujukan' => 'RJK-2026-001248',
        'asal_rujukan' => 'Puskesmas Beji',
        'status_sep' => 'Sudah terbit',
        'nomor_sep' => 'SEP-2026-001248',
        'poli_tujuan' => 'Poli Penyakit Dalam',
        'keluhan_awal' => 'Demam dan mudah lelah sejak 3 hari',
    ];

    /**
     * Kepesertaan & kunjungan dari sesi. Kartu berkas baru mulai
     * benar-benar kosong: field yang belum disimpan tetap kosong,
     * tidak dilengkapi contoh bawaan, agar data contoh lama tidak
     * muncul kembali dan gerbang menilai isian petugas apa adanya.
     *
     * @param  array<string,mixed>  $sesi
     * @return array<string,mixed>
     */
    public static function kepesertaan(array $sesi): array
    {
        $k = array_merge(self::KEPESERTAAN_KOSONG, array_intersect_key($sesi, self::KEPESERTAAN_KOSONG));
        $k['tunggakan_bulan'] = ($k['tunggakan_bulan'] === '' || $k['tunggakan_bulan'] === null)
            ? '' : (int) $k['tunggakan_bulan'];
        foreach ($k as $key => $v) {
            if (is_string($v)) {
                $k[$key] = trim($v);
            }
        }

        return $k;
    }

    /**
     * Nilai kelayakan tahap 01: layak lanjut hanya bila dokumen cocok,
     * kepesertaan aktif tanpa tunggakan, rujukan sesuai/tidak perlu,
     * SEP terbit dan nomornya terisi, serta kelas rawat, poli tujuan,
     * dan keluhan awal terisi. Selain itu bermasalah sejak awal
     * dengan daftar alasan spesifik.
     *
     * @param  array<string,mixed>  $k
     * @return array{layak:bool,alasan:string[]}
     */
    public static function nilaiKepesertaan(array $k, bool $dokumenCocok, string $modeDokumen = 'lengkap'): array
    {
        $k = self::kepesertaan($k);
        $alasan = [];

        if ($modeDokumen === 'umum') {
            // Pasien umum/mandiri: bukan klaim BPJS, kepesertaan,
            // rujukan, dan SEP BPJS tidak dipaksakan.
            if (! $dokumenCocok) {
                $alasan[] = 'Ada kolom identitas yang beda dengan dokumen atau belum terisi (atau dokumen belum diunggah).';
            }
            if ($k['poli_tujuan'] === '') {
                $alasan[] = 'Poli tujuan belum terisi.';
            }
            if ($k['keluhan_awal'] === '') {
                $alasan[] = 'Keluhan awal belum terisi.';
            }

            return ['layak' => $alasan === [], 'alasan' => $alasan, 'umum' => true];
        }

        if (! $dokumenCocok) {
            $alasan[] = 'Ada kolom yang beda dengan dokumen atau belum terisi (atau dokumen belum diunggah).';
        }

        if ($k['status_kepesertaan'] === 'Tidak aktif') {
            $alasan[] = $modeDokumen === 'ktp'
                ? 'Kepesertaan tidak aktif (dicek dari NIK).'
                : 'Kepesertaan tidak aktif.';
        } elseif ($k['status_kepesertaan'] !== 'Aktif') {
            $alasan[] = $modeDokumen === 'ktp'
                ? 'Status kepesertaan dari NIK belum diketahui — cek NIK ke kanal resmi BPJS (demo belum terhubung).'
                : 'Status kepesertaan belum diketahui.';
        }

        $bulan = $k['tunggakan_bulan'];
        if ($k['tunggakan'] === 'Ada tunggakan') {
            $alasan[] = 'Ada tunggakan iuran'.($bulan > 0 ? " selama {$bulan} bulan" : '').'.';
        } elseif ($k['tunggakan'] !== 'Tidak ada tunggakan') {
            $alasan[] = 'Status tunggakan belum diketahui.';
        } elseif ($bulan > 0) {
            $alasan[] = "Tunggakan tercatat {$bulan} bulan, tetapi statusnya "
                ."'Tidak ada tunggakan' — betulkan salah satunya.";
        }

        if ($k['status_rujukan'] === 'Ada tapi tidak sesuai') {
            $alasan[] = 'Rujukan ada, tetapi tidak sesuai.';
        } elseif ($k['status_rujukan'] === 'Tidak ada') {
            $alasan[] = 'Tidak ada rujukan.';
        } elseif ($k['status_rujukan'] === 'Ada & sesuai') {
            if ($k['nomor_rujukan'] === '') {
                $alasan[] = 'Nomor rujukan belum terisi.';
            }
            if ($k['asal_rujukan'] === '') {
                $alasan[] = 'Asal rujukan belum terisi.';
            }
        } elseif ($k['status_rujukan'] !== 'Tidak perlu — IGD/emergensi') {
            $alasan[] = 'Status rujukan belum diketahui.';
        }

        if ($k['status_sep'] === 'Belum terbit') {
            $alasan[] = 'SEP belum terbit.';
        } elseif ($k['status_sep'] === 'Bermasalah') {
            $alasan[] = 'SEP bermasalah.';
        } elseif ($k['status_sep'] !== 'Sudah terbit') {
            $alasan[] = 'Status SEP belum diketahui.';
        }
        if ($k['nomor_sep'] === '') {
            $alasan[] = 'Nomor SEP belum terisi.';
        }

        if (! in_array($k['kelas_rawat'], self::KELAS_RAWAT, true)) {
            $alasan[] = 'Kelas rawat belum terisi.';
        }
        if ($k['poli_tujuan'] === '') {
            $alasan[] = 'Poli tujuan belum terisi.';
        }
        if ($k['keluhan_awal'] === '') {
            $alasan[] = 'Keluhan awal belum terisi.';
        }

        return ['layak' => $alasan === [], 'alasan' => $alasan, 'umum' => false];
    }

    /** Dokumen identitas contoh fiktif yang sudah terupload bawaan. */
    public static function dokumenContoh(): array
    {
        $p = self::PASIEN_CONTOH;
        $teks = "Nomor kartu: {$p['nomor_kartu']}\n"
            ."Nama: {$p['nama_lengkap']}\n"
            ."Alamat: {$p['alamat']}\n"
            ."Tanggal lahir: {$p['tanggal_lahir']}\n"
            ."NIK: {$p['nik']}\n"
            ."Faskes tingkat: {$p['faskes_tingkat']}\n"
            ."Nama faskes: {$p['nama_faskes']}\n"
            ."Tanggal kunjungan: {$p['tanggal_kunjungan']}";

        return [
            'nama_file' => 'dokumen-contoh-simulasi.png',
            'path' => public_path('images/dokumen-contoh-simulasi.png'),
            'teks' => $teks,
            'contoh' => true,
            'fields' => self::parseFields($teks),
        ];
    }

    private const BULAN = [
        'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
        'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
        'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
    ];

    public static function norm(string $t): string
    {
        $t = mb_strtolower($t);
        $t = preg_replace('/[^a-z0-9]+/u', ' ', $t) ?? '';

        return trim(preg_replace('/\s+/', ' ', $t) ?? '');
    }

    private static function digit(string $t): string
    {
        return preg_replace('/\D/', '', $t) ?? '';
    }

    /** @return string[] */
    private static function varianTanggal(string $v): array
    {
        $out = [self::norm($v)];
        $d = $bl = $th = null;
        if (preg_match('/(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/', $v, $m)
            && isset(self::BULAN[mb_strtolower($m[2])])) {
            $d = (int) $m[1];
            $bl = self::BULAN[mb_strtolower($m[2])];
            $th = $m[3];
        } elseif (preg_match('/(\d{4})-(\d{1,2})-(\d{1,2})/', $v, $m)) {
            $th = $m[1];
            $bl = (int) $m[2];
            $d = (int) $m[3];
        } elseif (preg_match('/(\d{1,2})[\/\-.](\d{1,2})[\/\-.](\d{4})/', $v, $m)) {
            $d = (int) $m[1];
            $bl = (int) $m[2];
            $th = $m[3];
        }
        if ($d && $bl && $th) {
            $dd = str_pad((string) $d, 2, '0', STR_PAD_LEFT);
            $bb = str_pad((string) $bl, 2, '0', STR_PAD_LEFT);
            foreach (["$d $bl $th", "$dd $bb $th", "$th $bb $dd", "$dd $bb ".substr($th, 2)] as $x) {
                if (! in_array($x, $out, true)) {
                    $out[] = $x;
                }
            }
        }

        return $out;
    }

    /** @param string[] $labels */
    public static function nilaiLabel(string $teks, array $labels): string
    {
        foreach (preg_split('/\n+/', $teks) ?: [] as $baris) {
            $nb = self::norm($baris);
            foreach ($labels as $label) {
                if (str_starts_with($nb, $label) || str_contains($nb, $label.' ')) {
                    $sisa = trim(preg_replace('/^[^:：\-]*[:：\-]\s*/u', '', $baris) ?? '');
                    if ($sisa !== '' && self::norm($sisa) !== $nb) {
                        return $sisa;
                    }
                }
            }
        }

        return '';
    }

    /** @param string[] $labels @return array{status:string,dokumen:string} */
    private static function statusField(string $pasien, string $teks, array $labels, string $jenis): array
    {
        if (trim($teks) === '') {
            return ['status' => 'belum', 'dokumen' => '—'];
        }
        $nd = ' '.self::norm($teks).' ';
        $labelVal = self::nilaiLabel($teks, $labels);

        if ($jenis === 'tanggal') {
            foreach (self::varianTanggal($pasien) as $x) {
                if ($x !== '' && str_contains($nd, $x)) {
                    return ['status' => 'sama', 'dokumen' => $labelVal !== '' ? $labelVal : $pasien];
                }
            }

            return ['status' => $labelVal !== '' ? 'beda' : 'belum',
                'dokumen' => $labelVal !== '' ? $labelVal : 'tidak terbaca'];
        }

        if ($jenis === 'nomor') {
            $pd = self::digit($pasien);
            $tersamar = (bool) preg_match('/[•*]/u', $pasien);
            preg_match_all('/[\d][\d\s.\-•·*]{4,}\d/u', $teks, $mm);
            foreach ($mm[0] ?? [] as $urutan) {
                $dd = self::digit($urutan);
                if ($dd !== '' && $pd !== ''
                    && ($dd === $pd || str_contains($dd, $pd)
                        || (str_contains($pd, $dd) && strlen($dd) >= 6))) {
                    return ['status' => 'sama', 'dokumen' => trim($urutan)];
                }
                if ($tersamar && strlen($dd) > strlen($pd)
                    && substr($dd, 0, 4) === substr($pd, 0, 4)
                    && substr($dd, -2) === substr($pd, -2)) {
                    return ['status' => 'sama', 'dokumen' => trim($urutan)];
                }
            }
            if ($labelVal !== '' && self::digit($labelVal) !== '') {
                return ['status' => 'beda', 'dokumen' => $labelVal];
            }

            return ['status' => 'belum', 'dokumen' => 'tidak terbaca'];
        }

        $np = self::norm($pasien);
        if ($np !== '' && str_contains($nd, ' '.$np.' ')) {
            return ['status' => 'sama', 'dokumen' => $labelVal !== '' ? $labelVal : $pasien];
        }
        if ($labelVal !== '') {
            return ['status' => self::norm($labelVal) === $np ? 'sama' : 'beda',
                'dokumen' => $labelVal];
        }

        return ['status' => 'belum', 'dokumen' => 'tidak terbaca'];
    }

    /**
     * Satu set field: nilai kolom adalah data pasien sekaligus hasil baca.
     * Cocok dengan tulisan dokumen = 'sama'. Kolom terisi tetapi tulisan
     * dokumen tidak terbaca/tidak memuatnya = 'manual' (terverifikasi
     * petugas, tidak menghalangi). Beda hanya bila dokumen memuat nilai
     * lain yang berbeda dari kolom. Kosong = 'belum'.
     *
     * @param string[] $labels
     * @return array{status:string,dokumen:string}
     */
    private static function hasilField(string $pasien, string $fieldVal, string $teks, array $labels, string $jenis): array
    {
        if (trim($fieldVal) !== '') {
            $cocokDok = self::statusField($fieldVal, $teks, $labels, $jenis);
            if ($cocokDok['status'] === 'sama') {
                return ['status' => 'sama', 'dokumen' => $fieldVal];
            }
            if ($cocokDok['status'] === 'beda') {
                return ['status' => 'beda', 'dokumen' => $cocokDok['dokumen']];
            }

            return ['status' => 'manual', 'dokumen' => $fieldVal];
        }

        return ['status' => 'belum', 'dokumen' => 'tidak terisi'];
    }

    /** Isi kolom hasil baca dari teks OCR berlabel. */
    public static function parseFields(string $teks): array
    {
        $tingkat = self::nilaiLabel($teks, ['faskes tingkat', 'tingkat faskes']);

        return [
            'dok_nomor_kartu' => self::nilaiLabel($teks, ['nomor kartu', 'no kartu', 'nomor peserta bpjs', 'no peserta', 'nomor bpjs', 'bpjs', 'peserta']),
            'dok_nama' => self::nilaiLabel($teks, ['nama lengkap', 'nama']),
            'dok_alamat' => self::nilaiLabel($teks, ['alamat']),
            'dok_tanggal_lahir' => self::nilaiLabel($teks, ['tanggal lahir', 'tgl lahir', 'lahir']),
            'dok_nik' => self::nilaiLabel($teks, ['nik', 'no ktp', 'nomor ktp']),
            'dok_faskes_tingkat' => $tingkat === '' ? '' : (preg_match('/2|lanjutan|fkrtl/i', $tingkat) ? 'Faskes Tingkat 2' : 'Faskes Tingkat 1'),
            'dok_nama_faskes' => self::nilaiLabel($teks, ['nama faskes', 'fasilitas']),
            'dok_tanggal_kunjungan' => self::nilaiLabel($teks, ['tanggal kunjungan', 'kunjungan']),
        ];
    }

    /**
     * @param array<string,string> $pasien
     * @param array<string,string> $fields kolom hasil baca (editable)
     * @return array{rows:array<int,array<string,mixed>>,valid:bool,ada_dokumen:bool}
     */
    public static function bandingkan(array $pasien, string $teks, array $fields, bool $adaDokumen, string $modeDokumen = 'lengkap'): array
    {
        $rows = [
            ['field' => 'Nomor kartu', 'pasien' => $pasien['nomor_kartu'] ?? '', 'wajib' => true,
                'hasil' => self::hasilField($pasien['nomor_kartu'] ?? '', $fields['dok_nomor_kartu'] ?? '', $teks, ['nomor kartu', 'no kartu', 'nomor peserta bpjs', 'no peserta', 'nomor bpjs', 'bpjs', 'peserta'], 'nomor')],
            ['field' => 'Nama', 'pasien' => $pasien['nama_lengkap'] ?? '', 'wajib' => true,
                'hasil' => self::hasilField($pasien['nama_lengkap'] ?? '', $fields['dok_nama'] ?? '', $teks, ['nama lengkap', 'nama'], 'teks')],
            ['field' => 'Alamat', 'pasien' => $pasien['alamat'] ?? '', 'wajib' => true,
                'hasil' => self::hasilField($pasien['alamat'] ?? '', $fields['dok_alamat'] ?? '', $teks, ['alamat'], 'teks')],
            ['field' => 'Tanggal lahir', 'pasien' => $pasien['tanggal_lahir'] ?? '', 'wajib' => true,
                'hasil' => self::hasilField($pasien['tanggal_lahir'] ?? '', $fields['dok_tanggal_lahir'] ?? '', $teks, ['tanggal lahir', 'tgl lahir', 'lahir'], 'tanggal')],
            ['field' => 'NIK', 'pasien' => $pasien['nik'] ?? '', 'wajib' => true,
                'hasil' => self::hasilField($pasien['nik'] ?? '', $fields['dok_nik'] ?? '', $teks, ['nik', 'no ktp', 'nomor ktp'], 'nomor')],
            ['field' => 'Faskes tingkat', 'pasien' => $pasien['faskes_tingkat'] ?? '', 'wajib' => true,
                'hasil' => self::hasilField($pasien['faskes_tingkat'] ?? '', $fields['dok_faskes_tingkat'] ?? '', $teks, ['faskes tingkat', 'tingkat faskes'], 'teks')],
            ['field' => 'Nama faskes', 'pasien' => $pasien['nama_faskes'] ?? '', 'wajib' => true,
                'hasil' => self::hasilField($pasien['nama_faskes'] ?? '', $fields['dok_nama_faskes'] ?? '', $teks, ['nama faskes', 'fasilitas'], 'teks')],
            ['field' => 'Tanggal kunjungan', 'pasien' => $pasien['tanggal_kunjungan'] ?? '', 'wajib' => true,
                'hasil' => self::hasilField($pasien['tanggal_kunjungan'] ?? '', $fields['dok_tanggal_kunjungan'] ?? '', $teks, ['tanggal kunjungan', 'kunjungan'], 'tanggal')],
        ];

        if ($modeDokumen === 'umum') {
            $rows[0]['wajib'] = false;
            $rows[0]['hasil'] = ['status' => 'umum', 'dokumen' => 'pasien umum / non-BPJS'];
        } elseif ($modeDokumen === 'ktp' && trim($fields['dok_nomor_kartu'] ?? '') === '') {
            // KTP saja: nomor kartu dicari dari NIK, boleh kosong.
            $rows[0]['wajib'] = false;
            $rows[0]['hasil'] = trim($fields['dok_nik'] ?? ($pasien['nik'] ?? '')) !== ''
                ? ['status' => 'nik', 'dokumen' => 'dicari dari NIK']
                : ['status' => 'belum', 'dokumen' => 'NIK kosong'];
        }

        $valid = $adaDokumen;
        foreach ($rows as $r) {
            if ($r['wajib'] && ! in_array($r['hasil']['status'], ['sama', 'manual'], true)) {
                $valid = false;
            }
        }

        if ($modeDokumen === 'ktp' && $rows[0]['hasil']['status'] === 'belum') {
            $valid = false;
        }

        return ['rows' => $rows, 'valid' => $valid, 'ada_dokumen' => $adaDokumen,
            'mode_dokumen' => $modeDokumen];
    }
}
