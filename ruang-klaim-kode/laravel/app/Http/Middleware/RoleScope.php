<?php

namespace App\Http\Middleware;

use App\Support\DemoData;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Batasan jobdesk: tiap akun hanya boleh membuka tahap/perangkat
 * ruang lingkupnya. Akses langsung URL tahap lain ditolak 403
 * dengan penjelasan penanggung jawabnya.
 */
class RoleScope
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->session()->get('demo_user');
        $route = $request->route()?->getName();

        $denied = null;
        if (in_array($route, ['stages.show', 'stages.store'], true)) {
            $slug = (string) $request->route('slug');
            if (! DemoData::canAccessStage($user, $slug)) {
                $stage = DemoData::stage($slug);
                $denied = [
                    'label' => trim(($stage['number'] ?? '').' '.($stage['title'] ?? $slug)),
                    'owner' => DemoData::stageOwnerLabel($slug),
                ];
            }
        } elseif ($route === 'dokumen.preview'
            && ! DemoData::canAccessStage($user, 'verifikasi-pasien')) {
            $denied = ['label' => 'Dokumen identitas', 'owner' => 'Petugas administrasi'];
        } elseif (in_array($route, ['tools.code-panel', 'tools.code-panel.check'], true)
            && ! DemoData::canUseTool($user, 'code-panel')) {
            $denied = ['label' => 'Panel Input Kode Manual', 'owner' => 'Verifikator klaim'];
        } elseif ($route === 'tools.ai-demo' && ! DemoData::canUseTool($user, 'ai-demo')) {
            $denied = ['label' => 'AI demo', 'owner' => 'Verifikator klaim'];
        }

        if ($denied !== null) {
            return response()->view('errors.terkunci', [
                'denied' => $denied,
                'ownStages' => DemoData::ownStages($user),
            ], 403);
        }

        return $next($request);
    }
}
