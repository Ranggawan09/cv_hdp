<?php

namespace App\Providers;

use App\Events\OrderStatusUpdated;
use App\Listeners\SendWhatsAppNotification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Menggunakan styling Bootstrap 5 untuk pagination
        Paginator::useBootstrapFive();

        // Mendaftarkan event listener notifikasi WhatsApp saat status produksi diubah
        Event::listen(
            OrderStatusUpdated::class,
            SendWhatsAppNotification::class
        );
    }
}
