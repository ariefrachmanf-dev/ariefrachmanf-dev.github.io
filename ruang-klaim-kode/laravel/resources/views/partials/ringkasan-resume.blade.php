{{-- Resume verifikator tahap 06, hanya-baca untuk pencocokan regulasi tahap 07 --}}
@php
    $buktiResume = $hasilResume['bukti'];
    $okResume = count(array_filter($buktiResume['items'], fn ($i) => $i['status'] === 'ok'));
@endphp
<div class="verif-langkah"><span class="verif-num" aria-hidden="true">06</span>
    <div class="verif-head"><h3>Tahap 06 · Verifikator klaim — Ringkasan klasifikasi / resume (hanya-baca)</h3>
    <p class="sub">Resume = ringkasan terstruktur tahap 01–05 beserta keputusan kelengkapan buktinya.</p></div></div>
<div class="verif-body">
<table class="role-table">
    <tr><td>Keputusan kelengkapan</td><td>{{ $resume['keputusan_resume'] ?: '—' }}</td></tr>
    <tr><td>Ringkasan kasus</td><td>{{ $resume['ringkasan_kasus'] ?: '—' }}</td></tr>
    <tr><td>Catatan kekurangan / perhatian</td><td>{{ $resume['catatan_kekurangan'] ?: '—' }}</td></tr>
    <tr><td>Bukti tahap 01–05</td><td>{{ $okResume }} dari {{ count($buktiResume['items']) }} pemeriksaan lengkap@if($buktiResume['perhatian'] > 0), {{ $buktiResume['perhatian'] }} catatan perhatian@endif</td></tr>
</table>
@if (! $hasilResume['lengkap'])
    <div class="notice warn" style="margin-top:12px"><strong>⚠ Resume tahap 06 belum lengkap:</strong> {{ implode(' ', $hasilResume['alasan']) }}</div>
@endif
</div>
