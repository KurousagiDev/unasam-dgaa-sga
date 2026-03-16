<?php

namespace App;

use App\Models\Alumno\Estado;
use App\Models\Alumno\Matricula;
use App\Models\Alumno\Suspension;
use App\Models\Audit\Alumno\RetiroMateria;
use App\Models\Audit\ErrorMatricula;
use App\Models\Certificados\Solicitud;
use Evaluacion\Models\Progreso;
use App\Models\Sga\CompromisoAlumno;
use App\Models\Sga\JustificacionEspecial;
use App\Models\Sga\UsuarioTema;
use App\Models\Sga\Voucher;
use App\Models\Tutoria\Tutor;
use App\Models\Tutoria\Tutorado;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use DB;
use Evaluacion\Models\ActualizacionPerfil;
use Fenos\Notifynder\Notifable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tesoreria\Models\Recibo;

class Alumno extends Authenticatable
{
    use AsignaVariables;
    use Notifable;

    protected $connection = 'sqlsrv';
    protected $primaryKey = 'alumno';

    public $timestamps = false;

    /**
     * protected $visible = [
     * 'id', 'NombreCompleto', 'Curricula', 'Escuela', 'escuelas', 'Direccion', 'notas', 'EP', 'EF',
     * 'nota_id', 'E', 'E1', 'E2', 'Dni', 'Telefono', 'Celular', 'Email', 'pago', 'alumno', 'aplazado',
     * 'sustitutorio', 'variable', 'fotos', 'sustitorio', 'sustituibles', 'notas_sustituir', 'escuela', 'razon_desactivado',
     * 'Varon'
     * ];
     * */

    protected $hidden = [
        'password'
    ];


    protected $fillable = [
        'Dni', 'Direccion', 'Telefono', 'Celular', 'Email', 'PaginaWeb', 'pago', 'FechaNacimiento',
        'Curricula', 'Varon', 'Activo', 'razon_desactivado', 'matricula_especial', 'reconsiderado',
        'password', 'ColegioProcedencia', 'Varon', 'Ubigeo', 'ModalidadIngreso', 'correo_institucional',
        'forzar_regular'
    ];

    protected $dates = [
        //   'FechaNacimiento'
    ];

    protected $appends = [
        'tiene_dni_valido'
    ];

    /**
     * Casts
     *
     * @var array
     */
    protected $casts = [
        'id' => 'string',
        'alumno' => 'string',
        'Activo' => 'boolean',
        'activo' => 'boolean',
        'pago' => 'boolean',
        'tiene_dni_valido' => 'boolean',
        'reconsiderado' => 'boolean',
        'matricula_especial' => 'boolean',
        'forzar_regular' => 'boolean',
        'solicitoCarne' => 'boolean',
        'Varon' => 'integer',
        'variable' => 'integer',
        'pronabec' => 'boolean',
        'encuestable' => 'boolean',
        'actualizado' => 'boolean',
        'no_convalidar' => 'boolean'
    ];

    /**
     * La escuela a la que pertenece el alumno
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function escuelas()
    {
        return $this->belongsTo(Escuela::class, 'Escuela');
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'Escuela', 'escuela_id');
    }

    public function curricula()
    {
        return $this->belongsTo(Curricula::class, 'Curricula', 'Curricula')
            ->where('Escuela', $this->Escuela);
    }

    /**
     * Retorna las fichas del alumno
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function fichas()
    {
        return $this->hasMany(\App\Ficha::class);
    }

    /**
     * Retorna las fotos del usuario
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */

    public function fotos()
    {
        return $this->hasMany(Foto::class, 'alumno_id', 'alumno');
    }
    /**
     * Retorna las imagenes del dni del usuario
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */

    public function dnis()
    {
        return $this->hasMany(Models\Alumno\Dni::class, 'alumno_id', 'alumno');
    }

    /**
     * Retorna los vouchers
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */

