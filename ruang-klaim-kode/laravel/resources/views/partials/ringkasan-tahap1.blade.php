{{-- Ringkasan data tahap 01, hanya-baca, tampil di tahap 02 dan berikutnya --}}
@php
    $modeDok = $dokumen['mode_dokumen'] ?? 'lengkap';
    $modeLabel = $modeDok === 'umum'
        ? 'Tidak ada BPJS — pasien umum / mandiri'
        : ($modeDok === 'ktp' ? 'KTP saja (nomor kartu dicari dari NIK)' : 'KTP + kartu BPJS');
    $samarkan = function ($v) {
        $d = preg_replace('/\D/', '', (string) $v);
        return strlen($d) > 4 ? substr($d, 0, 4).'••••'.substr($d, -2) : '••••';
    };
    $tunggakan = ($kepesertaan['tunggakan'] ?? '-')
        .(((int) ($kepesertaan['tunggakan_bulan'] ?? 0)) > 0 ? ' ('.$kepesertaan['tunggakan_bulan'].' bulan)' : '');
    $rujukan = ($kepesertaan['status_rujukan'] ?? '-')
        .(!empty($kepesertaan['nomor_rujukan']) ? ' · '.$kepesertaan['nomor_rujukan'] : '')
        .(!empty($kepesertaan['asal_rujukan']) ? ' · dari '.$kepesertaan['asal_rujukan'] : '');
    $sep = ($kepesertaan['status_sep'] ?? '-')
        .(!empty($kepesertaan['nomor_sep']) ? ' · '.$kepesertaan['nomor_sep'] : '');
    $baris = [
        ['Pasien', $pasien['nama_lengkap'] ?? '-'],
        ['Tanggal lahir', $pasien['tanggal_lahir'] ?? '-'],
        ['Alamat', $pasien['alamat'] ?? '-'],
        ['NIK', $samarkan($pasien['nik'] ?? '')],
        ['Nomor kartu BPJS', $modeDok === 'umum' ? '— (pasien umum)' : (!empty($pasien['nomor_kartu']) ? $samarkan($pasien['nomor_kartu']) : 'Dicari dari NIK')],
        ['Dokumen yang dibawa', $modeLabel],
        ['Faskes', trim(($pasien['faskes_tingkat'] ?? '').(!empty($pasien['nama_faskes']) ? ' · '.$pasien['nama_faskes'] : ''))],
        ['Tanggal kunjungan', $pasien['tanggal_kunjungan'] ?? '-'],
        ['Status kepesertaan', $modeDok === 'umum' ? 'Umum / non-BPJS' : ($kepesertaan['status_kepesertaan'] ?? '-')],
        ['Tunggakan', $modeDok === 'umum' ? '—' : $tunggakan],
        ['Kelas rawat', $kepesertaan['kelas_rawat'] ?? '-'],
        ['Rujukan', $modeDok === 'umum' ? '— (pasien umum)' : $rujukan],
        ['SEP', $modeDok === 'umum' ? '— (pasien umum)' : $sep],
        ['Poli / unit tujuan', $kepesertaan['poli_tujuan'] ?? '-'],
        ['Keluhan awal', $kepesertaan['keluhan_awal'] ?? '-'],
    ];
@endphp
<details class="ringkasan-tahap1" aria-label="Ringkasan data tahap 01">
    <summary style="cursor:pointer"><strong>Tahap 01 · Petugas administrasi — Pasien &amp; kepesertaan (hanya-baca)</strong>
    <span class="sub">— {{ $pasien['nama_lengkap'] ?? '—' }} · SEP {{ $sep }} · {{ $kepesertaan['poli_tujuan'] ?? '—' }}. Klik untuk rincian; diubah hanya di tahap 01.</span></summary>
    <dl class="kv">
        @foreach ($baris as [$label, $nilai])
            <div><dt>{{ $label }}</dt><dd>{{ $nilai }}</dd></div>
        @endforeach
    </dl>
</details>
