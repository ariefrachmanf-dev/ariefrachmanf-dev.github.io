<?php

namespace App\Support;

use Illuminate\Http\Request;

/** Antrean tugas per peran (demo sesi): berkas berpindah tahap saat serah-terima. */
class Antrean
{
    public static function awal(): array
    {
        // Tahap 01 adalah penerimaan berkas baru (mulai MG-0256,
        // kartu kosong), bukan antrean: tidak ada berkas contoh
        // tahap 01 di sini. Berkas simulasi peran lain MG-0249..
        // MG-0255 tetap menunggu di tahapnya masing-masing.
        return [
            ['id' => 'MG-0249', 'patient' => 'Rina Amelia', 'slug' => 'pencatatan-gejala', 'status' => 'Menunggu pencatatan', 'tone' => 'warn'],
            ['id' => 'MG-0250', 'patient' => 'Joko Prasetyo', 'slug' => 'keputusan-lab', 'status' => 'Menunggu keputusan lab', 'tone' => 'warn'],
            ['id' => 'MG-0251', 'patient' => 'Dewi Anggraini', 'slug' => 'hasil-laboratorium', 'status' => 'Menunggu hasil lab', 'tone' => 'warn'],
            ['id' => 'MG-0252', 'patient' => 'Agus Salim', 'slug' => 'analisis-dokter', 'status' => 'Menunggu analisis', 'tone' => 'warn'],
            ['id' => 'MG-0253', 'patient' => 'Fitri Rahmawati', 'slug' => 'ringkasan-klasifikasi', 'status' => 'Menunggu ringkasan', 'tone' => 'warn'],
            ['id' => 'MG-0254', 'patient' => 'Hendra Gunawan', 'slug' => 'pencocokan-regulasi', 'status' => 'Perlu tinjauan', 'tone' => 'warn'],
            ['id' => 'MG-0255', 'patient' => 'Nadia Lestari', 'slug' => 'penetapan-dan-klaim', 'status' => 'Menunggu penetapan', 'tone' => 'warn'],
        ];
    }

    public static function semua(Request $request): array
    {
        $data = $request->session()->get('antrean');
        if (! is_array($data) || ! isset($data['berkas'])) {
            $data = ['berkas' => self::awal(), 'selesai' => [], 'diserahkan' => [], 'histori' => []];
            $request->session()->put('antrean', $data);
        } else {
            // Migrasi sesi lama: berkas contoh tahap 01 lama dibuang,
            // administrasi tidak memakai antrean dan tahap 01 kini
            // menerima berkas baru mulai MG-0256.
            $data['berkas'] = array_values(array_filter($data['berkas'],
                fn ($b) => ! in_array($b['id'] ?? '', ['MG-0247', 'MG-0248'], true)));
            if (! isset($data['histori']) || ! is_array($data['histori'])) {
                $data['histori'] = [];
            }
            $request->session()->put('antrean', $data);
        }

        return $data;
    }

    /** Berkas yang menunggu peran login (tahap jobdesknya saja). */
    public static function saya(Request $request, ?array $user): array
    {
        // Administrasi menginput dan memverifikasi pasien yang datang,
        // jadi tidak ada antrean berkas untuk peran ini.
        if (($user['username'] ?? '') === 'administrasi') {
            return [];
        }
        $slugs = $user['stages'] ?? [];

        return array_values(array_filter(self::semua($request)['berkas'],
            fn ($b) => in_array($b['slug'], $slugs, true)));
    }

    public static function stats(Request $request, ?array $user): array
    {
        $data = self::semua($request);
        $hari = date('Y-m-d');
        $username = $user['username'] ?? '';

        return [
            ['label' => 'Menunggu saya', 'value' => (string) count(self::saya($request, $user)), 'icon' => 'doc'],
            ['label' => 'Selesai hari ini', 'value' => (string) ($data['selesai'][$username][$hari] ?? 0), 'icon' => 'check'],
            ['label' => 'Diserahkan', 'value' => (string) ($data['diserahkan'][$username][$hari] ?? 0), 'icon' => 'arrow'],
        ];
    }

    /** Label tahap untuk histori: "01 Verifikasi pasien". */
    public static function labelTahap(string $slug): string
    {
        $stage = DemoData::stage($slug);
        if ($stage === null) {
            return $slug;
        }

        return trim(($stage['number'] ?? '').' '.($stage['sidebar'] ?? $stage['title'] ?? $slug));
    }

    /** Seluruh histori pekerjaan yang tercatat. */
    public static function histori(Request $request): array
    {
        return self::semua($request)['histori'] ?? [];
    }

    /** Histori pekerjaan akun yang login, untuk dashboard utamanya. */
    public static function historiSaya(Request $request, ?array $user): array
    {
        $nama = $user['name'] ?? '';
        if ($nama === '') {
            return [];
        }

        return array_values(array_filter(self::histori($request),
            fn ($x) => str_starts_with($x['petugas'] ?? '', $nama.' (')));
    }

