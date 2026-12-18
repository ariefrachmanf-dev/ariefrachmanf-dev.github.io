@extends('layouts.guest')

@section('title', 'Daftar rumah sakit · Medical Go')

@section('content')
<div class="login-split">
    @include('partials.auth-aside', [
        'asideTitle' => 'Mulai di Medical Go.',
        'asideSub' => 'Daftarkan fasilitas dan akun penanggung jawab untuk meminta akses portal.',
    ])

    <main class="login-main">
        <div class="login-box">
            <a class="back" href="{{ route('landing') }}">← Kembali ke beranda</a>
            <h2>Daftar rumah sakit</h2>
            <p class="sub">Ajukan akses untuk rumah sakit Anda.</p>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="field">
                    <label for="nama_rumah_sakit">Nama rumah sakit</label>
                    <div class="input-wrap">
                        <span class="ic">@include('partials.icon', ['name' => 'building', 'size' => 17])</span>
                        <input class="input" id="nama_rumah_sakit" name="nama_rumah_sakit" type="text"
                               value="{{ old('nama_rumah_sakit') }}" placeholder="Contoh: RS Tunas Sehat"
                               autocomplete="organization" required>
                    </div>
                    @error('nama_rumah_sakit')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="nama_penanggung_jawab">Nama penanggung jawab</label>
                    <div class="input-wrap">
                        <span class="ic">@include('partials.icon', ['name' => 'user', 'size' => 17])</span>
                        <input class="input" id="nama_penanggung_jawab" name="nama_penanggung_jawab" type="text"
                               value="{{ old('nama_penanggung_jawab') }}" placeholder="Nama lengkap"
                               autocomplete="name" required>
                    </div>
                    @error('nama_penanggung_jawab')<p class="error-text">{{ $message }}</p>@enderror
                </div>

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
                               placeholder="Buat kata sandi, minimal 8 karakter" autocomplete="new-password" required>
                    </div>
                    @error('password')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi kata sandi</label>
                    <div class="input-wrap">
                        <span class="ic">@include('partials.icon', ['name' => 'lock', 'size' => 17])</span>
                        <input class="input" id="password_confirmation" name="password_confirmation" type="password"
                               placeholder="Ketik ulang kata sandi" autocomplete="new-password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-teal btn-block">
                    Ajukan pendaftaran @include('partials.icon', ['name' => 'arrow', 'size' => 17])
                </button>
            </form>

            <p class="alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </main>
</div>
@endsection
