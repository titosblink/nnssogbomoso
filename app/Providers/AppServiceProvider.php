<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Feature 11: Track login activity
        Event::listen(Login::class, function ($event) {
            DB::table('users')->where('id', $event->user->id)->update([
                'last_login_at' => now(),
                'login_count'   => DB::raw('login_count + 1'),
            ]);
        });
    }
}
