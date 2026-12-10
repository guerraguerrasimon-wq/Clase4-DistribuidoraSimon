<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('admin', function (User $user): bool {
            $emails = config('admin.emails', []);

            if (! is_array($emails) || empty($emails)) {
                return false;
            }

            return in_array(strtolower($user->email), array_map('strtolower', $emails), true);
        });
    }
}
