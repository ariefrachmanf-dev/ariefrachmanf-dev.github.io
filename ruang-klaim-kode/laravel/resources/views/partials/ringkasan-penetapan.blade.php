{{-- Penetapan dan pengajuan klaim tahap 09, hanya-baca --}}
<div class="verif-langkah"><span class="verif-num" aria-hidden="true">09</span>
    <div class="verif-head"><h3>Tahap 09 · Petugas berwenang — Penetapan &amp; pengajuan simulasi (hanya-baca)</h3>
    <p class="sub">Keputusan penetapan dan catatan pengajuan manusia lewat e-Klaim simulasi (belum VClaim/e-Klaim sungguhan).</p></div></div>
<div class="verif-body">
<table class="role-table">
    <tr><td>Nomor SEP (tahap 01)</td><td>{{ $nomorSep !== '' ? $nomorSep : '— belum ada di sesi tahap 01' }}</td></tr>
    <tr><td>Grouping final (tahap 07)</td><td>{{ $regulasi['mode_grouping'] ?: '—' }} · kode utama {{ $regulasi['kode_utama'] ?: '—' }}</td></tr>
    <tr><td>Keputusan penetapan</td><td>{{ $penetapan['keputusan_penetapan'] ?: '—' }}</td></tr>
    <tr><td>Catatan penetapan</td><td>{{ $penetapan['catatan_penetapan'] ?: '—' }}</td></tr>
    <tr><td>Pengajuan manusia</td><td>{{ $penetapan['konfirmasi_ajukan'] ?: '—' }}</td></tr>
    <tr><td>Status tahap 09</td><td><strong>{{ $hasilPenetapan['status'] }}</strong></td></tr>
</table>
@if (! $hasilPenetapan['lengkap'])
    <div class="notice warn" style="margin-top:12px"><strong>⚠ Penetapan tahap 09 belum lengkap:</strong> {{ implode(' ', $hasilPenetapan['alasan']) }}</div>
@endif
</div>
