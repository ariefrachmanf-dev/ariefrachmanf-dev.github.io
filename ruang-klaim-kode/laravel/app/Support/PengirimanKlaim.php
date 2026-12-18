<?php

namespace App\Support;

/**
 * Pembungkus kompatibilitas lama. Alur resmi kini 10 tahap:
 * tahap 08 KonfirmasiManusia, tahap 09 PenetapanKlaim,
 * tahap 10 AuditUmpanBalik. Kelas ini hanya meneruskan ke
 * AuditUmpanBalik agar rujukan lama tidak pecah; gerbang
 * server per tahap memakai tiga kelas baru itu, bukan ini.
 *
 * Kejujuran demo: demo sesi/lokal, simulasi berlabel, belum
 * VClaim/e-Klaim sungguhan, jangan unggah data pasien asli,
 * AI demo bukan AI sungguhan, ICD-IM resmi syarat Fase 0.
 */
class PengirimanKlaim
{
    public const HASIL_BPJS = AuditUmpanBalik::HASIL_BPJS;

    public const CONTOH = AuditUmpanBalik::CONTOH;

    /**
     * @param  array<string,mixed>  $sesi
     * @return array<string,string>
     */
    public static function nilai(array $sesi): array
    {
        return AuditUmpanBalik::nilai($sesi);
    }

    /**
     * @param  array<string,mixed>  $sesiAudit
     * @param  array{lengkap:bool,alasan:array<int,string>}  $hasilPenetapan
     * @return array{lengkap:bool,alasan:array<int,string>,status_akhir:string}
     */
    public static function nilaiKelengkapan(array $sesiAudit, array $hasilPenetapan): array
    {
        return AuditUmpanBalik::nilaiKelengkapan($sesiAudit, $hasilPenetapan);
    }

    /**
     * @param  array<string,string>  $regulasi
     * @param  array{lengkap:bool,status:string}  $hasilRegulasi
     * @param  array<string,mixed>  $sesiAudit
     * @return array<int,array{no:string,judul:string,detail:string,prev:string,hash:string}>
     */
    public static function auditTrail(array $regulasi, array $hasilRegulasi, array $sesiAudit): array
    {
        return AuditUmpanBalik::auditTrail($regulasi, $hasilRegulasi, [], [], $sesiAudit);
    }
}
