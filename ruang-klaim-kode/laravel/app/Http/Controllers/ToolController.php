<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

/**
 * Perangkat Ruang Klaim: panel Input Kode Manual, AI demo, dan
 * status database backend demo (Cloudflare Worker).
 */
class ToolController extends Controller
{
    public function codePanel(): View
    {
        return view('tools.code-panel');
    }

    public function aiDemo(): View
    {
        return view('tools.ai-demo');
    }

    /**
     * Periksa format satu kode secara server-side (dipakai panel
     * Input Kode Manual lewat fetch; logika sama dengan JS-nya).
     */
    public function validateCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20'],
            'kind' => ['required', 'in:icd10,icd9cm'],
            'mode' => ['nullable', 'in:ina-cbg,idrg'],
        ]);

        $code = strtoupper(trim($validated['code']));
        $mode = $validated['mode'] ?? 'ina-cbg';
        $notes = [];
        $valid = false;
        $symbol = null;

        if ($validated['kind'] === 'icd10') {
            // Huruf + 2 digit, boleh .subkategori, boleh † atau *.
            $valid = (bool) preg_match('/^[A-Z][0-9]{2}(\.[0-9A-Z]{1,4})?[†*]?$/u', $code);
            if (str_ends_with($code, '†')) {
                $symbol = 'dagger';
                $notes[] = 'Dagger (†) = etiologi/penyebab. Wajib berpasangan dengan kode asterisk (*) manifestasi, dan dagger ditulis lebih dulu.';
            } elseif (str_ends_with($code, '*')) {
                $symbol = 'asterisk';
                $notes[] = 'Asterisk (*) = manifestasi. Tidak boleh berdiri sendiri; pasangkan dengan kode dagger (†) etiologinya.';
            }
            if ($valid && ! str_contains($code, '.')) {
                $notes[] = 'Kode kategori 3 karakter: periksa apakah subkategori (digit setelah titik) tersedia dan lebih spesifik.';
            }
        } else {
            // ICD-9-CM tindakan: 2 digit, boleh .1–2 digit.
            $valid = (bool) preg_match('/^[0-9]{2}(\.[0-9]{1,2})?$/', $code);
            if ($valid && ! str_contains($code, '.')) {
                $notes[] = 'Kode tindakan 2 digit: periksa subkategori agar prosedur tercatat spesifik.';
            }
        }

        if (! $valid) {
            $notes[] = $validated['kind'] === 'icd10'
                ? 'Format ICD-10: 1 huruf + 2 angka, contoh J18.9 atau E11.65†. Tanpa spasi.'
                : 'Format ICD-9-CM: 2 angka, contoh 93.90 atau 96.04. Tanpa huruf.';
        }

        $notes[] = $mode === 'idrg'
            ? 'Mode iDRG: pengelompokan mengikuti kaidah iDRG; pastikan kode utama dan sekunder lengkap agar grup terbentuk benar.'
            : 'Mode INA-CBG: pengelompokan mengikuti grouper INA-CBG; diagnosis utama menentukan CBG, sekunder memengaruhi severity level.';

        return response()->json([
            'code' => $code,
            'kind' => $validated['kind'],
            'mode' => $mode,
            'valid' => $valid,
            'symbol' => $symbol,
            'notes' => $notes,
            'disclaimer' => 'Pemeriksaan format saja — kebenaran klinis kode tetap tanggung jawab koder & DPJP.',
        ]);
    }

    /**
     * Status backend demo: proxy server-side ke {RUANG_KLAIM_API_URL}/api/health
     * agar tidak terkena CORS. Tanpa URL, laporkan mode simulasi lokal.
     */
    public function apiStatus(): JsonResponse
    {
        $apiUrl = rtrim((string) config('ruang-klaim.api_url'), '/');

        if ($apiUrl === '') {
            return response()->json([
                'connected' => false,
                'mode' => 'simulasi-lokal',
                'message' => 'RUANG_KLAIM_API_URL kosong — frontend berjalan dengan data simulasi lokal.',
            ]);
        }

        try {
            $response = Http::timeout(6)->acceptJson()->get($apiUrl.'/api/health');

            return response()->json([
                'connected' => $response->successful(),
                'mode' => 'backend-demo',
                'api_url' => $apiUrl,
                'http_status' => $response->status(),
                'message' => $response->successful()
                    ? 'Database demo tersambung.'
                    : 'Backend demo menjawab dengan status '.$response->status().'.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'connected' => false,
                'mode' => 'backend-demo',
                'api_url' => $apiUrl,
                'message' => 'Backend demo tidak terjangkau dari server Laravel. Periksa koneksi dan RUANG_KLAIM_API_URL.',
            ]);
        }
    }
}
