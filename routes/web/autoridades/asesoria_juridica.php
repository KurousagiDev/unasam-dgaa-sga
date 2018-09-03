<?php

Route::group(['middleware' => ['auth:admin']], function () {
    Route::resource('estado_alumno', 'Web\EstadoAlumnoController');
});

