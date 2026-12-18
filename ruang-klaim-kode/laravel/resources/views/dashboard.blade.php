@extends('layouts.portal')

@section('title', 'Dashboard klaim')
@section('crumb', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">RUANG KERJA {{ strtoupper($demoUser['role_label'] ?? 'Verifikator klaim') }}</p>
        <h1>Dashboard klaim</h1>
        <p>{{ ($isAdmin ?? false) ? 'Anda membuka berkas baru di tahap 01; administrasi tidak punya antrean masuk.' : 'Pekerjaan Anda: '.($demoUser['stage_label'] ?? '').'. Berkas peran lain tidak ditampilkan di sini.' }}</p>
    </div>
</div>

@if (($isAdmin ?? false) || count($cases))
<section class="hero-banner">
    <div class="left">
        <span class="ic-box">@include('partials.icon', ['name' => 'doc', 'size' => 21])</span>
        <div>
            @if ($isAdmin ?? false)
            <small>MULAI DARI SINI</small>
            <h2>Verifikasi pasien baru</h2>
            <p>Isi data pasien, unggah foto dokumen, periksa kepesertaan, lalu serahkan berkasnya ke petugas klinis (tahap 02). Berkas yang sama berjalan estafet sepuluh tahap sampai audit dan umpan balik.</p>
            @else
            <small>MULAI DARI SINI</small>
            <h2>{{ count($cases) }} berkas menunggu Anda</h2>
            <p>Buka berkas pertama, atau pilih baris lain pada daftar antrean di bawah. Sesudah diserahkan, berkas berpindah ke antrean peran berikutnya.</p>
            @endif
        </div>
    </div>
    @if ($isAdmin ?? false)
    <a class="btn btn-mint" href="{{ route('stages.show', 'verifikasi-pasien') }}">
        Mulai verifikasi pasien baru @include('partials.icon', ['name' => 'arrow', 'size' => 16])
    </a>
    @elseif (count($cases))
    <a class="btn btn-mint" href="{{ route('stages.show', $cases[0]['slug']) }}">
        Buka berkas pertama @include('partials.icon', ['name' => 'arrow', 'size' => 16])
    </a>
    @endif
</section>
@endif

<p class="eyebrow" style="margin-bottom:10px">RINGKASAN PEKERJAAN SAYA — {{ strtoupper($demoUser['role_label'] ?? '') }}</p>
<section class="stat-grid">
    @foreach ($stats as $stat)
        <article class="stat-card">
            <span class="ic">@include('partials.icon', ['name' => $stat['icon'], 'size' => 20])</span>
            <span>
                <strong>{{ $stat['value'] }}</strong>
                <small>{{ $stat['label'] }}</small>
            </span>
        </article>
    @endforeach
</section>

@unless ($isAdmin ?? false)
<section class="card">
    <div class="section-head" style="margin-bottom:14px">
        <div>
            <h3 style="font-size:19px">Antrean saya — berkas menunggu tindakan Anda</h3>
            <p class="sub" style="margin:2px 0 0">Klik satu baris untuk membuka tahapnya. Urutan baris = urutan pengerjaan.</p>
        </div>
        <span class="badge grey">DATA SIMULASI</span>
    </div>
    @if (count($cases))
    <table class="cases">
        <thead>
            <tr><th>Berkas</th><th>Pasien</th><th>Tahap saat ini</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach ($cases as $case)
                <tr onclick="window.location='{{ route('stages.show', $case['slug']) }}'" style="cursor:pointer" title="Klik untuk masuk ke tahap ini">
                    <td class="id"><a href="{{ route('stages.show', $case['slug']) }}">{{ $case['id'] }}</a>@if (!empty($berkasAktif) && $case['id'] === $berkasAktif) <span class="badge ok">BERKAS AKTIF</span>@endif</td>
                    <td>{{ $case['patient'] }}</td>
                    <td>{{ \App\Support\DemoData::stage($case['slug'])['sidebar'] ?? $case['slug'] }}</td>
                    <td><span class="badge {{ $case['tone'] }}">{{ $case['status'] }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p><strong>Antrean kosong.</strong> Tidak ada berkas menunggu {{ $demoUser['role_label'] ?? 'Anda' }} saat ini; berkas baru muncul di sini sesudah diserahkan peran sebelumnya. Pekerjaan yang sudah selesai ada pada histori di bawah.</p>
    @endif
</section>
@endunless

@include('partials.histori-saya')
@endsection
