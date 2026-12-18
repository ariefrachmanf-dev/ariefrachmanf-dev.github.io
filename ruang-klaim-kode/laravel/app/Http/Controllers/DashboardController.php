<?php

namespace App\Http\Controllers;

use App\Support\Antrean;
use App\Support\BerkasBaru;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        // Migrasi sesi tahap 01 lama sekali, walau dashboard yang
        // dibuka pertama: data contoh lama tidak muncul kembali.
        BerkasBaru::siapkan($request);
        $user = $request->session()->get('demo_user');

        $isAdmin = ($user['username'] ?? '') === 'administrasi';
        $stats = Antrean::stats($request, $user);
        if ($isAdmin) {
            $stats = array_values(array_filter($stats, fn ($st) => $st['label'] !== 'Menunggu saya'));
            foreach ($stats as &$st) {
                if ($st['label'] === 'Diserahkan') {
                    $st['label'] = 'Diserahkan ke klinis';
                }
            }
            unset($st);
        }

        $snapshot = $request->session()->get('berkas_terkirim');

        return view('dashboard', [
            'isAdmin' => $isAdmin,
            'stats' => $stats,
            'cases' => Antrean::saya($request, $user),
            'historiSaya' => Antrean::historiSaya($request, $user),
            // Berkas aktif = berkas terakhir yang diserahkan dari
            // tahap 01 (nomor + namanya sendiri), bukan contoh lama.
            'berkasAktif' => is_array($snapshot)
                ? trim((string) ($snapshot['nomor_berkas'] ?? '')) : '',
        ]);
    }
}
