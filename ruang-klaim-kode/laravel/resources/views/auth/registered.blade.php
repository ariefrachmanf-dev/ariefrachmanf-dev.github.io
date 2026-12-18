@extends('layouts.guest')

@section('title', 'Pendaftaran tercatat · Medical Go')

@section('content')
<div class="login-split">
    @include('partials.auth-aside', [
        'asideTitle' => 'Satu portal. Satu alur klaim.',
        'asideSub' => 'Kelola berkas pasien, tinjau kecocokan regulasi, dan siapkan pengajuan klaim BPJS.',
    ])

    <main class="login-main">
        <div class="login-box">
            <a class="back" href="{{ route('landing') }}">← Kembali ke beranda</a>
            <p style="margin-top:22px"><span class="badge warn">MENUNGGU TINJAUAN · SIMULASI</span></p>
            <h2>Pendaftaran tercatat</h2>
            <p class="sub">Dalam simulasi, permintaan akses rumah sakit telah dicatat. Pada layanan resmi, admin akan meninjau permintaan sebelum akun dapat digunakan.</p>

            <a class="btn btn-teal btn-block" href="{{ route('login') }}">
                Kembali ke halaman masuk @include('partials.icon', ['name' => 'arrow', 'size' => 17])
            </a>
        </div>
    </main>
</div>
@endsection
