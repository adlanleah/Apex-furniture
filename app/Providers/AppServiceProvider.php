<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Route;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Route::pattern('order', '[0-9]+');

        Paginator::defaultView('pagination.apex');

        // Usage in Blade: @ugx($amount)  ->  UGX 1,250,000
        Blade::directive('ugx', fn ($expression) => "<?php echo 'UGX ' . number_format((float) ($expression), 0); ?>");

        // ---- Apex-branded authentication emails (replace the default "Laravel" template) ----
        VerifyEmail::toMailUsing(function ($notifiable, string $url) {
            return (new MailMessage)
                ->subject('Verify your Apex account')
                ->view('emails.verify-email', [
                    'url'  => $url,
                    'name' => $notifiable->name,
                ]);
        });

        ResetPassword::toMailUsing(function ($notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            return (new MailMessage)
                ->subject('Reset your Apex password')
                ->view('emails.reset-password', [
                    'url'    => $url,
                    'name'   => $notifiable->name,
                    'expire' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire'),
                ]);
        });
    }
}
