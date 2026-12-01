<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\User;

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
        //
         View::composer('partials.navbar', function ($view) {

        $user = User::find(session('user.id'));

        $view->with(
            'appNotifications',
            $user?->notifications()->latest()->take(10)->get()
                ?? collect()
        );

        $view->with(
            'unreadNotificationCount',
            $user?->unreadNotifications()->count() ?? 0
        );
    });
    }
}
