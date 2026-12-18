<?php

namespace App\Support;

/**
 * Audit log dan umpan balik tahap 10 (tahap terakhir):
 * audit trail hash-chain (SHA-256) seluruh estafet tahap
 * 01-10, hasil verifikasi BPJS simulasi dicatat sebagai
 * umpan balik (Disetujui / Pending / Dikoreksi) beserta
 * alasan dan tindak lanjutnya. Perubahan aturan/model
 * hanya lewat peninjauan, validasi, dan rilis berversi —
 * sistem TIDAK belajar otomatis dari umpan balik.
 *
 * Kejujuran demo: demo sesi/lokal, hasil BPJS simulasi
 * berlabel, belum VClaim/e-Klaim sungguhan, jangan unggah
 * data pasien asli teridentifikasi, AI demo bukan AI
 * sungguhan, kamus ICD-IM resmi syarat Fase 0. Pending
 * bukan uang hilang. Gerbang catat akhir hanya bila
 * penetapan tahap 09 lengkap dan umpan balik lengkap.
 * Kelengkapan dinilai server dan dicerminkan JS sejak input.
 */
class AuditUmpanBalik
{
    public const HASIL_BPJS = [
        'Disetujui',
        'Pending',
        'Dikoreksi',
    ];

    public const STATUS_ATURAN = [
        'Tidak ada perubahan aturan',
        'Usulan perubahan masuk peninjauan berversi',
    ];

    /** Contoh bawaan fiktif: lengkap mengikuti contoh tahap 01-09. */
    public const CONTOH = [
        'hasil_bpjs' => 'Disetujui',
        'alasan_hasil' => 'Hasil verifikasi simulasi: klaim disetujui. Ini hasil contoh demo, bukan keputusan BPJS sungguhan.',
        'tindak_lanjut' => 'Arsipkan berkas dan audit trail; tidak ada kelengkapan tambahan yang diminta pada simulasi ini.',
        'status_aturan' => 'Tidak ada perubahan aturan',
        'catatan_aturan' => '',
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
        if (! in_array($r['hasil_bpjs'], self::HASIL_BPJS, true)) {
            $r['hasil_bpjs'] = '';
        }
        if (! in_array($r['status_aturan'], self::STATUS_ATURAN, true)) {
            $r['status_aturan'] = '';
        }

        return $r;
    }

    /** Status akhir berkas dari hasil simulasi tahap 10. */
    public static function statusAkhir(array $d, bool $lengkap): string
    {
        if (! $lengkap) {
            return 'Belum lengkap — audit/umpan balik belum bisa dicatat';
        }

        return match ($d['hasil_bpjs']) {
            'Disetujui' => 'Disetujui (simulasi) — berkas selesai',
            'Pending' => 'Pending (simulasi) — lengkapi lalu ajukan ulang; pending bukan uang hilang',
            'Dikoreksi' => 'Dikoreksi (simulasi) — perbaiki sesuai alasan, tindak lanjut tercatat',
            default => 'Belum ada hasil',
        };
    }

    /**
     * Nilai gerbang tahap 10 dari data sesi + hasil gerbang
     * penetapan tahap 09. Catat akhir hanya bila tahap 09
     * lengkap dan umpan balik lengkap.
     *
     * @param  array<string,mixed>  $sesi
     * @param  array{lengkap:bool,alasan:array<int,string>}  $hasilPenetapan
     * @return array{lengkap:bool,alasan:array<int,string>,status_akhir:string}
     */
    public static function nilaiKelengkapan(array $sesi, array $hasilPenetapan): array
    {
        $d = self::nilai($sesi);
        $alasan = [];

        if (! $hasilPenetapan['lengkap']) {
            $alasan[] = 'Penetapan dan pengajuan tahap 09 belum lengkap: '
                .implode(' ', $hasilPenetapan['alasan'])
                .' Berkas ditahan sampai tahap 09 beres.';
        }
        if ($d['hasil_bpjs'] === '') {
            $alasan[] = 'Hasil verifikasi BPJS simulasi belum dipilih (Disetujui/Pending/Dikoreksi).';
        } else {
            if ($d['hasil_bpjs'] !== 'Disetujui' && $d['alasan_hasil'] === '') {
                $alasan[] = 'Alasan hasil wajib diisi untuk Pending/Dikoreksi (dasar dari verifikator BPJS simulasi).';
            }
            if ($d['hasil_bpjs'] !== 'Disetujui' && $d['tindak_lanjut'] === '') {
                $alasan[] = 'Tindak lanjut wajib diisi untuk Pending/Dikoreksi (kelengkapan atau koreksi berkas).';
            }
        }
        if ($d['status_aturan'] === '') {
            $alasan[] = 'Status aturan belum dipilih (tidak ada perubahan, atau usulan masuk peninjauan berversi).';
        } elseif ($d['status_aturan'] === self::STATUS_ATURAN[1] && $d['catatan_aturan'] === '') {
            $alasan[] = 'Catatan usulan perubahan aturan wajib diisi bila usulan masuk peninjauan berversi (peninjauan, validasi, rilis berversi — tidak belajar otomatis).';
        }

        $lengkap = $alasan === [];

        return [
            'lengkap' => $lengkap,
            'alasan' => $alasan,
            'status_akhir' => self::statusAkhir($d, $lengkap),
        ];
    }

