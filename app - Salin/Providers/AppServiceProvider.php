<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // zona waktu Manado (WITA). Penting supaya status "Terlambat" tepat
        // dan tidak meleset sehari pada pagi hari.
        config(['app.timezone' => 'Asia/Makassar']);
        date_default_timezone_set('Asia/Makassar');

        // supaya tombol halaman (pagination) tampil rapi dengan Bootstrap
        Paginator::useBootstrapFive();

        // Email reset password di mode lokal (MAIL_MAILER=log) hanya ditulis ke
        // storage/logs/laravel.log. Kita catat juga link-nya di satu baris
        // supaya mudah dicari dan disalin.
        ResetPassword::createUrlUsing(function ($user, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $user->getEmailForPasswordReset(),
            ], false));

            if (config('mail.default') === 'log') {
                Log::info('LINK RESET PASSWORD: ' . $url);
            }

            return $url;
        });
    }
}
