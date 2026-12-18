@extends('layouts.portal')

@section('title', 'Panel Input Kode Manual')
@section('crumb', 'Panel kode manual')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Perangkat koder</p>
        <h1>Panel Input Kode Manual</h1>
        <p>Cek format kode ICD-10 / ICD-9-CM, pasangan dagger–asterisk, dan catatan mode INA-CBG vs iDRG.</p>
    </div>
    <span class="badge">Cek format saja</span>
</div>

<div class="stage-layout">
    <section class="card">
        <h3>Periksa satu kode</h3>
        <p class="sub">Ketik kode lalu tekan "Cek format". Panel menjawab langsung — termasuk bila masukan terlalu kompleks untuk satu kode.</p>

        <form data-code-panel data-check-url="{{ route('tools.code-panel.check') }}">
            <div class="field">
                <label>Mode pengelompokan</label>
                <div class="mode-toggle" role="group" aria-label="Mode grouper">
                    <button type="button" class="active" data-mode="ina-cbg">INA-CBG</button>
                    <button type="button" data-mode="idrg">iDRG</button>
                </div>
                <p class="hint">Mode mengubah catatan pengelompokan, bukan format kodenya.</p>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="kind">Jenis kode</label>
                    <select class="input" id="kind" data-code-kind>
                        <option value="icd10">ICD-10 — diagnosis</option>
                        <option value="icd9cm">ICD-9-CM — tindakan</option>
                    </select>
                </div>
                <div class="field">
                    <label for="code">Kode</label>
                    <input class="input" id="code" data-code-input type="text" autocomplete="off"
                           placeholder="Mis. J18.9 atau E11.65†" style="text-transform:uppercase">
                </div>
            </div>

            <button type="submit" class="btn btn-teal">Cek format</button>

            <div class="code-examples">
                <span style="font-size:13px;color:var(--muted);align-self:center">Contoh:</span>
                <button type="button" class="chip" data-example="J18.9" data-kind="icd10">J18.9</button>
                <button type="button" class="chip" data-example="E11.65†" data-kind="icd10">E11.65† dagger</button>
                <button type="button" class="chip" data-example="H36.0*" data-kind="icd10">H36.0* asterisk</button>
                <button type="button" class="chip" data-example="93.90" data-kind="icd9cm">93.90 tindakan</button>
                <button type="button" class="chip" data-example="J189" data-kind="icd10">J189 (salah)</button>
            </div>

            <div class="code-result" data-code-result role="status"></div>
        </form>
    </section>

    <aside class="card">
        <p class="eyebrow">Kaidah singkat</p>
        <h3 style="margin-top:6px">Dagger &amp; asterisk</h3>
        <ul class="checklist">
            <li><span class="tick">†</span><span><strong>Dagger</strong> = etiologi/penyebab dasar. Ditulis lebih dulu.</span></li>
            <li><span class="tick">*</span><span><strong>Asterisk</strong> = manifestasi. Tidak boleh berdiri sendiri.</span></li>
            <li><span class="tick">✓</span><span>Keduanya wajib berpasangan pada berkas yang sama.</span></li>
            <li><span class="tick">✓</span><span>ICD-10: huruf + 2 angka (+ titik subkategori). ICD-9-CM: 2 angka (+ titik).</span></li>
        </ul>
        <p class="hint" style="margin-top:16px;font-size:12.5px;color:var(--muted)">
            Panel hanya memeriksa format. Kebenaran klinis kode, pemilihan diagnosis utama,
            dan penetapan akhir tetap tanggung jawab koder, DPJP, dan verifikator.
        </p>
    </aside>
</div>
@endsection
