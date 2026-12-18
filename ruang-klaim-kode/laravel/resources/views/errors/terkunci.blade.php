@extends('layouts.portal')

@section('title', 'Akses ditolak')
@section('crumb', 'Batasan jobdesk')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">BATASAN JOBDESK · 403</p>
        <h1>🔒 Tahap ini di luar jobdesk Anda</h1>
        <p>Anda masuk sebagai <strong>{{ $demoUser['role_label'] ?? '-' }}</strong>
           ({{ $demoUser['stage_label'] ?? '' }}). Halaman
           <strong>{{ $denied['label'] }}</strong> adalah ruang lingkup
           <strong>{{ $denied['owner'] }}</strong>, jadi aksesnya ditolak.
           Serahkan berkas ke penanggung jawab tahap tersebut.</p>
    </div>
</div>
<p>
    <a class="btn btn-outline" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
    @if (! empty($ownStages))
    <a class="btn btn-teal" href="{{ route('stages.show', $ownStages[0]['slug']) }}">Buka tahap saya</a>
    @endif
</p>
@endsection