    public function vouchers()
    {
        return $this->hasMany(Voucher::class, 'alumno_id', 'alumno');
    }

    /**
     * Retorna las suspensiones del alumno por 3ra o 4ta matricula
     */

    public function suspension()
    {
        return $this->hasOne(Suspension::class)->orderBy('semestre_suspension', 'DESC');
    }
    public function suspensiones()
    {
        return $this->hasMany(Suspension::class);
    }

    /**
     * Retorna los estados de matrícula del alumno
     */

    public function estados()
    {
        return $this->hasMany(Estado::class);
    }


    public function estado()
    {
        return $this->hasOne(Estado::class);
    }

    /**
     * Retorna los retiros de materia del alumno
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function retiros_materia()
    {
        return $this->hasMany(RetiroMateria::class, 'alumno_id');
    }


    public function getFacultad()
    {
        return $this->escuela->facultad->nombre;
    }

    public function getDepartamento()
    {
        return $this->escuela->nombre;
    }


    /**
     * Tutoría
     */

    protected function setPrimaryKey($key)
    {
        $this->primaryKey = $key;
    }

    public function actualizaciones_perfil()
    {
        return $this->hasMany(ActualizacionPerfil::class, 'usuario_id', 'alumno');
    }
    public function designaciones_tutorado()
    {
        return $this->hasMany(Tutorado::class, 'alumno_id', 'id');
    }

    public function tutores()
    {
        $this->setPrimaryKey('id');
        $relation = $this->belongsToMany(Tutor::class, 'tutoria.tutorados')->withPivot('id');
        $this->setPrimaryKey('alumno');
        return $relation;
    }

    public function fichas_tutoria()
    {
        $this->setPrimaryKey('id');
        $relation = $this->hasManyThrough(\App\Models\Tutoria\Ficha::class, Tutorado::class);
        $this->setPrimaryKey('alumno');
        return $relation;
    }

    /** Setters y Getters */


    /**
     * Formatea los nombres del estudiante
     *
     * @param $nombre
     * @return string
     */
    public function getEsIngresanteAttribute()
    {
        return $this->tipo_matricula == 'ingresante';
    }

    /**
     * Formatea los nombres del estudiante
     *
     * @param $nombre
     * @return string
     */
    public function getNombreAttribute($nombre)
    {
        return encode($nombre);
    }

    /**
     * Formatea los nombres del estudiante
     *
     * @param $nombre
     * @return string
     */
    public function getApellidopaternoAttribute($nombre)
    {
        return encode($nombre);
    }

    /**
     * Formatea los nombres del estudiante
     *
     * @param $nombre
     * @return string
     */
    public function getApellidomaternoAttribute($nombre)
    {
        return encode($nombre);
    }

    /**
     * Formatea la direccion del estudiante
     *
     * @param $direccion
     * @return string
     * @internal param $nombre
     */
    public function getDireccionAttribute($direccion)
    {
        return encode($direccion);
    }

    /**
     * Formatea el nombre completo del estudiante
     *
     * @param $nombre
     * @return string
     */
    public function getNombrecompletoAttribute($nombre)
    {
        return encode($nombre);
    }

    /**
     * Formatea la fecha de nacimiento en una petición.
     *
     * @param $value
     * @return string
     */

    public function getFechanacimientoAttribute($value)
    {
        return $value;
        //    return Carbon::parse($value)->format('d/m/Y');
    }

    /** Fin Setters y Getters */

    /** Attributes */

