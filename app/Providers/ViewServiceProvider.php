<?php

namespace App\Providers;

use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Blade::directive('active', function ($expression) {
            if (strpos($expression, '/') !== false) {
                return "<?php echo request()->is($expression) ? 'active' : ''; ?>";
            }
            return "<?php echo \Route::is($expression) ? 'active' : ''; ?>";
        });

        Blade::directive('open', function ($expression) {
            if (strpos($expression, '/') !== false) {
                return "<?php echo request()->is($expression) ? 'menu-open' : ''; ?>";
            }
            return "<?php echo \Route::is($expression) ? 'menu-open' : ''; ?>";
        });

        View::composer('layouts.admin*', function ($view) {
            $notifPengajuan = PengajuanSurat::where('status', 'Pending')->where('is_read', false)->latest()->take(5)->get();
            $notifPengaduan = Pengaduan::where('status', 'Terkirim')->where('is_read', false)->latest()->take(5)->get();
            $totalNotif = $notifPengajuan->count() + $notifPengaduan->count();

            $view->with(compact('notifPengajuan', 'notifPengaduan', 'totalNotif'));
        });

        View::composer('layouts.kades*', function ($view) {
            $notifPengajuan = PengajuanSurat::where('status', 'Diproses')->where('is_read', false)->latest()->take(5)->get();
            $totalNotif = $notifPengajuan->count();

            $view->with(compact('notifPengajuan', 'totalNotif'));
        });
    }
}
