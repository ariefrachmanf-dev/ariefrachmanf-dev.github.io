<?php

namespace App\Http\Controllers;

use App\Support\AnalisisDokter;
use App\Support\Antrean;
use App\Support\BerkasBaru;
use App\Support\DemoData;
use App\Support\HasilLab;
use App\Support\KeputusanLab;
use App\Support\KlinisAwal;
use App\Support\AuditUmpanBalik;
use App\Support\KonfirmasiManusia;
use App\Support\KunjunganDuplikat;
use App\Support\PencocokanRegulasi;
use App\Support\PenetapanKlaim;
use App\Support\ResumeKlaim;
use App\Support\VerifikasiDokumen;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Sepuluh tahap klaim alur resmi + frame varian (jalur tanpa
 * laboratorium, tinjauan manual, pengajuan tercatat).
 */
class StageController extends Controller
{
    /**
     * Tujuan lanjut yang sah per tahap (urutan resmi 10 tahap +
     * cabang). Target POST di luar daftar ini ditolak server,
     * agar tahap tidak bisa dilompati dengan mengubah tombol.
     */
    private const TRANSISI = [
        'verifikasi-pasien' => ['pencatatan-gejala'],
        'pencatatan-gejala' => ['keputusan-lab'],
        'keputusan-lab' => ['hasil-laboratorium', 'jalur-tanpa-laboratorium'],
        'hasil-laboratorium' => ['analisis-dokter'],
        'analisis-dokter' => ['ringkasan-klasifikasi', 'hasil-laboratorium'],
        'jalur-tanpa-laboratorium' => ['ringkasan-klasifikasi', 'hasil-laboratorium', 'dashboard'],
        'ringkasan-klasifikasi' => ['pencocokan-regulasi'],
        'pencocokan-regulasi' => ['tinjauan-manual', 'konfirmasi-manusia'],
        'tinjauan-manual' => ['pencocokan-regulasi'],
        'konfirmasi-manusia' => ['penetapan-dan-klaim'],
        'penetapan-dan-klaim' => ['audit-umpan-balik'],
        'audit-umpan-balik' => ['pengajuan-tercatat'],
        'pengajuan-tercatat' => ['dashboard'],
    ];

    public function show(Request $request, string $slug): View
    {
        $stage = DemoData::stage($slug);
        abort_if($stage === null, 404);

        // Penerimaan berkas baru: migrasi sesi tahap 01 lama sekali
        // (data contoh lama dibersihkan), nomor berkas baru mulai
        // MG-0256 dan naik tiap serah-terima.
        $nomorBerkasBaru = BerkasBaru::siapkan($request);
        $tahap1Kosong = (bool) $request->session()->get('tahap1_kosong', false);
        $snapshot = $request->session()->get('berkas_terkirim');
        $berkasAntrean = null;
        if ($slug === 'verifikasi-pasien') {
            // Kartu berkas baru: benar-benar kosong sesudah serah
            // (dan pada penerimaan pertama), mode dokumen bawaan
            // lengkap KTP + kartu, siap input mode edit. Isian yang
            // sudah disimpan petugas tampil apa adanya; contoh lama
            // tidak pernah dimunculkan lagi.
            $pasien = array_merge(VerifikasiDokumen::PASIEN_KOSONG,
                $request->session()->get('pasien', []));
            $dokumen = $request->session()->get('dokumen');
            if (! is_array($dokumen)) {
                $dokumen = VerifikasiDokumen::dokumenKosong();
            }
            $dokumen = array_merge(VerifikasiDokumen::dokumenKosong(), $dokumen);
            if (! in_array($dokumen['mode_dokumen'], ['lengkap', 'ktp', 'umum'], true)) {
                $dokumen['mode_dokumen'] = 'lengkap';
            }
            if ($tahap1Kosong) {
                $pasien = VerifikasiDokumen::PASIEN_KOSONG;
                $dokumen = VerifikasiDokumen::dokumenKosong();
            }
        } elseif (is_array($snapshot) && ! empty($snapshot['nomor_berkas'])) {
            // Ringkasan tahap berikutnya membaca berkas yang sudah
            // diserahkan (nomor + nama pasiennya), bukan kartu
            // kosong tahap 01.
            $pasien = array_merge(VerifikasiDokumen::PASIEN_KOSONG, $snapshot['pasien'] ?? []);
            $dokumen = array_merge(VerifikasiDokumen::dokumenKosong(),
                ['mode_dokumen' => $snapshot['mode_dokumen'] ?? 'lengkap']);
        } else {
            // Belum ada berkas yang diserahkan dari tahap 01:
            // tampilkan berkas antrean tahap ini, ringkasan kosong
            // selain nama pasien antrean itu.
            $berkasAntrean = Antrean::berkasUntukSlug($request, $slug);
            $pasien = VerifikasiDokumen::PASIEN_KOSONG;
            $pasien['nama_lengkap'] = $berkasAntrean['patient'] ?? '';
            $dokumen = VerifikasiDokumen::dokumenKosong();
        }
        if ($slug === 'verifikasi-pasien') {
            $caseFile = [
                'id' => $nomorBerkasBaru,
                'patient' => trim((string) ($pasien['nama_lengkap'] ?? '')) !== ''
                    ? $pasien['nama_lengkap'] : 'Berkas baru — belum ada pasien',
                'meta' => trim(implode(' · ', array_filter([
                    trim((string) ($pasien['nama_faskes'] ?? '')),
                    trim((string) ($pasien['tanggal_kunjungan'] ?? '')),
                ]))) ?: 'Penerimaan berkas baru · tahap 01',
            ];
        } elseif (is_array($snapshot) && ! empty($snapshot['nomor_berkas'])) {
            $caseFile = [
                'id' => $snapshot['nomor_berkas'],
                'patient' => $pasien['nama_lengkap'] ?? '',
                'meta' => trim(implode(' · ', array_filter([
                    trim((string) ($pasien['nama_faskes'] ?? '')),
                    trim((string) ($pasien['tanggal_kunjungan'] ?? '')),
                ]))) ?: 'Berkas yang diserahkan dari tahap 01',
            ];
        } else {
            $caseFile = [
                'id' => $berkasAntrean['id'] ?? $nomorBerkasBaru,
                'patient' => $berkasAntrean['patient'] ?? 'Belum ada berkas',
                'meta' => 'Berkas antrean tahap ini',
            ];
        }
        $banding = VerifikasiDokumen::bandingkan(
            $pasien, $dokumen['teks'] ?? '', $dokumen['fields'] ?? [],
            ! empty($dokumen['nama_file']) || ! empty($dokumen['contoh']),
            $dokumen['mode_dokumen'] ?? 'lengkap');
        $kepesertaan = ($slug === 'verifikasi-pasien' && $tahap1Kosong)
            ? VerifikasiDokumen::KEPESERTAAN_KOSONG
            : (($slug !== 'verifikasi-pasien' && is_array($snapshot) && ! empty($snapshot['nomor_berkas']))
                ? array_merge(VerifikasiDokumen::KEPESERTAAN_KOSONG, $snapshot['kepesertaan'] ?? [])
                : ($slug === 'verifikasi-pasien'
                    ? VerifikasiDokumen::kepesertaan(
                        $request->session()->get('kepesertaan', []))
                    : VerifikasiDokumen::KEPESERTAAN_KOSONG));
        $hasilKepesertaan = VerifikasiDokumen::nilaiKepesertaan(
            $kepesertaan, $banding['valid'], $dokumen['mode_dokumen'] ?? 'lengkap');
        // Kunjungan yang sama tidak boleh terkirim dua kali dari
        // tahap 01 (anti duplikat/spam); pasien yang sama tetap
        // boleh kembali di kunjungan berikutnya. Duplikat tampil
        // di panel hasil dan mengunci tombol serah-terima.
        $duplikat = $slug === 'verifikasi-pasien'
            ? KunjunganDuplikat::cek($request, KunjunganDuplikat::kandidat(
                $pasien, $kepesertaan, $dokumen['mode_dokumen'] ?? 'lengkap'))
            : null;
        if ($duplikat !== null) {
            $hasilKepesertaan['layak'] = false;
            $hasilKepesertaan['alasan'][] = $duplikat['pesan'];
            $hasilKepesertaan['duplikat'] = true;
        }

        return view('stages.show', [
            'stage' => $stage,
            'stepper' => DemoData::stepper(),
            'caseFile' => $caseFile,
            'pasien' => $pasien,
            'pasienTersimpan' => $request->session()->has('pasien'),
            'tahap1Kosong' => $tahap1Kosong,
            'nomorBerkasBaru' => $nomorBerkasBaru,
            'dokumen' => $dokumen,
            'banding' => $banding,
            'kepesertaan' => $kepesertaan,
            'hasilKepesertaan' => $hasilKepesertaan,
            'duplikatKunjungan' => $duplikat,
            // Sidik kunjungan terkirim (ternormalisasi) agar panel
            // hasil JS ikut menandai duplikat saat data diedit.
            'kunjunganTerkirim' => KunjunganDuplikat::registri($request),
            'klinis' => KlinisAwal::nilai($request->session()->get('klinis', [])),
            'hasilKlinis' => KlinisAwal::nilaiKelengkapan(
                $request->session()->get('klinis', [])),
            'keputusanLab' => KeputusanLab::nilai(
                $request->session()->get('keputusan_lab', [])),
            'hasilKeputusanLab' => KeputusanLab::nilaiKelengkapan(
                $request->session()->get('keputusan_lab', [])),
            'hasilLab' => HasilLab::nilai(
                $request->session()->get('hasil_lab', [])),
            'hasilHasilLab' => HasilLab::nilaiKelengkapan(
                $request->session()->get('hasil_lab', []),
                $request->session()->get('keputusan_lab', [])),
            'analisis' => AnalisisDokter::nilai(
                $request->session()->get('analisis_dokter', [])),
            'hasilAnalisis' => AnalisisDokter::nilaiKelengkapan(
                $request->session()->get('analisis_dokter', [])),
            'rujukLabUlang' => $request->session()->get('rujuk_lab_ulang'),
            'resume' => ResumeKlaim::nilai(
                $request->session()->get('resume_klaim', [])),
            'hasilResume' => ResumeKlaim::nilaiKelengkapan(
                $request->session()->get('resume_klaim', []),
                ResumeKlaim::dataTahap1(is_array($snapshot) ? $snapshot : null),
                $request->session()->get('klinis', []),
                $request->session()->get('keputusan_lab', []),
                $request->session()->get('hasil_lab', []),
                $request->session()->get('analisis_dokter', [])),
            'regulasi' => PencocokanRegulasi::nilai(
                $request->session()->get('pencocokan_regulasi', [])),
            'hasilRegulasi' => $this->nilaiRegulasiSesi($request),
            'konfirmasi' => KonfirmasiManusia::nilai(
                $request->session()->get('konfirmasi_manusia', [])),
            'hasilKonfirmasi' => $this->nilaiKonfirmasiSesi($request),
            'penetapan' => PenetapanKlaim::nilai(
                $request->session()->get('penetapan_klaim', [])),
            'hasilPenetapan' => $this->nilaiPenetapanSesi($request),
            'audit' => AuditUmpanBalik::nilai(
                $request->session()->get('audit_umpan_balik', [])),
            'hasilAudit' => $this->nilaiAuditSesi($request),
            'tinjauan' => array_merge(
                ['catatan_tindak_lanjut' => '', 'sumber_resmi' => ''],
                $request->session()->get('tinjauan_manual', [])),
            'nomorSep' => $this->nomorSepSesi($request),
            'auditTrail' => AuditUmpanBalik::auditTrail(
                PencocokanRegulasi::nilai($request->session()->get('pencocokan_regulasi', [])),
                $this->nilaiRegulasiSesi($request),
                $request->session()->get('konfirmasi_manusia', []),
                $request->session()->get('penetapan_klaim', []),
                $request->session()->get('audit_umpan_balik', [])),
        ]);
    }

