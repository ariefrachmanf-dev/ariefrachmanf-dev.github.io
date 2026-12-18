@extends('layouts.guest')

@section('title', 'Medical Go — Portal verifikasi klaim BPJS')

@section('content')
<header class="landing-nav">
    <a class="logo" href="{{ route('landing') }}"><span class="logo-mark">+</span> Medical Go</a>
    <nav>
        <a href="#cara-kerja">Cara kerja</a>
        <a href="#tanya-jawab">Tanya jawab</a>
        <a href="#hubungi-kami">Hubungi kami</a>
    </nav>
    <div class="actions">
        <a class="btn btn-soft" href="{{ route('register') }}">Daftar akun</a>
        <a class="btn btn-teal" href="{{ route('login') }}">Masuk</a>
    </div>
</header>

@if (session('status'))
    <div class="flash" style="margin:18px clamp(20px,5vw,72px) 0">{{ session('status') }}</div>
@endif

<section class="hero">
    <div>
        <span class="badge dark">@include('partials.icon', ['name' => 'shield', 'size' => 13]) PORTAL VERIFIKASI KLAIM BPJS</span>
        <h1>Kelola klaim BPJS di satu tempat.</h1>
        <p class="lead">Portal bagi tim rumah sakit untuk mencatat data pasien, meninjau berkas, dan menyiapkan klaim BPJS.</p>
        <div class="cta">
            <a class="btn btn-mint" href="{{ route('login') }}">Masuk ke portal</a>
            <a class="btn btn-ghost-light" href="#cara-kerja">Lihat alur 10 tahap</a>
        </div>
        <p class="note"><span class="tick">✓</span> Keputusan akhir tetap pada petugas berwenang.</p>
    </div>

    <div class="hero-card" aria-label="Contoh berkas simulasi">
        <div class="head">
            <div class="head-label">
                <span class="ic-box">@include('partials.icon', ['name' => 'doc', 'size' => 20])</span>
                <span>
                    <small>CONTOH STATUS BERKAS</small>
                    <strong>Berkas MG-0248</strong>
                </span>
            </div>
            <span class="badge dark">SIMULASI</span>
        </div>
        <div class="hero-row"><span>@include('partials.icon', ['name' => 'shield', 'size' => 17]) 01 · Verifikasi pasien</span><span>Terverifikasi</span></div>
        <div class="hero-row"><span>@include('partials.icon', ['name' => 'list', 'size' => 17]) 02 · Pencatatan gejala</span><span>Lengkap</span></div>
        <div class="hero-row"><span>@include('partials.icon', ['name' => 'flask', 'size' => 17]) 04 · Hasil laboratorium</span><span>Tersedia</span></div>
        <div class="hero-row active"><span>@include('partials.icon', ['name' => 'spark', 'size' => 17]) 07 · Pencocokan regulasi</span><span>Dalam tinjauan</span></div>
        <div class="foot"><span>ALUR KLAIM TERPADU</span><span>MEDICAL GO</span></div>
    </div>
</section>

<section class="section" id="cara-kerja">
    <p class="eyebrow">ALUR KERJA</p>
    <h2>Dari pasien hingga klaim.</h2>
    <p class="sub">Satu berkas berjalan estafet sepuluh tahap. Tiap kartu menyebut tahap dan peran yang mengerjakannya; AI hanya pendukung, keputusan akhir tetap pada petugas berwenang.</p>

    <div class="stage-grid">
        @foreach ($stages as $stage)
            <article class="stage-card">
                <div class="top">
                    <span class="ic">@include('partials.icon', ['name' => $stage['icon'], 'size' => 19])</span>
                    <span class="num">Tahap {{ $stage['number'] }}</span>
                </div>
                <h3>{{ $stage['title'] }}</h3>
                <p><strong>{{ $stage['owner'] }}.</strong> {{ $stage['landing_sub'] }}</p>
            </article>
        @endforeach
    </div>
</section>

<section class="section alt" id="tanya-jawab">
    <div class="faq-layout">
        <div>
            <p class="eyebrow">FAQ</p>
            <h2>Yang sering ditanyakan.</h2>
            <p class="sub">Kenali cara kerja portal sebelum mendaftarkan fasilitas Anda.</p>
        </div>
        <div>
            <div class="faq-item">
                <strong>Siapa yang dapat menggunakan Medical Go?</strong>
                <p>Petugas rumah sakit, dokter, dan tim administrasi klaim sesuai hak akses masing-masing.</p>
            </div>
            <div class="faq-item">
                <strong>Apakah pemeriksaan laboratorium selalu wajib?</strong>
                <p>Tidak. Dokter menentukan kebutuhannya dan mencatat alasan jika pemeriksaan dilewati.</p>
            </div>
            <div class="faq-item">
                <strong>Apakah AI menentukan kelas BPJS?</strong>
                <p>Tidak. AI membantu mencocokkan berkas dengan regulasi; hasilnya ditinjau oleh petugas berwenang.</p>
            </div>
            <div class="faq-item">
                <strong>Kapan klaim dapat diajukan?</strong>
                <p>Setelah hasil dikonfirmasi manusia internal, disampaikan admin/dokter ke pasien/keluarga, lalu petugas berwenang menetapkan dan mengajukan. Persetujuan klaim mengikuti proses BPJS.</p>
            </div>
        </div>
    </div>
</section>

<section class="section cta-band" id="hubungi-kami">
    <div>
        <p class="eyebrow">PENDAFTARAN &amp; KONTAK</p>
        <h2>Akses untuk rumah sakit</h2>
        <p class="sub">Isi formulir pendaftaran fasilitas (nama rumah sakit, penanggung jawab, email resmi) untuk meminta akses portal klaim BPJS.</p>
        <p style="margin-top:22px"><a class="btn btn-navy" href="{{ route('register') }}">Daftar akun</a></p>
    </div>
    <div class="contact-card">
        <strong>@include('partials.icon', ['name' => 'pin', 'size' => 19]) Kontak Medical Go</strong>
        <p>Alamat dan kontak resmi belum tersedia. Untuk sekarang, pendaftaran lewat formulir di samping.</p>
    </div>
</section>

<footer class="landing-footer">
    <a class="logo" href="{{ route('landing') }}"><span class="logo-mark">+</span> Medical Go</a>
    <span>© Medical Go · Portal verifikasi klaim rumah sakit</span>
    <a href="{{ route('landing') }}">Kembali ke atas ↑</a>
</footer>
@endsection
