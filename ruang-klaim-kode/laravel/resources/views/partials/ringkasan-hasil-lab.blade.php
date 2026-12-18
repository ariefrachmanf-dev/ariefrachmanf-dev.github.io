{{-- Hasil laboratorium tahap 04, hanya-baca untuk dokter tahap 05 --}}
@if ($hasilHasilLab['params'] !== [])
    <div class="verif-langkah"><span class="verif-num" aria-hidden="true">04</span>
        <div class="verif-head"><h3>Tahap 04 · Petugas laboratorium — Hasil laboratorium (hanya-baca)</h3>
        <p class="sub">Hasil terstruktur dari petugas laboratorium, hanya-baca. Nilai rujukan contoh demo — rujukan resmi mengikuti laboratorium fasilitas.</p></div></div>
    <div class="verif-body">
    <table class="role-table">
        <tr><td>Nomor laporan</td><td>{{ $hasilLab['nomor_laporan'] ?: '—' }}</td></tr>
        <tr><td>Tanggal hasil</td><td>{{ $hasilLab['tanggal_hasil'] ?: '—' }}</td></tr>
        <tr><td>Petugas laboratorium</td><td>{{ $hasilLab['petugas_lab'] ?: '—' }}</td></tr>
        <tr><td>Pengesahan</td><td>{{ $hasilLab['pengesahan'] ?: '—' }}</td></tr>
        <tr><td>Lampiran laporan</td><td>{{ $hasilLab['lampiran'] ?: '—' }}</td></tr>
    </table>
    @if ($hasilHasilLab['kritis'] !== [])
        <div class="notice warn" style="margin-top:12px"><strong>🚨 Nilai KRITIS: {{ implode(', ', $hasilHasilLab['kritis']) }}{{ $hasilLab['kritis_dilaporkan'] !== '' ? ' — sudah dilaporkan: '.$hasilLab['kritis_dilaporkan'] : ' — BELUM dicatat dilaporkan ke dokter.' }}</strong></div>
    @endif
    @if ($hasilHasilLab['abnormal'] !== [])
        <div class="notice warn" style="margin-top:12px"><strong>⚠ Di luar nilai rujukan: {{ implode(', ', $hasilHasilLab['abnormal']) }}.</strong></div>
    @endif
    <div style="overflow-x:auto;margin-top:14px">
    <table class="role-table">
        <thead><tr><th>Parameter</th><th>Hasil</th><th>Nilai rujukan</th><th>Flag</th></tr></thead>
        <tbody>
        @foreach ($hasilHasilLab['params'] as $pr)
            @php $flag = \App\Support\HasilLab::flag($pr, $hasilLab['hasil'][$pr['kunci']] ?? ''); @endphp
            <tr @if($flag['flag'] === 'kritis') class="baris-kritis" @endif>
                <td>{{ $pr['nama'] }}</td>
                <td>{{ ($hasilLab['hasil'][$pr['kunci']] ?? '') !== '' ? $hasilLab['hasil'][$pr['kunci']] : '—' }}{{ $pr['satuan'] !== '' ? ' '.$pr['satuan'] : '' }}</td>
                <td>{{ \App\Support\HasilLab::rujukan($pr) }}</td>
                <td><span class="flag-lab flag-{{ $flag['flag'] }}">{{ $flag['label'] }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    @if ($hasilLab['catatan_hasil'] !== '')
        <p class="sub" style="margin-top:10px">Catatan laboratorium: {{ $hasilLab['catatan_hasil'] }}</p>
    @endif
    </div>
@endif