    /** Pratinjau foto dokumen yang diunggah (sesi demo, jobdesk administrasi). */
    public function dokumenPreview(Request $request): BinaryFileResponse
    {
        // Migrasi sesi lama dulu: dokumen contoh lama yang sudah
        // dibersihkan tidak boleh tampil lagi sebagai pratinjau.
        BerkasBaru::siapkan($request);
        $path = (string) $request->session()->get('dokumen.path', '');
        abort_if($path === '' || ! is_file($path), 404);

        return response()->file($path);
    }

    public function store(Request $request, string $slug): RedirectResponse
    {
        $stage = DemoData::stage($slug);
        abort_if($stage === null, 404);

        // Migrasi sesi tahap 01 lama sekali + nomor berkas baru.
        $nomorBerkasBaru = BerkasBaru::siapkan($request);
        $nomorDiserahkan = null;
        $nomorBerikutnya = null;

        // Tombol aksi mengirim target tahap berikutnya (termasuk
        // percabangan keputusan lab & tinjauan manual). Target
        // divalidasi terhadap daftar tahap/varian yang dikenal.
        $target = (string) $request->input('target', '');
        // Gerbang urutan: tombol lanjut hanya boleh ke tahap
        // berikutnya yang sah. Simpan (aksi simpan-*) tidak
        // mengirim target dan tidak terpengaruh aturan ini.
        if ($target !== '' && ! in_array($target, self::TRANSISI[$slug] ?? [], true)) {
            return redirect()->route('stages.show', $slug)
                ->with('status', '✗ Tujuan lanjut tidak sesuai urutan tahap — berkas tidak bisa melompati tahap. '
                    .'Selesaikan tahap ini, lalu gunakan tombol lanjut yang tampil di halaman.');
        }
        // Sidik kunjungan tahap 01 yang lolos gerbang; dicatat ke
        // registri sesi hanya setelah serah-terima berhasil.
        $kandidatTahap1 = null;

        if ($slug === 'verifikasi-pasien') {
            $hasil = $this->prosesKyc($request);
            if ($hasil !== null) {
                return $hasil;
            }
            // Gerbang tahap 01: serah-terima hanya bila dokumen cocok
            // dan kepesertaan & kunjungan layak; selain itu ditolak
            // server dengan alasan spesifik (tombol juga disabled).
            if ($target === 'pencatatan-gejala') {
                $pasien = array_merge(VerifikasiDokumen::PASIEN_KOSONG,
                    $request->session()->get('pasien', []));
                $dokumen = $request->session()->get('dokumen', []);
                $banding = VerifikasiDokumen::bandingkan(
                    $pasien, $dokumen['teks'] ?? '', $dokumen['fields'] ?? [],
                    ! empty($dokumen['nama_file']) || ! empty($dokumen['contoh']),
                    $dokumen['mode_dokumen'] ?? 'lengkap');
                $kepesertaan = VerifikasiDokumen::kepesertaan(
                    $request->session()->get('kepesertaan', []));
                $hasil = VerifikasiDokumen::nilaiKepesertaan(
                    $kepesertaan, $banding['valid'], $dokumen['mode_dokumen'] ?? 'lengkap');
                // Anti duplikat/spam: kunjungan yang sama (identitas
                // sama + SEP sama, atau tanggal kunjungan + poli
                // sama) yang sudah terkirim tidak bisa dikirim
                // ulang. Kunjungan berikutnya (SEP + tanggal baru)
                // tetap boleh, penyakit yang sama pun boleh.
                $kandidatTahap1 = KunjunganDuplikat::kandidat(
                    $pasien, $kepesertaan, $dokumen['mode_dokumen'] ?? 'lengkap');
                $duplikat = KunjunganDuplikat::cek($request, $kandidatTahap1);
                if ($duplikat !== null) {
                    return redirect()->route('stages.show', 'verifikasi-pasien')
                        ->with('status', '✗ Serah-terima diblokir — '.$duplikat['pesan']
                            .($hasil['layak'] ? ''
                                : ' Selain itu masih bermasalah sejak awal: '
                                    .implode(' ', $hasil['alasan'])));
                }
                if (! $hasil['layak']) {
                    return redirect()->route('stages.show', 'verifikasi-pasien')
                        ->with('status', '✗ Bermasalah sejak awal — serah-terima ditolak: '
                            .implode(' ', $hasil['alasan'])
                            .' Betulkan lewat Edit lalu Simpan sebelum serah-terima.');
                }
            }
        }

        if ($slug === 'pencatatan-gejala') {
            $hasil = $this->prosesKlinis($request);
            if ($hasil !== null) {
                return $hasil;
            }
            // Gerbang tahap 02: serah ke dokter hanya bila pencatatan
            // klinis awal lengkap (keluhan + riwayat + tanda vital);
            // selain itu ditolak server dengan alasan spesifik
            // (tombol juga disabled).
            if ($target === 'keputusan-lab') {
                $nilai = KlinisAwal::nilaiKelengkapan(
                    $request->session()->get('klinis', []));
                if (! $nilai['lengkap']) {
                    return redirect()->route('stages.show', 'pencatatan-gejala')
                        ->with('status', '✗ Belum lengkap — serah-terima ke dokter ditolak: '
                            .implode(' ', $nilai['alasan'])
                            .' Betulkan lewat Edit lalu Simpan sebelum serah-terima.');
                }
            }
        }

        if ($slug === 'keputusan-lab') {
            $hasil = $this->prosesKeputusanLab($request);
            if ($hasil !== null) {
                return $hasil;
            }
            // Gerbang tahap 03: lanjut hanya bila keputusan lab
            // lengkap dan jalurnya cocok dengan target; selain itu
            // ditolak server dengan alasan spesifik (tombol juga
            // disabled). Perlu lab -> laboratorium; tanpa lab ->
            // analisis dokter jalur tanpa laboratorium.
            if (in_array($target, ['hasil-laboratorium', 'jalur-tanpa-laboratorium'], true)) {
                $klinis = KlinisAwal::nilaiKelengkapan(
                    $request->session()->get('klinis', []));
                if (! $klinis['lengkap']) {
                    return redirect()->route('stages.show', 'keputusan-lab')
                        ->with('status', '✗ Pencatatan klinis awal tahap 02 belum lengkap — lanjut ditolak: '
                            .implode(' ', $klinis['alasan'])
                            .' Petugas klinis melengkapi tahap 02 dulu.');
                }
                $nilai = KeputusanLab::nilaiKelengkapan(
                    $request->session()->get('keputusan_lab', []));
                $jalurCocok = ($target === 'hasil-laboratorium' && $nilai['perlu'])
                    || ($target === 'jalur-tanpa-laboratorium' && $nilai['tidak']);
                if (! $nilai['lengkap'] || ! $jalurCocok) {
                    return redirect()->route('stages.show', 'keputusan-lab')
                        ->with('status', '✗ Keputusan lab belum lengkap — lanjut ditolak: '
                            .implode(' ', $nilai['alasan'])
                            .($nilai['lengkap'] && ! $jalurCocok
                                ? ' Jalur yang dipilih dokter tidak cocok dengan tombol lanjut ini.' : '')
                            .' Betulkan lewat Edit lalu Simpan sebelum lanjut.');
                }
            }
        }

        if ($slug === 'hasil-laboratorium') {
            $hasil = $this->prosesHasilLab($request);
            if ($hasil !== null) {
                return $hasil;
            }
            // Gerbang tahap 04: serah ke dokter hanya bila hasil
            // terstruktur lengkap, bukti wajib lengkap, hasil
            // sudah disahkan, dan nilai kritis (bila ada) sudah
            // dicatat dilaporkan; selain itu ditolak server
            // dengan alasan spesifik (tombol juga disabled).
            if ($target === 'analisis-dokter') {
                $nilai = HasilLab::nilaiKelengkapan(
                    $request->session()->get('hasil_lab', []),
                    $request->session()->get('keputusan_lab', []));
                if (! $nilai['lengkap']) {
                    return redirect()->route('stages.show', 'hasil-laboratorium')
                        ->with('status', '✗ Hasil laboratorium belum lengkap — serah ke dokter ditolak: '
                            .implode(' ', $nilai['alasan'])
                            .' Betulkan lewat Edit lalu Simpan sebelum serah-terima.');
                }
            }
        }

        if (in_array($slug, ['analisis-dokter', 'jalur-tanpa-laboratorium'], true)) {
            $hasil = $this->prosesAnalisisDokter($request);
            if ($hasil !== null) {
                return $hasil;
            }
            // Gerbang tahap 05: serah ke verifikator (ringkasan
            // tahap 06) hanya bila analisis, diagnosis utama,
            // terapi, tindakan, tindak lanjut, dan sikap atas
            // usulan kode AI demo lengkap; selain itu ditolak
            // server dengan alasan spesifik (tombol juga disabled).
            // Rujuk lab (ulang) opsional tahap 05: penyakit
            // memburuk, dokter mengarahkan berkas ke laboratorium
            // dulu. Hanya bila pilihan ya dan order rujukan
            // lengkap; selain itu ditolak server. Order baru
            // menggantikan keputusan lab lama dan hasil lab lama
            // dikosongkan agar tidak dipakai lagi.
            if ($target === 'hasil-laboratorium') {
                $rujuk = AnalisisDokter::nilaiRujuk(
                    $request->session()->get('analisis_dokter', []));
                if (! $rujuk['lengkap']) {
                    return redirect()->route('stages.show', $slug)
                        ->with('status', '✗ Rujuk lab ditolak: '
                            .($rujuk['ya']
                                ? implode(' ', $rujuk['alasan'])
                                : 'pilihan rujuk lab pada langkah 4 masih Tidak. Pilih Ya, isi alasan memburuk, pemeriksaan, indikasi, dan prioritas, lalu Simpan.')
                            .' Betulkan lewat Edit lalu Simpan sebelum merujuk.');
                }
                $a = AnalisisDokter::nilai(
                    $request->session()->get('analisis_dokter', []));
                $request->session()->put('keputusan_lab', [
                    'penilaian_dokter' => $a['analisis_dokter'],
                    'diagnosis_kerja' => $a['diagnosis_utama'],
                    'diagnosis_banding' => '',
                    'keputusan' => 'perlu',
                    'pemeriksaan' => $a['pemeriksaan_rujuk'],
                    'pemeriksaan_lain' => $a['pemeriksaan_rujuk_lain'],
                    'indikasi_lab' => $a['indikasi_rujuk'],
                    'prioritas_lab' => $a['prioritas_rujuk'],
                    'persiapan_lab' => $a['persiapan_rujuk'],
                    'catatan_lab' => $a['catatan_rujuk'],
                    'alasan_tanpa_lab' => '',
                    'rencana_pemantauan' => '',
                    'tanda_bahaya_kembali' => '',
                ]);
                $hasilKosong = [];
                foreach (array_keys(HasilLab::CONTOH) as $key) {
                    $hasilKosong[$key] = $key === 'hasil' ? [] : '';
                }
                foreach (HasilLab::PARAMETER as $params) {
                    foreach ($params as $pr) {
                        $hasilKosong['hasil'][$pr['kunci']] = '';
                    }
                }
                $hasilKosong['hasil']['pemeriksaan_lain_hasil'] = '';
                $request->session()->put('hasil_lab', $hasilKosong);
                $lama = $request->session()->get('rujuk_lab_ulang');
                $request->session()->put('rujuk_lab_ulang', [
                    'alasan_memburuk' => $a['alasan_memburuk'],
                    'daftar' => $rujuk['daftar'],
                    'indikasi_rujuk' => $a['indikasi_rujuk'],
                    'prioritas_rujuk' => $a['prioritas_rujuk'],
                    'jumlah' => (is_array($lama) ? (int) ($lama['jumlah'] ?? 0) : 0) + 1,
                ]);
            }
            if ($target === 'ringkasan-klasifikasi') {
                // Cabang lab harus cocok: analisis-dokter hanya
                // untuk jalur perlu lab dengan hasil tahap 04
                // lengkap; jalur tanpa lab hanya untuk keputusan
                // tidak perlu lab yang lengkap.
                $keputusan = KeputusanLab::nilaiKelengkapan(
                    $request->session()->get('keputusan_lab', []));
                $cabangAlasan = [];
                if ($slug === 'analisis-dokter') {
                    if (! $keputusan['lengkap'] || ! $keputusan['perlu']) {
                        $cabangAlasan[] = 'Keputusan tahap 03 bukan jalur perlu lab yang lengkap'
                            .($keputusan['alasan'] !== [] ? ': '.implode(' ', $keputusan['alasan']) : '.');
                    } else {
                        $hasilLab = HasilLab::nilaiKelengkapan(
                            $request->session()->get('hasil_lab', []),
                            $request->session()->get('keputusan_lab', []));
                        if (! $hasilLab['lengkap']) {
                            $cabangAlasan[] = 'Hasil laboratorium tahap 04 belum lengkap: '
                                .implode(' ', $hasilLab['alasan']);
                        }
                    }
                } elseif (! $keputusan['lengkap'] || ! $keputusan['tidak']) {
                    $cabangAlasan[] = 'Keputusan tahap 03 bukan jalur tanpa lab yang lengkap'
                        .($keputusan['alasan'] !== [] ? ': '.implode(' ', $keputusan['alasan']) : '.');
                }
                if ($cabangAlasan !== []) {
                    return redirect()->route('stages.show', $slug)
                        ->with('status', '✗ Jalur pemeriksaan belum beres — serah ke verifikator ditolak: '
                            .implode(' ', $cabangAlasan));
                }
                $nilai = AnalisisDokter::nilaiKelengkapan(
                    $request->session()->get('analisis_dokter', []));
                if (! $nilai['lengkap']) {
                    return redirect()->route('stages.show', $slug)
                        ->with('status', '✗ Analisis dokter belum lengkap — serah ke verifikator ditolak: '
                            .implode(' ', $nilai['alasan'])
                            .' Betulkan lewat Edit lalu Simpan sebelum serah-terima.');
                }
            }
        }

        if ($slug === 'ringkasan-klasifikasi') {
            $hasil = $this->prosesResume($request);
            if ($hasil !== null) {
                return $hasil;
            }
            // Gerbang tahap 06: lanjut pencocokan regulasi hanya
            // bila bukti tahap 01-05 lengkap, ringkasan kasus dan
            // keputusan verifikator lengkap; keputusan ditahan
            // atau bukti kurang ditolak server dengan alasan
            // spesifik (tombol juga disabled).
            if ($target === 'pencocokan-regulasi') {
                $nilai = ResumeKlaim::nilaiKelengkapan(
                    $request->session()->get('resume_klaim', []),
                    ResumeKlaim::dataTahap1(
                        is_array($request->session()->get('berkas_terkirim'))
                            ? $request->session()->get('berkas_terkirim') : null),
                    $request->session()->get('klinis', []),
                    $request->session()->get('keputusan_lab', []),
                    $request->session()->get('hasil_lab', []),
                    $request->session()->get('analisis_dokter', []));
                if (! $nilai['lengkap']) {
                    return redirect()->route('stages.show', 'ringkasan-klasifikasi')
                        ->with('status', '✗ Resume belum lengkap — lanjut pencocokan regulasi ditolak: '
                            .implode(' ', $nilai['alasan'])
                            .' Betulkan lewat Edit lalu Simpan sebelum lanjut.');
                }
            }
        }

        if ($slug === 'pencocokan-regulasi') {
            $hasil = $this->prosesRegulasi($request);
            if ($hasil !== null) {
                return $hasil;
            }
            // Gerbang tahap 07: lanjut konfirmasi manusia hanya
            // bila gerbang mesin aturan bukan BERHENTI
            // (Tidak ditanggung), koder mengunci kode,
            // verifikator menyetujui (HATI-HATI/Bersyarat wajib
            // alasan), dan pencocokan tersimpan terkunci; selain
            // itu ditolak server dengan alasan spesifik (tombol
            // juga disabled).
            if ($target === 'konfirmasi-manusia') {
                $nilai = $this->nilaiRegulasiSesi($request);
                if (! $nilai['lengkap']) {
                    return redirect()->route('stages.show', 'pencocokan-regulasi')
                        ->with('status', '✗ Pencocokan regulasi belum lengkap — lanjut konfirmasi manusia tahap 08 ditolak: '
                            .implode(' ', $nilai['alasan'])
                            .' Betulkan lewat Edit lalu Simpan sebelum lanjut.');
                }
            }
        }

        if ($slug === 'konfirmasi-manusia') {
            $hasil = $this->prosesKonfirmasi($request);
            if ($hasil !== null) {
                return $hasil;
            }
            // Gerbang tahap 08: lanjut penetapan hanya bila
            // tahap 07 lengkap, manusia internal mengonfirmasi
            // hasil boleh disampaikan, catatan terisi, penyampai
            // Admin/Dokter dipilih, dan hasil sudah disampaikan
            // ke pasien/keluarga; tahan/belum disampaikan
            // ditolak server dengan alasan spesifik.
            if ($target === 'penetapan-dan-klaim') {
                $nilai = $this->nilaiKonfirmasiSesi($request);
                if (! $nilai['lengkap']) {
                    return redirect()->route('stages.show', 'konfirmasi-manusia')
                        ->with('status', '✗ Konfirmasi manusia tahap 08 belum lengkap — lanjut penetapan tahap 09 ditolak: '
                            .implode(' ', $nilai['alasan'])
                            .' Betulkan lewat Edit lalu Simpan sebelum lanjut.');
                }
            }
        }

        if ($slug === 'penetapan-dan-klaim') {
            $hasil = $this->prosesPenetapan($request);
            if ($hasil !== null) {
                return $hasil;
            }
            // Gerbang tahap 09: lanjut audit hanya bila tahap 08
            // lengkap, petugas berwenang menetapkan dan
            // mengajukan, catatan terisi, dan pengajuan manusia
            // lewat e-Klaim (simulasi) terkonfirmasi; selain itu
            // ditolak server dengan alasan spesifik.
            if ($target === 'audit-umpan-balik') {
                $nilai = $this->nilaiPenetapanSesi($request);
                if (! $nilai['lengkap']) {
                    return redirect()->route('stages.show', 'penetapan-dan-klaim')
                        ->with('status', '✗ Penetapan tahap 09 belum lengkap — lanjut audit tahap 10 ditolak: '
                            .implode(' ', $nilai['alasan'])
                            .' Betulkan lewat Edit lalu Simpan sebelum lanjut.');
                }
            }
        }

        if ($slug === 'audit-umpan-balik') {
            $hasil = $this->prosesAudit($request);
            if ($hasil !== null) {
                return $hasil;
            }
            // Gerbang catat akhir tahap 10: pengajuan tercatat
            // hanya bila tahap 09 lengkap dan umpan balik
            // lengkap (hasil BPJS simulasi, alasan + tindak
            // lanjut wajib Pending/Dikoreksi, status aturan
            // dipilih); selain itu ditolak server dengan alasan
            // spesifik.
            if ($target === 'pengajuan-tercatat') {
                $nilai = $this->nilaiAuditSesi($request);
                if (! $nilai['lengkap']) {
                    return redirect()->route('stages.show', 'audit-umpan-balik')
                        ->with('status', '✗ Audit dan umpan balik tahap 10 belum lengkap — catat akhir pengajuan ditolak: '
                            .implode(' ', $nilai['alasan'])
                            .' Betulkan lewat Edit lalu Simpan sebelum mencatat.');
                }
            }
        }

        if ($slug === 'tinjauan-manual') {
            $hasil = $this->prosesTinjauanManual($request, $target);
            if ($hasil !== null) {
                return $hasil;
            }
        }

        if ($target === 'dashboard') {
            return redirect()->route('dashboard');
        }

        abort_if(DemoData::stage($target) === null, 422);

        // Serah-terima tahap 01 berhasil: baru sekarang kunjungan
        // dicatat ke registri sesi, agar pengiriman ulang
        // kunjungan yang sama berikutnya terblokir sebagai
        // duplikat. Simpan/serah-terima yang ditolak tidak dicatat.
        if ($kandidatTahap1 !== null) {
            KunjunganDuplikat::catat($request, $kandidatTahap1);
            // Snapshot memakai nomor + nama berkas yang diserahkan;
            // antrean klinis dan histori membaca snapshot ini.
            $nomorDiserahkan = $nomorBerkasBaru;
            $request->session()->put('berkas_terkirim', [
                'nomor_berkas' => $nomorDiserahkan,
                'pasien' => array_merge(VerifikasiDokumen::PASIEN_KOSONG,
                    $request->session()->get('pasien', [])),
                'kepesertaan' => VerifikasiDokumen::kepesertaan(
                    $request->session()->get('kepesertaan', [])),
                'mode_dokumen' => $request->session()->get('dokumen.mode_dokumen', 'lengkap'),
            ]);
            // Kartu tahap 01 langsung benar-benar dikosongkan siap
            // pasien berikutnya (mode edit, mode dokumen lengkap),
            // dan nomor berkas baru naik satu.
            $request->session()->forget(['pasien', 'kepesertaan', 'dokumen']);
            $request->session()->put('tahap1_kosong', true);
            $nomorBerikutnya = BerkasBaru::naikkan($request);
        }

        // Serah-terima antarjobdesk: tahap berikutnya milik peran
        // lain, jadi berkas diserahkan, bukan dibuka sendiri.
        $user = $request->session()->get('demo_user');
        if (! DemoData::canAccessStage($user, $target)) {
            // Nomor berkas yang diserahkan untuk pesan status:
            // snapshot tahap 01, atau berkas antrean tahap asal.
            $snapshotStatus = $request->session()->get('berkas_terkirim');
            $nomorSnapshot = is_array($snapshotStatus)
                ? trim((string) ($snapshotStatus['nomor_berkas'] ?? '')) : '';
            $snapshotDiAntrean = $nomorSnapshot !== '' && collect(Antrean::semua($request)['berkas'])
                ->contains(fn ($b) => ($b['id'] ?? '') === $nomorSnapshot);
            $nomorStatus = $nomorDiserahkan
                ?? ($snapshotDiAntrean
                    ? $nomorSnapshot
                    : (Antrean::berkasUntukSlug($request, $slug)['id'] ?? 'berkas'));
            Antrean::pindah($request, $user, $target, true, $slug);
            $next = DemoData::stage($target);
            if ($slug === 'verifikasi-pasien') {
                return redirect()->route('stages.show', 'verifikasi-pasien')->with('status',
                    '✓ Tercatat — berkas '.$nomorStatus.' diserahkan ke '
                    .DemoData::stageOwnerLabel($target).' untuk tahap '
                    .($next['number'] ?? '').' '.($next['title'] ?? $target)
                    .'. Kartu tahap 01 sudah dikosongkan dan siap untuk pasien berikutnya'
                    .($nomorBerikutnya !== null ? ' dengan berkas baru '.$nomorBerikutnya : '')
                    .'.');
            }
            return redirect()->route('dashboard')->with('status',
                '✓ Tercatat — berkas '.$nomorStatus.' diserahkan ke '
                .DemoData::stageOwnerLabel($target).' untuk tahap '
                .($next['number'] ?? '').' '.($next['title'] ?? $target)
                .'. Pekerjaan tahap ini selesai; tahap berikutnya dikerjakan '
                .DemoData::stageOwnerLabel($target).' dengan akunnya sendiri.');
        }

        // Pindah tahap dalam jobdesk sendiri: berkas ikut pindah di
        // antrean (kecuali kembali dari tinjauan manual).
        if ($target !== $slug && ! ($slug === 'tinjauan-manual' && $target === 'pencocokan-regulasi')) {
            Antrean::pindah($request, $user, $target, false, $slug);
        }

        // Demo: isian tahap tidak disimpan permanen. Sambungkan ke
        // backend (RUANG_KLAIM_API_URL) / database saat produksi.
        return redirect()->route('stages.show', $target);
    }

