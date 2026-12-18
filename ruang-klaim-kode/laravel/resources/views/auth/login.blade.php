@extends('layouts.guest')

@section('title', 'Masuk ke portal · Medical Go')

@section('content')
<div class="login-split">
    @include('partials.auth-aside', [
        'asideTitle' => 'Satu portal. Satu alur klaim.',
        'asideSub' => 'Kelola berkas pasien, tinjau kecocokan regulasi, dan siapkan pengajuan klaim BPJS.',
    ])

    <main class="login-main">
        <div class="login-box">
            <a class="back" href="{{ route('landing') }}">← Kembali ke beranda</a>
            <h2>Masuk ke portal</h2>
            <p class="sub">Gunakan akun sesuai peran Anda pada alur klaim. Peran ditentukan dari akun yang masuk.</p>

            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="field">
                    <label for="email">Email resmi rumah sakit</label>
                    <div class="input-wrap">
                        <span class="ic">@include('partials.icon', ['name' => 'mail', 'size' => 17])</span>
                        <input class="input" id="email" name="email" type="email" value="{{ old('email') }}"
                               placeholder="nama@rumahsakit.id" autocomplete="email" required>
                    </div>
                    @error('email')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="input-wrap">
                        <span class="ic">@include('partials.icon', ['name' => 'lock', 'size' => 17])</span>
                        <input class="input" id="password" name="password" type="password"
                               placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    </div>
                    @error('password')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <p class="forgot">
                    <span class="ic">@include('partials.icon', ['name' => 'shield', 'size' => 16])</span>
                    Lupa kata sandi? Hubungi admin rumah sakit.
                </p>

                <button type="submit" class="btn btn-teal btn-block">
                    Masuk @include('partials.icon', ['name' => 'arrow', 'size' => 17])
                </button>
            </form>

            <h3 style="margin:22px 0 4px">Akun contoh per peran</h3>
            <p class="sub" style="margin-top:0">Klik satu akun untuk mengisi formulir. Kata sandi semua akun contoh: <strong>demo123</strong>.</p>
            <div style="display:grid;gap:8px">
                @foreach ($accounts as $account)
                    <button type="button" data-akun-email="{{ $account['email'] }}" data-akun-password="demo123"
                            style="display:flex;justify-content:space-between;gap:10px;text-align:left;background:#F4F8F7;border:1px solid #DCE8E3;border-radius:10px;padding:10px 12px;font:inherit;cursor:pointer">
                        <span><strong>{{ $account['role_label'] }}</strong><br><small>{{ $account['email'] }}</small></span>
                        <small>{{ strtok($account['stage_label'], '·') }}</small>
                    </button>
                @endforeach
            </div>
            <script>
                document.querySelectorAll('[data-akun-email]').forEach(function (b) {
                    b.addEventListener('click', function () {
                        document.getElementById('email').value = b.dataset.akunEmail;
                        document.getElementById('password').value = b.dataset.akunPassword;
                    });
                });
            </script>

            <p class="alt">Belum punya akun? <a href="{{ route('register') }}">Daftar rumah sakit</a></p>
        </div>
    </main>
</div>
@endsection
