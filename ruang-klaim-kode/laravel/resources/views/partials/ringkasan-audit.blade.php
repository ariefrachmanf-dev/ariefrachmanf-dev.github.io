{{-- Audit log dan umpan balik tahap 10, hanya-baca + audit trail hash-chain 01-10 --}}
@php $hanyaTrail = $hanyaTrail ?? false; @endphp
<div class="verif-langkah"><span class="verif-num" aria-hidden="true">10</span>
    <div class="verif-head"><h3>{{ $hanyaTrail ? 'Audit trail tahap 01–10 (hanya-baca)' : 'Tahap 10 · Petugas berwenang — Audit & umpan balik (hanya-baca)' }}</h3>
    <p class="sub">{{ $hanyaTrail ? 'Rantai catatan sepuluh tahap berkas ini. Hasil BPJS simulasi dan status aturan ada pada isian Anda di atas, tidak diulang di sini.' : 'Hasil verifikasi BPJS simulasi, status aturan, status akhir berkas, dan audit trail-nya.' }}</p></div></div>
<div class="verif-body">
@unless ($hanyaTrail)
<table class="role-table">
    <tr><td>Hasil BPJS simulasi</td><td>{{ $audit['hasil_bpjs'] ?: '—' }}</td></tr>
    <tr><td>Alasan hasil</td><td>{{ $audit['alasan_hasil'] ?: '—' }}</td></tr>
    <tr><td>Tindak lanjut</td><td>{{ $audit['tindak_lanjut'] ?: '—' }}</td></tr>
    <tr><td>Status aturan</td><td>{{ $audit['status_aturan'] ?: '—' }}</td></tr>
    <tr><td>Catatan usulan aturan</td><td>{{ $audit['catatan_aturan'] ?: '—' }}</td></tr>
    <tr><td>Status akhir berkas</td><td><strong>{{ $hasilAudit['status_akhir'] }}</strong></td></tr>
</table>
@if (! $hasilAudit['lengkap'])
    <div class="notice warn" style="margin-top:12px"><strong>⚠ Audit dan umpan balik tahap 10 belum lengkap:</strong> {{ implode(' ', $hasilAudit['alasan']) }}</div>
@endif
@endunless
<h4 style="margin:16px 0 8px">Audit trail hash-chain (SHA-256) tahap 01–10</h4>
<p class="sub">Tiap entri mengikat hash entri sebelumnya; mengubah isi di tengah rantai mengubah hash sesudahnya. Rantai demo dihitung dari data berkas ini, bukan catatan server produksi.</p>
<div class="row-list">
@foreach ($auditTrail as $entri)
    <div class="row-item">
        <span><strong>Tahap {{ $entri['no'] }} · {{ $entri['judul'] }}</strong>
        <small>{{ $entri['detail'] }} Hash {{ substr($entri['hash'], 0, 16) }}… · prev {{ substr($entri['prev'], 0, 16) }}…</small></span>
        <span class="badge ok">✓ Tercatat</span>
    </div>
@endforeach
</div>
</div>
