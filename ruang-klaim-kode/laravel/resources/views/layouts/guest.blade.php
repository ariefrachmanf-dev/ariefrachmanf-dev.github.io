<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ruang Klaim — Medical Go')</title>
    <meta name="description" content="Portal verifikasi klaim BPJS rumah sakit: sepuluh tahap dari verifikasi pasien hingga audit dan umpan balik.">
    <link rel="stylesheet" href="{{ asset('css/medical-go.css') }}">
</head>
<body>
    @yield('content')
    <script src="{{ asset('js/medical-go.js') }}" defer></script>
</body>
</html>
