{{-- Histori pekerjaan saya: tampil di dashboard utama akun yang login --}}
@php
    $historiSaya = $historiSaya ?? [];
    $formatWaktu = function ($waktu) {
        $t = strtotime((string) $waktu);
        if ($t === false) {
            return '—';
        }
        $bln = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return date('j', $t).' '.$bln[(int) date('n', $t)].' '.date('Y H.i', $t).' WIB';
    };
@endphp
<section class="card histori" aria-label="Histori pekerjaan saya" style="margin-top:22px">
    <p class="eyebrow">SUDAH SELESAI &amp; DISERAHKAN</p>
    <h3>Histori pekerjaan saya — {{ $demoUser['role_label'] ?? '' }}</h3>
    <p class="sub">Tahap yang sudah Anda ({{ $demoUser['name'] ?? '' }}) selesaikan dan serahkan. Berkas yang masih menunggu ada di antrean di atas, bukan di sini.</p>
    @if (count($historiSaya))
    <div class="histori-wrap">
        <table>
            <thead>
                <tr><th>Berkas</th><th>Pasien</th><th>Tahap yang dikerjakan</th><th>Waktu selesai</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach (array_reverse($historiSaya) as $catatan)
                    <tr>
                        <td><strong>{{ $catatan['berkas'] }}</strong></td>
                        <td>{{ $catatan['pasien'] }}</td>
                        <td>{{ $catatan['tahap'] }}</td>
                        <td>{{ $formatWaktu($catatan['waktu']) }}</td>
                        <td><span class="badge ok">{{ $catatan['status'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p>Belum ada pekerjaan yang tercatat untuk akun ini. Selesaikan satu tahap, lalu historinya muncul di sini.</p>
    @endif
</section>
