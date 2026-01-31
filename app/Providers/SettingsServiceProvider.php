<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;

class SettingsServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        
        config()->set('settings', \App\Configuracion::activo());
        
        /*
        
        $settings = Cache::remember('settings.activo', 120, function () {
            return \App\Configuracion::activo();
        });
    
        config()->set('settings', $settings);
        */
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
