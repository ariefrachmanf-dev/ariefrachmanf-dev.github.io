{{-- Ringkasan klinis awal tahap 02, hanya-baca untuk dokter tahap 05 --}}
<div class="verif-langkah"><span class="verif-num" aria-hidden="true">02</span>
    <div class="verif-head"><h3>Tahap 02 · Petugas klinis — Pencatatan gejala (hanya-baca)</h3>
    <p class="sub">Keluhan, riwayat, alergi, dan tanda vital. Diubah hanya oleh petugas klinis di tahap 02.</p></div></div>
<div class="verif-body">
<table class="role-table">
    <tr><td>Keluhan utama</td><td>{{ $klinis['keluhan_utama'] ?: '—' }}@if($klinis['durasi_keluhan']) · {{ $klinis['durasi_keluhan'] }}@endif</td></tr>
    <tr><td>Gejala penyerta</td><td>{{ $klinis['gejala_penyerta'] ?: '—' }}</td></tr>
    <tr><td>Riwayat singkat</td><td>{{ $klinis['riwayat_singkat'] ?: '—' }}</td></tr>
    <tr><td>Riwayat dahulu / komorbid</td><td>{{ $klinis['riwayat_dahulu_komorbid'] ?: '—' }}</td></tr>
    <tr><td>Alergi obat</td><td>{{ $klinis['alergi_obat'] ?: '—' }}</td></tr>
    <tr><td>Kelompok umur</td><td>{{ $klinis['kelompok_umur'] }}@if($hasilKlinis['anak']) · tarikan dinding dada: {{ $klinis['tarikan_dinding_dada'] ?: 'belum dinilai' }}@endif</td></tr>
    <tr><td>Tanda vital</td><td>Suhu {{ $klinis['suhu'] ?: '—' }} °C · Nadi {{ $klinis['nadi'] ?: '—' }}/menit · Napas {{ $klinis['frekuensi_napas'] ?: '—' }}/menit · TD {{ $klinis['td_sistolik'] ?: '—' }}/{{ $klinis['td_diastolik'] ?: '—' }} mmHg · SpO2 {{ $klinis['spo2'] ?: '—' }}% · {{ $klinis['kesadaran'] ?: 'kesadaran belum dinilai' }}</td></tr>
</table>
@foreach ($hasilKlinis['peringatan'] as $peringatan)
    <div class="notice warn" style="margin-top:12px"><strong>{{ $peringatan }}</strong></div>
@endforeach
</div>