    public function getCostoMatriculaAttribute()
    {
        $costo_matricula = 30;
        
        if ($this->tipo_matricula == 'extemporanea') {
            $costo_matricula = 45;
        }
        if ($this->es_ingresante) {
            $costo_matricula = 60;
        }
        if ($this->Semestre == '2020-1') {
            $costo_matricula = 0;
        }
        if ($this->Semestre == '2025-0') {
            $costo_matricula = 30;
        }
        if ($this->Semestre == '2026-0') {
            $costo_matricula = 40;
        }

        return $costo_matricula;
    }
    public function getCostoMatricula($semestre)
    {
        $costo_matricula = 30;
        
        if ($this->tipo_matricula == 'extemporanea') {
            $costo_matricula = 45;
        }
        if ($this->es_ingresante) {
            $costo_matricula = 60;
        }
        if ($semestre == '2020-1') {
            $costo_matricula = 0;
        }
        if ($semestre == '2025-0') {
            $costo_matricula = 30;
        }
        if ($semestre == '2026-0') {
            $costo_matricula = 40;
        }

        return $costo_matricula;
    }


    public function getTieneDniValidoAttribute()
    {
        if ($this->dnis()->count() < 1)
            return false;

        if (!$this->dnis()->first()->revisado)
            return true;

        if ($this->dnis()->first()->revisado && !$this->dnis()->first()->validado)
            return false;

        return true;
    }

    public function getSemestresEstudiadosAttribute()
    {
        return Rendimiento::join('Semestre', 'Semestre.Semestre', '=', 'Rendimiento.Semestre')
            ->join('Curso', function ($join) {
                $join->on('Curso.Escuela', '=', 'Rendimiento.Escuela');
                $join->on('Curso.Curricula', '=', 'Rendimiento.Curricula');
                $join->on('Curso.Curso', '=', 'Rendimiento.Curso');
            })
            ->select(
                'Semestre.orden',
                'Rendimiento.Semestre as id',
                'Rendimiento.Semestre as nombre',
                DB::raw('COUNT(DISTINCT Rendimiento.Curso) as cursos, SUM(Rendimiento.Promedio * Curso.NumeroCreditos) as promedio, SUM(Curso.NumeroCreditos) AS creditos')
            )
            ->whereIn('Rendimiento.TipoAprobado', ['M', 'E'])
            ->where('Rendimiento.Alumno', $this->alumno)
            ->groupBy('Semestre.orden', 'Rendimiento.Semestre', 'Rendimiento.Semestre')
            ->orderBy('Semestre.orden', 'desc')
            ->get();
    }

    public function getResumenAcademico($semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }

