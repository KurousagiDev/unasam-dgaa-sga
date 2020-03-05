<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\This;

class CursoProgramadoGrupoEliminado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'CursoProgramadoGrupo';
    protected $primaryKey = 'CursoProgramadoGrupo';
    public $timestamps = false;

    protected $casts = [
        'Curso' => 'string',
        'Escuela' => 'string',
        'Curricula' => 'string',
        'escuela' => 'integer',
        'revisado' => 'boolean',
        'completado' => 'boolean',
        'modificable' => 'boolean'
    ];

    protected $fillable = [
        'Sede','Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'Grupo' ,'Sede', 'modificable', 'programador_id', 'eliminador_id', 'eliminador_type'
    ];

    public function datoscurso()
    {
        return $this->hasOne(Curso::class, 'Curso', 'Curso')
            ->where('Escuela', $this->Escuela)
            ->where('Curricula', $this->Curricula);
    }

    public function escuela()
    {
        return $this->hasOne(Escuela::class, 'id', 'Escuela');
    }

    public function getCursoAttribute($value)
    {
        return trim($value);
    }

    public function trabajador()
    {
        return $this->belongsTo(Trabajador::class, 'Trabajador', 'Trabajador');
    }

    public function sesiones()
    {
        return $this->morphMany(Sesiones::class, 'curso_programado');
    }


    public function scopeProgramados($query, $semestre = null)
    {
        $new_query = $query->select('Curso.Nombre as nombre', 'Curso.Curso as curso', 'Curso.Escuela as escuela', 'Curso.DepartamentoAcademico',
            'Curso.Curricula as curricula', 'CursoProgramadoGrupo.Seccion as seccion', 'CursoProgramadoGrupo.Semestre as semestre',
            'CursoProgramadoGrupo.CursoProgramadoGrupo', 'Escuela.Descripcion as nombre_escuela', 'Curso.Ciclo as ciclo   ')
            ->join('Curso', function ($join) {
                $join->on('CursoProgramadoGrupo.Escuela', '=', 'Curso.Escuela');
                $join->on('CursoProgramadoGrupo.Curricula', '=', 'Curso.Curricula');
                $join->on('CursoProgramadoGrupo.Curso', '=', 'Curso.Curso');
            })
            ->join('Escuela', 'CursoProgramadoGrupo.Escuela', '=', 'Escuela.Escuela');

        if (!is_null($semestre)) {
            $new_query = $new_query->where('CursoProgramadoGrupo.Semestre', $semestre);
        }
        return $new_query;
    }

    /**
     * Scopes para joins
     */

    /**
     * Join a la tabla rendimientos
     *
     * @param $query
     * @return mixed
     */
    public function scopeJoinRendimientos($query)
    {
        return $query->join('Rendimiento', function ($join) {
            $join->on('CursoProgramadoGrupo.Escuela', '=', 'Rendimiento.Escuela');
            $join->on('CursoProgramadoGrupo.Curricula', '=', 'Rendimiento.Curricula');
            $join->on('CursoProgramadoGrupo.Curso', '=', 'Rendimiento.Curso');
            $join->on('CursoProgramadoGrupo.Semestre', '=', 'Rendimiento.Semestre');
            $join->on('CursoProgramadoGrupo.Seccion', '=', "Rendimiento.Seccion");
            $join->on('CursoProgramadoGrupo.Grupo', '=', "Rendimiento.Grupo");
        });
    }
    public function scopeJoinAlumno($query)
    {
        return $query->join('Alumno', 'Rendimiento.Alumno', ' = ', 'Alumno.Alumno');
    }
    public function scopeFiltrarCursoProgramado($query)
    {
        return $query->where('CursoProgramadoGrupo', $this->CursoProgramadoGrupo);
    }
    /**
     * Join a la tabla cursos
     *
     * @param $query
     * @return mixed
     */
    public function scopeJoinCursos($query)
    {
        return $query->join('Curso', function ($join) {
            $join->on('CursoProgramadoGrupo.Escuela', '=', 'Curso.Escuela');
            $join->on('CursoProgramadoGrupo.Curricula', '=', 'Curso.Curricula');
            $join->on('CursoProgramadoGrupo.Curso', '=', 'Curso.Curso');
        });
    }
    public function getId(){
        return $this->CursoProgramadoGrupo;
    }
    public  function  getTipoAttribute(){

        $result=CursoProgramado::where('Sede',$this->Sede)->
                                            where('Semestre',$this->Semestre)->
                                            where('Escuela',$this->Escuela)->
                                            where('Curricula',$this->Curricula)->
                                            where('Curso',$this->Curso)->
                                            where('Seccion',$this->Seccion)->
                                            first();
        if ($result){
            return $result->tipo;
        }
        return 'N';

    }
    public function matriculados($query,$semestre){

        $new_query=$query->select('Rendimiento.Alumno')->join('Rendimiento', function ($join) {
            $join->on('CursoProgramadoGrupo.Sede', '=', 'Rendimiento.Sede');
            $join->on('CursoProgramadoGrupo.Escuela', '=', 'Rendimiento.Escuela');
            $join->on('CursoProgramadoGrupo.Curricula', '=', 'Rendimiento.Curricula');
            $join->on('CursoProgramadoGrupo.Curso', '=', 'Rendimiento.Curso');
            $join->on('CursoProgramadoGrupo.Semestre', '=', 'Rendimiento.Semestre');
            $join->on('CursoProgramadoGrupo.Seccion', '=', "Rendimiento.Seccion");
        })->where('Rendimiento.Semestre','=',$semestre)
            ->where('CursoProgramadoGrupo.CursoProgramadoGrupo','=',$this->CursoProgramadoGrupo);
        return ($new_query);

    }

    public static function persist($carga)
    {
        if (is_string($carga)) {
            $carga = CursoProgramado::findOrFail($carga);
        }
        return CursoProgramadoEliminado::create([

            'Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
            'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id', 'eliminador_id', 'eliminador_type',
            'Sede' => $carga->Sede, 'Escuela' => $carga->Escuela,
            'Curricula' => $carga->Curricula, 'Curso' => $carga->Curso, 'Semestre' => $carga->Semestre,
            'Seccion' => $carga->Seccion, 'Grupo' => $carga->Grupo, 'TipoHora' => $carga->TipoHora,
            'Ambiente' => $carga->Ambiente, 'Horario' => $carga->Horario, 'Tipito' => $carga->Tipito,
            'Ingreso' => $carga->Ingreso, 'Trabajador' => $carga->Trabajador, 'modificable' => $carga->modificable,
            'created_at' => $carga->created_at, 'autogenerado' => $carga->autogenerado,
            'programador_id' => $carga->programador_id, 'programador_type' => $carga->programador_type,
            'eliminador_id' => user()->id, 'eliminador_type' => get_class(user())
        ]);
    }
}
