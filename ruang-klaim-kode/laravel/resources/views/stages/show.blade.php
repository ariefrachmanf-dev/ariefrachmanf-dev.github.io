@extends('layouts.portal')

@section('title', $stage['title'])
@section('crumb', $stage['crumb'])

@section('content')
@php $current = (int) $stage['number']; @endphp

<div class="page-head">
    <div>
        <p class="eyebrow">TAHAP {{ $stage['number'] }} DARI 10 · DIKERJAKAN {{ strtoupper($stage['owner']) }}</p>
        <h1>{{ $stage['title'] }}</h1>
        <p>{{ $stage['subtitle'] }}</p>
    </div>
</div>

<ol class="stepper" aria-label="Tahap yang terbuka untuk peran Anda">
    @foreach ($stepper as $label)
        @php $n = $loop->iteration; @endphp
        @php $slugN = $stages[$n - 1]['slug'] ?? null; $bolehN = $slugN && \App\Support\DemoData::canAccessStage($demoUser ?? null, $slugN); @endphp
        @if ($bolehN)
        <li class="{{ $n < $current ? 'done' : ($n === $current ? 'now' : '') }}">
            <span class="step-num">{{ str_pad($n, 2, '0', STR_PAD_LEFT) }}</span>
            <span class="step-label">{{ $stages[$n - 1]['sidebar'] ?? $label }}</span>
        </li>
        @endif
    @endforeach
</ol>

