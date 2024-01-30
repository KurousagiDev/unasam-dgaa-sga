<?php

namespace App\Models\Sga;

use App\Curso;
use App\Escuela;
use App\Resolucion;
use App\Trabajador;
use Illuminate\Database\Eloquent\Model;

class PlanEstudio extends Model
{
    protected $table = 'plan_curricular.planes_estudios';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'escuela_id', 'misionu_id', 'misionf_id', 'justificacion', 'modelo_educativo_id',
        'fundamentacion_carrera', 'resoluciones_id', 'visionu_id', 'visionf_id',
        'denominacion', 'codigo', 'requisitos_ingreso', 'requisitos_bachiller', 'requisitos_titulo', 'resolucion_aprobacion',
        'lineamientos_metodologicos', 'vinculo_ense_apren', 'practicas_pre', 'vinculo_formativo', 'eval_fin_carrera',
        'requisitos_egreso', 'creacion', 'porcentaje', 'observacion_calidad', 'validacion_calidad', 'liberacion_calidad',
        'fecha_observacion', 'nombre_revisor'
    ];

    protected $casts = [
        'editable' => 'boolean',
        'grupo_id' => 'integer',
    ];

    public function areasdesempenio()
    {
        return $this->hasMany(AreaDesempenio::class, 'plan_estudios_id', 'id');
    }

    public function modelo_educativo()
    {
        return $this->hasOne(ModeloEducativo::class, 'id', 'modelo_educativo_id');
    }

    public function vinculaciones()
    {
        return $this->hasMany(Vinculacion::class, 'plan_estudios_id', 'id');
    }

    public function tipo_ambiente()
    {
        return $this->hasMany(TipoAmbiente::class, 'plan_estudios_id', 'id');
    }

    public function recursos_didacticos()
    {
        return $this->hasMany(RecursoDidactico::class, 'plan_estudios_id', 'id');
    }

    public function resoluciones()
    {
        return $this->hasMany(PlanResolucion::class, 'plan_estudios_id', 'id');
    }

    public function estudio_demanda()
    {
        return $this->hasOne(EstudioDemanda::class, 'plan_estudios_id', 'id');
    }

    public function mision()
    {
        return $this->belongsTo(Mision::class, 'misionf_id', 'id');
    }

    public function misionu()
    {
        return $this->belongsTo(Mision::class, 'misionu_id', 'id');
    }

    public function vision()
    {
        return $this->belongsTo(Vision::class, 'visionf_id', 'id');
    }

    public function visionu()
    {
        return $this->belongsTo(Vision::class, 'visionu_id', 'id');
    }

    public function controldocumentos()
    {
        return $this->hasMany(ControlDocumento::class, 'plan_estudios_id', 'id');
    }

    public function controlcambios()
    {
        return $this->hasMany(ControlCambio::class, 'plan_estudios_id', 'id');
    }

    public function comisionactualizacion()
    {
        return $this->hasMany(ComisionActualizacion::class, 'plan_estudios_id', 'id');
    }

    public function diagnosticocarrera()
    {
        return $this->hasMany(DiagnosticoCarrera::class, 'plan_estudios_id', 'id');
    }

    public function baseslegales()
    {
        return $this->hasMany(BaseLegal::class, 'plan_estudios_id', 'id');
    }

    public function competenciasacademicas()
    {
        return $this->hasMany(CompetenciaAcademica::class, 'plan_estudios_id', 'id');
    }

    public function perfildocente()
    {
        return $this->hasMany(PerfilDocente::class, 'plan_estudios_id', 'id');
    }

    public function lineasinvestigacion()
    {
        return $this->hasMany(LineaInvestigacion::class, 'plan_estudios_id', 'id');
    }

    public function personaldirectivo()
    {
        return $this->hasMany(PersonalDirectivo::class, 'plan_estudios_id', 'id');
    }

    public function plandocentes()
    {
        return $this->belongsToMany(Trabajador::class, 'plan_curricular.plan_docentes',
            'plan_estudios_id', 'Trabajador')->withPivot('id', 'titulo', 'especialidad');
    }
    public function docentes()
    {
        return $this->hasMany(PlanDocentes::class, 'plan_estudios_id', 'id');
    }

    public function recursosdidacticos()
    {
        return $this->hasMany(RecursoDidactico::class, 'plan_estudios_id', 'id');
    }

    public function certificacionprogresiva()
    {
        return $this->hasMany(CertificacionProgresiva::class, 'plan_estudios_id', 'id');
    }

    public function objetivos()
    {
        return $this->hasMany(PlanObjetivo::class, 'plan_estudios_id', 'id');
    }

    public function cursos()
    {
        return $this->hasMany(Curso::class, 'plan_estudios_id', 'id');
    }

    public function cursos_electivos()
    {
        return $this->hasMany(CicloElectivo::class, 'plan_estudios_id', 'id');
    }

    public function valoraciones()
    {
        return $this->hasMany(Valoracion::class, 'plan_estudios_id', 'id');
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class);
    }
}
