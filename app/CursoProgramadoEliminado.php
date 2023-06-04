<?php

namespace App;

use App\Models\Asistencia\Sesiones;
use App\Models\Sga\Departamento\NotificacionIncumplimiento;
use Illuminate\Database\Eloquent\Model;

class CursoProgramadoEliminado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'CursoProgramado_Eliminados';

    protected $casts = [
        'escuela' => 'integer',
        'revisado' => 'boolean',
        'completado' => 'boolean',
        'modificable' => 'boolean'
    ];
    /*
        protected $visible = [
            'Curso', 'escuela', 'revisado', 'CursoProgramado', 'completado', 'datos', 'correcto', 'alumnos_matriculados',
            'alumnos_con_notas', 'Semestre', 'semestre', 'tiene_acta', 'ciclo', 'nombre', 'acta',
            'escuela_id', 'nombre_docente', 'nombre_curso', 'curricula', 'curso', 'nombre_escuela',
            'docente', 'silabo', 'seccion', 'variables', 'curso_programado_id', 'notas', 'formula',
            'Escuela', 'Curricula', 'datoscurso', 'horas_teoria', 'horas_practica', 'grupos','Trabajador','TrabajadorTeoria'
        ];
    */
    protected $hidden = [
        'Nombredocente'
    ];
    protected $fillable = [
        'Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria', 'CursoProgramado',
        'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id', 'eliminador_id', 'eliminador_type', 'FechaRegistro', 'ip'
    ];

    public function datoscurso()
    {
        return $this->hasOne(Curso::class, 'Curso', 'Curso')
            ->where('Escuela', $this->Escuela)
            ->where('Curricula', $this->Curricula);
    }

    public function escuela()
    {
        return $this->hasOne(Escuela::class, 'escuela_id', 'Escuela');
    }

    public function formulas()
    {
        return $this->hasMany(Formula::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function acta()
    {
        return $this->hasOne(Acta::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function silabo()
    {
        return $this->hasOne(Silabo::class, 'curso', 'Curso')
            ->where('escuela_id', $this->Escuela)
            ->where('curricula', $this->Curricula);
    }

    public function silaboCompetencia()
    {
        return $this->hasOne(\App\Models\Sga\Silabo::class, 'CursoProgramado', 'CursoProgramado');
    }

    public function getCursoAttribute($value)
    {
        return trim($value);
    }

    public function trabajadorteoria()
    {
        return $this->belongsTo(Trabajador::class, 'TrabajadorTeoria', 'Trabajador');
    }

    public function trabajador()
    {
        return $this->belongsTo(Trabajador::class, 'TrabajadorTeoria', 'Trabajador');
    }

    /**
     * Retorna las notificaiones por incumplimiento de ingreso de recursos al sga del docente
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function notificaciones_incumplimiento()
    {
        return $this->hasMany(NotificacionIncumplimiento::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function checkIfFormulaCorrecta()
    {
        $result = RevisionFormula::where('curso_programado_id', $this->CursoProgramado)->orderBy('id', 'Desc')->first();
        if (!$result) {
            return false;
        }
        return $result->completado;
    }

    public function checkIfFormulaRevisada()
    {
        $result = RevisionFormula::where('curso_programado_id', $this->CursoProgramado)->orderBy('id', 'Desc')->first();
        if (!$result) {
            return false;
        }
        return $result->revisado;
    }

    public function sesiones()
    {
        return $this->morphMany(Sesiones::class, 'curso_programado');
    }

    public static function persist($carga)
    {
        if (is_string($carga)) {
            $carga = CursoProgramado::findOrFail($carga);
        }
        return CursoProgramadoEliminado::create([
            'Sede' => $carga->Sede, 'Escuela' => $carga->Escuela, 'Curricula' => $carga->Curricula,
            'Curso' => $carga->Curso, 'Seccion' => $carga->Seccion, 'Semestre' => $carga->Semestre,
            'Trabajador' => $carga->Trabajador, 'TrabajadorTeoria' => $carga->TrabajadorTeoria, 'Nombredocente' => $carga->Nombredocente,
            'tipo' => $carga->tipo, 'Capacidad' => $carga->Capacidad, 'modificable' => $carga->modificable, 'FechaRegistro' => $carga->FechaRegistro,
            'programador_id' => $carga->programador_id,
            'eliminador_id' => user()->id, 'eliminador_type' => get_class(user()), 'ip' => $carga->ip
        ]);
    }
}
