<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Pencegahan kunjungan duplikat / spam di tahap 01.
 *
 * Pasien yang sama boleh kembali lagi di kemudian hari untuk
 * penyakit yang sama. Yang diblokir hanya pengiriman ulang
 * kunjungan yang sama persis:
 *
 *   identitas pasien sama (NIK, atau nomor kartu, atau
 *   nama + tanggal lahir — semuanya ternormalisasi)
 *   DAN (nomor SEP sama
 *        ATAU tanggal kunjungan + poli tujuan sama).
 *
 * Jadi kunjungan berikutnya dengan SEP baru dan tanggal
 * kunjungan baru tetap boleh lanjut, walau poli/penyakitnya
 * sama. Pasien umum / mandiri tidak punya SEP, jadi yang
 * dipakai tanggal kunjungan + poli tujuan saja.
 *
 * Registri kunjungan yang sudah terkirim disimpan di sesi
 * server (demo). Entri hanya dicatat saat serah-terima tahap
 * 01 benar-benar berhasil — bukan saat Simpan, dan bukan saat
 * serah-terima ditolak karena data belum layak.
 */
class KunjunganDuplikat
{
    public const SESSION_KEY = 'kunjungan_terkirim_tahap1';

    private const BULAN = [
        'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
        'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
        'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
        'jan' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4, 'jun' => 6,
        'jul' => 7, 'agu' => 8, 'ags' => 8, 'sep' => 9, 'okt' => 10,
        'nov' => 11, 'des' => 12,
    ];

    /**
     * Sidik kunjungan ternormalisasi dari data pasien +
     * kepesertaan tahap 01. Mode umum: SEP diabaikan (pasien
     * umum tidak punya SEP BPJS), tinggal tanggal + poli.
     *
     * @param  array<string,mixed>  $pasien
     * @param  array<string,mixed>  $kepesertaan
     * @return array<string,string>
     */
    public static function kandidat(array $pasien, array $kepesertaan, string $modeDokumen = 'lengkap'): array
    {
        $nama = self::normTeks((string) ($pasien['nama_lengkap'] ?? ''));
        $lahir = self::tanggalKanonik((string) ($pasien['tanggal_lahir'] ?? ''));

        return [
            'nik' => self::normNomor((string) ($pasien['nik'] ?? '')),
            'kartu' => self::normNomor((string) ($pasien['nomor_kartu'] ?? '')),
            'nama_lahir' => ($nama !== '' && $lahir !== '') ? $nama.'|'.$lahir : '',
            'sep' => $modeDokumen === 'umum'
                ? ''
                : self::normSep((string) ($kepesertaan['nomor_sep'] ?? '')),
            'tanggal' => self::tanggalKanonik((string) ($pasien['tanggal_kunjungan'] ?? '')),
            'poli' => self::normPoli((string) ($kepesertaan['poli_tujuan'] ?? '')),
            // Nilai tampil untuk pesan yang jelas ke petugas.
            'sep_tampil' => $modeDokumen === 'umum'
                ? ''
                : trim((string) ($kepesertaan['nomor_sep'] ?? '')),
            'tanggal_tampil' => trim((string) ($pasien['tanggal_kunjungan'] ?? '')),
            'poli_tampil' => trim((string) ($kepesertaan['poli_tujuan'] ?? '')),
        ];
    }

    /** @return array<int,array<string,string>> registri sesi */
    public static function registri(Request $request): array
    {
        $data = $request->session()->get(self::SESSION_KEY, []);

        return is_array($data)
            ? array_values(array_filter($data, 'is_array'))
            : [];
    }

    /**
     * Cek kandidat terhadap registri. Mengembalikan info
     * duplikat (dengan pesan jelas) atau null bila boleh lanjut.
     *
     * @param  array<string,string>  $kandidat
     * @return array{duplikat:bool,dasar:string,pesan:string}|null
     */
    public static function cek(Request $request, array $kandidat): ?array
    {
        foreach (self::registri($request) as $terkirim) {
            $dasar = self::dasarDuplikat($kandidat, $terkirim);
            if ($dasar !== null) {
                return [
                    'duplikat' => true,
                    'dasar' => $dasar,
                    'pesan' => self::pesan($dasar, $terkirim),
                ];
            }
        }

        return null;
    }

    /**
     * Catat kunjungan sebagai sudah terkirim. Hanya dipanggil
     * setelah serah-terima tahap 01 berhasil; aman dipanggil
     * ulang (entri duplikat tidak dicatat dua kali).
     *
     * @param  array<string,string>  $kandidat
     */
    public static function catat(Request $request, array $kandidat): void
    {
        if (self::cek($request, $kandidat) !== null) {
            return;
        }
        $registri = self::registri($request);
        $kandidat['terkirim_pada'] = date('Y-m-d H:i:s');
        $registri[] = $kandidat;
        $request->session()->put(self::SESSION_KEY, $registri);
    }

