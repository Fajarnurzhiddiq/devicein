<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\View;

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
        // Bagikan data notifikasi ke semua view di dalam folder 'admin'
        View::composer('admin.*', function ($view) {
            $notif_unread = Notifikasi::where('is_read', false)->count();
            // Ambil 5 notifikasi terbaru untuk Dropdown
            $notif_dropdown = Notifikasi::latest()->take(5)->get();

            $view->with('notif_unread', $notif_unread)
                ->with('notif_dropdown', $notif_dropdown);
        });
    }
}
