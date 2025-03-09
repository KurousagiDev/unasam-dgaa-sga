<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
       /* DB::listen(function ($query) {
            \Log::info($query->sql, $query->bindings);
        });*/
        Carbon::setUTF8(true);
        Carbon::setLocale(config('app.locale_carbon'));
        setlocale(LC_TIME, config('app.locale_carbon'));

        //DB::connection('sqlsrv')->getPdo()->exec("SET LANGUAGE English");


        View::addNamespace('integracion', realpath(base_path('addons/integracion/resources/views')));
        View::addNamespace('auditoria', realpath(base_path('addons/auditoria/resources/views')));
        /*
        if (!Collection::hasMacro('paginate')) {

            Collection::macro('paginate',
                function ($perPage = 15, $page = null, $options = []) {
                    $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
                    return (new LengthAwarePaginator(
                        $this->forPage($page, $perPage), $this->count(), $perPage, $page, [
                        'path' => LengthAwarePaginator::resolveCurrentPath(),
                        'query' =>request()->all()
                    ]));
                });
        }*/

    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {

    }

}
