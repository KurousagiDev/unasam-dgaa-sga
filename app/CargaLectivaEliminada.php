<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CargaLectivaEliminada extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'CargaLectivaZet_Eliminados';
    protected $primaryKey = 'CargaLectiva';
    protected $fillable = [
        'Sede', 'Escuela', 'Curricula', 'Curso', 'Semestre', 'Seccion', 'Grupo', 'TipoHora',
        'Ambiente', 'Horario', 'Tipito', 'Ingreso', 'Trabajador', 'modificable', 'created_at', 'updated_at', 'autogenerado',
        'programador_id', 'programador_type', 'eliminador_id', 'eliminador_type', 'ip'
    ];

    public $timestamps = false;

    public function curso()
    {
        return $this->hasOne(\App\Curso::class, 'Curso', 'Curso')
            ->where('Escuela', $this->Escuela)
            ->where('Curricula', $this->Curricula);
    }

    public static function persist($carga)
    {
        if (is_string($carga)) {
            $carga = CargaLectiva::findOrFail($carga);
        }
        return CargaLectivaEliminada::create([
            'Sede' => $carga->Sede, 'Escuela' => $carga->Escuela,
            'Curricula' => $carga->Curricula, 'Curso' => $carga->Curso, 'Semestre' => $carga->Semestre,
            'Seccion' => $carga->Seccion, 'Grupo' => $carga->Grupo, 'TipoHora' => $carga->TipoHora,
            'Ambiente' => $carga->Ambiente, 'Horario' => $carga->Horario, 'Tipito' => $carga->Tipito,
            'Ingreso' => $carga->Ingreso, 'Trabajador' => $carga->Trabajador, 'modificable' => $carga->modificable,
            'created_at' => $carga->created_at, 'autogenerado' => $carga->autogenerado,
            'programador_id' => $carga->programador_id, 'programador_type' => $carga->programador_type,
            'eliminador_id' => user()->id, 'eliminador_type' => get_class(user()), 'ip' => $carga->ip
        ]);
    }
}
