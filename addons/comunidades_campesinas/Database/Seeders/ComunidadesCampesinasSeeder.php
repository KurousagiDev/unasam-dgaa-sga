<?php

namespace ComunidadesCampesinas\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ComunidadesCampesinasSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        // Inserta comunidades campesinas
        $comunidades = [
            ['nombre' => 'Comunidad de Huayllán', 'distrito' => 'Pueblo Libre', 'provincia' => 'Huaraz', 'region' => 'Ancash'],
            ['nombre' => 'Comunidad de Llupa', 'distrito' => 'Independencia', 'provincia' => 'Huaraz', 'region' => 'Ancash'],
            ['nombre' => 'Comunidad de Vicos', 'distrito' => 'Marcará', 'provincia' => 'Carhuaz', 'region' => 'Ancash'],
        ];

        foreach ($comunidades as $comunidad) {
            DB::connection('sqlsrv')->table('sga.comunidades_campesinas')->insert([
                'nombre'       => $comunidad['nombre'],
                'distrito'     => $comunidad['distrito'],
                'provincia'    => $comunidad['provincia'],
                'region'       => $comunidad['region'],
                'activo'       => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
        }

        // Obtener IDs de comunidades
        $comunidadIds = DB::connection('sqlsrv')->table('sga.comunidades_campesinas')->pluck('id');

        // Tomar estudiantes desde la tabla principal del SGA
        $estudiantes = DB::connection('sqlsrv')->table('Alumno')->where('ModalidadIngreso', 'O')->take(1000)->get();

        foreach ($estudiantes as $estudiante) {

            if (!!$estudiante->SemestreIngreso) {
                DB::connection('sqlsrv')->table('sga.estudiante_comunidad')->insert([
                    'alumno_id' => $estudiante->id,
                    'comunidad_id'  => $comunidadIds[array_rand($comunidadIds)],
                    'cohorte'       => $estudiante->SemestreIngreso,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }
    }
}
