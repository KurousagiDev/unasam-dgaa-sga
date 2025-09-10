<?php

namespace SeguimientoAcademico\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SeguimientoAcademicoSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        // Solo crear datos de estudiante_comunidad para estudiantes que no lo tengan
        // Esto es opcional y se puede usar para poblar datos iniciales

        // Verificar si ya existen datos en estudiante_comunidad
        $existingCount = DB::connection('sqlsrv')->table('sga.estudiante_comunidad')->count();

        if ($existingCount == 0) {
            // Solo poblar si no hay datos existentes
            $this->seedEstudianteComunidad($now);
        }
    }

    private function seedEstudianteComunidad($now)
    {
        // Tomar estudiantes que no tienen entrada en estudiante_comunidad
        $estudiantesSinComunidad = DB::connection('sqlsrv')
            ->table('Alumno as a')
            ->leftJoin('sga.estudiante_comunidad as ec', 'ec.alumno_id', '=', 'a.id')
            ->whereNull('ec.id')
            ->whereNotNull('a.SemestreIngreso')
            ->select('a.id', 'a.SemestreIngreso')
            ->take(500) // Limitar para no sobrecargar
            ->get();

        foreach ($estudiantesSinComunidad as $estudiante) {
            DB::connection('sqlsrv')->table('sga.estudiante_comunidad')->insert([
                'alumno_id'     => $estudiante->id,
                'comunidad_id'  => null, // Comunidad opcional ahora
                'cohorte'       => $estudiante->SemestreIngreso,
                'observaciones' => 'Creado automáticamente por seeder genérico',
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }
    }
}
