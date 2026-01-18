<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Share settings with all views
        View::composer('*', function ($view) {
            $view->with('appSettings', [
                'clinic_name' => Setting::get('clinic_name', 'Dr. Meo'),
                'doctor_name' => Setting::get('doctor_name', ''),
                'clinic_address' => Setting::get('clinic_address', ''),
                'clinic_phone' => Setting::get('clinic_phone', ''),
                'clinic_email' => Setting::get('clinic_email', ''),
            ]);
        });
    }
}
