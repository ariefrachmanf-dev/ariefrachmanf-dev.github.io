<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gerbang login demo: cukup ada sesi "demo_user" dari halaman login.
 * Ganti dengan auth Laravel sungguhan (guard web) saat produksi.
 */
class DemoAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('demo_user')) {
            return redirect()->route('login')
                ->with('status', 'Silakan masuk dulu untuk membuka ruang kerja.');
        }

        return $next($request);
    }
}