    /**
     * Dasar duplikat antara kandidat dan satu kunjungan
     * terkirim: 'sep', 'tanggal_poli', atau null bila bukan
     * duplikat (termasuk pasien sama yang kembali di
     * kunjungan berikutnya).
     *
     * @param  array<string,string>  $a
     * @param  array<string,string>  $b
     */
    public static function dasarDuplikat(array $a, array $b): ?string
    {
        if (! self::identitasSama($a, $b)) {
            return null;
        }
        if (($a['sep'] ?? '') !== '' && ($a['sep'] ?? '') === ($b['sep'] ?? '')) {
            return 'sep';
        }
        if (($a['tanggal'] ?? '') !== ''
            && ($a['tanggal'] ?? '') === ($b['tanggal'] ?? '')
            && ($a['poli'] ?? '') !== ''
            && ($a['poli'] ?? '') === ($b['poli'] ?? '')) {
            return 'tanggal_poli';
        }

        return null;
    }

    /** @param array<string,string> $a @param array<string,string> $b */
    private static function identitasSama(array $a, array $b): bool
    {
        foreach (['nik' => 6, 'kartu' => 4] as $kunci => $min) {
            $x = (string) ($a[$kunci] ?? '');
            if (strlen($x) >= $min && $x === (string) ($b[$kunci] ?? '')) {
                return true;
            }
        }

        return ($a['nama_lahir'] ?? '') !== ''
            && ($a['nama_lahir'] ?? '') === ($b['nama_lahir'] ?? '');
    }

    /** @param array<string,string> $terkirim */
    private static function pesan(string $dasar, array $terkirim): string
    {
        if ($dasar === 'sep') {
            $sep = trim((string) ($terkirim['sep_tampil'] ?? ''));

            return 'Kunjungan duplikat — pasien ini sudah terkirim dari tahap 01'
                .($sep !== '' ? ' dengan nomor SEP yang sama ('.$sep.')' : ' dengan nomor SEP yang sama')
                .'. Pengiriman ulang diblokir agar tidak terjadi duplikat/spam. '
                .'Pasien yang sama boleh kembali pada kunjungan berikutnya '
                .'(penyakit yang sama pun boleh) dengan SEP baru dan tanggal kunjungan baru.';
        }

        $tanggal = trim((string) ($terkirim['tanggal_tampil'] ?? ''));
        $poli = trim((string) ($terkirim['poli_tampil'] ?? ''));

        return 'Kunjungan duplikat — pasien ini sudah terkirim dari tahap 01'
            .($tanggal !== '' ? ' untuk tanggal kunjungan '.$tanggal : '')
            .($poli !== '' ? ' di '.$poli : '')
            .'. Pengiriman ulang diblokir agar tidak terjadi duplikat/spam. '
            .'Pasien yang sama boleh kembali pada kunjungan berikutnya '
            .'(penyakit yang sama pun boleh) dengan tanggal kunjungan baru'
            .' dan SEP baru untuk pasien BPJS.';
    }

    /** Huruf kecil, tanda baca jadi spasi, spasi diringkas. */
    public static function normTeks(string $t): string
    {
        $t = mb_strtolower(trim($t));
        $t = preg_replace('/[^a-z0-9]+/u', ' ', $t) ?? '';

        return trim(preg_replace('/\s+/', ' ', $t) ?? '');
    }

    /** Nomor identitas: hanya digit (spasi/titik/sensor dibuang). */
    public static function normNomor(string $t): string
    {
        return preg_replace('/\D/', '', $t) ?? '';
    }

    /** Nomor SEP: alfanumerik huruf besar (strip/spasi dibuang). */
    public static function normSep(string $t): string
    {
        return preg_replace('/[^A-Z0-9]/', '', mb_strtoupper(trim($t))) ?? '';
    }

    /** Poli: ternormalisasi, awalan "Poli"/"Unit" tidak dihitung. */
    public static function normPoli(string $t): string
    {
        $poli = self::normTeks($t);
        $poli = preg_replace('/^(poli|unit)\s+/', '', $poli) ?? $poli;

        return trim($poli);
    }

    /**
     * Tanggal kanonik Y-m-d dari format Indonesia
     * ("17 Desember 2026"), ISO ("2026-12-17"), atau
     * d/m/Y ("17/12/2026"). Format tak dikenal: teks
     * ternormalisasi apa adanya.
     */
    public static function tanggalKanonik(string $t): string
    {
        $t = trim($t);
        if ($t === '') {
            return '';
        }
        $d = $bl = $th = null;
        if (preg_match('/(\d{1,2})\s+([A-Za-z]+)\.?\s+(\d{4})/', $t, $m)
            && isset(self::BULAN[mb_strtolower($m[2])])) {
            $d = (int) $m[1];
            $bl = self::BULAN[mb_strtolower($m[2])];
            $th = (int) $m[3];
        } elseif (preg_match('/(\d{4})-(\d{1,2})-(\d{1,2})/', $t, $m)) {
            $th = (int) $m[1];
            $bl = (int) $m[2];
            $d = (int) $m[3];
        } elseif (preg_match('/(\d{1,2})[\/\-.](\d{1,2})[\/\-.](\d{4})/', $t, $m)) {
            $d = (int) $m[1];
            $bl = (int) $m[2];
            $th = (int) $m[3];
        }
        if ($d !== null && $bl !== null && $th !== null && checkdate($bl, $d, $th)) {
            return sprintf('%04d-%02d-%02d', $th, $bl, $d);
        }

        return self::normTeks($t);
    }
}