        return DB::connection('sqlsrv')->select('sga.kw_alumno_resumen_academico ?,?', [$this->codigo, $semestre]);
    }
    public function getCondicionAcademica($semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings.semestre');
        }

        $resumen = DB::connection('sqlsrv')->select('sga.kw_alumno_resumen_academico ?,?', [$this->codigo, $semestre]);
        $resumen = $this->convierteConsultaAObjeto($resumen)->first();

        $creditos_posibles = 16;
        $condicion = 'Irregular';
        $color = 'danger';

        /** Considerando cierre de malla como aprobar todos sus cursos el semestre anterior */
        if ($resumen->creditos_anterior === $resumen->aprobados_anterior && $resumen->aprobados_anterior > 0) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
            $color = 'success';
        }

        if ($resumen->aprobados_anterior >= 12) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
            if ($resumen->ponderado_anterior >= 13) {
                $condicion = 'Regular excepcional';
                $creditos_posibles = 25;
            }
            $color = 'success';
        }
        if ($resumen->restantes <= 29 && $condicion != 'Irregular') {
            $condicion = 'Regular última matrícula';
            $creditos_posibles = 29;
            $color = 'success';
        }

        if($creditos_posibles < $resumen->creditos_ciclo && $condicion != 'Irregular'){
            $creditos_posibles = $resumen->creditos_ciclo;
        }

        if ($this->forzar_regular == 1) {
            $condicion = 'Regular';
            $creditos_posibles = 24;
            $color = 'success';
        }


        /** TEMPORAL */

        if ($this->alumno == '221.2504.009'){
            $creditos_posibles = 26;
        }
        if (in_array($this->alumno, ['211.1006.026', '221.1007.019', '221.1007.002'])){
            $creditos_posibles = 25;
            $condicion = 'Regular';
            $color = 'success';
        }
        if (in_array($this->alumno, ['191.1106.014'])){
            $creditos_posibles = 28;
            $condicion = 'Regular';
            $color = 'success';
        }

        if($resumen->ciclo_actual_id == 7 && $this->Escuela == '10' && $this->Curricula == 'A7' && $condicion == 'Regular'){
            $creditos_posibles = 25;
        }
        
        $resumen->color = $color;
        $resumen->condicion_academica = $condicion;
        $resumen->creditos_posibles = $creditos_posibles;

        return $resumen;
    }
    
    public function getResumenAcademicoActualAttribute()
    {
        return $this->getResumenAcademico();
    }

    public function getResourceTypeAttribute()
    {
        return 'Alumno';
    }

    /** Fin Attributes */

    /**
     * Formatea la fecha de nacimiento en su ingreso a la BD;
     *
     * @param $value
     */
    /* public function setFechanacimientoAttribute($value)
     {
         //    $this->attributes['FechaNacimiento'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
     }
 */

    public function modalidad_ingreso()
    {
        return $this->belongsTo(ModalidadIngreso::class, 'ModalidadIngreso', 'ModalidadIngreso');
    }

    /**
     * Retorna las matrículas de los estudiantes
     *
     * @param null $semestre
     * @return mixed
     */
    public function rendimientos($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany('App\Rendimiento', 'Alumno')
                ->where('Escuela', $this->Escuela)
                ->where('Semestre', $semestre)
                ->where('TipoAprobado', 'M')
                ->where('Curricula', $this->Curricula);
        }
        return $this->hasMany('App\Rendimiento', 'Alumno')
            ->where('Rendimiento.Escuela', $this->Escuela)
            ->where('Rendimiento.Curricula', $this->Curricula);
    }

    public function rendimientosSinCurricula($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany('App\Rendimiento', 'Alumno')
                ->where('Escuela', $this->Escuela)
                ->where('Semestre', $semestre)
                ->where('TipoAprobado', 'M');
        }
        return $this->hasMany('App\Rendimiento', 'Alumno')
            ->where('Escuela', $this->Escuela)
            ->where('TipoAprobado', 'M');
    }

    public function rendimientosSinCurriculaSinSemestre()
    {
        return $this->hasMany('App\Rendimiento', 'Alumno')
            ->where('TipoAprobado', 'M');
    }


    /**
     * Retorna si el estudiante fue suspendido y se está reintegrando
     */

    public function reintegrado()
    {
        if ($this->suspension) {
            if ($this->suspension->separado) {
                return false;
            }
            if ($this->suspension->semestre_reincorporacion <= config('settings.semestre') && $this->suspension->reconsiderado == 0) {
                return true;
            }
            return false;
        }
        return false;
    }

    /**
     * Retorna si el alumno es cachimbo.
     *
     * @return bool
     */
    public function esCachimbo()
    {
        return $this->rendimientos()->where('Promedio', '>=', 11)->count() == 0;

        return true;
    }

    /**
     * Retorna si el modelo es un administrador
     *
     * @return bool
     */
    public function administrador()
    {
        return false;
    }
    public function esDirectorEscuela()
    {
        return false;
    }
    public function administrador_general()
    {
        return false;
    }

    public function getId()
    {
        return $this->alumno;
    }

    public function getUsername()
    {
        return $this->alumno;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function getName()
    {
        return $this->alumno . ' - ' . $this->NombreCompleto;
    }

    /**
     * Retorna el recurso asociado a este tipo de usuario
     *
     * @return string
     */
    public function getResource()
    {
        return 'alumno';
    }

    public function solicitudes()
    {
        return $this->morphMany(Solicitud::class, 'solicitante');
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function compromisos()
    {
        return $this->morphMany(CompromisoAlumno::class, 'aceptante');
    }
    public function temas()
    {
        return $this->morphMany(UsuarioTema::class, 'usuario');
    }
    public function getTemaAplicadoAttribute()
    {
        $tema = $this->temas()->first();
        if (!$tema) {
            $tema = new UsuarioTema();
            $tema->disenio = 'all-headers';
            $tema->disenio_old = 'a';
            $tema->color = 'ocean';
            $tema->modo_oscuro = 0;
            $tema->tema = 'dark';
        }

        $auto = false;
        switch ($tema->disenio) {
            case 'full-header':
                $url = "all-headers/{$tema->color}";
                $url_old = "type-d/theme-{$tema->color}";
                $tags = 'mn--sticky';
                break;
            case 'brand':
                $url = "{$tema->disenio}/{$tema->color}";
                $url_old = "type-b/theme-{$tema->color}";
                $tags = '';
                break;
            case 'fair-header':
                $url = "all-headers/{$tema->color}";
                $url_old = "type-a/theme-{$tema->color}";
                $tags = 'hd--fair mn--sticky';
                break;
            case 'primary-nav':
                $url = "{$tema->disenio}/{$tema->color}";
                $url_old = "type-c/theme-{$tema->color}";
                $tags = "hd--fair hd--expanded mn--sticky";
                break;
            case 'all-headers':
                $url = "{$tema->disenio}/{$tema->color}";
                $url_old = "type-e/theme-{$tema->color}";
                $tags = "hd--fair hd--expanded mn--sticky";
                break;
            default:
                $url = "{$tema->disenio}/{$tema->color}";
                $url_old = "type-e/theme-{$tema->color}";
                $tags = "hd--fair hd--expanded mn--sticky";
                break;
        }
        $url_default = $url;
        switch ($tema->modo_oscuro) {
            case 0:
                break;
            case 1:
                $url = 'light';
                $url_old = "type-full/theme-light-full";
                break;
            case 2:
                $url = 'dark';
                $url_old = "type-full/theme-dark-full";
                break;
            case 3:
                $url = $tema->tema;
                $url_old = "type-full/theme-dark-full";
                $auto = true;
                break;
            default:
                $auto = false;
                break;
        }
        return compact('url', 'tags', 'auto', 'url_default', 'url_old');
    }

    public function justificaciones_matricula_especial()
    {
        return $this->hasMany(JustificacionEspecial::class);
    }
    public function errores_matricula()
    {
        return $this->hasMany(ErrorMatricula::class);
    }

    /**
     * Evaluaciones del docente
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function evaluaciones()
    {
        return $this->morphMany(Progreso::class, 'usuario');
    }


    /**
     * Joins
     */
    public function scopeJoinRendimiento($query)
    {
        return $query->join('Rendimiento', 'Rendimiento.Alumno', '=', 'alumnos.alumno');
    }

    /**
     * Join a escuela
     *
     * @param $query
     * @return mixed
     */
    public function scopeJoinEscuela($query)
    {
        return $query->join('Escuela', 'Escuela.Escuela', '=', 'alumnos.Escuela');
    }


    public function esConsultas()
    {
        return false;
    }

    
    /** Trámites */
    public function solicitudes_tramite()
    {
        return $this->hasMany(\Tramites\Models\Solicitud::class, 'alumno_id');
    }
    public function solicitudes_retiros_materia()
    {
        return $this->hasMany(\Tramites\Models\RetiroMateria::class, 'alumno_id');
    }
    public function solicitudes_retiros_semestre()
    {
        return $this->hasMany(\Tramites\Models\RetiroSemestre::class, 'alumno_id');
    }

    public function solicitudes_academicas()
    {
        return $this->hasMany(\Tramites\Models\Academico::class, 'alumno_id');
    }

    
    public function isTwoFactorEnabled()
    {
        return $this->false;
    }
    
    public function isTwoFactorRequired()
    {
        return $this->false;
    }
    
}