    /**
     * Tinjauan manual (varian tahap 07): catatan tindak lanjut
     * dan sumber resmi yang harus dikonfirmasi wajib tercatat
     * sebelum kembali ke hasil pencocokan. Mengembalikan
     * redirect bila aksi simpan-tinjauan atau gerbang menolak,
     * null bila boleh kembali ke pencocokan regulasi.
     */
    private function prosesTinjauanManual(Request $request, string $target): ?RedirectResponse
    {
        $aksi = (string) $request->input('aksi', '');
        if ($aksi !== 'simpan-tinjauan' && $target !== 'pencocokan-regulasi') {
            return null;
        }

        $request->validate([
            'catatan_tindak_lanjut' => ['nullable', 'string', 'max:2000'],
            'sumber_resmi' => ['nullable', 'string', 'max:500'],
        ]);
        $data = [
            'catatan_tindak_lanjut' => trim((string) $request->input('catatan_tindak_lanjut', '')),
            'sumber_resmi' => trim((string) $request->input('sumber_resmi', '')),
        ];
        $request->session()->put('tinjauan_manual', $data);

        $kurang = [];
        if ($data['catatan_tindak_lanjut'] === '') {
            $kurang[] = 'Catatan tindak lanjut belum terisi.';
        }
        if ($data['sumber_resmi'] === '') {
            $kurang[] = 'Sumber resmi yang harus dikonfirmasi belum terisi.';
        }

        if ($aksi === 'simpan-tinjauan') {
            return redirect()->route('stages.show', 'tinjauan-manual')
                ->with('status', $kurang === []
                    ? '✓ Catatan tinjauan manual tersimpan. Silakan kembali ke hasil pencocokan regulasi tahap 07.'
                    : 'Catatan tinjauan manual tersimpan, tetapi belum lengkap: '.implode(' ', $kurang));
        }
        if ($kurang !== []) {
            return redirect()->route('stages.show', 'tinjauan-manual')
                ->with('status', '✗ Tinjauan manual belum lengkap — kembali ke pencocokan ditolak: '
                    .implode(' ', $kurang)
                    .' Tulis catatan dan sumber resminya, lalu klik Simpan catatan.');
        }

        return null;
    }

