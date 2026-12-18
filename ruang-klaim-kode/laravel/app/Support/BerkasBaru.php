<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Penerimaan berkas baru di tahap 01.
 *
 * Kartu tahap 01 selalu mulai kosong dan siap diisi (mode edit),
 * mode dokumen bawaan lengkap (KTP + kartu BPJS), dengan nomor
 * berkas baru mulai MG-0256 yang naik satu setiap serah-terima
 * berhasil. Berkas yang diserahkan memakai nomor + nama pasiennya
 * sendiri di snapshot, antrean peran berikutnya, dan histori.
 *
 * Sesi lama (sebelum penanda versi ini ada) dibersihkan sekali:
 * data tahap 01 lama — termasuk contoh Sari Wulandari mode umum —
 * dibuang agar tidak muncul kembali, lalu kartu kosong MG-0256
 * disiapkan. Sesudah penanda versi terpasang, isian petugas yang
 * sedang berjalan tidak pernah dibersihkan lagi oleh migrasi ini.
 */
class BerkasBaru
{
    /** Penanda versi sesi tahap 01 penerimaan berkas baru. */
    public const VERSI = 'berkas-baru-1';

    /** Nomor berkas baru pertama (antrean simulasi berakhir MG-0255). */
    public const NOMOR_AWAL = 256;

    public static function format(int $nomor): string
    {
        return 'MG-'.str_pad((string) $nomor, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Siapkan sesi tahap 01 (migrasi sesi lama sekali jalan) dan
     * kembalikan nomor berkas baru yang sedang diterima, mis. MG-0256.
     */
    public static function siapkan(Request $request): string
    {
        $session = $request->session();

        if ($session->get('tahap1_versi') !== self::VERSI) {
            // Bersihkan sesi tahap 01 lama sekali: data pasien,
            // dokumen (termasuk mode umum lama), dan kepesertaan
            // lama tidak boleh muncul kembali di kartu baru.
            $session->forget(['pasien', 'kepesertaan', 'dokumen', 'tahap1_kosong']);

            // Snapshot lama tanpa nomor berkas adalah berkas contoh
            // lama; buang agar ringkasan tahap berikutnya tidak
            // menampilkan pasien contoh lama lagi.
            $snapshot = $session->get('berkas_terkirim');
            if (is_array($snapshot) && empty($snapshot['nomor_berkas'])) {
                $session->forget('berkas_terkirim');
            }

            // Entri antrean contoh tahap 01 lama (MG-0248) dibuang;
            // berkas simulasi peran lain (MG-0249..MG-0255) tetap.
            $antrean = $session->get('antrean');
            if (is_array($antrean) && isset($antrean['berkas']) && is_array($antrean['berkas'])) {
                $antrean['berkas'] = array_values(array_filter(
                    $antrean['berkas'],
                    fn ($b) => ($b['id'] ?? '') !== 'MG-0248'));
                $session->put('antrean', $antrean);
            }

            $session->put('tahap1_versi', self::VERSI);
            $session->put('nomor_berkas_baru', self::nomorMulai($request));
            // Kartu benar-benar kosong, siap input mode edit,
            // mode dokumen bawaan lengkap (dokumenKosong()).
            $session->put('tahap1_kosong', true);
        }

        $nomor = (int) $session->get('nomor_berkas_baru', 0);
        if ($nomor < self::NOMOR_AWAL) {
            $nomor = self::nomorMulai($request);
            $session->put('nomor_berkas_baru', $nomor);
        }

        return self::format($nomor);
    }

    /** Nomor berkas baru yang sedang diterima tahap 01. */
    public static function nomorSekarang(Request $request): string
    {
        return self::siapkan($request);
    }

    /**
     * Naikkan nomor berkas baru sesudah serah-terima berhasil dan
     * kembalikan nomor berikutnya untuk kartu kosong berikutnya.
     */
    public static function naikkan(Request $request): string
    {
        self::siapkan($request);
        $nomor = (int) $request->session()->get('nomor_berkas_baru', self::NOMOR_AWAL) + 1;
        $request->session()->put('nomor_berkas_baru', $nomor);

        return self::format($nomor);
    }

    /**
     * Nomor mulai: MG-0256, atau sesudah nomor terbesar yang sudah
     * ada di antrean/histori/snapshot sesi bila itu lebih besar,
     * agar nomor tidak pernah bentrok dengan berkas yang sudah ada.
     */
    private static function nomorMulai(Request $request): int
    {
        $terbesar = self::NOMOR_AWAL - 1;
        $antrean = $request->session()->get('antrean');
        if (is_array($antrean)) {
            foreach ($antrean['berkas'] ?? [] as $b) {
                $terbesar = max($terbesar, self::angkaNomor($b['id'] ?? null));
            }
            foreach ($antrean['histori'] ?? [] as $h) {
                $terbesar = max($terbesar, self::angkaNomor($h['berkas'] ?? null));
            }
        }
        $snapshot = $request->session()->get('berkas_terkirim');
        if (is_array($snapshot)) {
            $terbesar = max($terbesar, self::angkaNomor($snapshot['nomor_berkas'] ?? null));
        }

        return $terbesar + 1;
    }

    private static function angkaNomor(mixed $id): int
    {
        return is_string($id) && preg_match('/^MG-(\d+)$/', $id, $m)
            ? (int) $m[1] : 0;
    }
}
