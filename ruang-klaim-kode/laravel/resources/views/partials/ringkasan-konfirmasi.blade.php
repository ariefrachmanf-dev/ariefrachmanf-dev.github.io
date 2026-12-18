{{-- Konfirmasi manusia tahap 08, hanya-baca --}}
<div class="verif-langkah"><span class="verif-num" aria-hidden="true">08</span>
    <div class="verif-head"><h3>Tahap 08 · Verifikator klaim — Konfirmasi manusia (hanya-baca)</h3>
    <p class="sub">Konfirmasi internal koder/verifikator sebelum pasien diberi tahu, dan catatan penyampaian oleh admin/dokter.</p></div></div>
<div class="verif-body">
<table class="role-table">
    <tr><td>Keputusan konfirmasi</td><td>{{ $konfirmasi['keputusan_konfirmasi'] ?: '—' }}</td></tr>
    <tr><td>Catatan konfirmasi</td><td>{{ $konfirmasi['catatan_konfirmasi'] ?: '—' }}</td></tr>
    <tr><td>Penyampai ke pasien/keluarga</td><td>{{ $konfirmasi['penyampai'] ?: '—' }}</td></tr>
    <tr><td>Penyampaian</td><td>{{ $konfirmasi['penyampaian'] ?: '—' }}</td></tr>
    <tr><td>Status tahap 08</td><td><strong>{{ $hasilKonfirmasi['status'] }}</strong></td></tr>
</table>
@if (! $hasilKonfirmasi['lengkap'])
    <div class="notice warn" style="margin-top:12px"><strong>⚠ Konfirmasi manusia tahap 08 belum lengkap:</strong> {{ implode(' ', $hasilKonfirmasi['alasan']) }}</div>
@endif
</div>