<div class="stage-layout">
    <section class="card">
        @if ($stage['slug'] === 'pengajuan-tercatat')
            <div class="verif-langkah"><span class="verif-num" aria-hidden="true">✓</span>
                <div class="verif-head"><h3>Rekap akhir pengajuan simulasi — hanya-baca</h3>
                <p class="sub">Nomor referensi contoh: SIM-{{ $caseFile['id'] }}. Tidak ada isian lagi di halaman ini; urutan rekap mengikuti alur tahap 01 lalu 07–10.</p></div></div>
            @include('partials.ringkasan-tahap1')
        @elseif ($stage['slug'] !== 'verifikasi-pasien')
            <div class="verif-langkah"><span class="verif-num" aria-hidden="true">A</span>
                <div class="verif-head"><h3>Rujukan tahap sebelumnya — hanya-baca</h3>
                <p class="sub">Baca untuk konteks sebelum bekerja. Bagian A tidak diisi dan tidak diubah di tahap ini; perubahan hanya oleh peran tahap asalnya.{{ $stage['slug'] === 'ringkasan-klasifikasi' ? ' Resume di tahap ini menggabungkan bukti tahap 01–05 apa adanya, tidak mengubah diagnosis, dan tidak mengunci kode.' : '' }}</p></div></div>
            @include('partials.ringkasan-tahap1')
        @endif

        <form method="POST" enctype="multipart/form-data" action="{{ route('stages.store', $stage['slug']) }}" @if($stage['slug']==='verifikasi-pasien') data-kyc-form @if(!empty($tahap1Kosong)) data-tahap1-kosong @endif data-kunjungan-terkirim="{{ json_encode($kunjunganTerkirim ?? []) }}" @endif @if($stage['slug']==='pencatatan-gejala') data-klinis-form @endif @if($stage['slug']==='keputusan-lab') data-keputusan-lab-form data-klinis-lengkap="{{ $hasilKlinis['lengkap'] ? '1' : '0' }}" data-klinis-alasan="{{ implode(' ', $hasilKlinis['alasan']) }}" @endif @if($stage['slug']==='hasil-laboratorium') data-hasil-lab-form @endif @if(in_array($stage['slug'],['analisis-dokter','jalur-tanpa-laboratorium'],true)) data-analisis-form data-analisis-jalur-lengkap="{{ ($stage['slug']==='analisis-dokter' ? ($hasilKeputusanLab['lengkap'] && $hasilKeputusanLab['perlu'] && $hasilHasilLab['lengkap']) : ($hasilKeputusanLab['lengkap'] && $hasilKeputusanLab['tidak'])) ? '1' : '0' }}" data-analisis-jalur-alasan="{{ $stage['slug']==='analisis-dokter' ? implode(' ', array_merge($hasilKeputusanLab['perlu'] ? [] : ['Keputusan tahap 03 bukan jalur perlu lab yang lengkap.'], $hasilKeputusanLab['alasan'], $hasilHasilLab['alasan'])) : implode(' ', array_merge($hasilKeputusanLab['tidak'] ? [] : ['Keputusan tahap 03 bukan jalur tanpa lab yang lengkap.'], $hasilKeputusanLab['alasan'])) }}" @endif @if($stage['slug']==='ringkasan-klasifikasi') data-resume-form data-resume-bukti-lengkap="{{ $hasilResume['bukti']['lengkap'] ? '1' : '0' }}" data-resume-bukti-perhatian="{{ $hasilResume['bukti']['perhatian'] }}" data-resume-bukti-alasan="{{ implode(' ', $hasilResume['bukti']['alasan']) }}" @endif @if($stage['slug']==='pencocokan-regulasi') data-regulasi-form data-regulasi-resume-lengkap="{{ $hasilResume['lengkap'] ? '1' : '0' }}" data-regulasi-resume-alasan="{{ implode(' ', $hasilResume['alasan']) }}" @endif @if($stage['slug']==='konfirmasi-manusia') data-konfirmasi-form data-konfirmasi-regulasi-lengkap="{{ $hasilRegulasi['lengkap'] ? '1' : '0' }}" data-konfirmasi-regulasi-alasan="{{ implode(' ', $hasilRegulasi['alasan']) }}" @endif @if($stage['slug']==='penetapan-dan-klaim') data-penetapan-form data-penetapan-konfirmasi-lengkap="{{ $hasilKonfirmasi['lengkap'] ? '1' : '0' }}" data-penetapan-konfirmasi-alasan="{{ implode(' ', $hasilKonfirmasi['alasan']) }}" @endif @if($stage['slug']==='audit-umpan-balik') data-audit-form data-audit-penetapan-lengkap="{{ $hasilPenetapan['lengkap'] ? '1' : '0' }}" data-audit-penetapan-alasan="{{ implode(' ', $hasilPenetapan['alasan']) }}" @endif>
            @csrf


            @if ($stage['slug'] === 'verifikasi-pasien')
                {{-- Tahap 01 produk: langkah 1 dokumen, langkah 2 satu set data pasien & terdeteksi --}}
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">B</span>
                    <div class="verif-head"><h3>Pekerjaan Anda di tahap ini — {{ $stage['owner'] }}</h3>
                    <p class="sub">Satu pintu masuk berkas: unggah dokumen, periksa data pasien, periksa kepesertaan &amp; kunjungan, lalu serahkan ke petugas klinis. Tidak ada menu tambah pasien terpisah.</p></div></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">1</span>
                    <div class="verif-head"><h3>Unggah foto dokumen identitas</h3>
                    <p class="sub">Unggah KTP atau kartu BPJS. Tulisan terbaca otomatis, lalu dicocokkan dengan data di bawah. <strong>Demo: jangan unggah dokumen pasien asli.</strong></p></div></div>
                <div class="verif-body">
                <div class="field" style="margin-bottom:12px"><label for="mode_dokumen">Dokumen yang dibawa pasien</label>
                    <select class="input" id="mode_dokumen" name="mode_dokumen" data-mode-dokumen>
                        <option value="lengkap" @selected(($dokumen['mode_dokumen'] ?? 'lengkap') === 'lengkap')>KTP + kartu BPJS</option>
                        <option value="ktp" @selected(($dokumen['mode_dokumen'] ?? '') === 'ktp')>KTP saja (punya BPJS, kartu tidak dibawa)</option>
                        <option value="umum" @selected(($dokumen['mode_dokumen'] ?? '') === 'umum')>Tidak ada BPJS — pasien umum / mandiri</option>
                    </select></div>
                <div class="notice" data-mode-notice role="status" style="margin-bottom:12px" @if(($dokumen['mode_dokumen'] ?? 'lengkap') === 'lengkap') hidden @endif>
                    @if(($dokumen['mode_dokumen'] ?? '') === 'umum')
                        Mode <b>pasien umum / mandiri</b>: tidak ada BPJS sama sekali, jadi <b>bukan klaim BPJS</b>. Nomor kartu, kepesertaan, rujukan, dan SEP BPJS tidak dipaksakan; berkas tetap lanjut dengan label <b>Umum / non-BPJS</b>.
                    @else
                        Mode <b>KTP saja</b>: nomor kartu BPJS boleh kosong, dicari dari <b>NIK</b>; status kepesertaan juga dicek dari NIK. Demo ini <b>belum terhubung ke BPJS/VClaim</b> — hasil kepesertaan simulasi isian petugas, wajib dicek ke kanal resmi BPJS sebelum SEP diterbitkan.
                    @endif
                </div>
                <div class="doc-frame">
                    <div data-kyc-preview>
                        @if (!empty($dokumen['path']) && preg_match('/\.(jpe?g|png|webp)$/i', $dokumen['path']))
                            <img src="{{ route('dokumen.preview') }}" alt="Preview dokumen contoh simulasi">
                        @elseif (!empty($dokumen['nama_file']))
                            <p class="sub">Dokumen: {{ $dokumen['nama_file'] }}</p>
                        @endif
                    </div>
                    <label class="upload-drop" for="dokumen_file">
                        <span class="upload-ico" aria-hidden="true">⇪</span>
                        <span><b>Unggah foto / PDF dokumen</b>
                        <small>JPG, PNG, atau PDF · maks 5 MB · foto dibaca di browser, tidak dikirim ke server</small></span>
                        <input id="dokumen_file" name="dokumen_file" type="file"
                               accept="image/*,application/pdf" data-kyc-file aria-describedby="dokumen-status">
                    </label>
                    <p class="upload-status" id="dokumen-status" data-kyc-status role="status">
                        {{ !empty($dokumen['nama_file']) ? (!empty($dokumen['contoh']) ? 'Dokumen contoh terunggah: ' : 'Dokumen: ').$dokumen['nama_file'] : 'Belum ada dokumen diunggah.' }}
                    </p>
                    @error('dokumen_file')<p class="error-text">{{ $message }}</p>@enderror
                </div></div>
                <input type="hidden" name="dokumen_teks" data-kyc-teks value="{{ $dokumen['teks'] ?? '' }}">

                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">2</span>
                    <div class="verif-head"><h3>Periksa data pasien dari dokumen</h3>
                    <p class="sub">Satu set data dari dokumen. Periksa tiap kolom, betulkan bila salah baca. Kolom terisi manual dihitung terverifikasi petugas.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field"><label for="dok_nomor_kartu">Nomor kartu <span class="req" aria-hidden="true">*</span></label>
                        <span class="input-eye"><input class="input" type="password" id="dok_nomor_kartu" name="dok_nomor_kartu" data-kyc-field="nomor_kartu" data-pasien-ref="{{ $pasien['nomor_kartu'] }}" value="{{ $dokumen['fields']['dok_nomor_kartu'] ?? $pasien['nomor_kartu'] }}" placeholder="Nomor kartu BPJS (KTP saja/umum: boleh kosong)" inputmode="numeric" autocomplete="off" @readonly(empty($tahap1Kosong))>
                        <button type="button" class="eye-btn" data-eye="dok_nomor_kartu" aria-pressed="false" aria-label="Lihat Nomor kartu" title="Lihat / sembunyikan Nomor kartu">👁</button></span>
                        <small class="cocok" data-cocok="nomor_kartu" aria-live="polite"></small></div>
                    <div class="field"><label for="dok_nama">Nama <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="dok_nama" name="dok_nama" data-kyc-field="nama_lengkap" data-pasien-ref="{{ $pasien['nama_lengkap'] }}" value="{{ $dokumen['fields']['dok_nama'] ?? $pasien['nama_lengkap'] }}" autocomplete="off" required @readonly(empty($tahap1Kosong))>
                        <small class="cocok" data-cocok="nama_lengkap" aria-live="polite"></small></div>
                    <div class="field span-2"><label for="dok_alamat">Alamat <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="dok_alamat" name="dok_alamat" data-kyc-field="alamat" data-pasien-ref="{{ $pasien['alamat'] }}" value="{{ $dokumen['fields']['dok_alamat'] ?? $pasien['alamat'] }}" placeholder="Alamat sesuai dokumen identitas" autocomplete="off" required @readonly(empty($tahap1Kosong))>
                        <small class="cocok" data-cocok="alamat" aria-live="polite"></small></div>
                    <div class="field"><label for="dok_tanggal_lahir">Tanggal lahir <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="dok_tanggal_lahir" name="dok_tanggal_lahir" data-kyc-field="tanggal_lahir" data-pasien-ref="{{ $pasien['tanggal_lahir'] }}" value="{{ $dokumen['fields']['dok_tanggal_lahir'] ?? $pasien['tanggal_lahir'] }}" placeholder="Tanggal bulan tahun" autocomplete="off" required @readonly(empty($tahap1Kosong))>
                        <small class="cocok" data-cocok="tanggal_lahir" aria-live="polite"></small></div>
                    <div class="field"><label for="dok_nik">NIK <span class="req" aria-hidden="true">*</span></label>
                        <span class="input-eye"><input class="input" type="password" id="dok_nik" name="dok_nik" data-kyc-field="nik" data-pasien-ref="{{ $pasien['nik'] }}" value="{{ $dokumen['fields']['dok_nik'] ?? $pasien['nik'] }}" placeholder="16 digit NIK" inputmode="numeric" autocomplete="off" required @readonly(empty($tahap1Kosong))>
                        <button type="button" class="eye-btn" data-eye="dok_nik" aria-pressed="false" aria-label="Lihat NIK" title="Lihat / sembunyikan NIK">👁</button></span>
                        <small class="cocok" data-cocok="nik" aria-live="polite"></small></div>
                    <div class="field"><label for="dok_faskes_tingkat">Faskes tingkat <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="dok_faskes_tingkat" name="dok_faskes_tingkat" data-kyc-field="faskes_tingkat" data-pasien-ref="{{ $pasien['faskes_tingkat'] }}" required @disabled(empty($tahap1Kosong))>
                            <option value="" @selected(($dokumen['fields']['dok_faskes_tingkat'] ?? $pasien['faskes_tingkat']) === '')>— pilih —</option>
                            <option value="Faskes Tingkat 1" @selected(($dokumen['fields']['dok_faskes_tingkat'] ?? $pasien['faskes_tingkat']) === 'Faskes Tingkat 1')>Faskes Tingkat 1 (FKTP)</option>
                            <option value="Faskes Tingkat 2" @selected(($dokumen['fields']['dok_faskes_tingkat'] ?? $pasien['faskes_tingkat']) === 'Faskes Tingkat 2')>Faskes Tingkat 2 (FKRTL)</option>
                        </select>
                        <small class="cocok" data-cocok="faskes_tingkat" aria-live="polite"></small></div>
                    <div class="field"><label for="dok_nama_faskes"><span data-label-nama-faskes>Nama faskes</span> <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="dok_nama_faskes" name="dok_nama_faskes" data-kyc-field="nama_faskes" data-pasien-ref="{{ $pasien['nama_faskes'] }}" value="{{ $dokumen['fields']['dok_nama_faskes'] ?? $pasien['nama_faskes'] }}" placeholder="Nama rumah sakit" autocomplete="off" required @readonly(empty($tahap1Kosong))>
                        <small class="cocok" data-cocok="nama_faskes" aria-live="polite"></small></div>
                    <div class="field"><label for="dok_tanggal_kunjungan">Tanggal kunjungan <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="dok_tanggal_kunjungan" name="dok_tanggal_kunjungan" data-kyc-field="tanggal_kunjungan" data-pasien-ref="{{ $pasien['tanggal_kunjungan'] }}" value="{{ $dokumen['fields']['dok_tanggal_kunjungan'] ?? $pasien['tanggal_kunjungan'] }}" placeholder="Tanggal bulan tahun" autocomplete="off" required @readonly(empty($tahap1Kosong))>
                        <small class="cocok" data-cocok="tanggal_kunjungan" aria-live="polite"></small></div>
                </div>
                </div>

                <div class="verif-langkah kepesertaan-langkah"><span class="verif-num" aria-hidden="true">3</span>
                    <div class="verif-head"><h3>Periksa kepesertaan &amp; kunjungan</h3>
                    <p class="sub">Isi dan periksa status kepesertaan, tunggakan, rujukan, dan SEP pasien ini sebelum berkas diserahkan. Kartu berkas baru mulai kosong, tidak ada nilai bawaan.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field"><label for="status_kepesertaan">Status kepesertaan <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="status_kepesertaan" name="status_kepesertaan" data-kepesertaan-field="status_kepesertaan" required @disabled(empty($tahap1Kosong))>
                            <option value="" @selected(old('status_kepesertaan', $kepesertaan['status_kepesertaan']) === '')>— pilih —</option>
                            @foreach (\App\Support\VerifikasiDokumen::STATUS_KEPESERTAAN as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('status_kepesertaan', $kepesertaan['status_kepesertaan']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('status_kepesertaan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="tunggakan">Tunggakan <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="tunggakan" name="tunggakan" data-kepesertaan-field="tunggakan" required @disabled(empty($tahap1Kosong))>
                            <option value="" @selected(old('tunggakan', $kepesertaan['tunggakan']) === '')>— pilih —</option>
                            @foreach (\App\Support\VerifikasiDokumen::TUNGGAKAN as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('tunggakan', $kepesertaan['tunggakan']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('tunggakan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="tunggakan_bulan">Tunggakan (bulan)</label>
                        <input class="input" type="number" id="tunggakan_bulan" name="tunggakan_bulan" data-kepesertaan-field="tunggakan_bulan" value="{{ old('tunggakan_bulan', $kepesertaan['tunggakan_bulan']) }}" placeholder="0" autocomplete="off" min="0" max="600" step="1" inputmode="numeric" required @readonly(empty($tahap1Kosong))>
                        @error('tunggakan_bulan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="kelas_rawat">Kelas rawat <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="kelas_rawat" name="kelas_rawat" data-kepesertaan-field="kelas_rawat" required @disabled(empty($tahap1Kosong))>
                            <option value="" @selected(old('kelas_rawat', $kepesertaan['kelas_rawat']) === '')>— pilih —</option>
                            @foreach (\App\Support\VerifikasiDokumen::KELAS_RAWAT as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('kelas_rawat', $kepesertaan['kelas_rawat']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('kelas_rawat')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="status_rujukan">Status rujukan <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="status_rujukan" name="status_rujukan" data-kepesertaan-field="status_rujukan" required @disabled(empty($tahap1Kosong))>
                            <option value="" @selected(old('status_rujukan', $kepesertaan['status_rujukan']) === '')>— pilih —</option>
                            @foreach (\App\Support\VerifikasiDokumen::STATUS_RUJUKAN as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('status_rujukan', $kepesertaan['status_rujukan']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('status_rujukan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="nomor_rujukan">Nomor rujukan</label>
                        <input class="input" type="text" id="nomor_rujukan" name="nomor_rujukan" data-kepesertaan-field="nomor_rujukan" value="{{ old('nomor_rujukan', $kepesertaan['nomor_rujukan']) }}" placeholder="Nomor rujukan (bila ada)" autocomplete="off"  @readonly(empty($tahap1Kosong))>
                        @error('nomor_rujukan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="asal_rujukan">Asal rujukan</label>
                        <input class="input" type="text" id="asal_rujukan" name="asal_rujukan" data-kepesertaan-field="asal_rujukan" value="{{ old('asal_rujukan', $kepesertaan['asal_rujukan']) }}" placeholder="Nama faskes perujuk" autocomplete="off"  @readonly(empty($tahap1Kosong))>
                        @error('asal_rujukan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="status_sep">Status SEP <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="status_sep" name="status_sep" data-kepesertaan-field="status_sep" required @disabled(empty($tahap1Kosong))>
                            <option value="" @selected(old('status_sep', $kepesertaan['status_sep']) === '')>— pilih —</option>
                            @foreach (\App\Support\VerifikasiDokumen::STATUS_SEP as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('status_sep', $kepesertaan['status_sep']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('status_sep')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="nomor_sep">Nomor SEP</label>
                        <input class="input" type="text" id="nomor_sep" name="nomor_sep" data-kepesertaan-field="nomor_sep" value="{{ old('nomor_sep', $kepesertaan['nomor_sep']) }}" placeholder="Nomor SEP (bila sudah terbit)" autocomplete="off"  @readonly(empty($tahap1Kosong))>
                        @error('nomor_sep')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="poli_tujuan">Poli tujuan</label>
                        <input class="input" type="text" id="poli_tujuan" name="poli_tujuan" data-kepesertaan-field="poli_tujuan" value="{{ old('poli_tujuan', $kepesertaan['poli_tujuan']) }}" placeholder="Poli / unit tujuan" autocomplete="off"  @readonly(empty($tahap1Kosong))>
                        @error('poli_tujuan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="keluhan_awal">Keluhan awal</label>
                        <input class="input" type="text" id="keluhan_awal" name="keluhan_awal" data-kepesertaan-field="keluhan_awal" value="{{ old('keluhan_awal', $kepesertaan['keluhan_awal']) }}" placeholder="Keluhan awal pasien" autocomplete="off"  @readonly(empty($tahap1Kosong))>
                        @error('keluhan_awal')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                <div class="data-toolbar">
                    <span class="lock-pill{{ !empty($tahap1Kosong) ? ' editing' : '' }}" data-kyc-kunci-status role="status" title="{{ !empty($tahap1Kosong) ? 'Data bisa diubah. Klik Simpan bila sudah pas.' : 'Klik Edit untuk mengubah data.' }}">{{ !empty($tahap1Kosong) ? '✎ Mode edit' : '🔒 Terkunci' }}</span>
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-outline" data-kyc-edit @disabled(!empty($tahap1Kosong))>✎ Edit</button>
                    <button type="submit" name="aksi" value="cek" class="btn btn-teal" data-kyc-simpan @disabled(empty($tahap1Kosong))>Simpan</button>
                </div>
                @php $cocokN = collect($banding['rows'])->filter(fn ($r) => in_array($r['hasil']['status'], ['sama', 'manual', 'nik', 'umum'], true))->count(); @endphp
                <div class="gate" data-kyc-gerbang data-kepesertaan-hasil role="status">
                    @if ($hasilKepesertaan['layak'])
                        <div class="notice"><span class="gate-ico" aria-hidden="true">✓</span><div style="flex:1;min-width:0">
                            <strong>✓ {{ !empty($hasilKepesertaan['umum']) ? 'Layak lanjut sebagai pasien umum / mandiri — bukan klaim BPJS' : 'Layak lanjut' }}</strong> <span class="gate-count">{{ $cocokN }} dari {{ count($banding['rows']) }} kolom terverifikasi</span>
                            <p>{{ !empty($hasilKepesertaan['umum']) ? 'Identitas terverifikasi. Kepesertaan, rujukan, dan SEP BPJS tidak dipaksakan untuk pasien umum; berkas berlabel Umum / non-BPJS.' : 'Data cocok dengan dokumen atau terverifikasi petugas, kepesertaan aktif tanpa tunggakan, rujukan sesuai/tidak perlu, dan SEP sudah terbit. Silakan Verifikasi & lanjut ke petugas klinis.' }}</p>
                            <div class="gate-progress" role="progressbar" aria-valuemin="0" aria-valuemax="{{ count($banding['rows']) }}" aria-valuenow="{{ $cocokN }}" aria-label="Kolom terverifikasi"><i style="width:{{ count($banding['rows']) ? round($cocokN / count($banding['rows']) * 100) : 0 }}%"></i></div></div></div>
                    @else
                        <div class="notice warn"><span class="gate-ico" aria-hidden="true">✗</span><div style="flex:1;min-width:0">
                            <strong>✗ {{ !empty($hasilKepesertaan['duplikat']) ? 'Kunjungan duplikat — sudah terkirim' : 'Bermasalah sejak awal' }}</strong> <span class="gate-count">{{ $cocokN }} dari {{ count($banding['rows']) }} kolom terverifikasi</span>
                            <p>{{ !empty($hasilKepesertaan['duplikat']) ? 'Kunjungan yang sama tidak bisa dikirim dua kali. Pasien yang sama boleh kembali pada kunjungan berikutnya dengan SEP dan tanggal kunjungan baru:' : 'Berkas belum bisa diserahkan ke tahap berikutnya. Betulkan lewat Edit lalu Simpan:' }}</p>
                            <ul class="alasan-list">
                                @foreach ($hasilKepesertaan['alasan'] as $alasan)
                                    <li>{{ $alasan }}</li>
                                @endforeach
                            </ul>
                            <div class="gate-progress" role="progressbar" aria-valuemin="0" aria-valuemax="{{ count($banding['rows']) }}" aria-valuenow="{{ $cocokN }}" aria-label="Kolom terverifikasi"><i style="width:{{ count($banding['rows']) ? round($cocokN / count($banding['rows']) * 100) : 0 }}%"></i></div></div></div>
                    @endif
                </div>
                </div>
            @elseif ($stage['slug'] === 'pencatatan-gejala')
                {{-- Tahap 02 produk: keluhan & riwayat, lalu tanda vital lengkap --}}
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">B</span>
                    <div class="verif-head"><h3>Pekerjaan Anda di tahap ini — {{ $stage['owner'] }}</h3>
                    <p class="sub">Kerjakan langkah bernomor di bawah berurutan: klik Edit, isi/periksa, klik Simpan untuk mengunci, lalu tombol serah-terima di paling bawah.</p></div></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">1</span>
                    <div class="verif-head"><h3>Isi keluhan &amp; riwayat</h3>
                    <p class="sub">Tulis apa yang dilaporkan pasien dan ditemukan saat pemeriksaan awal. Jangan menulis diagnosis akhir pada tahap ini.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="keluhan_utama">Keluhan utama <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="keluhan_utama" name="keluhan_utama" data-klinis-field="keluhan_utama" value="{{ old('keluhan_utama', $klinis['keluhan_utama']) }}" placeholder="Contoh: Demam dan mudah lelah" autocomplete="off" readonly>
                        @error('keluhan_utama')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="durasi_keluhan">Durasi keluhan <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="durasi_keluhan" name="durasi_keluhan" data-klinis-field="durasi_keluhan" value="{{ old('durasi_keluhan', $klinis['durasi_keluhan']) }}" placeholder="Contoh: 3 hari" autocomplete="off" readonly>
                        @error('durasi_keluhan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="alergi_obat">Alergi obat <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="alergi_obat" name="alergi_obat" data-klinis-field="alergi_obat" value="{{ old('alergi_obat', $klinis['alergi_obat']) }}" placeholder="Contoh: Tidak ada alergi obat yang diketahui" autocomplete="off" readonly>
                        @error('alergi_obat')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="gejala_penyerta">Gejala penyerta <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="gejala_penyerta" name="gejala_penyerta" data-klinis-field="gejala_penyerta" rows="2" placeholder="Contoh: Batuk kering dan nyeri otot ringan" readonly>{{ old('gejala_penyerta', $klinis['gejala_penyerta']) }}</textarea>
                        @error('gejala_penyerta')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="riwayat_singkat">Riwayat singkat keluhan <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="riwayat_singkat" name="riwayat_singkat" data-klinis-field="riwayat_singkat" rows="3" placeholder="Perjalanan keluhan sejak mulai sampai kunjungan ini" readonly>{{ old('riwayat_singkat', $klinis['riwayat_singkat']) }}</textarea>
                        @error('riwayat_singkat')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="riwayat_dahulu_komorbid">Riwayat penyakit dahulu / komorbid <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="riwayat_dahulu_komorbid" name="riwayat_dahulu_komorbid" data-klinis-field="riwayat_dahulu_komorbid" rows="2" placeholder="Contoh: Tidak ada riwayat penyakit dahulu / komorbid yang diketahui" readonly>{{ old('riwayat_dahulu_komorbid', $klinis['riwayat_dahulu_komorbid']) }}</textarea>
                        @error('riwayat_dahulu_komorbid')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                </div>

                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">2</span>
                    <div class="verif-head"><h3>Isi tanda vital &amp; pemeriksaan napas</h3>
                    <p class="sub">Semua tanda vital wajib terisi sejak awal. Kosong langsung ditandai di kolomnya dan panel kelengkapan. Ambang napas cepat WHO: &lt;2 bulan ≥60, 2–12 bulan ≥50, 1–5 tahun ≥40, &gt;5 tahun/dewasa ≥30 x/menit.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field"><label for="kelompok_umur">Kelompok umur <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="kelompok_umur" name="kelompok_umur" data-klinis-field="kelompok_umur" required disabled>
                            @foreach (\App\Support\KlinisAwal::KELOMPOK_UMUR as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('kelompok_umur', $klinis['kelompok_umur']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        <small class="hint" data-klinis-ambang>Ambang napas cepat WHO kelompok ini: ≥{{ $hasilKlinis['ambang_napas'] }} x/menit.</small>
                        @error('kelompok_umur')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="tarikan_dinding_dada">Tarikan dinding dada <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="tarikan_dinding_dada" name="tarikan_dinding_dada" data-klinis-field="tarikan_dinding_dada" required disabled>
                            @foreach (\App\Support\KlinisAwal::TARIKAN_DINDING_DADA as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('tarikan_dinding_dada', $klinis['tarikan_dinding_dada']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        <small class="cocok" data-klinis-warn="tarikan_dinding_dada" aria-live="polite"></small>
                        @error('tarikan_dinding_dada')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="suhu">Suhu (°C) <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="suhu" name="suhu" data-klinis-field="suhu" value="{{ old('suhu', $klinis['suhu']) }}" placeholder="Contoh: 38,1" inputmode="decimal" autocomplete="off" readonly>
                        <small class="cocok" data-klinis-warn="suhu" aria-live="polite"></small>
                        @error('suhu')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="nadi">Nadi (x/menit) <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="nadi" name="nadi" data-klinis-field="nadi" value="{{ old('nadi', $klinis['nadi']) }}" placeholder="Contoh: 92" inputmode="numeric" autocomplete="off" readonly>
                        <small class="cocok" data-klinis-warn="nadi" aria-live="polite"></small>
                        @error('nadi')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="frekuensi_napas">Frekuensi napas (x/menit) <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="frekuensi_napas" name="frekuensi_napas" data-klinis-field="frekuensi_napas" value="{{ old('frekuensi_napas', $klinis['frekuensi_napas']) }}" placeholder="Contoh: 20" inputmode="numeric" autocomplete="off" readonly>
                        <small class="cocok" data-klinis-warn="frekuensi_napas" aria-live="polite"></small>
                        @error('frekuensi_napas')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="spo2">SpO2 (%) <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="spo2" name="spo2" data-klinis-field="spo2" value="{{ old('spo2', $klinis['spo2']) }}" placeholder="Contoh: 98" inputmode="numeric" autocomplete="off" readonly>
                        <small class="cocok" data-klinis-warn="spo2" aria-live="polite"></small>
                        @error('spo2')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="td_sistolik">Tekanan darah sistolik (mmHg) <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="td_sistolik" name="td_sistolik" data-klinis-field="td_sistolik" value="{{ old('td_sistolik', $klinis['td_sistolik']) }}" placeholder="Contoh: 120" inputmode="numeric" autocomplete="off" readonly>
                        <small class="cocok" data-klinis-warn="td_sistolik" aria-live="polite"></small>
                        @error('td_sistolik')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="td_diastolik">Tekanan darah diastolik (mmHg) <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="td_diastolik" name="td_diastolik" data-klinis-field="td_diastolik" value="{{ old('td_diastolik', $klinis['td_diastolik']) }}" placeholder="Contoh: 80" inputmode="numeric" autocomplete="off" readonly>
                        <small class="cocok" data-klinis-warn="td_diastolik" aria-live="polite"></small>
                        @error('td_diastolik')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="kesadaran">Kesadaran <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="kesadaran" name="kesadaran" data-klinis-field="kesadaran" required disabled>
                            @foreach (\App\Support\KlinisAwal::KESADARAN as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('kesadaran', $klinis['kesadaran']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        <small class="cocok" data-klinis-warn="kesadaran" aria-live="polite"></small>
                        @error('kesadaran')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                <div class="notice warn" style="margin-top:6px">
                    <strong>Aturan TKMKB Jatim</strong>
                    <p>Klaim pneumonia anak tanpa tanda vital tidak disetujui. Bila pasien anak dan ada tanda vital kosong, peringatan muncul sejak input dan berkas belum bisa diserahkan sampai tanda vital dilengkapi.</p>
                </div>
                <div data-klinis-peringatan role="status" @if ($hasilKlinis['peringatan'] === []) hidden @endif>
                    @if ($hasilKlinis['peringatan'] !== [])
                        <div class="notice warn" style="margin-top:12px">
                            <strong>Peringatan sejak awal</strong>
                            <ul class="alasan-list">
                                @foreach ($hasilKlinis['peringatan'] as $peringatan)
                                    <li>{{ $peringatan }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <div class="data-toolbar">
                    <span class="lock-pill" data-klinis-kunci-status role="status" title="Klik Edit untuk mengubah data.">🔒 Terkunci</span>
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-outline" data-klinis-edit>✎ Edit</button>
                    <button type="submit" name="aksi" value="simpan-klinis" class="btn btn-teal" data-klinis-simpan disabled>Simpan</button>
                </div>
                <div class="gate" data-klinis-gerbang role="status">
                    @if ($hasilKlinis['lengkap'])
                        <div class="notice"><span class="gate-ico" aria-hidden="true">✓</span><div style="flex:1;min-width:0">
                            <strong>✓ Lengkap</strong> <span class="gate-count">{{ $hasilKlinis['terisi'] }} dari {{ $hasilKlinis['total'] }} kolom terisi</span>
                            <p>Keluhan, riwayat, alergi, dan semua tanda vital terisi. Silakan Simpan &amp; kirim ke dokter.</p>
                            <div class="gate-progress" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $hasilKlinis['total'] }}" aria-valuenow="{{ $hasilKlinis['terisi'] }}" aria-label="Kolom klinis terisi"><i style="width:{{ $hasilKlinis['total'] ? round($hasilKlinis['terisi'] / $hasilKlinis['total'] * 100) : 0 }}%"></i></div></div></div>
                    @else
                        <div class="notice warn"><span class="gate-ico" aria-hidden="true">✗</span><div style="flex:1;min-width:0">
                            <strong>✗ Belum lengkap</strong> <span class="gate-count">{{ $hasilKlinis['terisi'] }} dari {{ $hasilKlinis['total'] }} kolom terisi</span>
                            <p>Berkas belum bisa diserahkan ke dokter. Betulkan lewat Edit lalu Simpan:</p>
                            <ul class="alasan-list">
                                @foreach ($hasilKlinis['alasan'] as $alasan)
                                    <li>{{ $alasan }}</li>
                                @endforeach
                            </ul>
                            <div class="gate-progress" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $hasilKlinis['total'] }}" aria-valuenow="{{ $hasilKlinis['terisi'] }}" aria-label="Kolom klinis terisi"><i style="width:{{ $hasilKlinis['total'] ? round($hasilKlinis['terisi'] / $hasilKlinis['total'] * 100) : 0 }}%"></i></div></div></div>
                    @endif
                </div>
                </div>
            @elseif ($stage['slug'] === 'keputusan-lab')
                {{-- Tahap 03 produk: ringkasan klinis, penilaian, keputusan lab --}}
                @include('partials.ringkasan-klinis-awal')
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">B</span>
                    <div class="verif-head"><h3>Pekerjaan Anda di tahap ini — {{ $stage['owner'] }}</h3>
                    <p class="sub">Kerjakan langkah bernomor di bawah berurutan: klik Edit, isi/periksa, klik Simpan untuk mengunci, lalu tombol serah-terima di paling bawah.</p></div></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">1</span>
                    <div class="verif-head"><h3>Penilaian dokter</h3>
                    <p class="sub">Diagnosis kerja adalah dugaan awal dokter, bukan kode klaim dan bukan diagnosis akhir.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="penilaian_dokter">Penilaian dokter <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="penilaian_dokter" name="penilaian_dokter" data-lab-field="penilaian_dokter" rows="3" placeholder="Tinjauan keluhan, riwayat, dan tanda vital" readonly>{{ old('penilaian_dokter', $keputusanLab['penilaian_dokter']) }}</textarea>
                        @error('penilaian_dokter')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="diagnosis_kerja">Diagnosis kerja / dugaan awal <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="diagnosis_kerja" name="diagnosis_kerja" data-lab-field="diagnosis_kerja" value="{{ old('diagnosis_kerja', $keputusanLab['diagnosis_kerja']) }}" placeholder="Contoh: Demam akut — dugaan infeksi" autocomplete="off" readonly>
                        @error('diagnosis_kerja')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="diagnosis_banding">Diagnosis banding (bila ada)</label>
                        <input class="input" id="diagnosis_banding" name="diagnosis_banding" data-lab-field="diagnosis_banding" value="{{ old('diagnosis_banding', $keputusanLab['diagnosis_banding']) }}" placeholder="Kemungkinan lain yang dipertimbangkan" autocomplete="off" readonly>
                        @error('diagnosis_banding')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                </div>

                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">2</span>
                    <div class="verif-head"><h3>Pilih keputusan lab &amp; isi jalurnya</h3>
                    <p class="sub">Pilih satu jalur: perlu lab (order ke tahap 04) atau tanpa lab (alasan + pemantauan). Isian jalur yang dipilih wajib lengkap.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="keputusan">Keputusan pemeriksaan lab <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="keputusan" name="keputusan" data-lab-field="keputusan" disabled>
                            <option value="" @selected(old('keputusan', $keputusanLab['keputusan']) === '')>— pilih —</option>
                            <option value="perlu" @selected(old('keputusan', $keputusanLab['keputusan']) === 'perlu')>Perlu pemeriksaan lab — serahkan ke petugas laboratorium (tahap 04)</option>
                            <option value="tidak" @selected(old('keputusan', $keputusanLab['keputusan']) === 'tidak')>Tidak perlu pemeriksaan lab — lanjut analisis dokter tanpa lab</option>
                        </select>
                        @error('keputusan')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                <div data-lab-blok="perlu" @if(old('keputusan', $keputusanLab['keputusan']) !== 'perlu') hidden @endif>
                    <p class="sub" style="margin:10px 0 4px"><strong>Jenis pemeriksaan yang diminta</strong> <span class="req" aria-hidden="true">*</span> — pilih minimal satu, atau tulis pemeriksaan lain.</p>
                    <div class="lab-cek-grid">
                        @foreach (\App\Support\KeputusanLab::PEMERIKSAAN as $nama)
                            <label class="lab-cek {{ in_array($nama, old('pemeriksaan', $keputusanLab['pemeriksaan']), true) ? 'terpilih' : '' }}">
                                <input type="checkbox" name="pemeriksaan[]" value="{{ $nama }}" data-lab-cek @checked(in_array($nama, old('pemeriksaan', $keputusanLab['pemeriksaan']), true)) disabled>
                                <span>{{ $nama }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="form-grid">
                        <div class="field span-2"><label for="pemeriksaan_lain">Pemeriksaan lain (bila tidak ada di daftar)</label>
                            <input class="input" id="pemeriksaan_lain" name="pemeriksaan_lain" data-lab-field="pemeriksaan_lain" value="{{ old('pemeriksaan_lain', $keputusanLab['pemeriksaan_lain']) }}" placeholder="Contoh: NS1 dengue" autocomplete="off" readonly></div>
                        <div class="field span-2"><label for="indikasi_lab">Indikasi / alasan pemeriksaan lab <span class="req" aria-hidden="true">*</span></label>
                            <textarea class="input" id="indikasi_lab" name="indikasi_lab" data-lab-field="indikasi_lab" rows="2" placeholder="Mengapa pemeriksaan ini dibutuhkan untuk pasien ini" readonly>{{ old('indikasi_lab', $keputusanLab['indikasi_lab']) }}</textarea></div>
                        <div class="field"><label for="prioritas_lab">Prioritas pemeriksaan <span class="req" aria-hidden="true">*</span></label>
                            <select class="input" id="prioritas_lab" name="prioritas_lab" data-lab-field="prioritas_lab" disabled>
                                <option value="" @selected(old('prioritas_lab', $keputusanLab['prioritas_lab']) === '')>— pilih —</option>
                                @foreach (\App\Support\KeputusanLab::PRIORITAS as $pilihan)
                                    <option value="{{ $pilihan }}" @selected(old('prioritas_lab', $keputusanLab['prioritas_lab']) === $pilihan)>{{ $pilihan }}</option>
                                @endforeach
                            </select></div>
                        <div class="field"><label for="persiapan_lab">Persiapan pasien</label>
                            <input class="input" id="persiapan_lab" name="persiapan_lab" data-lab-field="persiapan_lab" value="{{ old('persiapan_lab', $keputusanLab['persiapan_lab']) }}" placeholder="Contoh: Tidak perlu puasa / puasa 8 jam" autocomplete="off" readonly></div>
                        <div class="field span-2"><label for="catatan_lab">Catatan untuk laboratorium</label>
                            <textarea class="input" id="catatan_lab" name="catatan_lab" data-lab-field="catatan_lab" rows="2" placeholder="Catatan spesimen atau hal yang perlu diperhatikan lab" readonly>{{ old('catatan_lab', $keputusanLab['catatan_lab']) }}</textarea></div>
                    </div>
                </div>
                <div data-lab-blok="tidak" @if(old('keputusan', $keputusanLab['keputusan']) !== 'tidak') hidden @endif>
                    <div class="form-grid">
                        <div class="field span-2"><label for="alasan_tanpa_lab">Alasan tidak perlu pemeriksaan lab <span class="req" aria-hidden="true">*</span></label>
                            <textarea class="input" id="alasan_tanpa_lab" name="alasan_tanpa_lab" data-lab-field="alasan_tanpa_lab" rows="2" placeholder="Mengapa evaluasi awal cukup tanpa lab" readonly>{{ old('alasan_tanpa_lab', $keputusanLab['alasan_tanpa_lab']) }}</textarea></div>
                        <div class="field span-2"><label for="rencana_pemantauan">Rencana pemantauan / tindak lanjut <span class="req" aria-hidden="true">*</span></label>
                            <textarea class="input" id="rencana_pemantauan" name="rencana_pemantauan" data-lab-field="rencana_pemantauan" rows="2" placeholder="Terapi awal, kontrol ulang, atau observasi yang direncanakan" readonly>{{ old('rencana_pemantauan', $keputusanLab['rencana_pemantauan']) }}</textarea></div>
                        <div class="field span-2"><label for="tanda_bahaya_kembali">Tanda bahaya — segera kembali bila <span class="req" aria-hidden="true">*</span></label>
                            <textarea class="input" id="tanda_bahaya_kembali" name="tanda_bahaya_kembali" data-lab-field="tanda_bahaya_kembali" rows="2" placeholder="Gejala yang mengharuskan pasien segera kembali / ke IGD" readonly>{{ old('tanda_bahaya_kembali', $keputusanLab['tanda_bahaya_kembali']) }}</textarea></div>
                    </div>
                </div>
                <div class="data-toolbar">
                    <span class="lock-pill" data-lab-kunci-status role="status" title="Klik Edit untuk mengubah data.">🔒 Terkunci</span>
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-outline" data-lab-edit>✎ Edit</button>
                    <button type="submit" name="aksi" value="simpan-keputusan-lab" class="btn btn-teal" data-lab-simpan disabled>Simpan</button>
                </div>
                <div class="gate" data-lab-gerbang role="status">
                    @if ($hasilKeputusanLab['lengkap'])
                        <div class="notice"><span class="gate-ico" aria-hidden="true">✓</span><div style="flex:1;min-width:0">
                            <strong>✓ Lengkap — {{ $hasilKeputusanLab['perlu'] ? 'perlu pemeriksaan lab' : 'tanpa pemeriksaan lab' }}</strong>
                            <p>{{ $hasilKeputusanLab['perlu'] ? 'Order: '.implode(', ', $hasilKeputusanLab['daftar']).' · Prioritas '.$keputusanLab['prioritas_lab'].'. Berkas bisa diserahkan ke petugas laboratorium.' : 'Alasan, rencana pemantauan, dan tanda bahaya tercatat. Berkas bisa lanjut ke analisis dokter tanpa lab.' }}</p>
                        </div></div>
                    @else
                        <div class="notice warn"><span class="gate-ico" aria-hidden="true">✗</span><div style="flex:1;min-width:0">
                            <strong>✗ Belum lengkap</strong>
                            <p>Berkas belum bisa lanjut. Betulkan lewat Edit lalu Simpan:</p>
                            <ul class="alasan-list">
                                @foreach ($hasilKeputusanLab['alasan'] as $alasan)
                                    <li>{{ $alasan }}</li>
                                @endforeach
                            </ul>
                        </div></div>
                    @endif
                </div>
                </div>
            @elseif ($stage['slug'] === 'hasil-laboratorium')
                {{-- Tahap 04 produk: order tahap 03, hasil terstruktur, bukti wajib --}}
                @include('partials.ringkasan-keputusan-lab')
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">B</span>
                    <div class="verif-head"><h3>Pekerjaan Anda di tahap ini — {{ $stage['owner'] }}</h3>
                    <p class="sub">Kerjakan langkah bernomor di bawah berurutan: klik Edit, isi/periksa, klik Simpan untuk mengunci, lalu tombol serah-terima di paling bawah.</p></div></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">1</span>
                    <div class="verif-head"><h3>Isi hasil terstruktur</h3>
                    <p class="sub">Satu baris per parameter dari pemeriksaan yang diminta dokter. Semua parameter wajib terisi; angka boleh memakai koma desimal. Flag dihitung dari nilai rujukan (contoh demo — rujukan resmi mengikuti laboratorium fasilitas).</p></div></div>
                <div class="verif-body">
                @if ($hasilHasilLab['params'] !== [])
                <div style="overflow-x:auto">
                <table class="role-table" data-hasil-tabel>
                    <thead><tr><th>Parameter</th><th>Hasil</th><th>Nilai rujukan</th><th>Flag</th></tr></thead>
                    <tbody>
                    @foreach ($hasilHasilLab['params'] as $pr)
                        @php $flag = \App\Support\HasilLab::flag($pr, $hasilLab['hasil'][$pr['kunci']] ?? ''); @endphp
                        <tr data-hasil-baris="{{ $pr['kunci'] }}" @if($flag['flag'] === 'kritis') class="baris-kritis" @endif>
                            <td>{{ $pr['nama'] }}<br><span class="sub">{{ $pr['pemeriksaan'] }}</span></td>
                            <td><input class="input hasil-input" type="text" name="hasil[{{ $pr['kunci'] }}]" value="{{ old('hasil.'.$pr['kunci'], $hasilLab['hasil'][$pr['kunci']] ?? '') }}" data-hasil-kunci="{{ $pr['kunci'] }}" data-hasil-meta="{{ json_encode($pr) }}" aria-label="Hasil {{ $pr['nama'] }}" autocomplete="off" readonly> {{ $pr['satuan'] }}</td>
                            <td>{{ \App\Support\HasilLab::rujukan($pr) }}</td>
                            <td><span class="flag-lab flag-{{ $flag['flag'] }}" data-hasil-flag="{{ $pr['kunci'] }}">{{ $flag['label'] }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                </div>
                @else
                <div class="notice warn"><strong>Tidak ada order pemeriksaan.</strong>
                    <p>Tahap 03 belum memilih jalur perlu lab, jadi tidak ada parameter hasil yang bisa diisi.</p></div>
                @endif
                </div>

                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">2</span>
                    <div class="verif-head"><h3>Lengkapi bukti hasil</h3>
                    <p class="sub">Berkas hanya bisa lanjut ke dokter bila buktinya lengkap dan hasilnya sudah disahkan laboratorium.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field"><label for="nomor_laporan">Nomor laporan laboratorium <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="nomor_laporan" name="nomor_laporan" data-hasil-field="nomor_laporan" value="{{ old('nomor_laporan', $hasilLab['nomor_laporan']) }}" placeholder="Contoh: LAB-0248" autocomplete="off" readonly></div>
                    <div class="field"><label for="tanggal_hasil">Tanggal hasil <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="tanggal_hasil" name="tanggal_hasil" data-hasil-field="tanggal_hasil" value="{{ old('tanggal_hasil', $hasilLab['tanggal_hasil']) }}" placeholder="Contoh: 18 Desember 2026" autocomplete="off" readonly></div>
                    <div class="field"><label for="petugas_lab">Nama petugas laboratorium <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="petugas_lab" name="petugas_lab" data-hasil-field="petugas_lab" value="{{ old('petugas_lab', $hasilLab['petugas_lab']) }}" placeholder="Nama + gelar petugas yang mengesahkan" autocomplete="off" readonly></div>
                    <div class="field"><label for="pengesahan">Pengesahan hasil <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="pengesahan" name="pengesahan" data-hasil-field="pengesahan" disabled>
                            <option value="" @selected(old('pengesahan', $hasilLab['pengesahan']) === '')>— pilih —</option>
                            @foreach (\App\Support\HasilLab::PENGESAHAN as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('pengesahan', $hasilLab['pengesahan']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select></div>
                    <div class="field span-2"><label for="lampiran">Lampiran laporan hasil (nama berkas) <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="lampiran" name="lampiran" data-hasil-field="lampiran" value="{{ old('lampiran', $hasilLab['lampiran']) }}" placeholder="Contoh: LAB-0248.pdf" autocomplete="off" readonly></div>
                    <div class="field span-2"><label for="catatan_hasil">Catatan laboratorium</label>
                        <textarea class="input" id="catatan_hasil" name="catatan_hasil" data-hasil-field="catatan_hasil" rows="2" placeholder="Kondisi sampel, pengulangan pemeriksaan, atau hal yang perlu diperhatikan dokter" readonly>{{ old('catatan_hasil', $hasilLab['catatan_hasil']) }}</textarea></div>
                    <div class="field span-2"><label for="kritis_dilaporkan">Nilai kritis sudah dilaporkan ke dokter (nama + jam)</label>
                        <input class="input" id="kritis_dilaporkan" name="kritis_dilaporkan" data-hasil-field="kritis_dilaporkan" value="{{ old('kritis_dilaporkan', $hasilLab['kritis_dilaporkan']) }}" placeholder="Wajib bila ada flag KRITIS — contoh: dr. Rahma, 10.15 WIB" autocomplete="off" readonly></div>
                </div>
                <div class="data-toolbar">
                    <span class="lock-pill" data-hasil-kunci-status role="status" title="Klik Edit untuk mengubah data.">🔒 Terkunci</span>
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-outline" data-hasil-edit>✎ Edit</button>
                    <button type="submit" name="aksi" value="simpan-hasil-lab" class="btn btn-teal" data-hasil-simpan disabled>Simpan</button>
                </div>
                <div class="gate" data-hasil-gerbang role="status">
                    @if ($hasilHasilLab['lengkap'])
                        <div class="notice"><span class="gate-ico" aria-hidden="true">✓</span><div style="flex:1;min-width:0">
                            <strong>✓ Lengkap — siap diserahkan ke dokter</strong>
                            @if ($hasilHasilLab['kritis'] !== [])
                                <p>🚨 Nilai KRITIS: {{ implode(', ', $hasilHasilLab['kritis']) }} — sudah dilaporkan: {{ $hasilLab['kritis_dilaporkan'] }}.</p>
                            @endif
                            <p>{{ $hasilHasilLab['abnormal'] !== [] ? '⚠ Di luar nilai rujukan: '.implode(', ', $hasilHasilLab['abnormal']).'. Flag ini ikut tampil untuk dokter di tahap 05.' : 'Semua parameter dalam nilai rujukan.' }} Berkas bisa diserahkan ke dokter pemeriksa (tahap 05).</p>
                        </div></div>
                    @else
                        <div class="notice warn"><span class="gate-ico" aria-hidden="true">✗</span><div style="flex:1;min-width:0">
                            <strong>✗ Belum lengkap</strong>
                            <p>Berkas belum bisa lanjut ke dokter. Betulkan lewat Edit lalu Simpan:</p>
                            <ul class="alasan-list">
                                @foreach ($hasilHasilLab['alasan'] as $alasan)
                                    <li>{{ $alasan }}</li>
                                @endforeach
                            </ul>
                            @if ($hasilHasilLab['kritis'] !== [])
                                <p>🚨 Nilai KRITIS: {{ implode(', ', $hasilHasilLab['kritis']) }}. Laporkan ke dokter segera dan catat nama + jamnya.</p>
                            @endif
                        </div></div>
                    @endif
                </div>
                </div>

            @elseif (in_array($stage['slug'], ['analisis-dokter', 'jalur-tanpa-laboratorium'], true))
                {{-- Tahap 05 produk: ringkasan klinis + lab/tanpa lab, analisis, diagnosis, terapi, tindakan, usulan kode AI demo --}}
                @include('partials.ringkasan-klinis-awal')
                @if ($stage['slug'] === 'analisis-dokter')
                    @include('partials.ringkasan-hasil-lab')
                @else
                    @include('partials.ringkasan-keputusan-lab')
                @endif
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">B</span>
                    <div class="verif-head"><h3>Pekerjaan Anda di tahap ini — {{ $stage['owner'] }}</h3>
                    <p class="sub">Kerjakan langkah bernomor di bawah berurutan: klik Edit, isi/periksa, klik Simpan untuk mengunci, lalu tombol serah-terima di paling bawah.</p></div></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">1</span>
                    <div class="verif-head"><h3>Analisis dan diagnosis dokter</h3>
                    <p class="sub">Dokter pemeriksa: dr. Rahma Aditya. Catatan dokter adalah sumber utama interpretasi klinis; AI demo di bawah hanya mengusulkan kode, tidak menegakkan diagnosis.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="analisis_dokter">Analisis dokter <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="analisis_dokter" name="analisis_dokter" data-analisis-field="analisis_dokter" rows="4" placeholder="Tinjauan keluhan, tanda vital, dan hasil lab / alasan tanpa lab sebagai dasar diagnosis" readonly>{{ old('analisis_dokter', $analisis['analisis_dokter']) }}</textarea>
                        @error('analisis_dokter')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="diagnosis_utama">Diagnosis utama <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="diagnosis_utama" name="diagnosis_utama" data-analisis-field="diagnosis_utama" value="{{ old('diagnosis_utama', $analisis['diagnosis_utama']) }}" placeholder="Diagnosis utama yang ditegakkan dokter" autocomplete="off" readonly>
                        @error('diagnosis_utama')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="diagnosis_sekunder">Diagnosis sekunder</label>
                        <input class="input" id="diagnosis_sekunder" name="diagnosis_sekunder" data-analisis-field="diagnosis_sekunder" value="{{ old('diagnosis_sekunder', $analisis['diagnosis_sekunder']) }}" placeholder="Diagnosis penyerta bila ada — tulis tidak ada bila memang tidak ada" autocomplete="off" readonly>
                        @error('diagnosis_sekunder')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                </div>

                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">2</span>
                    <div class="verif-head"><h3>Terapi, tindakan, dan tindak lanjut</h3>
                    <p class="sub">Tulis terapi dan tindakan yang benar-benar diberikan/dilakukan. Bila tidak ada tindakan prosedural, tulis apa adanya.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="terapi">Terapi <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="terapi" name="terapi" data-analisis-field="terapi" rows="3" placeholder="Obat dan terapi yang diberikan beserta alasannya" readonly>{{ old('terapi', $analisis['terapi']) }}</textarea>
                        @error('terapi')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="tindakan">Tindakan <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="tindakan" name="tindakan" data-analisis-field="tindakan" value="{{ old('tindakan', $analisis['tindakan']) }}" placeholder="Tindakan prosedural bila ada — atau tidak ada tindakan prosedural" autocomplete="off" readonly>
                        @error('tindakan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="tindak_lanjut">Rencana tindak lanjut / saran dokter <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="tindak_lanjut" name="tindak_lanjut" data-analisis-field="tindak_lanjut" rows="3" placeholder="Kontrol, rujukan, dan tanda bahaya untuk segera kembali" readonly>{{ old('tindak_lanjut', $analisis['tindak_lanjut']) }}</textarea>
                        @error('tindak_lanjut')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                </div>

                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">3</span>
                    <div class="verif-head"><h3>Periksa usulan kode AI demo &amp; pilih sikap dokter</h3>
                    <p class="sub">Usulan berubah mengikuti diagnosis dan tindakan di atas. Dokter memilih sikapnya; koder yang mengunci kode di tahap 07.</p></div></div>
                <div class="verif-body">
                <div class="notice warn" data-analisis-usulan role="status">
                    <span class="badge warn">DEMO — BUKAN KODE FINAL</span>
                    <p>Pencocokan kata kunci dari diagnosis dan tindakan dokter ke kamus demo kecil. Bukan keluaran model klinis, bukan kode klaim. Koder memeriksa bukti dan mengunci kode di tahap 07; dokter tetap sumber diagnosis.</p>
                    @if ($hasilAnalisis['usulan'] !== [])
                    <div style="overflow-x:auto;margin-top:10px">
                    <table class="role-table">
                        <thead><tr><th>Usulan kode</th><th>Nama (kamus demo)</th><th>Jenis</th><th>Dasar usulan</th></tr></thead>
                        <tbody>
                        @foreach ($hasilAnalisis['usulan'] as $u)
                            <tr><td><strong>{{ $u['kode'] }}</strong></td><td>{{ $u['nama'] }}</td><td>{{ $u['jenis'] }}</td><td>{{ $u['dasar'] }}</td></tr>
                        @endforeach
                        </tbody>
                    </table>
                    </div>
                    @else
                    <p style="margin-top:8px"><strong>HATI-HATI:</strong> tidak ada kata kunci diagnosis/tindakan yang cocok dengan kamus demo. Bukan berarti diagnosis salah — koder menilai dari resume dan kamus resmi.</p>
                    @endif
                </div>
                <div class="form-grid" style="margin-top:12px">
                    <div class="field span-2"><label for="sikap_usulan">Sikap dokter atas usulan kode <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="sikap_usulan" name="sikap_usulan" data-analisis-field="sikap_usulan" disabled>
                            <option value="" @selected(old('sikap_usulan', $analisis['sikap_usulan']) === '')>— pilih —</option>
                            @foreach (\App\Support\AnalisisDokter::SIKAP as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('sikap_usulan', $analisis['sikap_usulan']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('sikap_usulan')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                </div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">4</span>
                    <div class="verif-head"><h3>Opsional — penyakit memburuk, rujuk lab dulu</h3>
                    <p class="sub">Hanya bila keadaan pasien memburuk dan dokter perlu hasil lab (baru) sebelum ringkasan tahap 06. Bawaan: tidak. Bila dipilih ya, berkas diarahkan ke petugas laboratorium tahap 04 dengan order baru, tombol ke verifikator terkunci, dan sesudah hasil baru lengkap dokter meninjau ulang analisis di tahap 05 ini.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="keputusan_rujuk_lab">Keputusan rujuk lab dari tahap 05</label>
                        <select class="input" id="keputusan_rujuk_lab" name="keputusan_rujuk_lab" data-analisis-field="keputusan_rujuk_lab" disabled>
                            <option value="tidak" @selected(old('keputusan_rujuk_lab', $analisis['keputusan_rujuk_lab']) !== 'ya')>Tidak — lanjut ringkasan tahap 06 seperti biasa</option>
                            <option value="ya" @selected(old('keputusan_rujuk_lab', $analisis['keputusan_rujuk_lab']) === 'ya')>Ya — penyakit memburuk, rujuk lab dulu sebelum ringkasan</option>
                        </select></div>
                </div>
                <div data-rujuk-blok @if(old('keputusan_rujuk_lab', $analisis['keputusan_rujuk_lab']) !== 'ya') hidden @endif>
                <div class="form-grid" style="margin-top:12px">
                    <div class="field span-2"><label for="alasan_memburuk">Alasan penyakit memburuk <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="alasan_memburuk" name="alasan_memburuk" data-analisis-field="alasan_memburuk" rows="3" placeholder="Perubahan keadaan yang membuat dokter perlu lab (baru) — contoh: demam naik 39,5 °C, mulai sesak" readonly>{{ old('alasan_memburuk', $analisis['alasan_memburuk']) }}</textarea></div>
                </div>
                <p class="sub" style="margin:12px 0 4px"><strong>Jenis pemeriksaan yang diminta</strong> <span class="req" aria-hidden="true">*</span> — pilih minimal satu, atau tulis pemeriksaan lain.</p>
                <div class="lab-cek-grid">
                    @foreach (\App\Support\KeputusanLab::PEMERIKSAAN as $i => $namaPemeriksaan)
                        <label class="lab-cek {{ in_array($namaPemeriksaan, (array) old('pemeriksaan_rujuk', $analisis['pemeriksaan_rujuk']), true) ? 'terpilih' : '' }}"><input type="checkbox" class="rujuk-cek-input" name="pemeriksaan_rujuk[]" value="{{ $namaPemeriksaan }}" data-analisis-field="pemeriksaan_rujuk" @checked(in_array($namaPemeriksaan, (array) old('pemeriksaan_rujuk', $analisis['pemeriksaan_rujuk']), true)) disabled><span>{{ $namaPemeriksaan }}</span></label>
                    @endforeach
                </div>
                <div class="form-grid" style="margin-top:12px">
                    <div class="field span-2"><label for="pemeriksaan_rujuk_lain">Pemeriksaan lain (bila tidak ada di daftar)</label>
                        <input class="input" id="pemeriksaan_rujuk_lain" name="pemeriksaan_rujuk_lain" data-analisis-field="pemeriksaan_rujuk_lain" value="{{ old('pemeriksaan_rujuk_lain', $analisis['pemeriksaan_rujuk_lain']) }}" placeholder="Contoh: NS1 dengue" autocomplete="off" readonly></div>
                    <div class="field span-2"><label for="indikasi_rujuk">Indikasi / alasan rujuk lab <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="indikasi_rujuk" name="indikasi_rujuk" data-analisis-field="indikasi_rujuk" rows="2" placeholder="Mengapa pemeriksaan ini dibutuhkan sekarang" readonly>{{ old('indikasi_rujuk', $analisis['indikasi_rujuk']) }}</textarea></div>
                    <div class="field"><label for="prioritas_rujuk">Prioritas pemeriksaan <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="prioritas_rujuk" name="prioritas_rujuk" data-analisis-field="prioritas_rujuk" disabled>
                            <option value="" @selected(old('prioritas_rujuk', $analisis['prioritas_rujuk']) === '')>— pilih —</option>
                            @foreach (\App\Support\KeputusanLab::PRIORITAS as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('prioritas_rujuk', $analisis['prioritas_rujuk']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select></div>
                    <div class="field"><label for="persiapan_rujuk">Persiapan pasien</label>
                        <input class="input" id="persiapan_rujuk" name="persiapan_rujuk" data-analisis-field="persiapan_rujuk" value="{{ old('persiapan_rujuk', $analisis['persiapan_rujuk']) }}" placeholder="Contoh: Tidak perlu puasa / puasa 8 jam" autocomplete="off" readonly></div>
                    <div class="field span-2"><label for="catatan_rujuk">Catatan untuk laboratorium</label>
                        <textarea class="input" id="catatan_rujuk" name="catatan_rujuk" data-analisis-field="catatan_rujuk" rows="2" placeholder="Catatan spesimen atau hal yang perlu diperhatikan lab" readonly>{{ old('catatan_rujuk', $analisis['catatan_rujuk']) }}</textarea></div>
                </div>
                </div>
                <div class="data-toolbar">
                    <span class="lock-pill" data-analisis-kunci-status role="status" title="Klik Edit untuk mengubah data.">🔒 Terkunci</span>
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-outline" data-analisis-edit>✎ Edit</button>
                    <button type="submit" name="aksi" value="simpan-analisis-dokter" class="btn btn-teal" data-analisis-simpan disabled>Simpan</button>
                </div>
                <div class="gate" data-analisis-gerbang role="status">
                    @if ($hasilAnalisis['rujuk']['lengkap'])
                        <div class="notice"><span class="gate-ico" aria-hidden="true">✓</span><div style="flex:1;min-width:0">
                            <strong>✓ Order rujuk lab lengkap — penyakit memburuk</strong>
                            <p>Order: {{ implode(', ', $hasilAnalisis['rujuk']['daftar']) }} · Prioritas {{ $analisis['prioritas_rujuk'] }}. Berkas diarahkan ke petugas laboratorium tahap 04; tombol ke verifikator terkunci sampai hasil lab baru lengkap dan dokter meninjau ulang di tahap 05.</p>
                        </div></div>
                    @elseif ($hasilAnalisis['lengkap'])
                        <div class="notice"><span class="gate-ico" aria-hidden="true">✓</span><div style="flex:1;min-width:0">
                            <strong>✓ Lengkap — siap diserahkan ke verifikator</strong>
                            <p>Diagnosis utama: <strong>{{ $analisis['diagnosis_utama'] }}</strong>. {{ $hasilAnalisis['usulan'] !== [] ? 'Usulan kode AI demo: '.implode(', ', array_column($hasilAnalisis['usulan'], 'kode')).' ('.$analisis['sikap_usulan'].').' : 'Tidak ada usulan kode AI demo yang cocok; koder menilai dari resume.' }} Berkas bisa diserahkan ke verifikator klaim untuk ringkasan tahap 06.</p>
                        </div></div>
                    @else
                        <div class="notice warn"><span class="gate-ico" aria-hidden="true">✗</span><div style="flex:1;min-width:0">
                            <strong>✗ Belum lengkap</strong>
                            <p>Berkas belum bisa lanjut ke ringkasan tahap 06. Betulkan lewat Edit lalu Simpan:</p>
                            <ul class="alasan-list">
                                @foreach ($hasilAnalisis['alasan'] as $alasan)
                                    <li>{{ $alasan }}</li>
                                @endforeach
                            </ul>
                        </div></div>
                    @endif
                </div>
                </div>
            @elseif ($stage['slug'] === 'ringkasan-klasifikasi')
                {{-- Tahap 06 produk: resume terstruktur tahap 01-05, cek kelengkapan bukti, keputusan verifikator --}}
                @include('partials.ringkasan-klinis-awal')
                @if ($hasilKeputusanLab['tidak'])
                    @include('partials.ringkasan-keputusan-lab')
                @else
                    @include('partials.ringkasan-hasil-lab')
                @endif
                @include('partials.ringkasan-analisis-dokter')
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">B</span>
                    <div class="verif-head"><h3>Pekerjaan Anda di tahap ini — {{ $stage['owner'] }}</h3>
                    <p class="sub">Kerjakan langkah bernomor di bawah berurutan: klik Edit, isi/periksa, klik Simpan untuk mengunci, lalu tombol serah-terima di paling bawah.</p></div></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">1</span>
                    <div class="verif-head"><h3>Cek kelengkapan bukti tahap 01–05</h3>
                    <p class="sub">Setiap tahap dinilai dari data yang benar-benar tercatat. ⚠ Perhatian dicatat untuk tahap 07 dan tidak menghalangi; ✗ Kurang menghalangi lanjut sampai dilengkapi tahap terkait.</p></div></div>
                <div class="verif-body">
                <div class="row-list">
                    @foreach ($hasilResume['bukti']['items'] as $itemBukti)
                        <div class="row-item">
                            <span>
                                <strong>Tahap {{ $itemBukti['tahap'] }} — {{ $itemBukti['label'] }}</strong>
                                <small>{{ $itemBukti['detail'] }}</small>
                            </span>
                            <span class="badge {{ $itemBukti['status'] === 'ok' ? 'ok' : 'warn' }}">{{ ['ok' => '✓ Lengkap', 'warn' => '⚠ Perhatian', 'bad' => '✗ Kurang'][$itemBukti['status']] }}</span>
                        </div>
                    @endforeach
                </div>
                </div>

                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">2</span>
                    <div class="verif-head"><h3>Tulis ringkasan kasus &amp; putuskan kelengkapan</h3>
                    <p class="sub">Tulis ringkasan kasus dengan kata sendiri berdasarkan bukti di atas, lalu putuskan lengkap atau ditahan. Data terkunci — klik <strong>Edit</strong> untuk mengubah, <strong>Simpan</strong> untuk mengunci lagi.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="ringkasan_kasus">Ringkasan kasus <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="ringkasan_kasus" name="ringkasan_kasus" data-resume-field="ringkasan_kasus" rows="5" placeholder="Keluhan, temuan klinis/lab atau alasan tanpa lab, diagnosis utama, terapi/tindakan, dan tindak lanjut dalam satu ringkasan" readonly>{{ old('ringkasan_kasus', $resume['ringkasan_kasus']) }}</textarea>
                        @error('ringkasan_kasus')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="catatan_kekurangan">Catatan kekurangan / perhatian</label>
                        <textarea class="input" id="catatan_kekurangan" name="catatan_kekurangan" data-resume-field="catatan_kekurangan" rows="3" placeholder="Kekurangan bukti atau catatan perhatian untuk tahap 07 — wajib bila resume ditahan" readonly>{{ old('catatan_kekurangan', $resume['catatan_kekurangan']) }}</textarea>
                        @error('catatan_kekurangan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="keputusan_resume">Keputusan kelengkapan <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="keputusan_resume" name="keputusan_resume" data-resume-field="keputusan_resume" disabled>
                            <option value="" @selected(old('keputusan_resume', $resume['keputusan_resume']) === '')>— pilih —</option>
                            @foreach (\App\Support\ResumeKlaim::KEPUTUSAN as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('keputusan_resume', $resume['keputusan_resume']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('keputusan_resume')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                <div class="data-toolbar">
                    <span class="lock-pill" data-resume-kunci-status role="status" title="Klik Edit untuk mengubah data.">🔒 Terkunci</span>
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-outline" data-resume-edit>✎ Edit</button>
                    <button type="submit" name="aksi" value="simpan-resume" class="btn btn-teal" data-resume-simpan disabled>Simpan</button>
                </div>
                <div class="gate" data-resume-gerbang role="status">
                    @if ($hasilResume['lengkap'])
                        <div class="notice"><span class="gate-ico" aria-hidden="true">✓</span><div style="flex:1;min-width:0">
                            <strong>✓ Lengkap — siap pencocokan regulasi</strong>
                            <p>Bukti tahap 01–05 lengkap{{ $hasilResume['bukti']['perhatian'] > 0 ? ' dengan '.$hasilResume['bukti']['perhatian'].' catatan perhatian untuk tahap 07' : '' }}. Keputusan: <strong>{{ $resume['keputusan_resume'] }}</strong>. Berkas bisa lanjut ke pencocokan regulasi tahap 07.</p>
                        </div></div>
                    @else
                        <div class="notice warn"><span class="gate-ico" aria-hidden="true">✗</span><div style="flex:1;min-width:0">
                            <strong>✗ Belum lengkap</strong>
                            <p>Berkas belum bisa lanjut ke pencocokan regulasi tahap 07. Betulkan lewat Edit lalu Simpan:</p>
                            <ul class="alasan-list">
                                @foreach ($hasilResume['alasan'] as $alasan)
                                    <li>{{ $alasan }}</li>
                                @endforeach
                            </ul>
                        </div></div>
                    @endif
                </div>
                </div>
            @elseif ($stage['slug'] === 'pencocokan-regulasi')
                {{-- Tahap 07 produk: koder mengunci kode, mesin aturan empat lapis, verifikator memeriksa --}}
                <div class="notice warn"><strong>AI demo — bukan AI sungguhan, manusia yang memutuskan.</strong>
                    <p>Kamus ICD-IM resmi belum ada (syarat Fase 0). Di demo satu akun menjalankan dua keputusan terpisah (koder lalu verifikator); di produksi keduanya orang berbeda.</p></div>
                @include('partials.ringkasan-resume')
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">05</span>
                    <div class="verif-head"><h3>Dari tahap 05 — Usulan kode AI demo (hanya-baca)</h3>
                    <p class="sub">Bahan pertimbangan koder, bukan kode final dan bukan isian tahap ini.</p></div></div>
                <div class="verif-body">
                <div class="notice warn">
                    <span class="badge warn">DEMO — BUKAN KODE FINAL</span>
                    <p>Pencocokan kata kunci diagnosis/tindakan dokter ke kamus demo kecil. Koder memeriksa bukti resume di atas lalu mengunci kode; dokter tetap sumber diagnosis.</p>
                    @if ($hasilAnalisis['usulan'] !== [])
                    <div style="overflow-x:auto;margin-top:10px">
                    <table class="role-table">
                        <thead><tr><th>Usulan kode</th><th>Nama (kamus demo)</th><th>Jenis</th><th>Dasar usulan</th></tr></thead>
                        <tbody>
                        @foreach ($hasilAnalisis['usulan'] as $u)
                            <tr><td><strong>{{ $u['kode'] }}</strong></td><td>{{ $u['nama'] }}</td><td>{{ $u['jenis'] }}</td><td>{{ $u['dasar'] }}</td></tr>
                        @endforeach
                        </tbody>
                    </table>
                    </div>
                    @else
                    <p style="margin-top:8px"><strong>HATI-HATI:</strong> tidak ada kata kunci diagnosis/tindakan yang cocok dengan kamus demo. Bukan berarti diagnosis salah — koder menilai dari resume dan kamus resmi.</p>
                    @endif
                </div>
                </div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">B</span>
                    <div class="verif-head"><h3>Pekerjaan Anda di tahap ini — {{ $stage['owner'] }}</h3>
                    <p class="sub">Kerjakan langkah bernomor di bawah berurutan: klik Edit, isi/periksa, klik Simpan untuk mengunci, lalu tombol serah-terima di paling bawah.</p></div></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">1</span>
                    <div class="verif-head"><h3>Koder mengunci kode</h3>
                    <p class="sub">Isi kode dari resume dan bukti, bukan dari tarif. AI dan query tidak melihat tarif. Data terkunci — klik Edit untuk mengubah, Simpan untuk mengunci lagi.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field"><label for="kode_utama">Kode diagnosis utama (ICD-10) <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="kode_utama" name="kode_utama" data-regulasi-field="kode_utama" value="{{ old('kode_utama', $regulasi['kode_utama']) }}" placeholder="Contoh: J06.9" autocomplete="off" readonly>
                        @error('kode_utama')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="kode_sekunder">Kode diagnosis sekunder (ICD-10, bila ada)</label>
                        <input class="input" id="kode_sekunder" name="kode_sekunder" data-regulasi-field="kode_sekunder" value="{{ old('kode_sekunder', $regulasi['kode_sekunder']) }}" placeholder="Komorbiditas/komplikasi yang dievaluasi atau diobati" autocomplete="off" readonly>
                        @error('kode_sekunder')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="kode_tindakan">Kode tindakan (ICD-9-CM, bila ada)</label>
                        <input class="input" id="kode_tindakan" name="kode_tindakan" data-regulasi-field="kode_tindakan" value="{{ old('kode_tindakan', $regulasi['kode_tindakan']) }}" placeholder="Contoh: 47.09 — kosongkan bila tanpa tindakan" autocomplete="off" readonly>
                        @error('kode_tindakan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="mode_grouping">Mode grouping <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="mode_grouping" name="mode_grouping" data-regulasi-field="mode_grouping" disabled>
                            <option value="" @selected(old('mode_grouping', $regulasi['mode_grouping']) === '')>— pilih —</option>
                            @foreach (\App\Support\PencocokanRegulasi::MODE_GROUPING as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('mode_grouping', $regulasi['mode_grouping']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('mode_grouping')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="catatan_koder">Catatan koder (dasar kode dari resume) <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="catatan_koder" name="catatan_koder" data-regulasi-field="catatan_koder" rows="3" placeholder="Bukti resume yang mendukung tiap kode; dokumen BA 2024 bila terpicu" readonly>{{ old('catatan_koder', $regulasi['catatan_koder']) }}</textarea>
                        @error('catatan_koder')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="keputusan_koder">Keputusan koder <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="keputusan_koder" name="keputusan_koder" data-regulasi-field="keputusan_koder" disabled>
                            <option value="" @selected(old('keputusan_koder', $regulasi['keputusan_koder']) === '')>— pilih —</option>
                            @foreach (\App\Support\PencocokanRegulasi::KEPUTUSAN_KODER as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('keputusan_koder', $regulasi['keputusan_koder']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('keputusan_koder')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                </div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">2</span>
                    <div class="verif-head"><h3>Periksa temuan mesin aturan empat lapis</h3>
                    <p class="sub">Peringkat kepercayaan sumber: 1 BA resmi/peraturan, 2 kamus standar, 3 materi workshop, 4 penuntun pribadi. Aturan peringkat 3–4 hanya HATI-HATI (kuning) sampai divalidasi komite klaim; pelanggaran peringkat 1–2 BERHENTI (merah).</p></div></div>
                <div class="verif-body" data-regulasi-temuan>
                @php
                    $namaLapis = [0 => 'Resume tahap 06', 1 => 'Lapis 1 · Kamus ICD-10 / ICD-9-CM', 2 => 'Lapis 2 · Kaidah INA-CBG / iDRG', 3 => 'Lapis 3 · Kriteria bukti', 4 => 'Lapis 4 · BA Kemenkes–BPJS 2024'];
                    $chipLapis = ['ok' => '✓ Aman', 'warn' => '⚠ Hati-hati', 'bad' => '✗ Berhenti'];
                @endphp
                @foreach ($namaLapis as $lapis => $nama)
                    @php $itemsLapis = array_filter($hasilRegulasi['temuan'], fn ($x) => $x['lapis'] === $lapis); @endphp
                    @if ($itemsLapis !== [])
                        <h4 style="margin:16px 0 8px">{{ $nama }}</h4>
                        <div class="row-list">
                        @foreach ($itemsLapis as $item)
                            <div class="row-item">
                                <span><strong>{{ $item['judul'] }}</strong><small>{{ $item['detail'] }}</small></span>
                                <span class="badge {{ $item['status'] === 'ok' ? 'ok' : 'warn' }}">{{ $chipLapis[$item['status']] }}</span>
                            </div>
                        @endforeach
                        </div>
                    @endif
                @endforeach
                </div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">3</span>
                    <div class="verif-head"><h3>Verifikator memeriksa &amp; memutuskan</h3>
                    <p class="sub">Periksa kode terkunci terhadap resume, temuan mesin aturan, dan dokumen aslinya. Status HATI-HATI wajib alasan tercatat.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="catatan_verifikator">Catatan verifikator</label>
                        <textarea class="input" id="catatan_verifikator" name="catatan_verifikator" data-regulasi-field="catatan_verifikator" rows="3" placeholder="Bukti yang diperiksa; wajib bila status HATI-HATI" readonly>{{ old('catatan_verifikator', $regulasi['catatan_verifikator']) }}</textarea>
                        @error('catatan_verifikator')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="keputusan_verifikator">Keputusan verifikator <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="keputusan_verifikator" name="keputusan_verifikator" data-regulasi-field="keputusan_verifikator" disabled>
                            <option value="" @selected(old('keputusan_verifikator', $regulasi['keputusan_verifikator']) === '')>— pilih —</option>
                            @foreach (\App\Support\PencocokanRegulasi::KEPUTUSAN_VERIFIKATOR as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('keputusan_verifikator', $regulasi['keputusan_verifikator']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('keputusan_verifikator')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                <div class="data-toolbar">
                    <span class="lock-pill" data-regulasi-kunci-status role="status" title="Klik Edit untuk mengubah data.">🔒 Terkunci</span>
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-outline" data-regulasi-edit>✎ Edit</button>
                    <button type="submit" name="aksi" value="simpan-regulasi" class="btn btn-teal" data-regulasi-simpan disabled>Simpan</button>
                </div>
                <div class="gate" data-regulasi-gerbang role="status">
                    @if ($hasilRegulasi['lengkap'])
                        <div class="notice"><span class="gate-ico" aria-hidden="true">✓</span><div style="flex:1;min-width:0">
                            <strong>Gerbang: {{ $hasilRegulasi['status'] }} ({{ \App\Support\PencocokanRegulasi::istilah($hasilRegulasi['status']) }}) — siap konfirmasi manusia tahap 08</strong>
                            <p>Koder mengunci kode, verifikator menyetujui{{ $hasilRegulasi['status'] === 'HATI-HATI' ? ' dengan alasan tercatat (dua kunci)' : '' }}. Hasil dibaca: AMAN = Ditanggung, HATI-HATI = Bersyarat, BERHENTI = Tidak ditanggung. Berkas bisa lanjut ke konfirmasi manusia tahap 08; hasil belum disampaikan ke pasien sebelum tahap itu.</p>
                        </div></div>
                    @else
                        <div class="notice warn"><span class="gate-ico" aria-hidden="true">✗</span><div style="flex:1;min-width:0">
                            <strong>Gerbang: {{ $hasilRegulasi['status'] }} ({{ \App\Support\PencocokanRegulasi::istilah($hasilRegulasi['status']) }}) — belum bisa lanjut</strong>
                            <p>Betulkan lewat Edit lalu Simpan:</p>
                            <ul class="alasan-list">
                                @foreach ($hasilRegulasi['alasan'] as $alasan)
                                    <li>{{ $alasan }}</li>
                                @endforeach
                            </ul>
                        </div></div>
                    @endif
                </div>
                </div>
            @elseif ($stage['slug'] === 'konfirmasi-manusia')
                {{-- Tahap 08 produk: konfirmasi manusia internal sebelum pasien diberi tahu --}}
                <div class="notice warn"><strong>AI tidak memutuskan sendiri.</strong>
                    <p>Hasil tahap 07 wajib dikonfirmasi manusia internal sebelum pasien diberi tahu, terutama Bersyarat (HATI-HATI) dan Tidak ditanggung (BERHENTI).</p></div>
                @include('partials.ringkasan-regulasi')
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">B</span>
                    <div class="verif-head"><h3>Pekerjaan Anda di tahap ini — {{ $stage['owner'] }}</h3>
                    <p class="sub">Kerjakan langkah bernomor di bawah berurutan: klik Edit, isi/periksa, klik Simpan untuk mengunci, lalu tombol serah-terima di paling bawah.</p></div></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">1</span>
                    <div class="verif-head"><h3>Konfirmasi internal oleh koder/verifikator</h3>
                    <p class="sub">Periksa ringkasan tahap 07 di atas: kode terkunci, gerbang dan istilahnya, keputusan verifikator. Penahanan menghentikan penyampaian ke pasien/keluarga. Data terkunci — klik Edit untuk mengubah, Simpan untuk mengunci lagi.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="catatan_konfirmasi">Catatan konfirmasi (dasar konfirmasi/penahanan) <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="catatan_konfirmasi" name="catatan_konfirmasi" data-konfirmasi-field="catatan_konfirmasi" rows="3" placeholder="Dasar manusia internal mengonfirmasi atau menahan penyampaian hasil" readonly>{{ old('catatan_konfirmasi', $konfirmasi['catatan_konfirmasi']) }}</textarea>
                        @error('catatan_konfirmasi')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="keputusan_konfirmasi">Keputusan konfirmasi manusia <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="keputusan_konfirmasi" name="keputusan_konfirmasi" data-konfirmasi-field="keputusan_konfirmasi" disabled>
                            <option value="" @selected(old('keputusan_konfirmasi', $konfirmasi['keputusan_konfirmasi']) === '')>— pilih —</option>
                            @foreach (\App\Support\KonfirmasiManusia::KEPUTUSAN as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('keputusan_konfirmasi', $konfirmasi['keputusan_konfirmasi']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('keputusan_konfirmasi')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                </div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">2</span>
                    <div class="verif-head"><h3>Catat penyampaian oleh admin/dokter ke pasien/keluarga</h3>
                    <p class="sub">Sesudah konfirmasi internal, admin atau dokter yang menyampaikan hasil. Sistem dan AI tidak menyampaikan sendiri.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field"><label for="penyampai">Penyampai <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="penyampai" name="penyampai" data-konfirmasi-field="penyampai" disabled>
                            <option value="" @selected(old('penyampai', $konfirmasi['penyampai']) === '')>— pilih —</option>
                            @foreach (\App\Support\KonfirmasiManusia::PENYAMPAI as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('penyampai', $konfirmasi['penyampai']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('penyampai')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="penyampaian">Penyampaian ke pasien/keluarga <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="penyampaian" name="penyampaian" data-konfirmasi-field="penyampaian" disabled>
                            <option value="" @selected(old('penyampaian', $konfirmasi['penyampaian']) === '')>— pilih —</option>
                            @foreach (\App\Support\KonfirmasiManusia::PENYAMPAIAN as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('penyampaian', $konfirmasi['penyampaian']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('penyampaian')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                <div class="data-toolbar">
                    <span class="lock-pill" data-konfirmasi-kunci-status role="status" title="Klik Edit untuk mengubah data.">🔒 Terkunci</span>
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-outline" data-konfirmasi-edit>✎ Edit</button>
                    <button type="submit" name="aksi" value="simpan-konfirmasi" class="btn btn-teal" data-konfirmasi-simpan disabled>Simpan</button>
                </div>
                <div class="gate" data-konfirmasi-gerbang role="status">
                    @if ($hasilKonfirmasi['lengkap'])
                        <div class="notice"><span class="gate-ico" aria-hidden="true">✓</span><div style="flex:1;min-width:0">
                            <strong>✓ {{ $hasilKonfirmasi['status'] }}</strong>
                            <p>Berkas bisa lanjut ke penetapan dan pengajuan tahap 09 oleh petugas berwenang.</p>
                        </div></div>
                    @else
                        <div class="notice warn"><span class="gate-ico" aria-hidden="true">✗</span><div style="flex:1;min-width:0">
                            <strong>✗ Belum lengkap — {{ $hasilKonfirmasi['status'] }}</strong>
                            <p>Betulkan lewat Edit lalu Simpan:</p>
                            <ul class="alasan-list">
                                @foreach ($hasilKonfirmasi['alasan'] as $alasan)
                                    <li>{{ $alasan }}</li>
                                @endforeach
                            </ul>
                        </div></div>
                    @endif
                </div>
                </div>
            @elseif ($stage['slug'] === 'penetapan-dan-klaim')
                {{-- Tahap 09 produk: petugas berwenang menetapkan + mengajukan e-Klaim simulasi --}}
                <div class="notice warn"><strong>Simulasi — belum tersambung BPJS.</strong>
                    <p>Pengajuan lewat e-Klaim/INA-CBG di sini simulasi berlabel, bukan VClaim/e-Klaim sungguhan; konektor disediakan tim pengembang dan kredensial dipasang rumah sakit. Sistem tidak mengajukan sendiri.</p></div>
                @include('partials.ringkasan-regulasi')
                @include('partials.ringkasan-konfirmasi')
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">B</span>
                    <div class="verif-head"><h3>Pekerjaan Anda di tahap ini — {{ $stage['owner'] }}</h3>
                    <p class="sub">Kerjakan langkah bernomor di bawah berurutan: klik Edit, isi/periksa, klik Simpan untuk mengunci, lalu tombol serah-terima di paling bawah.</p></div></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">1</span>
                    <div class="verif-head"><h3>Petugas berwenang menetapkan klaim</h3>
                    <p class="sub">Dasarnya rujukan di atas: grouping final tahap 07, konfirmasi tahap 08, dan nomor SEP pada rincian tahap 01. Nomor referensi contoh: SIM-{{ $caseFile['id'] }}. Penahanan menghentikan pengajuan.</p></div></div>
                <div class="verif-body">
                <div class="notice" style="margin-top:12px">
                    <strong>{{ \App\Support\PenetapanKlaim::CONTOH_PILOT['label'] }}</strong>
                    <p>{{ \App\Support\PenetapanKlaim::CONTOH_PILOT['sebelum'] }} → {{ \App\Support\PenetapanKlaim::CONTOH_PILOT['sesudah'] }}, selisih {{ \App\Support\PenetapanKlaim::CONTOH_PILOT['selisih'] }}. {{ \App\Support\PenetapanKlaim::CONTOH_PILOT['sebab'] }}</p>
                </div>
                <div class="form-grid" style="margin-top:12px">
                    <div class="field span-2"><label for="catatan_penetapan">Catatan penetapan (dasar penetapan/penahanan) <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="catatan_penetapan" name="catatan_penetapan" data-penetapan-field="catatan_penetapan" rows="3" placeholder="Dasar petugas berwenang menetapkan atau menahan pengajuan" readonly>{{ old('catatan_penetapan', $penetapan['catatan_penetapan']) }}</textarea>
                        @error('catatan_penetapan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="keputusan_penetapan">Keputusan penetapan <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="keputusan_penetapan" name="keputusan_penetapan" data-penetapan-field="keputusan_penetapan" disabled>
                            <option value="" @selected(old('keputusan_penetapan', $penetapan['keputusan_penetapan']) === '')>— pilih —</option>
                            @foreach (\App\Support\PenetapanKlaim::KEPUTUSAN as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('keputusan_penetapan', $penetapan['keputusan_penetapan']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('keputusan_penetapan')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                </div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">2</span>
                    <div class="verif-head"><h3>Catat pengajuan manusia lewat e-Klaim (simulasi)</h3>
                    <p class="sub">Sistem tidak mengajukan sendiri dan tidak ada auto-submit. Petugas manusia yang mengajukan; di demo ini hanya dicatat sebagai simulasi.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="konfirmasi_ajukan">Konfirmasi pengajuan manusia <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="konfirmasi_ajukan" name="konfirmasi_ajukan" data-penetapan-field="konfirmasi_ajukan" disabled>
                            <option value="" @selected(old('konfirmasi_ajukan', $penetapan['konfirmasi_ajukan']) === '')>— pilih —</option>
                            @foreach (\App\Support\PenetapanKlaim::KONFIRMASI_AJUKAN as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('konfirmasi_ajukan', $penetapan['konfirmasi_ajukan']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('konfirmasi_ajukan')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                <div class="data-toolbar">
                    <span class="lock-pill" data-penetapan-kunci-status role="status" title="Klik Edit untuk mengubah data.">🔒 Terkunci</span>
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-outline" data-penetapan-edit>✎ Edit</button>
                    <button type="submit" name="aksi" value="simpan-penetapan" class="btn btn-teal" data-penetapan-simpan disabled>Simpan</button>
                </div>
                <div class="gate" data-penetapan-gerbang role="status">
                    @if ($hasilPenetapan['lengkap'])
                        <div class="notice"><span class="gate-ico" aria-hidden="true">✓</span><div style="flex:1;min-width:0">
                            <strong>✓ {{ $hasilPenetapan['status'] }}</strong>
                            <p>Berkas bisa lanjut ke audit log dan umpan balik tahap 10.</p>
                        </div></div>
                    @else
                        <div class="notice warn"><span class="gate-ico" aria-hidden="true">✗</span><div style="flex:1;min-width:0">
                            <strong>✗ Belum lengkap — {{ $hasilPenetapan['status'] }}</strong>
                            <p>Betulkan lewat Edit lalu Simpan:</p>
                            <ul class="alasan-list">
                                @foreach ($hasilPenetapan['alasan'] as $alasan)
                                    <li>{{ $alasan }}</li>
                                @endforeach
                            </ul>
                        </div></div>
                    @endif
                </div>
                </div>
            @elseif ($stage['slug'] === 'audit-umpan-balik')
                {{-- Tahap 10 produk: audit hash-chain + umpan balik BPJS simulasi, tidak belajar otomatis --}}
                <div class="notice warn"><strong>Umpan balik bukan pembelajaran otomatis.</strong>
                    <p>Hasil BPJS di sini simulasi (Disetujui/Pending/Dikoreksi), bukan keputusan BPJS sungguhan. Pending = diminta kelengkapan/konfirmasi, bukan uang hilang. Perubahan aturan hanya lewat peninjauan, validasi, dan rilis berversi.</p></div>
                @include('partials.ringkasan-penetapan')
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">B</span>
                    <div class="verif-head"><h3>Pekerjaan Anda di tahap ini — {{ $stage['owner'] }}</h3>
                    <p class="sub">Kerjakan langkah bernomor di bawah berurutan: klik Edit, isi/periksa, klik Simpan untuk mengunci, lalu tombol serah-terima di paling bawah.</p></div></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">1</span>
                    <div class="verif-head"><h3>Catat hasil verifikasi BPJS (simulasi)</h3>
                    <p class="sub">Disetujui, Pending, atau Dikoreksi. Alasan dan tindak lanjut wajib untuk Pending/Dikoreksi. Data terkunci — klik Edit untuk mengubah, Simpan untuk mengunci lagi.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="hasil_bpjs">Hasil verifikasi BPJS simulasi <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="hasil_bpjs" name="hasil_bpjs" data-audit-field="hasil_bpjs" disabled>
                            <option value="" @selected(old('hasil_bpjs', $audit['hasil_bpjs']) === '')>— pilih —</option>
                            @foreach (\App\Support\AuditUmpanBalik::HASIL_BPJS as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('hasil_bpjs', $audit['hasil_bpjs']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('hasil_bpjs')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="alasan_hasil">Alasan hasil</label>
                        <textarea class="input" id="alasan_hasil" name="alasan_hasil" data-audit-field="alasan_hasil" rows="3" placeholder="Dasar hasil dari verifikator BPJS simulasi; wajib untuk Pending/Dikoreksi" readonly>{{ old('alasan_hasil', $audit['alasan_hasil']) }}</textarea>
                        @error('alasan_hasil')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="tindak_lanjut">Tindak lanjut</label>
                        <textarea class="input" id="tindak_lanjut" name="tindak_lanjut" data-audit-field="tindak_lanjut" rows="3" placeholder="Kelengkapan, koreksi, atau arsip; wajib untuk Pending/Dikoreksi" readonly>{{ old('tindak_lanjut', $audit['tindak_lanjut']) }}</textarea>
                        @error('tindak_lanjut')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                </div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">2</span>
                    <div class="verif-head"><h3>Catat status aturan</h3>
                    <p class="sub">Usulan perubahan tidak langsung mengubah aturan/model: harus ditinjau, divalidasi, dan dirilis berversi. Tidak ada pembelajaran otomatis.</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="status_aturan">Status aturan <span class="req" aria-hidden="true">*</span></label>
                        <select class="input" id="status_aturan" name="status_aturan" data-audit-field="status_aturan" disabled>
                            <option value="" @selected(old('status_aturan', $audit['status_aturan']) === '')>— pilih —</option>
                            @foreach (\App\Support\AuditUmpanBalik::STATUS_ATURAN as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('status_aturan', $audit['status_aturan']) === $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                        @error('status_aturan')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="catatan_aturan">Catatan usulan perubahan aturan</label>
                        <textarea class="input" id="catatan_aturan" name="catatan_aturan" data-audit-field="catatan_aturan" rows="3" placeholder="Usulan yang masuk peninjauan berversi; wajib bila ada usulan" readonly>{{ old('catatan_aturan', $audit['catatan_aturan']) }}</textarea>
                        @error('catatan_aturan')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                <div class="data-toolbar">
                    <span class="lock-pill" data-audit-kunci-status role="status" title="Klik Edit untuk mengubah data.">🔒 Terkunci</span>
                    <span class="spacer"></span>
                    <button type="button" class="btn btn-outline" data-audit-edit>✎ Edit</button>
                    <button type="submit" name="aksi" value="simpan-audit" class="btn btn-teal" data-audit-simpan disabled>Simpan</button>
                </div>
                <div class="gate" data-audit-gerbang role="status">
                    @if ($hasilAudit['lengkap'])
                        <div class="notice"><span class="gate-ico" aria-hidden="true">✓</span><div style="flex:1;min-width:0">
                            <strong>Status akhir: {{ $hasilAudit['status_akhir'] }}</strong>
                            <p>Audit dan umpan balik siap dicatat; berkas keluar dari antrean.</p>
                        </div></div>
                    @else
                        <div class="notice warn"><span class="gate-ico" aria-hidden="true">✗</span><div style="flex:1;min-width:0">
                            <strong>✗ Belum lengkap — {{ $hasilAudit['status_akhir'] }}</strong>
                            <p>Betulkan lewat Edit lalu Simpan:</p>
                            <ul class="alasan-list">
                                @foreach ($hasilAudit['alasan'] as $alasan)
                                    <li>{{ $alasan }}</li>
                                @endforeach
                            </ul>
                        </div></div>
                    @endif
                </div>
                @include('partials.ringkasan-audit', ['hanyaTrail' => true])
                </div>
            @elseif ($stage['slug'] === 'tinjauan-manual')
                {{-- Varian tahap 07: berkas tertahan, catatan wajib tercatat --}}
                @include('partials.ringkasan-regulasi')
                <div class="notice warn"><strong>Berkas tertahan di tahap 07 — jangan konfirmasi dulu.</strong>
                    <p>Konfirmasi tahap 08 dan penetapan tahap 09 belum bisa dilakukan. Selesaikan catatan di bawah, simpan, lalu kembali ke pencocokan regulasi tahap 07.</p></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">B</span>
                    <div class="verif-head"><h3>Pekerjaan Anda di tahap ini — {{ $stage['owner'] }}</h3>
                    <p class="sub">Kerjakan langkah bernomor di bawah berurutan: klik Edit, isi/periksa, klik Simpan untuk mengunci, lalu tombol serah-terima di paling bawah.</p></div></div>
                <div class="verif-langkah"><span class="verif-num" aria-hidden="true">1</span>
                    <div class="verif-head"><h3>Isi catatan tinjauan manual</h3>
                    <p class="sub">Kedua kolom wajib diisi. Contoh: “Cek rujukan kebijakan wilayah ke sumber resmi, catat nomor aturan dan tanggal berlakunya.”</p></div></div>
                <div class="verif-body">
                <div class="form-grid">
                    <div class="field span-2"><label for="catatan_tindak_lanjut">Catatan tindak lanjut <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="input" id="catatan_tindak_lanjut" name="catatan_tindak_lanjut" rows="3" placeholder="Apa yang belum terkonfirmasi dan tindak lanjutnya">{{ old('catatan_tindak_lanjut', $tinjauan['catatan_tindak_lanjut'] ?? '') }}</textarea>
                        @error('catatan_tindak_lanjut')<p class="error-text">{{ $message }}</p>@enderror</div>
                    <div class="field span-2"><label for="sumber_resmi">Sumber resmi yang harus dikonfirmasi <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" id="sumber_resmi" name="sumber_resmi" value="{{ old('sumber_resmi', $tinjauan['sumber_resmi'] ?? '') }}" placeholder="Contoh: BA Kesepakatan Kemenkes–BPJS / peraturan wilayah, nomor dan tanggal berlaku" autocomplete="off">
                        @error('sumber_resmi')<p class="error-text">{{ $message }}</p>@enderror</div>
                </div>
                <p style="margin-top:14px"><button type="submit" name="aksi" value="simpan-tinjauan" class="btn btn-teal">Simpan catatan</button></p>
                </div>
            @elseif ($stage['slug'] === 'pengajuan-tercatat')
                <div class="notice warn"><strong>Status pengajuan resmi belum tersedia.</strong>
                    <p>Pengajuan dan hasil resmi tetap lewat kanal BPJS yang berlaku, diajukan manusia, dan dilacak di sana.</p></div>
                @include('partials.ringkasan-regulasi')
                @include('partials.ringkasan-konfirmasi')
                @include('partials.ringkasan-penetapan')
                @include('partials.ringkasan-audit')
            @else
            @foreach ($stage['blocks'] as $block)
                @if ($block['type'] === 'fields')
                    <div class="form-grid">
                        @foreach ($block['items'] as $field)
                            <div class="field {{ ($field['span'] ?? 1) === 2 ? 'span-2' : '' }}">
                                <label>{{ $field['label'] }}</label>
                                @if (! empty($field['textarea']))
                                    <textarea class="input" name="{{ Str::slug($field['label'], '_') }}">{{ $field['value'] }}</textarea>
                                @else
                                    <input class="input" type="text" name="{{ Str::slug($field['label'], '_') }}" value="{{ $field['value'] }}">
                                @endif
                            </div>
                        @endforeach
                    </div>

                @elseif ($block['type'] === 'notice')
                    <div class="notice">
                        <strong>{{ $block['title'] }}</strong>
                        <p>{{ $block['body'] }}</p>
                    </div>

                @elseif ($block['type'] === 'choices')
                    <div class="choice-grid">
                        @foreach ($block['items'] as $choice)
                            <button type="submit" name="target" value="{{ $choice['target'] }}" class="choice-card">
                                <strong>{{ $choice['label'] }}</strong>
                                <span>{{ $choice['body'] }}
                                @unless (\App\Support\DemoData::canAccessStage($demoUser ?? null, $choice['target']))
                                    🔒 Serahkan ke {{ \App\Support\DemoData::stageOwnerLabel($choice['target']) }}.
                                @endunless</span>
                            </button>
                        @endforeach
                    </div>

                @elseif ($block['type'] === 'rows')
                    <div class="row-list">
                        @foreach ($block['items'] as $row)
                            <div class="row-item">
                                <span>
                                    <strong>{{ $row['title'] }}</strong>
                                    <small>{{ $row['body'] }}</small>
                                </span>
                                <span class="badge {{ $row['tone'] }}">{{ $row['badge'] }}</span>
                            </div>
                        @endforeach
                    </div>

                @elseif ($block['type'] === 'labtable')
                    <table class="cases lab-table">
                        <thead>
                            <tr>@foreach ($block['head'] as $head)<th>{{ $head }}</th>@endforeach</tr>
                        </thead>
                        <tbody>
                            @foreach ($block['rows'] as $row)
                                <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                            @endforeach
                        </tbody>
                    </table>

                @elseif ($block['type'] === 'attachment')
                    <div class="row-item attachment">
                        <span class="attach-left">
                            <span class="ic">@include('partials.icon', ['name' => 'doc', 'size' => 19])</span>
                            <span>
                                <strong>{{ $block['name'] }}</strong>
                                <small>{{ $block['body'] }}</small>
                            </span>
                        </span>
                        <span class="badge ok">{{ $block['badge'] }}</span>
                    </div>

                @elseif ($block['type'] === 'classbox')
                    <div class="class-box">
                        <span>
                            <small>{{ $block['eyebrow'] }}</small>
                            <strong>{{ $block['value'] }}</strong>
                        </span>
                        <span class="badge">{{ $block['badge'] }}</span>
                    </div>

                @elseif ($block['type'] === 'kv')
                    <table class="role-table">
                        @foreach ($block['items'] as $item)
                            <tr>
                                <td>{{ $item['label'] }}</td>
                                <td>{{ $item['value'] }}
                                    @if (! empty($item['badge']))
                                        <span class="badge {{ $item['tone'] ?? 'ok' }}">{{ $item['badge'] }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            @endforeach

            @endif

            @if ($stage['slug'] === 'pencocokan-regulasi')
                <p class="hint tool-hint">
                    Perangkat verifikator: <a href="{{ route('tools.code-panel') }}">Panel Input Kode Manual</a>
                    · <a href="{{ route('tools.ai-demo') }}">AI demo</a> (temuan wajib ditinjau petugas).
                </p>
            @endif

            <div class="stage-nav">
                @if (isset($stage['back']['route']) && $stage['slug'] !== 'tinjauan-manual')
                    <a class="btn btn-outline" href="{{ route($stage['back']['route']) }}">← {{ $stage['back']['label'] }}</a>
                @elseif (isset($stage['back']['target']) && \App\Support\DemoData::canAccessStage($demoUser ?? null, $stage['back']['target']))
                    @php $tahapKembali = \App\Support\DemoData::stage($stage['back']['target']); @endphp
                    <a class="btn btn-outline" href="{{ route('stages.show', $stage['back']['target']) }}">← Tahap {{ $tahapKembali['number'] }} · {{ $tahapKembali['sidebar'] }}</a>
                @endif

                <span class="stage-actions">
                    @foreach ($stage['actions'] as $action)
                        @if ($stage['slug'] === 'jalur-tanpa-laboratorium' && isset($action['route'])) @continue @endif
                        <button type="submit" name="target"
                                value="{{ $action['route'] ?? $action['target'] }}"
                                @if ($stage['slug'] === 'verifikasi-pasien') data-kyc-lanjut @disabled(! $hasilKepesertaan['layak']) title="{{ $hasilKepesertaan['layak'] ? 'Layak lanjut, serahkan berkas ke Petugas klinis' : 'Terkunci: '.(!empty($hasilKepesertaan['duplikat']) ? 'kunjungan duplikat — sudah terkirim. ' : 'bermasalah sejak awal — ').implode(' ', $hasilKepesertaan['alasan']) }}" @endif @if ($stage['slug'] === 'pencatatan-gejala') data-klinis-lanjut @disabled(! $hasilKlinis['lengkap']) title="{{ $hasilKlinis['lengkap'] ? 'Lengkap, serahkan berkas ke Dokter pemeriksa' : 'Terkunci: belum lengkap — '.implode(' ', $hasilKlinis['alasan']) }}" @endif @if ($stage['slug'] === 'keputusan-lab') data-lab-lanjut="{{ $action['target'] }}" @disabled(! $hasilKlinis['lengkap'] || ! $hasilKeputusanLab['lengkap'] || ($action['target'] === 'hasil-laboratorium' && ! $hasilKeputusanLab['perlu']) || ($action['target'] === 'jalur-tanpa-laboratorium' && ! $hasilKeputusanLab['tidak'])) title="{{ ! $hasilKeputusanLab['lengkap'] ? 'Terkunci: keputusan lab belum lengkap — '.implode(' ', $hasilKeputusanLab['alasan']) : (($action['target'] === 'hasil-laboratorium') === $hasilKeputusanLab['perlu'] ? 'Lengkap, lanjut jalur ini' : 'Jalur lain yang dipilih dokter') }}" @endif @if ($stage['slug'] === 'hasil-laboratorium') data-hasil-lanjut @disabled(! $hasilHasilLab['lengkap']) title="{{ $hasilHasilLab['lengkap'] ? 'Lengkap, serahkan berkas ke Dokter pemeriksa' : 'Terkunci: hasil laboratorium belum lengkap — '.implode(' ', $hasilHasilLab['alasan']) }}" @endif @if (in_array($stage['slug'], ['analisis-dokter', 'jalur-tanpa-laboratorium'], true) && ($action['target'] ?? '') === 'hasil-laboratorium') data-analisis-rujuk @disabled(! $hasilAnalisis['rujuk']['lengkap']) title="{{ $hasilAnalisis['rujuk']['lengkap'] ? 'Order rujukan lengkap, serahkan berkas ke Petugas laboratorium tahap 04' : 'Terkunci: order rujukan belum lengkap — '.($hasilAnalisis['rujuk']['ya'] ? implode(' ', $hasilAnalisis['rujuk']['alasan']) : 'pilihan rujuk lab langkah 4 masih Tidak') }}" @endif @if (in_array($stage['slug'], ['analisis-dokter', 'jalur-tanpa-laboratorium'], true) && ($action['target'] ?? '') === 'ringkasan-klasifikasi') data-analisis-lanjut @disabled(! $hasilAnalisis['lengkap'] || ! ($stage['slug']==='analisis-dokter' ? ($hasilKeputusanLab['lengkap'] && $hasilKeputusanLab['perlu'] && $hasilHasilLab['lengkap']) : ($hasilKeputusanLab['lengkap'] && $hasilKeputusanLab['tidak']))) title="{{ $hasilAnalisis['lengkap'] ? 'Lengkap, serahkan berkas ke Verifikator klaim' : 'Terkunci: analisis dokter belum lengkap — '.implode(' ', $hasilAnalisis['alasan']) }}" @endif @if ($stage['slug'] === 'ringkasan-klasifikasi' && ($action['target'] ?? '') === 'pencocokan-regulasi') data-resume-lanjut @disabled(! $hasilResume['lengkap']) title="{{ $hasilResume['lengkap'] ? 'Lengkap, lanjut ke pencocokan regulasi tahap 07' : 'Terkunci: resume belum lengkap — '.implode(' ', $hasilResume['alasan']) }}" @endif @if ($stage['slug'] === 'pencocokan-regulasi' && ($action['target'] ?? '') === 'konfirmasi-manusia') data-regulasi-lanjut @disabled(! $hasilRegulasi['lengkap']) title="{{ $hasilRegulasi['lengkap'] ? 'Lengkap, lanjut ke konfirmasi manusia tahap 08' : 'Terkunci: pencocokan regulasi belum lengkap — '.implode(' ', $hasilRegulasi['alasan']) }}" @endif @if ($stage['slug'] === 'konfirmasi-manusia' && ($action['target'] ?? '') === 'penetapan-dan-klaim') data-konfirmasi-lanjut @disabled(! $hasilKonfirmasi['lengkap']) title="{{ $hasilKonfirmasi['lengkap'] ? 'Lengkap, lanjut ke penetapan dan pengajuan tahap 09' : 'Terkunci: konfirmasi manusia tahap 08 belum lengkap — '.implode(' ', $hasilKonfirmasi['alasan']) }}" @endif @if ($stage['slug'] === 'penetapan-dan-klaim' && ($action['target'] ?? '') === 'audit-umpan-balik') data-penetapan-lanjut @disabled(! $hasilPenetapan['lengkap']) title="{{ $hasilPenetapan['lengkap'] ? 'Lengkap, lanjut ke audit dan umpan balik tahap 10' : 'Terkunci: penetapan tahap 09 belum lengkap — '.implode(' ', $hasilPenetapan['alasan']) }}" @endif @if ($stage['slug'] === 'audit-umpan-balik' && ($action['target'] ?? '') === 'pengajuan-tercatat') data-audit-lanjut @disabled(! $hasilAudit['lengkap']) title="{{ $hasilAudit['lengkap'] ? 'Lengkap, catat akhir pengajuan simulasi' : 'Terkunci: audit dan umpan balik tahap 10 belum lengkap — '.implode(' ', $hasilAudit['alasan']) }}" @endif
                                @if ($stage['slug'] === 'tinjauan-manual') @disabled(empty($tinjauan['catatan_tindak_lanjut']) || empty($tinjauan['sumber_resmi'])) title="{{ (!empty($tinjauan['catatan_tindak_lanjut']) && !empty($tinjauan['sumber_resmi'])) ? 'Catatan tercatat, kembali ke hasil pencocokan regulasi tahap 07' : 'Terkunci: tulis catatan tindak lanjut dan sumber resmi, lalu klik Simpan catatan' }}" @endif
                                class="btn {{ $action['primary'] ? 'btn-teal' : 'btn-outline' }}">
                            {{ $action['label'] }}
                            @if (isset($action['target']) && ! \App\Support\DemoData::canAccessStage($demoUser ?? null, $action['target']))
                                (serahkan ke {{ \App\Support\DemoData::stageOwnerLabel($action['target']) }})
                            @endif
                        </button>
                    @endforeach
                </span>
            </div>
        </form>
    </section>

    <aside>
        <section class="card case-card">
            <p class="eyebrow">BERKAS YANG SEDANG DIKERJAKAN</p>
            <h3>{{ $caseFile['id'] }}</h3>
            <p class="case-patient">{{ $caseFile['patient'] }}</p>
            <p class="sub">{{ $caseFile['meta'] }}</p>
            <span class="badge grey">DATA SIMULASI</span>
            <p class="sub" style="margin-top:8px">Demo sesi — jangan masukkan data pasien asli teridentifikasi.</p>
            <hr style="border:0;border-top:1px solid var(--line);margin:16px 0">
            <p class="eyebrow">TAHAP {{ $stage['number'] }} DIKERJAKAN OLEH</p>
            <h3>{{ $stage['owner'] }}</h3>
            <p class="sub" style="margin-bottom:0">{{ $stage['owner_note'] }}</p>
        </section>
    </aside>
</div>
@endsection
