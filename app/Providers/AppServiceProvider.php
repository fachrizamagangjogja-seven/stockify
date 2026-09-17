<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Bagikan data setting ke seluruh file Blade secara global
        if (Schema::hasTable('settings')) {
            $setting = Setting::first();
            View::share('appSetting', $setting);
        }
    }
}
