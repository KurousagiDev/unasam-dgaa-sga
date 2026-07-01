
<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| This route group applies the "web" middleware group to every route
| it contains. The "web" middleware group is defined in your HTTP
| kernel and includes session state, CSRF protection, and more.
|
*/
/**
 * Rutas generales
 */

use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'api', 'as' => 'api.', 'middleware' => ['api_all']], function () {
   Route::get('semestres', 'ApiController@semestres')->name('semestres');
   Route::get('escuelas', 'ApiController@escuelas')->name('escuelas');
   Route::get('escuelas/{escuela}', 'ApiController@escuela')->name('escuela');
   Route::get('facultades', 'ApiController@facultades')->name('facultades');
   Route::get('facultades/{facultad}', 'ApiController@facultad')->name('facultad');
   Route::get('curriculas', 'ApiController@curriculas')->name('curriculas');
   Route::get('curriculas/{escuela}/{curricula}', 'ApiController@curricula')->name('curricula');
   Route::get('cargas/{escuela}/{semestre}', 'ApiController@cargas')->name('cargas');
   Route::get('matriculados/{escuela}/{semestre}/codigos', 'ApiController@matriculadosCodigos')->name('matriculados_codigos');
 
   Route::get('dbu/matriculados/{semestre}', 'Especificos\DbuController@matriculados')->name('dbu.matriculados');
   Route::get('dbu/matriculados/{semestre}/escuelas/{escuela}', 'Especificos\DbuController@matriculadosEscuela')->name('dbu.matriculados_escuela');
   Route::get('dbu/matriculados/{semestre}/dni/{dni}', 'Especificos\DbuController@datosMatriculado')->name('dbu.datosMatriculado');

   Route::get('biblioteca/general', 'Especificos\BibliotecaController@todo')->name('biblioteca.todo');
   Route::get('biblioteca/docente/{dni}', 'Especificos\BibliotecaController@docente')->name('biblioteca.docente');
   Route::get('biblioteca/docentesTodo/{departamento}', 'Especificos\BibliotecaController@docentesTodo')->name('biblioteca.docentesTodo');
   Route::get('biblioteca/matriculados/{dni}', 'Especificos\BibliotecaController@matriculado')->name('biblioteca.matriculado');
   Route::get('biblioteca/matriculadosTodo/{semestre}', 'Especificos\BibliotecaController@matriculadosTodo')->name('biblioteca.matriculadosTodo');
   Route::get('biblioteca/escuelas/{escuela}', 'Especificos\BibliotecaController@escuela')->name('biblioteca.escuela');
   Route::get('biblioteca/facultades/{facultad}', 'Especificos\BibliotecaController@facultad')->name('biblioteca.facultad');

   Route::get('egresados/general', 'Especificos\EgresadosController@matriculadosTodo')->name('egresados.matriculadosTodo');
   Route::get('egresados/semestres/{semestre}', 'Especificos\EgresadosController@matriculados')->name('egresados.matriculados');
   Route::get('egresados/semestres/{semestre}/escuelas/{escuela}', 'Especificos\EgresadosController@matriculadosEscuela')->name('egresados.matriculados_escuela');
   Route::get('egresados/escuelas/{escuela}', 'Especificos\EgresadosController@matriculadosSoloEscuela')->name('egresados.matriculadosSoloEscuela');

   // TODO: Actualizar rutas de egresados para usar token: 6VJVX4PdQRBG05HLvDGhKM2EmkG7JaEWwhIonsuPac4NMMLy6ucuLLnaBcPfSu8OdSTi

});
