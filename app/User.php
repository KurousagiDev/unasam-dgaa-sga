<?php

namespace App;

use App\Models\Audit\Horario as HorarioAudit;
use App\Models\Calidad\Proceso;
use Evaluacion\Models\Progreso;
use App\Models\Sga\ObservacionSumilla;
use App\Models\Sga\UsuarioTema;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $connection = 'mysql';
    protected $keyType = 'string';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'username', 'nivel', 'password', 'user_id', 'user_id_update', 'password_cambiado', 'puede_llenar_carga', 'puede_llenar_horarios'
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */

    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * User casts
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'nivel' => 'integer',
        'puede_llenar_carga' => 'boolean',
        'puede_llenar_horarios' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'two_factor_required' => 'boolean',
    ];

    /**
     * Retorna los roles del usuario
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * Retorna las escuelas del usuario
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function escuelas()
    {
        return $this->belongsToMany(Escuela::class);
    }

    /**
     * Retorna las escuelas del usuario
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function procesos_calidad()
    {
        return $this->belongsToMany(Proceso::class, 'calidad.proceso_user');
    }

    /**
     * Retorna los laboratorios
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function laboratorios()
    {
        return $this->belongsToMany(Models\Sga\Laboratorio::class, 'sga.laboratorio_user');
    }


    /**
     * Retorna los departamentos académicos del usuario
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function departamentos()
    {
        return $this->belongsToMany(DepartamentoAcademico::class, 'departamento_academico_user');
    }
    /**
     * Retorna los departamentos académicos del usuario
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function facultades()
    {
        return $this->belongsToMany(Facultad::class, 'facultad_user');
    }

    /**
     * Retorna las registradas por el usuario
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function resoluciones()
    {
        return $this->hasMany(Resolucion::class);
    }

    /**
     * Retorna si el modelo es un administrador
     *
     * @return bool
     */
    public function administrador()
    {
        return $this->roles->contains('id', '100');
    }
    public function administrador_general()
    {
        return $this->id === 49;
    }

    /**
     * Retorna si el modelo es personal de bienestar
     *
     * @return mixed
     */
    public function puedeRegularizarAsistencia()
    {
        return $this->id === 204 || $this->administrador();

    }

    /**
     * Retorna si el modelo es personal de bienestar
     *
     * @return mixed
     */
    public function esPersonalBienestar()
    {
        return $this->roles->contains('id', '1');

    }
    /**
     * Retorna si el modelo es para planes curriculares
     *
     * @return mixed
     */
    public function esPlanesEstudios()
    {
        return $this->roles->contains('codigo', 'planes');
    }


    /**
     * Comprueba si el usuario es director de escuela
     *
     * @return mixed
     */
    public function esDirectorEscuela()
    {
        return $this->roles->contains('id', '3');
    }

    /**
     * Comprueba si el usuario es secretario de facultad
     *
     * @return mixed
     */
    public function esSecretarioFacultad()
    {
        return $this->roles->contains('codigo', 'FAC');
    }

    /**
     * Comprueba si el usuario es director de departamento
     *
     * @return mixed
     */
    public function esDirectorDepartamento()
    {
        return $this->roles->contains('id', '2');
    }

    /**
     * Comprueba si el usuario es coordinador de nivelación
     *
     * @return mixed
     */
    public function esCoordinadorNivelacion()
    {
        return $this->roles->contains('codigo', 'coordinador');
    }

    /**
     * Comprueba si el usuario es un decano
     *
     * @return mixed
     */
    public function esDecano()
    {
        return $this->roles->contains('id', '105');
    }

    /**
     * Comprueba si el usuario es de tesoreria
     *
     * @return mixed
     */
    public function esTesoreria()
    {
        return $this->roles->contains('id', '115');
    }


    /**
     * Comprueba si el usuario es jefe de laboratorio
     *
     * @return mixed
     */
    public function esJefeLaboratorio()
    {
        return $this->roles->contains('codigo', 'laboratorios');
    }


    /**
     * Comprueba si el usuario es de asesoría jurídica
     *
     * @return mixed
     */
    public function esAsesorJuridico()
    {
        return $this->roles->contains('codigo', 'asesor_juridico');
    }

    /**
     * Comprueba si el usuario es para sistema calidad
     *
     * @return mixed
     */
    public function esSistemaCalidad()
    {
        return $this->roles->contains('codigo', 'indicadores_calidad');
    }

    /**
     * Comprueba si el usuario es solo para consultas
     *
     * @return mixed
     */
    public function esConsultas()
    {
        return $this->username == 'URCA' || $this->username == 'DPCA' || $this->username == 'JOGE'  || $this->username == 'JOGE2' ? false : $this->roles->contains('codigo', 'consultas');
    }

    /**
     * Comprueba si el usuario es director de departamento
     *
     * @return mixed
     */
    public function esPersonalOge()
    {
        return $this->roles->contains('id', '4');
    }

    public function esSilabos()
    {
        return $this->roles->contains('id', '116');
    }

    public function esJefeOci()
    {
        return $this->id == 185 ;
    }


    public function esExperimental()
    {
        return $this->id == 190;
    }


    public function getEsSupervisorAttribute()
    {
        return $this->id == 178 || $this->id == 189;
    }


    public function permisos()
    {
        return $this->hasManyThrough(Permiso::class, Role::class);
    }

    /**
     * Retorna el recurso asociado a este tipo de usuario
     *
     * @return string
     */
    public function getResource()
    {
        return 'user';
    }
    public function getResourceTypeAttribute()
    {
        return 'Autoridad';
    }

    /**
     * Retorna el identificador del usuario
     *
     * @return mixed
     */
    public function getId()
    {
        return (string)$this->id;
    }

    public function getUsername()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->id . ' - ' . $this->username;
    }
    /*public function getNombreCompletoAttribute()
    {
        return $this->username;
    }
    */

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

    /**
     * Autorizacion
     */

    /**
     * Revisa si el usuario tiene acceso a un permiso
     *
     * @param $permiso_nombre
     * @return bool
     */
    public function hasAccess($permiso_nombre)
    {
        foreach (user()->roles as $rol) {
            if ($rol->hasAccess($permiso_nombre)) {
                return true;
                break;
            }
        }
        return false;
    }

    /**
     * Equivalente a hasAccess
     *
     * @param $nombre
     * @return bool
     */
    public function tienePermiso($nombre)
    {
        return $this->hasAccess($nombre);
    }

    public function getDepartamento()
    {
        return '--';
    }

    public function getFacultad()
    {
        return '--';
    }

    /**
     * Auditorías
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function auditoria_horarios()
    {
        return $this->morphMany(HorarioAudit::class, 'usuario');
    }


    public function evaluaciones()
    {
        return $this->morphMany(Progreso::class, 'usuario');
    }

    public function observaciones_sumilla()
    {
        return $this->morphMany(ObservacionSumilla::class, 'observador');
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function isTwoFactorEnabled()
    {
        return $this->two_factor_enabled && !empty($this->two_factor_secret);
    }
    public function isTwoFactorRequired()
    {
        return $this->two_factor_required;
    }
}