    /**
     * Audit trail hash-chain estafet tahap 01-10 (demo):
     * tiap entri mengikat hash entri sebelumnya, jadi
     * perubahan di tengah rantai mengubah hash sesudahnya.
     *
     * @param  array<string,string>  $regulasi  nilai tahap 07
     * @param  array{lengkap:bool,status:string}  $hasilRegulasi
     * @param  array<string,mixed>  $sesiKonfirmasi
     * @param  array<string,mixed>  $sesiPenetapan
     * @param  array<string,mixed>  $sesiAudit
     * @return array<int,array{no:string,judul:string,detail:string,prev:string,hash:string}>
     */
    public static function auditTrail(
        array $regulasi,
        array $hasilRegulasi,
        array $sesiKonfirmasi,
        array $sesiPenetapan,
        array $sesiAudit
    ): array {
        $konfirmasi = KonfirmasiManusia::nilai($sesiKonfirmasi);
        $penetapan = PenetapanKlaim::nilai($sesiPenetapan);
        $audit = self::nilai($sesiAudit);
        $kode = trim((string) ($regulasi['kode_utama'] ?? '')) ?: '—';
        $peristiwa = [
            ['01', 'Verifikasi pasien', 'Identitas dan kepesertaan diperiksa; berkas dibuka (data simulasi).'],
            ['02', 'Pencatatan klinis awal', 'Keluhan, riwayat, dan tanda vital tercatat oleh petugas klinis.'],
            ['03', 'Keputusan pemeriksaan penunjang', 'Dokter memutuskan jalur pemeriksaan penunjang dengan alasan tercatat.'],
            ['04', 'Hasil penunjang', 'Hasil lab/radiologi terstruktur tercatat, atau alasan tanpa penunjang dari dokter.'],
            ['05', 'Analisis dan diagnosis dokter', 'Diagnosis, terapi, dan tindakan dicatat dokter pemeriksa, dibantu AI demo.'],
            ['06', 'Ringkasan/resume', 'Resume terstruktur tahap 01-05 dan cek kelengkapan bukti oleh verifikator/coder.'],
            ['07', 'Pencocokan regulasi dan grouping', 'Kode utama '.$kode.' dikunci koder, gerbang mesin aturan '
                .($hasilRegulasi['status'] ?? '—').' ('.PencocokanRegulasi::istilah($hasilRegulasi['status'] ?? '').'), verifikator memeriksa dan menyetujui.'],
            ['08', 'Konfirmasi manusia', 'Keputusan internal: '.($konfirmasi['keputusan_konfirmasi'] ?: 'belum diputuskan')
                .'. Penyampaian: '.($konfirmasi['penyampaian'] ?: 'belum dikonfirmasi')
                .($konfirmasi['penyampai'] !== '' ? ' oleh '.$konfirmasi['penyampai'] : '').'.'],
            ['09', 'Penetapan dan pengajuan klaim', 'Petugas berwenang: '.($penetapan['keputusan_penetapan'] ?: 'belum diputuskan')
                .'. Pengajuan: '.($penetapan['konfirmasi_ajukan'] ?: 'belum dikonfirmasi').'.'],
            ['10', 'Audit log dan umpan balik', 'Hasil BPJS simulasi: '.($audit['hasil_bpjs'] ?: 'belum ada')
                .'. Aturan: '.($audit['status_aturan'] ?: 'belum dipilih')
                .'. Tidak belajar otomatis.'],
        ];

        $prev = 'RUANG-KLAIM-GENESIS';
        $rantai = [];
        foreach ($peristiwa as [$no, $judul, $detail]) {
            $hash = hash('sha256', $prev.'|'.$no.'|'.$judul.'|'.$detail);
            $rantai[] = [
                'no' => $no,
                'judul' => $judul,
                'detail' => $detail,
                'prev' => $prev,
                'hash' => $hash,
            ];
            $prev = $hash;
        }

        return $rantai;
    }
}
