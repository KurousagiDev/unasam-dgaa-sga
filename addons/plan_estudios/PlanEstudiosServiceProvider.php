<?php

namespace PlanEstudios;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

class PlanEstudiosServiceProvider extends ServiceProvider
{
   /**
    * Bootstrap any application services.
    */
   public function boot(Router $router)
   {
      // Cargar vistas con namespace 'comunidades-campesinas'
      $this->loadViewsFrom(realpath(__DIR__ . '/resources/views'), 'plan_estudios');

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
      $apiRoutes = __DIR__ . '/routes/api.php';

      if (file_exists($webRoutes)) {
         $router->group([
            'namespace'  => 'PlanEstudios\Http\Controllers\Web',
            'middleware' => 'web',
            'prefix'     => 'plan_estudios',
            'as'         => 'plan_estudios.',
         ], function ($router) use ($webRoutes) {
            require $webRoutes;
         });
      }

      if (file_exists($apiRoutes)) {
         $router->group([
            'namespace'  => 'PlanEstudios\Http\Controllers\Api',
            //'middleware' => 'api',
            'prefix'     => 'api/plan_estudios',
            'as'         => 'api.plan_estudios.',
         ], function ($router) use ($apiRoutes) {
            require $apiRoutes;
         });
      }
   }
}
