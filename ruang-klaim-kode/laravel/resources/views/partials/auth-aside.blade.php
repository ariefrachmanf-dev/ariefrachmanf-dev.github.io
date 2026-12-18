{{-- Panel identitas kiri frame Masuk/Registrasi/Pendaftaran tercatat --}}
<aside class="login-aside">
    <a class="logo" href="{{ route('landing') }}" style="color:#fff">
        <span class="logo-mark">+</span> Medical Go
    </a>
    <div class="spacer"></div>
    <p class="eyebrow on-dark">PORTAL RUMAH SAKIT</p>
    <h1>{{ $asideTitle }}</h1>
    <p>{{ $asideSub }}</p>
    <div class="login-note">
        <span class="ic">@include('partials.icon', ['name' => 'shield', 'size' => 19])</span>
        <span>
            <strong>Akses khusus rumah sakit</strong>
            <small>Gunakan email resmi fasilitas Anda.</small>
        </span>
    </div>
    <div class="spacer"></div>
    <p class="foot">MEDICAL GO / VERIFIKASI KLAIM BPJS</p>
</aside>
