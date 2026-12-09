<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        Gate::define('manage-table-qr', fn (User $user) => in_array($user->role, ['owner', 'pegawai'], true));
        RateLimiter::for('admin-login', function (Request $request) {
            $email = $request->input('email');
            $identity = is_string($email) ? hash('sha256', mb_strtolower($email)) : 'invalid';

            return [
                Limit::perMinute(30)->by('ip:'.$request->ip()),
                Limit::perMinute(5)->by('login:'.$request->ip().':'.$identity),
            ];
        });
        RateLimiter::for('customer-checkout', fn (Request $request) => [
            Limit::perMinute(8)->by('session:'.$request->session()->getId()),
            Limit::perMinute(60)->by('ip:'.$request->ip()),
        ]);
    }
}
