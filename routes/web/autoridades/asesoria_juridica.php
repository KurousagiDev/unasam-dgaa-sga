<?php

Route::group(['middleware' => []], function () {
    Route::resource('estado_alumno', 'Web\Alumno\EstadoAlumnoController');
});

