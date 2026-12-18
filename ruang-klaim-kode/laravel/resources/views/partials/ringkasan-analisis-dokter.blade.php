{{-- Analisis dokter tahap 05, hanya-baca untuk verifikator tahap 06 --}}
<div class="verif-langkah"><span class="verif-num" aria-hidden="true">05</span>
    <div class="verif-head"><h3>Tahap 05 · Dokter pemeriksa — Analisis &amp; diagnosis (hanya-baca)</h3>
    <p class="sub">Diagnosis, terapi, tindakan, dan tindak lanjut dari dokter pemeriksa.</p></div></div>
<div class="verif-body">
<table class="role-table">
    <tr><td>Analisis dokter</td><td>{{ $analisis['analisis_dokter'] ?: '—' }}</td></tr>
    <tr><td>Diagnosis utama</td><td>{{ $analisis['diagnosis_utama'] ?: '—' }}</td></tr>
    <tr><td>Diagnosis sekunder</td><td>{{ $analisis['diagnosis_sekunder'] ?: '—' }}</td></tr>
    <tr><td>Terapi</td><td>{{ $analisis['terapi'] ?: '—' }}</td></tr>
    <tr><td>Tindakan</td><td>{{ $analisis['tindakan'] ?: '—' }}</td></tr>
    <tr><td>Rencana tindak lanjut</td><td>{{ $analisis['tindak_lanjut'] ?: '—' }}</td></tr>
    <tr><td>Sikap atas usulan kode AI demo</td><td>{{ $analisis['sikap_usulan'] ?: '—' }}</td></tr>
</table>
@if (!empty($rujukLabUlang))
<div class="notice warn" style="margin-top:12px"><strong>⚠ Rujuk lab (ulang) dari tahap 05 — penyakit memburuk</strong>
    <p>Dokter mengarahkan berkas ke laboratorium dulu sebelum ringkasan tahap 06{{ ($rujukLabUlang['jumlah'] ?? 1) > 1 ? ' (rujukan ke-'.$rujukLabUlang['jumlah'].')' : '' }}. Alasan memburuk: {{ $rujukLabUlang['alasan_memburuk'] }}<br>
    Order: {{ implode(', ', $rujukLabUlang['daftar'] ?? []) }} · Prioritas {{ $rujukLabUlang['prioritas_rujuk'] ?? '—' }}<br>
    Indikasi: {{ $rujukLabUlang['indikasi_rujuk'] ?? '—' }}</p></div>
@endif
<div class="notice warn" style="margin-top:12px">
    <strong>Usulan kode AI demo dari tahap 05</strong> <span class="badge warn">DEMO — BUKAN KODE FINAL</span>
    <p>Pencocokan kata kunci diagnosis/tindakan ke kamus demo kecil, bukan kode klaim. Koder yang memeriksa bukti dan mengunci kode di tahap 07.</p>
    @if ($hasilAnalisis['usulan'] !== [])
    <div style="overflow-x:auto;margin-top:10px">
    <table class="role-table">
        <thead><tr><th>Usulan kode</th><th>Nama (kamus demo)</th><th>Jenis</th><th>Dasar usulan</th></tr></thead>
        <tbody>
        @foreach ($hasilAnalisis['usulan'] as $u)
            <tr><td><strong>{{ $u['kode'] }}</strong></td><td>{{ $u['nama'] }}</td><td>{{ $u['jenis'] }}</td><td>{{ $u['dasar'] }}</td></tr>
        @endforeach
        </tbody>
    </table>
    </div>
    @else
    <p style="margin-top:8px"><strong>HATI-HATI:</strong> tidak ada kata kunci diagnosis/tindakan yang cocok dengan kamus demo. Bukan berarti diagnosis salah — koder menilai dari resume dan kamus resmi.</p>
    @endif
</div>
@if (! $hasilAnalisis['lengkap'])
    <div class="notice warn" style="margin-top:12px"><strong>⚠ Analisis dokter tahap 05 belum lengkap:</strong> {{ implode(' ', $hasilAnalisis['alasan']) }}</div>
@endif
</div>
