{{-- Order / keputusan lab tahap 03, hanya-baca untuk tahap 04 dan jalur tanpa lab --}}
@if (!empty($rujukLabUlang))
    <div class="notice warn" style="margin-bottom:14px"><strong>⚠ Rujuk lab (ulang) dari tahap 05 — penyakit memburuk</strong>
        <p>Dokter mengarahkan berkas ke laboratorium dulu sebelum ringkasan tahap 06{{ ($rujukLabUlang['jumlah'] ?? 1) > 1 ? ' (rujukan ke-'.$rujukLabUlang['jumlah'].')' : '' }}. Alasan memburuk: {{ $rujukLabUlang['alasan_memburuk'] }}<br>
        Order: {{ implode(', ', $rujukLabUlang['daftar'] ?? []) }} · Prioritas {{ $rujukLabUlang['prioritas_rujuk'] ?? '—' }}<br>
        Indikasi: {{ $rujukLabUlang['indikasi_rujuk'] ?? '—' }}</p></div>
@endif
@if (! $hasilKeputusanLab['lengkap'])
    <div class="notice warn"><strong>Keputusan lab tahap 03 belum lengkap</strong>
        <p>{{ implode(' ', $hasilKeputusanLab['alasan']) }}</p></div>
@elseif ($hasilKeputusanLab['perlu'])
    <div class="verif-langkah"><span class="verif-num" aria-hidden="true">03</span>
        <div class="verif-head"><h3>Tahap 03 · Dokter pemeriksa — Order pemeriksaan lab (hanya-baca)</h3>
        <p class="sub">Pemeriksaan yang diminta dokter. Hasilnya diisi petugas laboratorium pada pekerjaan tahap ini.</p></div></div>
    <div class="verif-body">
    <table class="role-table">
        <tr><td>Diagnosis kerja</td><td>{{ $keputusanLab['diagnosis_kerja'] }}</td></tr>
        <tr><td>Pemeriksaan diminta</td><td>{{ implode(', ', $hasilKeputusanLab['daftar']) }}</td></tr>
        <tr><td>Indikasi</td><td>{{ $keputusanLab['indikasi_lab'] }}</td></tr>
        <tr><td>Prioritas</td><td>{{ $keputusanLab['prioritas_lab'] }}</td></tr>
        <tr><td>Persiapan</td><td>{{ $keputusanLab['persiapan_lab'] ?: '—' }}</td></tr>
        <tr><td>Catatan untuk lab</td><td>{{ $keputusanLab['catatan_lab'] ?: '—' }}</td></tr>
    </table>
    </div>
@else
    <div class="verif-langkah"><span class="verif-num" aria-hidden="true">03</span>
        <div class="verif-head"><h3>Tahap 03 · Dokter pemeriksa — Keputusan tanpa lab (hanya-baca)</h3>
        <p class="sub">Alasan lab dilewati dan rencana pemantauannya. Karena itu berkas ini tidak memuat hasil lab.</p></div></div>
    <div class="verif-body">
    <table class="role-table">
        <tr><td>Diagnosis kerja</td><td>{{ $keputusanLab['diagnosis_kerja'] }}</td></tr>
        <tr><td>Alasan tanpa lab</td><td>{{ $keputusanLab['alasan_tanpa_lab'] }}</td></tr>
        <tr><td>Rencana pemantauan</td><td>{{ $keputusanLab['rencana_pemantauan'] }}</td></tr>
        <tr><td>Tanda bahaya segera kembali</td><td>{{ $keputusanLab['tanda_bahaya_kembali'] }}</td></tr>
    </table>
    </div>
@endif
