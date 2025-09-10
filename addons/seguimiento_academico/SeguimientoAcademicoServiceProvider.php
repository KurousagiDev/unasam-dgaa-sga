<?php

namespace SeguimientoAcademico;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

class SeguimientoAcademicoServiceProvider extends ServiceProvider
{
   /**
    * Bootstrap any application services.
    */
   public function boot(Router $router)
   {
      // Cargar vistas con namespace 'seguimiento-academico'
      $this->loadViewsFrom(realpath(__DIR__ . '/resources/views'), 'seguimiento-academico');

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
            'namespace'  => 'SeguimientoAcademico\Http\Controllers',
            'middleware' => 'web',
            'prefix'     => 'seguimiento-academico',
            'as'         => 'seguimiento-academico.',
         ], function ($router) use ($webRoutes) {
            require $webRoutes;
         });
      }
   }
}