    /**
     * Simpan pencatatan klinis awal tahap 02 (Edit/Simpan terkunci).
     * Mengembalikan redirect bila aksi simpan-klinis, null bila lanjut.
     * Field boleh kosong agar panel kelengkapan yang menandai
     * kekurangannya; tipe/pilihan tetap divalidasi server.
     */
    private function prosesKlinis(Request $request): ?RedirectResponse
    {
        if ((string) $request->input('aksi', '') !== 'simpan-klinis') {
            return null;
        }

        $request->validate([
            'keluhan_utama' => ['nullable', 'string', 'max:500'],
            'durasi_keluhan' => ['nullable', 'string', 'max:120'],
            'gejala_penyerta' => ['nullable', 'string', 'max:500'],
            'riwayat_singkat' => ['nullable', 'string', 'max:1000'],
            'riwayat_dahulu_komorbid' => ['nullable', 'string', 'max:500'],
            'alergi_obat' => ['nullable', 'string', 'max:500'],
            'kelompok_umur' => ['required', Rule::in(KlinisAwal::KELOMPOK_UMUR)],
            'suhu' => ['nullable', 'string', 'max:10'],
            'nadi' => ['nullable', 'string', 'max:10'],
            'frekuensi_napas' => ['nullable', 'string', 'max:10'],
            'td_sistolik' => ['nullable', 'string', 'max:10'],
            'td_diastolik' => ['nullable', 'string', 'max:10'],
            'spo2' => ['nullable', 'string', 'max:10'],
            'kesadaran' => ['nullable', Rule::in(KlinisAwal::KESADARAN)],
            'tarikan_dinding_dada' => ['nullable', Rule::in(KlinisAwal::TARIKAN_DINDING_DADA)],
        ]);

        $klinis = [];
        foreach (array_keys(KlinisAwal::CONTOH) as $key) {
            $klinis[$key] = trim((string) $request->input($key, ''));
        }
        $request->session()->put('klinis', $klinis);
        $nilai = KlinisAwal::nilaiKelengkapan($klinis);

        return redirect()->route('stages.show', 'pencatatan-gejala')
            ->with('status', $nilai['lengkap']
                ? '✓ Tersimpan dan terkunci. ✓ Pencatatan klinis awal lengkap — silakan Simpan & kirim ke dokter. Klik Edit bila perlu mengubah lagi.'
                : '✓ Tersimpan dan terkunci. ✗ Belum lengkap: '
                    .implode(' ', $nilai['alasan'])
                    .' Klik Edit untuk melengkapi, lalu Simpan.');
    }

