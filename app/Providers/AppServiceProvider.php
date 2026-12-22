<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
        Blade::directive('currency', function ($expression) {
            return "Rp. <?php echo number_format($expression,0,',','.'); ?>";
        });
        Carbon::setLocale('id');

        // Polling riwayat: ±15 request/menit per tab
        RateLimiter::for(
            'chat-poll',
            fn(Request $request) =>
            Limit::perMinute(90)->by($request->session()->getId())
        );

        // Mulai chat, kirim pesan, pindah ke CS
        RateLimiter::for('chat-send', fn(Request $request) => [
            Limit::perMinute(15)->by('session:' . $request->session()->getId()),
            Limit::perMinute(100)->by('ip:' . $request->ip()),
        ]);

        // if (str_contains(request()->getHost(), 'ngrok') || app()->environment('production')) {
        //     URL::forceScheme('https');
        // }
    }
}
