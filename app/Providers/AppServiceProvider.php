<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use App\Models\BBMMasuk;
use App\Observers\BBMMasukObserver;
// ------------------------------

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // 1. Paksa HTTPS jika diakses melalui ngrok
        // Ini untuk menghilangkan pesan "Information not secure"
        if (str_contains(request()->getHost(), 'ngrok-free.dev')) {
            URL::forceScheme('https');
        }

        // 2. Pagination menggunakan Tailwind
        Paginator::useTailwind();

        // 3. Registrasi Observer untuk Pengambilan BBM
        if (class_exists(BBMMasuk::class) && class_exists(BBMMasukObserver::class)) {
            BBMMasuk::observe(BBMMasukObserver::class);
        }
    }
}