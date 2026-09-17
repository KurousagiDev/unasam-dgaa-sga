<?php

namespace Certificados;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

class CertificadosServiceProvider extends ServiceProvider
{
   /**
    * Bootstrap any application services.
    */
   public function boot(Router $router)
   {
      // Cargar vistas con namespace 'certificados'
      $this->loadViewsFrom(realpath(__DIR__ . '/resources/views'), 'certificados');

      // Cargar rutas
      $this->loadAddonRoutes($router);
   }

   /**
    * Register any application services.
    */
   public function register()
   {
      $this->mergeConfigFrom(__DIR__ . '/config/firmas.php', 'certificados.firmas');
   }

   /**
    * Método para cargar rutas de forma compatible con Laravel 5.3
    */
   protected function loadAddonRoutes(Router $router)
   {
      $webRoutes = __DIR__ . '/routes/web.php';

      if (file_exists($webRoutes)) {
         $router->group([
            'namespace'  => 'Certificados\Http\Controllers',
            'middleware' => 'web',
            'prefix'     => 'certificaciones',
            'as'         => 'certificados.',
         ], function ($router) use ($webRoutes) {
            require $webRoutes;
         });
      }
   }
}