    /**
     * Simpan keputusan pemeriksaan lab tahap 03 (Edit/Simpan
     * terkunci). Mengembalikan redirect bila aksi
     * simpan-keputusan-lab, null bila lanjut. Field boleh kosong
     * agar panel kelengkapan yang menandai kekurangannya;
     * tipe/pilihan tetap divalidasi server.
     */
    private function prosesKeputusanLab(Request $request): ?RedirectResponse
    {
        if ((string) $request->input('aksi', '') !== 'simpan-keputusan-lab') {
            return null;
        }

        $request->validate([
            'penilaian_dokter' => ['nullable', 'string', 'max:1000'],
            'diagnosis_kerja' => ['nullable', 'string', 'max:500'],
            'diagnosis_banding' => ['nullable', 'string', 'max:500'],
            'keputusan' => ['nullable', Rule::in(['perlu', 'tidak'])],
            'pemeriksaan' => ['nullable', 'array'],
            'pemeriksaan.*' => [Rule::in(KeputusanLab::PEMERIKSAAN)],
            'pemeriksaan_lain' => ['nullable', 'string', 'max:200'],
            'indikasi_lab' => ['nullable', 'string', 'max:1000'],
            'prioritas_lab' => ['nullable', Rule::in(KeputusanLab::PRIORITAS)],
            'persiapan_lab' => ['nullable', 'string', 'max:200'],
            'catatan_lab' => ['nullable', 'string', 'max:500'],
            'alasan_tanpa_lab' => ['nullable', 'string', 'max:1000'],
            'rencana_pemantauan' => ['nullable', 'string', 'max:1000'],
            'tanda_bahaya_kembali' => ['nullable', 'string', 'max:1000'],
        ]);

        $keputusan = [];
        foreach (array_keys(KeputusanLab::CONTOH) as $key) {
            $keputusan[$key] = $key === 'pemeriksaan'
                ? array_values((array) $request->input('pemeriksaan', []))
                : trim((string) $request->input($key, ''));
        }
        $request->session()->put('keputusan_lab', $keputusan);
        $nilai = KeputusanLab::nilaiKelengkapan($keputusan);

        return redirect()->route('stages.show', 'keputusan-lab')
            ->with('status', $nilai['lengkap']
                ? '✓ Tersimpan dan terkunci. ✓ Keputusan lab lengkap — '
                    .($nilai['perlu']
                        ? 'silakan Serahkan ke laboratorium.'
                        : 'silakan Lanjut analisis tanpa lab.')
                    .' Klik Edit bila perlu mengubah lagi.'
                : '✓ Tersimpan dan terkunci. ✗ Belum lengkap: '
                    .implode(' ', $nilai['alasan'])
                    .' Klik Edit untuk melengkapi, lalu Simpan.');
    }

    /**
     * Simpan hasil laboratorium tahap 04 (Edit/Simpan terkunci).
     * Mengembalikan redirect bila aksi simpan-hasil-lab, null
     * bila lanjut. Field boleh kosong agar panel kelengkapan
     * yang menandai kekurangannya; tipe/pilihan tetap
     * divalidasi server.
     */
    private function prosesHasilLab(Request $request): ?RedirectResponse
    {
        if ((string) $request->input('aksi', '') !== 'simpan-hasil-lab') {
            return null;
        }

        $request->validate([
            'nomor_laporan' => ['nullable', 'string', 'max:120'],
            'tanggal_hasil' => ['nullable', 'string', 'max:120'],
            'petugas_lab' => ['nullable', 'string', 'max:200'],
            'pengesahan' => ['nullable', Rule::in(HasilLab::PENGESAHAN)],
            'lampiran' => ['nullable', 'string', 'max:200'],
            'catatan_hasil' => ['nullable', 'string', 'max:1000'],
            'kritis_dilaporkan' => ['nullable', 'string', 'max:200'],
            'hasil' => ['nullable', 'array'],
            'hasil.*' => ['nullable', 'string', 'max:200'],
        ]);

        $hasilLab = [];
        foreach (array_keys(HasilLab::CONTOH) as $key) {
            if ($key === 'hasil') {
                $hasilLab['hasil'] = [];
                foreach ((array) $request->input('hasil', []) as $kunci => $v) {
                    if (is_string($kunci)) {
                        $hasilLab['hasil'][$kunci] = trim((string) $v);
                    }
                }
            } else {
                $hasilLab[$key] = trim((string) $request->input($key, ''));
            }
        }
        $request->session()->put('hasil_lab', $hasilLab);
        $nilai = HasilLab::nilaiKelengkapan(
            $hasilLab, $request->session()->get('keputusan_lab', []));

        return redirect()->route('stages.show', 'hasil-laboratorium')
            ->with('status', $nilai['lengkap']
                ? '✓ Tersimpan dan terkunci. ✓ Hasil laboratorium lengkap — silakan Serahkan hasil ke dokter. Klik Edit bila perlu mengubah lagi.'
                : '✓ Tersimpan dan terkunci. ✗ Belum lengkap: '
                    .implode(' ', $nilai['alasan'])
                    .' Klik Edit untuk melengkapi, lalu Simpan.');
    }

