<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Trabajador extends Authenticatable
{
    protected $connection = 'sqlsrv';
    protected $table = 'Trabajador';
    protected $primaryKey = 'Trabajador';
    public $timestamps = false;


    protected $fillable = [
        'password', 'Dni', 'FechaNacimiento', 'Telefono', 'Celular', 'Direccion', 'Email', 'Grado', 'FechaNacimiento', 'FechaIngreso'
    ];

    protected $hidden = [
        'ApellidoPaterno', 'ApellidoMaterno'
    ];
    protected $casts = [
        'Trabajador' => 'string'
    ];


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


    public function cursoprogramado($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany(CursoProgramado::class, 'TrabajadorTeoria', 'Trabajador')
                ->where('Semestre', $semestre)
                ->whereIn('tipo', ['P', 'N', 'H']);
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
     * Retorna si el modelo es un administrador
     *
     * @return bool
     */
    public function administrador()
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
     * Retorna en nombre del trabajador
     *
     * @return string
     */
    public function getName()
    {
        return $this->Trabajador . ' - ' . $this->NombreCompleto;
    }

    public function condicion()
    {
        return $this->belongsTo(Condicion::class, 'Condicion', 'Condicion');
    }

    public function dedicacion()
    {
        return $this->belongsTo(Dedicacion::class, 'Dedicacion', 'Dedicacion');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'Categoria', 'Categoria');
    }

    public function propuestasPrecarga()
    {
        return $this->hasMany(PropuestaPreCarga::class, 'trabajador_id', 'Trabajador');
    }

    public function docente($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany(Docente::class, 'trabajador', 'Trabajador')
                ->where('semestre', $semestre);
        }
        return $this->hasMany(Docente::class, 'trabajador', 'Trabajador');
    }

    public function actividad_semestral($semestre = null)
    {
        if ($semestre) {
            return $this->hasMany(ActividadSemestral::class, 'trabajador_id', 'Trabajador')
                ->where('semestre', $semestre);
        }
        return $this->hasMany(ActividadSemestral::class, 'trabajador_id', 'Trabajador');
    }

    public function scopeConCarga($query, $semestre)
    {
        return $query->join('CursoProgramado', function ($join) {
            $join->on('CursoProgramado.TrabajadorTeoria', '=', 'Trabajador.Trabajador');
        })->where('CursoProgramado.Semestre', $semestre);
    }

}
