<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard klaim') · Ruang Klaim — Medical Go</title>
    <link rel="stylesheet" href="{{ asset('css/medical-go.css') }}">
</head>
<body>
@php
    // Frame varian menyalakan menu tahap induknya di sidebar.
    $variantParent = [
        'jalur-tanpa-laboratorium' => 'analisis-dokter',
        'tinjauan-manual' => 'pencocokan-regulasi',
        'pengajuan-tercatat' => 'audit-umpan-balik',
    ];
    $currentSlug = request()->route('slug');
    $activeSlug = $variantParent[$currentSlug] ?? $currentSlug;
@endphp
<div class="portal">
    <aside class="sidebar">
        <a class="logo" href="{{ route('dashboard') }}">
            <span class="logo-mark">+</span> Medical Go
        </a>

        <div class="rs-card">
            <span class="ic">@include('partials.icon', ['name' => 'building', 'size' => 17])</span>
            <span>
                <strong>{{ $hospital['name'] }}</strong>
                <small>{{ $hospital['environment'] }}</small>
            </span>
        </div>

        <p class="side-label">RUANG KERJA</p>
        <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <span class="ic">@include('partials.icon', ['name' => 'grid', 'size' => 15])</span> Dashboard
        </a>
        <a class="side-link {{ request()->routeIs('hospital.profile') ? 'active' : '' }}" href="{{ route('hospital.profile') }}">
            <span class="ic">@include('partials.icon', ['name' => 'user', 'size' => 15])</span> Profil rumah sakit
        </a>

        <p class="side-label">ALUR KLAIM</p>
        @foreach ($stages as $stage)
            @if (\App\Support\DemoData::canAccessStage($demoUser ?? null, $stage['slug']))
            <a class="side-link {{ request()->routeIs('stages.show') && $activeSlug === $stage['slug'] ? 'active' : '' }}"
               href="{{ route('stages.show', $stage['slug']) }}">
                <span class="ic">@include('partials.icon', ['name' => $stage['icon'], 'size' => 15])</span>
                {{ $stage['number'] }} {{ $stage['sidebar'] }}
            </a>
            @endif
        @endforeach

        <p class="side-label">PERANGKAT</p>
        @if (\App\Support\DemoData::canUseTool($demoUser ?? null, 'code-panel'))
        <a class="side-link {{ request()->routeIs('tools.code-panel') ? 'active' : '' }}" href="{{ route('tools.code-panel') }}">
            <span class="ic">@include('partials.icon', ['name' => 'code', 'size' => 15])</span> Panel kode manual
        </a>
        @endif
        @if (\App\Support\DemoData::canUseTool($demoUser ?? null, 'ai-demo'))
        <a class="side-link {{ request()->routeIs('tools.ai-demo') ? 'active' : '' }}" href="{{ route('tools.ai-demo') }}">
            <span class="ic">@include('partials.icon', ['name' => 'spark', 'size' => 15])</span> AI demo
        </a>
        @endif
        <a class="side-link {{ request()->routeIs('tools.manual-book') ? 'active' : '' }}" href="{{ route('tools.manual-book') }}">
            <span class="ic">@include('partials.icon', ['name' => 'book', 'size' => 15])</span> Manual book
        </a>

    </aside>

    <div class="main">
        <header class="topbar">
            <p class="crumbs">Portal rumah sakit &nbsp;/&nbsp; <strong>@yield('crumb', 'Dashboard')</strong></p>
            <div class="user-chip">
                <span>
                    <strong>{{ $demoUser['name'] ?? 'Rani Putri' }}</strong>
                    <small>{{ $demoUser['role_label'] ?? 'Verifikator' }}</small>
                </span>
                <span class="avatar">@include('partials.icon', ['name' => 'user', 'size' => 19])</span>
                <form method="POST" action="{{ route('logout') }}" class="topbar-logout-form">
                    @csrf
                    <button type="submit" class="topbar-logout-btn" title="Keluar dari akun {{ $demoUser['role_label'] ?? '' }}">
                        @include('partials.icon', ['name' => 'logout', 'size' => 15]) Keluar
                    </button>
                </form>
            </div>
        </header>

        <main class="content">
            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('js/medical-go.js') }}" defer></script>
</body>
</html>
