<?php

namespace App\Providers;

use App\Support\DemoData;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Data bersama untuk sidebar & topbar di semua halaman portal.
        View::composer('*', function ($view) {
            $view->with([
                'stages' => DemoData::stages(),
                'hospital' => config('ruang-klaim.hospital'),
                'apiUrl' => rtrim((string) config('ruang-klaim.api_url'), '/'),
                'demoUser' => session('demo_user'),
            ]);
        });
    }
}
