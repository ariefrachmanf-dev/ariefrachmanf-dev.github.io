@extends('layouts.portal')

@section('title', 'AI demo')
@section('crumb', 'AI demo')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Pencocokan regulasi</p>
        <h1>AI demo</h1>
        <p>Simulasi penandaan kecocokan berkas dengan regulasi untuk ditinjau petugas.</p>
    </div>
    <span class="badge warn">Demo — bukan penetapan</span>
</div>

<div class="stage-layout">
    <section class="card">
        <h3>Ringkasan berkas</h3>
        <p class="sub">Tempel ringkasan contoh (tanpa identitas pasien asli), lalu jalankan simulasi.</p>

        <form data-ai-demo>
            <div class="field">
                <label for="ringkasan">Ringkasan klinis &amp; klasifikasi</label>
                <textarea class="input" id="ringkasan" style="min-height:150px"
                    placeholder="Contoh: Pasien demam dan batuk 3 hari, leukosit meningkat pada hasil lab darah lengkap, foto toraks menunjukkan infiltrat. Diagnosis utama pneumonia J18.9, terapi antibiotik dan oksigen."></textarea>
            </div>
            <button type="submit" class="btn btn-teal">
                @include('partials.icon', ['name' => 'spark', 'size' => 16]) Jalankan simulasi AI
            </button>
            <div class="ai-output" data-ai-output role="status"></div>
        </form>
    </section>

    <aside class="card">
        <p class="eyebrow">Batasan AI</p>
        <h3 style="margin-top:6px">AI membantu, petugas memutuskan</h3>
        <ul class="checklist">
            <li><span class="tick">✓</span><span>AI menandai kecocokan berkas dengan regulasi.</span></li>
            <li><span class="tick">✓</span><span>Setiap temuan wajib ditinjau verifikator.</span></li>
            <li><span class="tick">✓</span><span>AI tidak menetapkan kelas BPJS.</span></li>
            <li><span class="tick">✓</span><span>Jangan masukkan data pasien asli teridentifikasi ke demo.</span></li>
        </ul>
        <p class="hint" style="margin-top:16px;font-size:12.5px;color:var(--muted)">
            Backend demo: <code>{{ $apiUrl ?: '(RUANG_KLAIM_API_URL belum diisi)' }}</code>.
            Status sambungan tampil di sidebar (indikator database).
        </p>
    </aside>
</div>
@endsection
