{{-- Pencocokan regulasi tahap 07, hanya-baca untuk konfirmasi manusia tahap 08 --}}
<div class="verif-langkah"><span class="verif-num" aria-hidden="true">07</span>
    <div class="verif-head"><h3>Tahap 07 · Koder &amp; verifikator — Pencocokan regulasi (hanya-baca)</h3>
    <p class="sub">Kode terkunci koder, gerbang mesin aturan, grouping, dan keputusan verifikator, hanya-baca. Hasil: AMAN = Ditanggung, HATI-HATI = Bersyarat, BERHENTI = Tidak ditanggung.</p></div></div>
<div class="verif-body">
<table class="role-table">
    <tr><td>Kode diagnosis utama</td><td>{{ $regulasi['kode_utama'] ?: '—' }}</td></tr>
    <tr><td>Kode diagnosis sekunder</td><td>{{ $regulasi['kode_sekunder'] ?: '—' }}</td></tr>
    <tr><td>Kode tindakan</td><td>{{ $regulasi['kode_tindakan'] ?: '— (tanpa tindakan prosedural)' }}</td></tr>
    <tr><td>Mode grouping</td><td>{{ $regulasi['mode_grouping'] ?: '—' }}</td></tr>
    <tr><td>Gerbang mesin aturan</td><td>{{ $hasilRegulasi['status'] }} ({{ \App\Support\PencocokanRegulasi::istilah($hasilRegulasi['status']) }})</td></tr>
    <tr><td>Keputusan koder</td><td>{{ $regulasi['keputusan_koder'] ?: '—' }}</td></tr>
    <tr><td>Keputusan verifikator</td><td>{{ $regulasi['keputusan_verifikator'] ?: '—' }}</td></tr>
</table>
@if (! $hasilRegulasi['lengkap'])
    <div class="notice warn" style="margin-top:12px"><strong>⚠ Pencocokan regulasi tahap 07 belum lengkap:</strong> {{ implode(' ', $hasilRegulasi['alasan']) }}</div>
@endif
</div>
