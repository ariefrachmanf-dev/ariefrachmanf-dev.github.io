@extends('layouts.portal')

@section('title', 'Profil rumah sakit')
@section('crumb', 'Profil')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">PENGATURAN AKUN</p>
        <h1>Profil rumah sakit</h1>
        <p>Akun Anda, fasilitas contoh, dan tahap yang terbuka untuk peran Anda. Halaman ini hanya-baca.</p>
    </div>
</div>

<section class="hero-banner">
    <div class="left">
        <span class="ic-box">@include('partials.icon', ['name' => 'building', 'size' => 21])</span>
        <div>
            <h2>RS Tunas Sehat</h2>
            <p>Fasilitas contoh · MG-RS-0062</p>
        </div>
    </div>
    <span class="badge dark">AKUN DEMO</span>
</section>

<div class="stage-layout">
    <section class="card">
        <h3>Akun petugas</h3>
        <table class="role-table">
            <tr><td>Nama lengkap</td><td>{{ $demoUser['name'] ?? 'Rani Putri' }}</td></tr>
            <tr><td>Email akun</td><td>{{ $demoUser['email'] ?? 'verifikator@contoh.invalid' }}</td></tr>
            <tr><td>Peran</td><td>{{ $demoUser['role_label'] ?? 'Verifikator klaim' }}</td></tr>
            <tr><td>Tahap alur</td><td>{{ $demoUser['stage_label'] ?? 'Tahap 06 & 07' }}</td></tr>
            <tr><td>Status akun</td><td>Aktif · simulasi</td></tr>
        </table>
    </section>

    <section class="card">
        <h3>Informasi fasilitas (contoh demo)</h3>
        <table class="role-table">
            <tr><td>Nama fasilitas</td><td>RS Tunas Sehat</td></tr>
            <tr><td>Kode fasilitas</td><td>MG-RS-0062</td></tr>
            <tr><td>Kontak admin</td><td>admin@contoh.invalid</td></tr>
            <tr><td>Alamat fasilitas</td><td>Belum dicantumkan</td></tr>
        </table>
    </section>
</div>

<section class="card" style="margin-top:18px">
    <h3>Hak akses Anda — {{ $demoUser['role_label'] ?? 'Verifikator klaim' }}</h3>
    <p class="sub">{{ $demoUser['access'] ?? 'Meninjau berkas sesuai peran pada alur klaim.' }}</p>
    <p class="sub" style="margin-bottom:0"><strong>Tahap yang terbuka untuk Anda:</strong>
        {{ collect(\App\Support\DemoData::ownStages($demoUser ?? null))->map(fn ($s) => $s['number'].' '.$s['sidebar'])->implode(', ') }}.
</p>
</section>

<p style="margin-top:22px">
    <a class="btn btn-teal" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
</p>
@endsection
