<?php

namespace App\Models\Inteligencia;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    //
    protected $table = 'inteligencia.matriculas_sql';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'escuela','curricula','semestre','alumno','cantidad','fecha_matricula','fecha_ultima_matricula',
        'debe_pagar','vez_maxima','creditos_aprobados','creditos_matriculados','validado','promedio_ponderado',
        'promedio_semestre','num_cruces_horario'
    ];

    public function AlumnoD()
    {
        return $this->belongsTo(Alumno::class, 'alumno','Alumno');
    }

}
