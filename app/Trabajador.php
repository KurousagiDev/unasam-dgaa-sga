<?php

namespace App;

use App\Models\Asistencia\Sesiones;
use Evaluacion\Models\Progreso;
use App\Models\Sga\Departamento\NotificacionIncumplimiento;
use App\Models\Sga\FichaSalud;
use App\Models\Sga\ObservacionSumilla;
use App\Models\Sga\UsuarioTema;
use App\Models\Trabajador\HorarioProhibido;
use App\Models\Tutoria\Tutor;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Trabajador extends Authenticatable
{
    protected $connection = 'sqlsrv';
    protected $table = 'Trabajador';
    protected $primaryKey = 'Trabajador';
    public $timestamps = false;

    protected $fillable = [
        'password', 'Dni', 'FechaNacimiento', 'Telefono', 'Celular', 'Direccion', 'Email', 'Grado', 'FechaNacimiento', 'FechaIngreso',
        'Trabajador', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombre', 'NombreCompleto', 'Observaciones', 'Activo', 'DepartamentoAcademico','correo_institucional','sexo', 'password_cambiado','password_seguro',
        'email_verificado'
    ];

    protected $hidden = [
        'ApellidoPaterno', 'ApellidoMaterno'
    ];
    protected $casts = [
        'Trabajador' => 'string',
        'Dedicacion' => 'string',
        'CargoAdministrativo' => 'string',
        'Condicion' => 'string',
        'Categoria' => 'string',
        'Grado' => 'string',
        'password_seguro' => 'boolean',
        'two_factor_required' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'two_factor_secret' => 'string',
    ];


    public function getHorasMaximasAttribute()
    {
        $multiplicador = 1;
        $semestre = Semestre::find(config('settings.semestre'));
        $es_nivelacion = $semestre->tipo_id == 2;
        if ($es_nivelacion) {
            $multiplicador = 3;
        }
        return $this->Condicion == '01' ? 5 * $multiplicador : 6 * $multiplicador;
    }

    public function getFechanacimientoAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d');
    }

    public function getFechaingresoAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d');
    }

    public function setFechanacimientoAttribute($value)
    {
        $this->attributes['FechaNacimiento'] = Carbon::createFromFormat('Y-m-d', $value)->format('Y-m-d');
    }

    public function setFechaingresoAttribute($value)
    {
        $this->attributes['FechaIngreso'] = Carbon::createFromFormat('Y-m-d', $value)->format('Y-m-d');
    }

    public function setApellidopaternoAttribute($value)
    {
        $this->attributes['ApellidoPaterno'] = strtoupper($value);
    }

    public function setApellidomaternoAttribute($value)
    {
        $this->attributes['ApellidoMaterno'] = strtoupper($value);
    }

    public function setNombreAttribute($value)
    {
        $this->attributes['Nombre'] = strtoupper($value);
    }

    public function setNombrecompletoAttribute($value)
    {
        $this->attributes['NombreCompleto'] = strtoupper($value);
    }

    /*
     * Retorna la carga de teoría del docente
     *
     */
    public function cursoprogramado($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany(CursoProgramado::class, 'TrabajadorTeoria', 'Trabajador')
                ->where('Semestre', $semestre)
                ->whereIn('tipo', ['P', 'N', 'H']);
        }

        return $this->hasMany(CursoProgramado::class, 'TrabajadorTeoria', 'Trabajador');
    }
    public function cursoprogramadosinhijos($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany(CursoProgramado::class, 'TrabajadorTeoria', 'Trabajador')
                ->where('Semestre', $semestre)
                ->whereIn('tipo', ['P', 'N']);
        }

        return $this->hasMany(CursoProgramado::class, 'TrabajadorTeoria', 'Trabajador');
    }

    public function cursoprogramadogrupo($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany(CursoProgramadoGrupo::class, 'Trabajador', 'Trabajador')
                ->where('Semestre', $semestre);
        }

        return $this->hasMany(CursoProgramadoGrupo::class, 'Trabajador', 'Trabajador');
    }

    /*
     * Retorna el departamento académico del trabajador
     */
    public function departamento()
    {
        return $this->belongsTo(DepartamentoAcademico::class, 'DepartamentoAcademico');
    }

    /**
     * Retorna las sesiones del trabajador
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function sesiones()
    {
        return $this->hasMany(Sesiones::class);
    }

    public function observaciones_sumilla()
    {
        return $this->morphMany(ObservacionSumilla::class, 'observador');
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
    public function administrador_general()
    {
        return false;
    }


    /**
     * Retorna el recurso asociado a este tipo de usuario
     *
     * @return string
     */
    public function getResource()
    {
        return 'trabajador';
    }
    public function getResourceTypeAttribute()
    {
        return 'Trabajador';
    }

    /**
     * Retorna el id del recurso
     *
     * @return mixed
     */
    public function getId()
    {
        return $this->Trabajador;
    }

    /**
     * Retorna el nombre de usuario.
     *
     * @return mixed
     */
    public function getUsername()
    {
        return $this->Dni;
    }

    public function getPassword()
    {
        return $this->password;
    }

    /**
     * Retorna en nombre del trabajador
     *
     * @return string
     */
    public function getName()
    {
        return $this->Trabajador . ' - ' . $this->NombreCompleto;
    }


    public function getDepartamento()
    {
        return $this->departamento->nombre;
    }

    public function getFacultad()
    {
        return $this->departamento->facultad->nombre;
    }

    /**
     * Retorna la condicion del docente
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function condicion()
    {
        return $this->belongsTo(Condicion::class, 'Condicion', 'Condicion');
    }

    /**
     * Retorna el régimen de dedicación del docente
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function dedicacion()
    {
        return $this->belongsTo(Dedicacion::class, 'Dedicacion', 'Dedicacion');
    }

    /**
     * Retorna la categoría del docente
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'Categoria', 'Categoria');
    }

    public function designaciones_tutor()
    {
        return $this->hasMany(Tutor::class, 'trabajador_id', 'id');
    }

    /**
     * Retorna el cargo administrativo del docente
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cargo()
    {
        return $this->belongsTo(Cargo::class, 'CargoAdministrativo', 'CargoAdministrativo');
    }


    public function inscripcion()
    {
        return $this->hasOne(\App\Models\Sga\Inscripcion::class, 'trabajador_id', 'Trabajador');
    }

    /**
     * Retorna la propuesta de precarga de los docentes
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function propuestasPrecarga()
    {
        return $this->hasMany(PropuestaPreCarga::class, 'trabajador_id', 'Trabajador');
    }


    public function horarios_prohibidos($semestre = null)
    {
        if ($semestre) {
            if (!is_string($semestre)) {
                $semestre = $semestre->Semestre;
            }
            return $this->hasMany(HorarioProhibido::class)
                ->where('semestre', $semestre);
        }
        return $this->hasMany(HorarioProhibido::class);
    }

    /*
     * Retorna los fichas (legajos) docentes.
     * Opcional: Semestre
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function docente($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany(Docente::class, 'trabajador', 'Trabajador')
                ->where('semestre', $semestre);
        }
        return $this->hasMany(Docente::class, 'trabajador', 'Trabajador');
    }
    public function docentes()
    {
        return $this->hasMany(Docente::class, 'trabajador', 'Trabajador');
    }

    /*
     * Retorna las declaraciones de actividad semestral (40 horas) de los docentes.
     * Opcional: Semestre
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     *
     */
    public function actividad_semestral($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany(ActividadSemestral::class, 'trabajador_id', 'Trabajador')
                ->where('semestre', $semestre);
        }
        return $this->hasMany(ActividadSemestral::class, 'trabajador_id', 'Trabajador');
    }

    /*
     * Retorna las fichas de salud del docente
     * Opcional: Semestre
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     *
     */
    public function fichas_salud()
    {
        return $this->hasMany(FichaSalud::class, 'docente_id', 'id');
    }

    /**
     * Retorna las notificaiones por incumplimiento de ingreso de recursos al sga del docente
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function notificaciones_incumplimiento()
    {
        return $this->hasMany(NotificacionIncumplimiento::class, 'trabajador_id', 'Trabajador');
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
     * Scope. Solo docentes con cursos de teoria
     *
     * @param $query
     * @param $semestre
     * @return mixed
     */
    public function scopeConCarga($query, $semestre)
    {
        return $query->join('CursoProgramado', function ($join) {
            $join->on('CursoProgramado.TrabajadorTeoria', '=', 'Trabajador.Trabajador');
        })->where('CursoProgramado.Semestre', $semestre);
    }

    public function esConsultas()
    {
        return false;
    }

    public function esDirectorEscuela()
    {
        return false;
    }

    public function grado()
    {
        return $this->belongsTo(Grado::class, 'Grado', 'Grado');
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
            $tema->color = 'navy';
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

    
    public function isTwoFactorEnabled()
    {
        return $this->two_factor_enabled && !empty($this->two_factor_secret);
    }

    public function isTwoFactorRequired()
    {
        return $this->two_factor_required;
    }


    public function puedeRegularizarAsistencia()
    {
        return $this->true;
    }
}