    /** Berkas pertama yang menunggu di tahap ini (untuk rel berkas tahap itu). */
    public static function berkasUntukSlug(Request $request, string $slug): ?array
    {
        foreach (self::semua($request)['berkas'] as $b) {
            if (($b['slug'] ?? '') === $slug) {
                return $b;
            }
        }

        return null;
    }

    /** Pindahkan berkas yang dikerjakan ke tahap tujuan + catat selesai/diserahkan + histori. */
    public static function pindah(Request $request, ?array $user, string $target, bool $diserahkan, ?string $asal = null): void
    {
        $data = self::semua($request);
        $hari = date('Y-m-d');
        $username = $user['username'] ?? '';
        $data['selesai'][$username][$hari] = ($data['selesai'][$username][$hari] ?? 0) + 1;
        if ($diserahkan) {
            $data['diserahkan'][$username][$hari] = ($data['diserahkan'][$username][$hari] ?? 0) + 1;
        }
        $slugTujuan = match ($target) {
            'jalur-tanpa-laboratorium' => 'analisis-dokter',
            'tinjauan-manual' => 'pencocokan-regulasi',
            default => $target,
        };

        // Berkas yang berpindah adalah berkas yang benar-benar
        // diserahkan: snapshot tahap 01 membawa nomor + nama
        // pasiennya. Tanpa snapshot (berkas simulasi antrean),
        // berkas pertama yang menunggu di tahap asal yang pindah.
        $snapshot = $request->session()->get('berkas_terkirim');
        $idSnapshot = is_array($snapshot) ? trim((string) ($snapshot['nomor_berkas'] ?? '')) : '';
        $namaSnapshot = is_array($snapshot)
            ? trim((string) ($snapshot['pasien']['nama_lengkap'] ?? '')) : '';

        $indeks = null;
        if ($idSnapshot !== '') {
            foreach ($data['berkas'] as $i => $b) {
                if (($b['id'] ?? '') === $idSnapshot) {
                    $indeks = $i;
                    break;
                }
            }
        }
        if ($indeks === null && $asal !== null && $asal !== 'verifikasi-pasien') {
            foreach ($data['berkas'] as $i => $b) {
                if (($b['slug'] ?? '') === $asal) {
                    $indeks = $i;
                    break;
                }
            }
        }
        if ($indeks === null && $idSnapshot !== '' && $asal === 'verifikasi-pasien') {
            // Berkas baru dari tahap 01 masuk antrean peran berikutnya.
            $data['berkas'][] = [
                'id' => $idSnapshot,
                'patient' => $namaSnapshot,
                'slug' => $asal ?? 'verifikasi-pasien',
                'status' => 'Menunggu verifikasi',
                'tone' => 'warn',
            ];
            $indeks = array_key_last($data['berkas']);
        }

        $idBerkas = $indeks !== null ? (string) ($data['berkas'][$indeks]['id'] ?? '') : '';
        $namaPasien = $indeks !== null ? (string) ($data['berkas'][$indeks]['patient'] ?? '') : '';
        if ($idSnapshot !== '' && $idBerkas === $idSnapshot && $namaSnapshot !== '') {
            $namaPasien = $namaSnapshot;
        }

        if ($indeks !== null) {
            if ($target === 'pengajuan-tercatat') {
                unset($data['berkas'][$indeks]);
                $data['berkas'] = array_values($data['berkas']);
            } else {
                $data['berkas'][$indeks]['patient'] = $namaPasien;
                $data['berkas'][$indeks]['slug'] = $slugTujuan;
                $data['berkas'][$indeks]['status'] = $target === 'tinjauan-manual'
                    ? 'Perlu tinjauan'
                    : 'Menunggu '.DemoData::stageOwnerLabel($slugTujuan);
                $data['berkas'][$indeks]['tone'] = 'warn';
            }
        }

        // Histori pekerjaan: tercatat sekali per penyelesaian tahap atas nama
        // akun yang mengerjakan, tampil di dashboard utama akun itu,
        // dengan nomor + nama berkas yang diserahkan.
        if ($asal !== null && $asal !== $target && $idBerkas !== '') {
            $status = $target === 'pengajuan-tercatat'
                ? 'Pengajuan tercatat (simulasi)'
                : ($diserahkan
                    ? 'Selesai — diserahkan ke '.DemoData::stageOwnerLabel($target)
                    : 'Selesai — lanjut ke '.self::labelTahap($target));
            $data['histori'][] = [
                'berkas' => $idBerkas,
                'pasien' => $namaPasien,
                'tahap' => self::labelTahap($asal),
                'petugas' => ($user['name'] ?? 'Petugas').(! empty($user['role_label']) ? ' ('.$user['role_label'].')' : ''),
                'waktu' => date('Y-m-d H:i:s'),
                'status' => $status,
            ];
            if (count($data['histori']) > 100) {
                $data['histori'] = array_slice($data['histori'], -100);
            }
        }
        $request->session()->put('antrean', $data);
    }
}