    /**
     * Unggah dokumen + tulisan hasil baca (editable) tahap 01.
     * Mengembalikan redirect bila aksi cek/contoh, null bila lanjut.
     */
    private function prosesKyc(Request $request): ?RedirectResponse
    {
        // Berkas baru mulai dari dokumen kosong mode lengkap;
        // dokumen contoh lama tidak pernah jadi bawaan lagi.
        $dokumen = $request->session()->get('dokumen');
        if (! is_array($dokumen)) {
            $dokumen = VerifikasiDokumen::dokumenKosong();
        }
        $dokumen = array_merge(VerifikasiDokumen::dokumenKosong(), $dokumen);

        if ($request->hasFile('dokumen_file')) {
            $request->validate([
                'dokumen_file' => ['file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            ], ['dokumen_file.max' => 'Dokumen maks 5 MB.']);
            $file = $request->file('dokumen_file');
            $dir = storage_path('app/dokumen-demo');
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $nama = uniqid('dok-', true).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $nama);
            $dokumen['nama_file'] = $file->getClientOriginalName();
            $dokumen['path'] = $dir.'/'.$nama;
            $dokumen['contoh'] = false;
        }

        if ($request->has('mode_dokumen')) {
            $dokumen['mode_dokumen'] = in_array($request->input('mode_dokumen'), ['lengkap', 'ktp', 'umum'], true)
                ? (string) $request->input('mode_dokumen') : 'lengkap';
        }
        if ($request->has('dokumen_teks')) {
            $dokumen['teks'] = (string) $request->input('dokumen_teks');
        }
        // Kolom hasil baca editable: nilai kiriman menang.
        $fields = $dokumen['fields'] ?? [];
        foreach (['dok_nomor_kartu', 'dok_nama', 'dok_alamat', 'dok_tanggal_lahir', 'dok_nik', 'dok_faskes_tingkat', 'dok_nama_faskes', 'dok_tanggal_kunjungan'] as $k) {
            if ($request->has($k)) {
                $fields[$k] = trim((string) $request->input($k));
            }
        }
        $dokumen['fields'] = $fields;

        $aksi = (string) $request->input('aksi', '');
        if ($aksi === 'simpan-pasien') {
            $request->validate([
                'pasien_nomor_kartu' => ['required', 'string', 'max:40'],
                'pasien_nama' => ['required', 'string', 'max:120'],
                'pasien_alamat' => ['required', 'string', 'max:200'],
                'pasien_tanggal_lahir' => ['required', 'string', 'max:40'],
                'pasien_nik' => ['required', 'string', 'max:40'],
                'pasien_faskes_tingkat' => ['required', 'in:Faskes Tingkat 1,Faskes Tingkat 2'],
                'pasien_nama_faskes' => ['required', 'string', 'max:120'],
                'pasien_tanggal_kunjungan' => ['required', 'string', 'max:40'],
            ]);
            $request->session()->put('pasien', [
                'nomor_kartu' => trim((string) $request->input('pasien_nomor_kartu')),
                'nama_lengkap' => trim((string) $request->input('pasien_nama')),
                'alamat' => trim((string) $request->input('pasien_alamat')),
                'tanggal_lahir' => trim((string) $request->input('pasien_tanggal_lahir')),
                'nik' => trim((string) $request->input('pasien_nik')),
                'faskes_tingkat' => (string) $request->input('pasien_faskes_tingkat'),
                'nama_faskes' => trim((string) $request->input('pasien_nama_faskes')),
                'tanggal_kunjungan' => trim((string) $request->input('pasien_tanggal_kunjungan')),
            ]);
            $request->session()->forget('tahap1_kosong');
            $request->session()->put('dokumen', $dokumen);
            return redirect()->route('stages.show', 'verifikasi-pasien')
                ->with('status', '✓ Data pasien tersimpan. Upload foto dokumen di bawahnya.');
        }
        if ($aksi === 'contoh') {
            $pasien = VerifikasiDokumen::PASIEN_CONTOH;
            $request->session()->put('pasien', $pasien);
            $dokumen['teks'] = "Nomor kartu: {$pasien['nomor_kartu']}\n"
                ."Nama: {$pasien['nama_lengkap']}\n"
                ."Alamat: {$pasien['alamat']}\n"
                ."Tanggal lahir: {$pasien['tanggal_lahir']}\n"
                ."NIK: {$pasien['nik']}\n"
                ."Faskes tingkat: {$pasien['faskes_tingkat']}\n"
                ."Nama faskes: {$pasien['nama_faskes']}\n"
                ."Tanggal kunjungan: {$pasien['tanggal_kunjungan']}";
            $dokumen['fields'] = VerifikasiDokumen::parseFields($dokumen['teks']);
            $dokumen['contoh'] = true;
            $dokumen['mode_dokumen'] = 'lengkap';
            $dokumen['nama_file'] = 'dokumen-contoh-simulasi.png';
            $dokumen['path'] = public_path('images/dokumen-contoh-simulasi.png');
            $request->session()->forget('tahap1_kosong');
            $request->session()->put('kepesertaan', VerifikasiDokumen::KEPESERTAAN_CONTOH);
        } elseif ($aksi === 'cek'
            || ($aksi === '' && (string) $request->input('target', '') === 'pencatatan-gejala')) {
            // Simpan (Edit/Simpan terkunci) sekaligus menyimpan
            // kepesertaan & kunjungan ke sesi, tervalidasi server.
            // Serah-terima langsung dari isian yang dikirim juga
            // disinkronkan dulu, agar gerbang dan snapshot menilai
            // data yang benar-benar diisi petugas. Field teks boleh
            // kosong agar panel hasil yang menandai kekurangannya
            // sebagai alasan bermasalah sejak awal.
            $this->simpanKepesertaanDariRequest($request);
            if (trim($dokumen['teks'] ?? '') !== '') {
                // Ambil field berlabel dari tulisan, tanpa menimpa koreksi manual.
                foreach (VerifikasiDokumen::parseFields($dokumen['teks']) as $k => $v) {
                    if ($v !== '' && empty($dokumen['fields'][$k])) {
                        $dokumen['fields'][$k] = $v;
                    }
                }
            }
            // Satu set field menyatu: Simpan sekaligus menyimpan data pasien.
            $tersinkron = $this->sinkronPasienDariFields($request, $dokumen);
            $adaIsian = $tersinkron
                || array_filter($dokumen['fields'] ?? []) !== []
                || array_filter($request->session()->get('kepesertaan', []),
                    fn ($v) => $v !== '' && $v !== null && $v !== 0) !== [];
            if ($adaIsian) {
                $request->session()->forget('tahap1_kosong');
            } else {
                // Kartu masih benar-benar kosong: tetap siap input
                // mode edit, mode dokumen kembali lengkap.
                $request->session()->forget(['pasien', 'kepesertaan']);
                $dokumen = VerifikasiDokumen::dokumenKosong();
                $request->session()->put('tahap1_kosong', true);
            }
        }

        $request->session()->put('dokumen', $dokumen);

        if (in_array($aksi, ['cek', 'contoh'], true)) {
            $pasien = array_merge(VerifikasiDokumen::PASIEN_KOSONG,
                $request->session()->get('pasien', []));
            $banding = VerifikasiDokumen::bandingkan(
                $pasien, $dokumen['teks'] ?? '', $dokumen['fields'] ?? [],
                ! empty($dokumen['nama_file']) || ! empty($dokumen['contoh']),
                $dokumen['mode_dokumen'] ?? 'lengkap');
            $kepesertaan = VerifikasiDokumen::kepesertaan(
                $request->session()->get('kepesertaan', []));
            $hasil = VerifikasiDokumen::nilaiKepesertaan(
                $kepesertaan, $banding['valid'], $dokumen['mode_dokumen'] ?? 'lengkap');
            // Simpan tidak mencatat registri; hanya menandai bila
            // kunjungan ini ternyata sudah pernah terkirim.
            $duplikat = KunjunganDuplikat::cek($request, KunjunganDuplikat::kandidat(
                $pasien, $kepesertaan, $dokumen['mode_dokumen'] ?? 'lengkap'));
            if ($duplikat !== null) {
                $hasil['layak'] = false;
                $hasil['alasan'][] = $duplikat['pesan'];
            }

            if ($request->session()->get('tahap1_kosong')) {
                return redirect()->route('stages.show', 'verifikasi-pasien')
                    ->with('status', 'Kartu berkas baru masih kosong dan siap diisi (mode edit, dokumen KTP + kartu BPJS). Isi data pasien dan kepesertaan, lalu Simpan.');
            }

            return redirect()->route('stages.show', 'verifikasi-pasien')
                ->with('status', $hasil['layak']
                    ? (! empty($hasil['umum'])
                        ? '✓ Tersimpan dan terkunci. ✓ Layak lanjut sebagai pasien umum / mandiri — bukan klaim BPJS, berkas berlabel Umum / non-BPJS. Klik Edit bila perlu mengubah lagi.'
                        : '✓ Tersimpan dan terkunci. ✓ Layak lanjut — silakan Verifikasi & lanjut. Klik Edit bila perlu mengubah lagi.')
                    : '✓ Tersimpan dan terkunci. ✗ Bermasalah sejak awal: '
                        .implode(' ', $hasil['alasan'])
                        .' Klik Edit untuk membetulkan, lalu Simpan.');
        }

        return null;
    }

    /** Validasi + simpan kepesertaan & kunjungan tahap 01 ke sesi. */
    private function simpanKepesertaanDariRequest(Request $request): void
    {
        $request->validate([
            'status_kepesertaan' => ['nullable', Rule::in(VerifikasiDokumen::STATUS_KEPESERTAAN)],
            'tunggakan' => ['nullable', Rule::in(VerifikasiDokumen::TUNGGAKAN)],
            'tunggakan_bulan' => ['nullable', 'integer', 'min:0', 'max:600'],
            'kelas_rawat' => ['nullable', Rule::in(VerifikasiDokumen::KELAS_RAWAT)],
            'status_rujukan' => ['nullable', Rule::in(VerifikasiDokumen::STATUS_RUJUKAN)],
            'nomor_rujukan' => ['nullable', 'string', 'max:60'],
            'asal_rujukan' => ['nullable', 'string', 'max:120'],
            'status_sep' => ['nullable', Rule::in(VerifikasiDokumen::STATUS_SEP)],
            'nomor_sep' => ['nullable', 'string', 'max:60'],
            'poli_tujuan' => ['nullable', 'string', 'max:120'],
            'keluhan_awal' => ['nullable', 'string', 'max:500'],
        ], [
            'tunggakan_bulan.integer' => 'Tunggakan (bulan) harus berupa angka bulan.',
            'tunggakan_bulan.min' => 'Tunggakan (bulan) tidak boleh negatif.',
        ]);
        $bulan = $request->input('tunggakan_bulan');
        $request->session()->put('kepesertaan', [
            'status_kepesertaan' => (string) $request->input('status_kepesertaan', ''),
            'tunggakan' => (string) $request->input('tunggakan', ''),
            'tunggakan_bulan' => ($bulan === null || $bulan === '') ? '' : (int) $bulan,
            'kelas_rawat' => trim((string) $request->input('kelas_rawat', '')),
            'status_rujukan' => (string) $request->input('status_rujukan', ''),
            'nomor_rujukan' => trim((string) $request->input('nomor_rujukan', '')),
            'asal_rujukan' => trim((string) $request->input('asal_rujukan', '')),
            'status_sep' => (string) $request->input('status_sep', ''),
            'nomor_sep' => trim((string) $request->input('nomor_sep', '')),
            'poli_tujuan' => trim((string) $request->input('poli_tujuan', '')),
            'keluhan_awal' => trim((string) $request->input('keluhan_awal', '')),
        ]);
    }

    /**
     * Sinkronkan data pasien sesi dari satu set kolom dokumen bila
     * lengkap. Mengembalikan true bila tersinkron.
     *
     * @param  array<string,mixed>  $dokumen
     */
    private function sinkronPasienDariFields(Request $request, array $dokumen): bool
    {
        $f = $dokumen['fields'] ?? [];
        if (! ((! empty($f['dok_nomor_kartu'])
                || in_array($dokumen['mode_dokumen'] ?? 'lengkap', ['ktp', 'umum'], true))
            && ! empty($f['dok_nama']) && ! empty($f['dok_alamat'])
            && ! empty($f['dok_tanggal_lahir']) && ! empty($f['dok_nik'])
            && ! empty($f['dok_faskes_tingkat']) && ! empty($f['dok_nama_faskes'])
            && ! empty($f['dok_tanggal_kunjungan']))) {
            return false;
        }
        $request->session()->put('pasien', [
            'nomor_kartu' => $f['dok_nomor_kartu'] ?? '',
            'nama_lengkap' => $f['dok_nama'],
            'alamat' => $f['dok_alamat'],
            'tanggal_lahir' => $f['dok_tanggal_lahir'],
            'nik' => $f['dok_nik'],
            'faskes_tingkat' => in_array($f['dok_faskes_tingkat'], ['Faskes Tingkat 1', 'Faskes Tingkat 2'], true)
                ? $f['dok_faskes_tingkat'] : 'Faskes Tingkat 2',
            'nama_faskes' => $f['dok_nama_faskes'],
            'tanggal_kunjungan' => $f['dok_tanggal_kunjungan'],
        ]);

        return true;
    }

    /**
     * Simpan analisis dokter tahap 05 (aksi simpan-analisis-dokter).
     * Mengembalikan redirect bila aksi ini yang diminta, null bila
     * bukan (lanjut ke gerbang serah-terima).
     */
    private function prosesAnalisisDokter(Request $request): ?RedirectResponse
    {
        if ((string) $request->input('aksi', '') !== 'simpan-analisis-dokter') {
            return null;
        }

        $request->validate([
            'analisis_dokter' => ['nullable', 'string', 'max:2000'],
            'diagnosis_utama' => ['nullable', 'string', 'max:300'],
            'diagnosis_sekunder' => ['nullable', 'string', 'max:300'],
            'terapi' => ['nullable', 'string', 'max:2000'],
            'tindakan' => ['nullable', 'string', 'max:500'],
            'tindak_lanjut' => ['nullable', 'string', 'max:2000'],
            'sikap_usulan' => ['nullable', Rule::in(AnalisisDokter::SIKAP)],
            'keputusan_rujuk_lab' => ['nullable', Rule::in(AnalisisDokter::KEPUTUSAN_RUJUK)],
            'alasan_memburuk' => ['nullable', 'string', 'max:1000'],
            'pemeriksaan_rujuk' => ['nullable', 'array'],
            'pemeriksaan_rujuk.*' => [Rule::in(KeputusanLab::PEMERIKSAAN)],
            'pemeriksaan_rujuk_lain' => ['nullable', 'string', 'max:200'],
            'indikasi_rujuk' => ['nullable', 'string', 'max:1000'],
            'prioritas_rujuk' => ['nullable', Rule::in(KeputusanLab::PRIORITAS)],
            'persiapan_rujuk' => ['nullable', 'string', 'max:200'],
            'catatan_rujuk' => ['nullable', 'string', 'max:500'],
        ]);

        $data = [];
        foreach (array_keys(AnalisisDokter::CONTOH) as $key) {
            $data[$key] = $key === 'pemeriksaan_rujuk'
                ? array_values((array) $request->input('pemeriksaan_rujuk', []))
                : trim((string) $request->input($key, ''));
        }
        $request->session()->put('analisis_dokter', $data);

        $nilai = AnalisisDokter::nilaiKelengkapan($data);
        $slug = (string) $request->route('slug');

        return redirect()->route('stages.show', $slug)
            ->with('status', $nilai['lengkap']
                ? '✓ Analisis dokter tersimpan dan terkunci. Lengkap — berkas bisa diserahkan ke verifikator untuk ringkasan tahap 06.'
                : (($nilai['rujuk']['lengkap'] ?? false)
                    ? '✓ Analisis dokter tersimpan dan terkunci. Order rujuk lab lengkap — silakan Rujuk ke laboratorium tahap 04. Tombol ke verifikator terkunci sampai hasil lab baru lengkap dan analisis ditinjau ulang.'
                    : 'Analisis dokter tersimpan, tetapi belum lengkap: '
                        .implode(' ', $nilai['alasan'])));
    }

    /**
     * Simpan resume verifikator tahap 06 (aksi simpan-resume).
     * Mengembalikan redirect bila aksi ini yang diminta, null bila
     * bukan (lanjut ke gerbang pencocokan regulasi). Field boleh
     * kosong agar panel kelengkapan yang menandai kekurangannya;
     * tipe/pilihan tetap divalidasi server.
     */
    private function prosesResume(Request $request): ?RedirectResponse
    {
        if ((string) $request->input('aksi', '') !== 'simpan-resume') {
            return null;
        }

        $request->validate([
            'ringkasan_kasus' => ['nullable', 'string', 'max:3000'],
            'catatan_kekurangan' => ['nullable', 'string', 'max:2000'],
            'keputusan_resume' => ['nullable', Rule::in(ResumeKlaim::KEPUTUSAN)],
        ]);

        $data = [];
        foreach (array_keys(ResumeKlaim::CONTOH) as $key) {
            $data[$key] = trim((string) $request->input($key, ''));
        }
        $request->session()->put('resume_klaim', $data);

        $nilai = ResumeKlaim::nilaiKelengkapan(
            $data,
            ResumeKlaim::dataTahap1(
                is_array($request->session()->get('berkas_terkirim'))
                    ? $request->session()->get('berkas_terkirim') : null),
            $request->session()->get('klinis', []),
            $request->session()->get('keputusan_lab', []),
            $request->session()->get('hasil_lab', []),
            $request->session()->get('analisis_dokter', []));

        return redirect()->route('stages.show', 'ringkasan-klasifikasi')
            ->with('status', $nilai['lengkap']
                ? '✓ Resume tersimpan dan terkunci. Lengkap — berkas bisa lanjut ke pencocokan regulasi tahap 07.'
                : 'Resume tersimpan, tetapi belum lengkap: '
                    .implode(' ', $nilai['alasan']));
    }

    /** Nilai kelengkapan resume tahap 06 dari sesi. */
    private function nilaiResumeSesi(Request $request): array
    {
        return ResumeKlaim::nilaiKelengkapan(
            $request->session()->get('resume_klaim', []),
            ResumeKlaim::dataTahap1(
                is_array($request->session()->get('berkas_terkirim'))
                    ? $request->session()->get('berkas_terkirim') : null),
            $request->session()->get('klinis', []),
            $request->session()->get('keputusan_lab', []),
            $request->session()->get('hasil_lab', []),
            $request->session()->get('analisis_dokter', []));
    }

    /** Nilai gerbang pencocokan regulasi tahap 07 dari sesi. */
    private function nilaiRegulasiSesi(Request $request): array
    {
        return PencocokanRegulasi::nilaiKelengkapan(
            $request->session()->get('pencocokan_regulasi', []),
            $this->nilaiResumeSesi($request));
    }

    /**
     * Simpan pencocokan regulasi tahap 07 (aksi simpan-regulasi).
     * Mengembalikan redirect bila aksi ini yang diminta, null bila
     * bukan (lanjut ke gerbang konfirmasi manusia). Field boleh kosong
     * agar panel gerbang yang menandai kekurangannya; tipe dan
     * pilihan tetap divalidasi server.
     */
    private function prosesRegulasi(Request $request): ?RedirectResponse
    {
        if ((string) $request->input('aksi', '') !== 'simpan-regulasi') {
            return null;
        }

        $request->validate([
            'kode_utama' => ['nullable', 'string', 'max:12'],
            'kode_sekunder' => ['nullable', 'string', 'max:12'],
            'kode_tindakan' => ['nullable', 'string', 'max:12'],
            'mode_grouping' => ['nullable', Rule::in(PencocokanRegulasi::MODE_GROUPING)],
            'catatan_koder' => ['nullable', 'string', 'max:2000'],
            'keputusan_koder' => ['nullable', Rule::in(PencocokanRegulasi::KEPUTUSAN_KODER)],
            'catatan_verifikator' => ['nullable', 'string', 'max:2000'],
            'keputusan_verifikator' => ['nullable', Rule::in(PencocokanRegulasi::KEPUTUSAN_VERIFIKATOR)],
        ]);

        $data = [];
        foreach (array_keys(PencocokanRegulasi::CONTOH) as $key) {
            $data[$key] = trim((string) $request->input($key, ''));
        }
        foreach (['kode_utama', 'kode_sekunder', 'kode_tindakan'] as $key) {
            $data[$key] = strtoupper($data[$key]);
        }
        $request->session()->put('pencocokan_regulasi', $data);

        $nilai = $this->nilaiRegulasiSesi($request);

        return redirect()->route('stages.show', 'pencocokan-regulasi')
            ->with('status', $nilai['lengkap']
                ? '✓ Pencocokan regulasi tersimpan dan terkunci. Gerbang '.$nilai['status'].' ('.PencocokanRegulasi::istilah($nilai['status']).') — berkas bisa lanjut ke konfirmasi manusia tahap 08.'
                : 'Pencocokan regulasi tersimpan, tetapi belum lengkap: '
                    .implode(' ', $nilai['alasan']));
    }

    /** Nilai gerbang konfirmasi manusia tahap 08 dari sesi. */
    private function nilaiKonfirmasiSesi(Request $request): array
    {
        return KonfirmasiManusia::nilaiKelengkapan(
            $request->session()->get('konfirmasi_manusia', []),
            $this->nilaiRegulasiSesi($request));
    }

    /** Nilai gerbang penetapan tahap 09 dari sesi. */
    private function nilaiPenetapanSesi(Request $request): array
    {
        return PenetapanKlaim::nilaiKelengkapan(
            $request->session()->get('penetapan_klaim', []),
            $this->nilaiKonfirmasiSesi($request));
    }

    /** Nilai gerbang audit/umpan balik tahap 10 dari sesi. */
    private function nilaiAuditSesi(Request $request): array
    {
        return AuditUmpanBalik::nilaiKelengkapan(
            $request->session()->get('audit_umpan_balik', []),
            $this->nilaiPenetapanSesi($request));
    }

    /** Nomor SEP sesi tahap 01 (snapshot berkas terkirim dulu). */
    private function nomorSepSesi(Request $request): string
    {
        $snapshot = $request->session()->get('berkas_terkirim');
        $dariSnapshot = is_array($snapshot)
            ? trim((string) ($snapshot['kepesertaan']['nomor_sep'] ?? '')) : '';
        if ($dariSnapshot !== '') {
            return $dariSnapshot;
        }

        return trim((string) $request->session()->get('kepesertaan.nomor_sep', ''));
    }

    /**
     * Simpan konfirmasi manusia tahap 08 (aksi
     * simpan-konfirmasi). Mengembalikan redirect bila aksi ini
     * yang diminta, null bila bukan (lanjut ke gerbang
     * penetapan). Field boleh kosong agar panel gerbang yang
     * menandai kekurangannya; tipe dan pilihan tetap
     * divalidasi server.
     */
    private function prosesKonfirmasi(Request $request): ?RedirectResponse
    {
        if ((string) $request->input('aksi', '') !== 'simpan-konfirmasi') {
            return null;
        }

        $request->validate([
            'keputusan_konfirmasi' => ['nullable', Rule::in(KonfirmasiManusia::KEPUTUSAN)],
            'catatan_konfirmasi' => ['nullable', 'string', 'max:2000'],
            'penyampai' => ['nullable', Rule::in(KonfirmasiManusia::PENYAMPAI)],
            'penyampaian' => ['nullable', Rule::in(KonfirmasiManusia::PENYAMPAIAN)],
        ]);

        $data = [];
        foreach (array_keys(KonfirmasiManusia::CONTOH) as $key) {
            $data[$key] = trim((string) $request->input($key, ''));
        }
        $request->session()->put('konfirmasi_manusia', $data);

        $nilai = $this->nilaiKonfirmasiSesi($request);

        return redirect()->route('stages.show', 'konfirmasi-manusia')
            ->with('status', $nilai['lengkap']
                ? '✓ Konfirmasi manusia tersimpan dan terkunci. '.$nilai['status'].'.'
                : 'Konfirmasi manusia tersimpan, tetapi belum lengkap: '
                    .implode(' ', $nilai['alasan']));
    }

    /**
     * Simpan penetapan tahap 09 (aksi simpan-penetapan).
     * Mengembalikan redirect bila aksi ini yang diminta, null
     * bila bukan (lanjut ke gerbang audit). Field boleh kosong
     * agar panel gerbang yang menandai kekurangannya; tipe dan
     * pilihan tetap divalidasi server.
     */
    private function prosesPenetapan(Request $request): ?RedirectResponse
    {
        if ((string) $request->input('aksi', '') !== 'simpan-penetapan') {
            return null;
        }

        $request->validate([
            'keputusan_penetapan' => ['nullable', Rule::in(PenetapanKlaim::KEPUTUSAN)],
            'catatan_penetapan' => ['nullable', 'string', 'max:2000'],
            'konfirmasi_ajukan' => ['nullable', Rule::in(PenetapanKlaim::KONFIRMASI_AJUKAN)],
        ]);

        $data = [];
        foreach (array_keys(PenetapanKlaim::CONTOH) as $key) {
            $data[$key] = trim((string) $request->input($key, ''));
        }
        $request->session()->put('penetapan_klaim', $data);

        $nilai = $this->nilaiPenetapanSesi($request);

        return redirect()->route('stages.show', 'penetapan-dan-klaim')
            ->with('status', $nilai['lengkap']
                ? '✓ Penetapan tersimpan dan terkunci. '.$nilai['status'].'.'
                : 'Penetapan tersimpan, tetapi belum lengkap: '
                    .implode(' ', $nilai['alasan']));
    }

    /**
     * Simpan audit/umpan balik tahap 10 (aksi simpan-audit).
     * Mengembalikan redirect bila aksi ini yang diminta, null
     * bila bukan (lanjut ke gerbang catat akhir). Field boleh
     * kosong agar panel gerbang yang menandai kekurangannya;
     * tipe dan pilihan tetap divalidasi server.
     */
    private function prosesAudit(Request $request): ?RedirectResponse
    {
        if ((string) $request->input('aksi', '') !== 'simpan-audit') {
            return null;
        }

        $request->validate([
            'hasil_bpjs' => ['nullable', Rule::in(AuditUmpanBalik::HASIL_BPJS)],
            'alasan_hasil' => ['nullable', 'string', 'max:2000'],
            'tindak_lanjut' => ['nullable', 'string', 'max:2000'],
            'status_aturan' => ['nullable', Rule::in(AuditUmpanBalik::STATUS_ATURAN)],
            'catatan_aturan' => ['nullable', 'string', 'max:2000'],
        ]);

        $data = [];
        foreach (array_keys(AuditUmpanBalik::CONTOH) as $key) {
            $data[$key] = trim((string) $request->input($key, ''));
        }
        $request->session()->put('audit_umpan_balik', $data);

        $nilai = $this->nilaiAuditSesi($request);

        return redirect()->route('stages.show', 'audit-umpan-balik')
            ->with('status', $nilai['lengkap']
                ? '✓ Audit dan umpan balik tersimpan dan terkunci. Status akhir: '.$nilai['status_akhir'].' — siap dicatat.'
                : 'Audit dan umpan balik tersimpan, tetapi belum lengkap: '
                    .implode(' ', $nilai['alasan']));
    }
}
