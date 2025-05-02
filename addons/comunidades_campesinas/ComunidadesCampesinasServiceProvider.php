<?php

namespace ComunidadesCampesinas;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

class ComunidadesCampesinasServiceProvider extends ServiceProvider
{
   /**
    * Bootstrap any application services.
    */
   public function boot(Router $router)
   {
      // Cargar vistas con namespace 'comunidades-campesinas'
      $this->loadViewsFrom(realpath(__DIR__ . '/resources/views'), 'comunidades-campesinas');

      // Cargar rutas
      $this->loadAddonRoutes($router);
   }

   /**
    * Register any application services.
    */
   public function register()
   {
      // Puedes hacer bindings o registrar clases aquí si deseas
   }

   /**
    * Método para cargar rutas de forma compatible con Laravel 5.3
    */
   protected function loadAddonRoutes(Router $router)
   {
      $webRoutes = __DIR__ . '/routes/web.php';

      if (file_exists($webRoutes)) {
         $router->group([
            'namespace'  => 'ComunidadesCampesinas\Http\Controllers',
            'middleware' => 'web',
            'prefix'     => 'comunidades-campesinas',
            'as'         => 'comunidades-campesinas.',
         ], function ($router) use ($webRoutes) {
            require $webRoutes;
         });
      }
   }
}
