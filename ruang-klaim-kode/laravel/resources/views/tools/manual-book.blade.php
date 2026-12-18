@extends('layouts.portal')

@section('title', 'Manual book')
@section('crumb', 'Manual book')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Ruang Klaim · Panduan Pengguna</p>
        <h1>Manual Book Medical Go</h1>
        <p>Panduan memakai portal verifikasi klaim, dari masuk sesuai peran hingga pengajuan tercatat. Versi demo 1.0 · 17 Desember 2026. Semua nama, nomor berkas, dan hasil adalah simulasi — jangan masukkan data pasien asli dan jangan unggah dokumen identitas asli. Portal demo tidak mengirim pengajuan ke BPJS.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('dashboard') }}">← Dashboard</a>
</div>

<div style="max-width:900px">
    <section class="card" style="margin-bottom:18px">
        <p class="eyebrow">CARA MEMBACA HALAMAN TAHAP</p>
        <h3>Bagian A rujukan, bagian B pekerjaan Anda</h3>
        <p class="sub" style="margin-bottom:0">Di tiap halaman tahap: <strong>A · Rujukan tahap sebelumnya</strong> hanya dibaca (kartunya menyebut tahap asal dan perannya, rincian tahap 01 bisa dilipat/dibuka), lalu <strong>B · Pekerjaan Anda di tahap ini</strong> berisi langkah bernomor milik peran Anda. Polanya selalu sama: klik <strong>Edit</strong>, isi/periksa, klik <strong>Simpan</strong> untuk mengunci sampai panel kelengkapan ✓ Lengkap, lalu tombol serah-terima di paling bawah. Istilah: <em>koder</em> = petugas yang mengunci kode ICD; <em>resume</em> = ringkasan klasifikasi tahap 06.</p>
    </section>
    <div class="field" style="margin-bottom:14px">
        <label for="manual-cari">Cari di manual book</label>
        <input class="input" id="manual-cari" type="search" data-manual-cari placeholder="Contoh: SEP, tanda vital, tinjauan manual, antrean">
        <p class="hint" data-manual-hasil role="status"></p>
    </div>
    @foreach (array_filter($sections, fn ($s) => ! in_array($s['title'], ['Sampul dan status produk', 'Daftar isi'], true)) as $section)
        <details class="manual" data-manual-bab {{ $loop->first ? 'open' : '' }}>
            <summary>{{ preg_replace('/^6\. (Tahap \d+)/', '$1', $section['title']) }}</summary>
            @if (!empty($section['body']))<p>{{ $section['body'] }}</p>@endif
            @if (!empty($section['steps']))<ol>@foreach ($section['steps'] as $step)<li>{{ $step }}</li>@endforeach</ol>@endif
        </details>
    @endforeach
</div>
@endsection
