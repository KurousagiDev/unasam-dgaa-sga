<?php

namespace App\Providers;

use Illuminate\Routing\Router;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to the controller routes in your routes file.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @param  \Illuminate\Routing\Router  $router
     * @return void
     */
    public function boot(Router $router)
    {
        //

        parent::boot($router);
    }

    /**
     * Define the routes for the application.
     *
     * @param  \Illuminate\Routing\Router  $router
     * @return void
     */
    public function map(Router $router)
    {
        $this->mapApiRoutes($router);
        $this->mapAllRoutes($router);
        $this->mapWebRoutes($router);

        /** Addons */
        $this->mapCalidadRoutes($router);
        $this->mapTesoreriaRoutes($router);
        $this->mapEvaluacionesRoutes($router);
        $this->mapTramitesRoutes($router);
        $this->mapIntegracionRoutes($router);
        $this->mapAuditoriaRoutes($router);

        //
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @param  \Illuminate\Routing\Router  $router
     * @return void
     */
    protected function mapWebRoutes(Router $router)
    {
        $router->group([
            'namespace' => $this->namespace, 'middleware' => 'web',
        ], function ($router) {
            require base_path('routes/web.php');
        });
    }
    protected function mapCalidadRoutes(Router $router)
    {
        $router->group([
            'namespace' => 'Calidad\Http\Controllers',
            'middleware' => 'web',
            'prefix' => 'calidad',
        ], function ($router) {
            require base_path('routes/calidad.php');
        });
    }
    protected function mapTesoreriaRoutes(Router $router)
    {
        $router->group([
            'namespace' => 'Tesoreria\Http\Controllers',
            'middleware' => 'web',
            'prefix' => 'tesoreria',
        ], function ($router) {
            require base_path('routes/tesoreria.php');
        });
    }
    protected function mapEvaluacionesRoutes(Router $router)
    {
        $router->group([
            'namespace' => 'Evaluacion\Http\Controllers',
            'middleware' => 'web',
            'prefix' => 'evaluaciones',
        ], function ($router) {
            require base_path('routes/addons/evaluaciones/web.php');
        });
    }

    protected function mapTramitesRoutes(Router $router)
    {
        $router->group([
            'namespace' => 'Tramites\Http\Controllers',
            'middleware' => 'web',
            'prefix' => 'tramites',
            'as' => 'tramites.',
        ], function ($router) {
            require base_path('addons/tramites/routes/web.php');
        });
    }
    /** 	Apis para integración y comunicación de los sistemas de información académicos  */

    protected function mapIntegracionRoutes(Router $router)
    {
        $router->group([
            'namespace' => 'Integracion\Http\Controllers',
            'middleware' => 'web',
            'prefix' => 'integracion',
            'as' => 'integracion.',
        ], function ($router) {
            require base_path('addons/integracion/routes/web.php');
        });
        $router->group([
            'namespace' => 'Integracion\Http\Controllers',
            'middleware' => 'api_all',
            'prefix' => 'integracion',
            'as' => 'integracion.',
        ], function ($router) {
            require base_path('addons/integracion/routes/api.php');
        });
    }

    /** Apis para auditoria de los sistemas de información académicos  */

    protected function mapAuditoriaRoutes(Router $router)
    {
        $router->group([
            'namespace' => 'Auditoria\Http\Controllers',
            'middleware' => 'web',
            'prefix' => 'auditoria',
            'as' => 'auditoria.',
        ], function ($router) {
            require base_path('addons/auditoria/routes/web.php');
        });
    }

    
    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes(Router $router)
    {
        $router->group([
            'namespace' => $this->namespace,
            'middleware' => 'web',
            'prefix' => 'api',
        ], function ($router) {
            require base_path('routes/api.php');
        });
    }
    protected function mapAllRoutes(Router $router)
    {
        $router->group([
            'namespace' => $this->namespace,
            'middleware' => 'api_all',
        ], function ($router) {
            require base_path('routes/all.php');
        });
    }
}
