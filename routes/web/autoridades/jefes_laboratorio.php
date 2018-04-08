<?php

Route::group(['middleware' => ['jefe_laboratorio']], function () {
    Route::resource('laboratorio.horario', 'Web\Laboratorio\HorarioController');
});

