<?php

namespace Certificados\Models;

use Illuminate\Database\Eloquent\Model;
use App\Alumno;

/**
 * Modelo para la tabla certificados.tramites
 * Representa una solicitud/trámite de certificado de estudios
 */
class Tramite extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'certificados.tramites';
    protected $primaryKey = 'id';
    public $timestamps = true;

    // Tipos de certificado
    const TIPO_TOTAL = 'TOTAL';
    const TIPO_PARCIAL = 'PARCIAL';

    // Estados del trámite
    const ESTADO_REGISTRADO = 'REGISTRADO';
    const ESTADO_OBSERVADO = 'OBSERVADO';
    const ESTADO_ANULADO = 'ANULADO';

    protected $fillable = [
        'alumno_id',
        'semestre',
        'tipo',
        'estado',
        'observacion',
        'user_id',
        'user_type',
        'foto_url',
        'consolidado_url',
        'no_adeudo_biblioteca_url',
        'fecha',
    ];

    protected $appends = [
        'es_tipo_total',
        'es_tipo_parcial',
        'esta_registrado',
        'esta_observado',
        'esta_anulado',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    /**
     * Relación con el alumno (tabla base externa)
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id', 'Alumno');
    }

    /**
     * Relación con los cursos del trámite (many-to-many)
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function cursos()
    {
        return $this->belongsToMany(
            \App\Curso::class,
            'certificados.curso_tramite',
            'tramite_id',
            'curso_id',
            'id',
            'id'
        );
    }

    /**
     * Relación con las versiones del certificado
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function versiones()
    {
        return $this->hasMany(CertificadoVersion::class, 'tramite_id', 'id');
    }

    /**
     * Scope para filtrar por tipo de certificado
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $tipo
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Scope para filtrar por estado
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $estado
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    /**
     * Scope para filtrar por alumno
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $alumnoId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAlumno($query, $alumnoId)
    {
        return $query->where('alumno_id', $alumnoId);
    }

    /**
     * Accessor: Verifica si el trámite es de tipo total/completo
     * 
     * @return bool
     */
    public function getEsTipoTotalAttribute()
    {
        return $this->tipo === self::TIPO_TOTAL;
    }

    /**
     * Método helper: Verifica si el trámite es de tipo total/completo
     * 
     * @return bool
     */
    public function esTipoTotal()
    {
        return $this->es_tipo_total;
    }

    /**
     * Accessor: Verifica si el trámite es de tipo parcial
     * 
     * @return bool
     */
    public function getEsTipoParcialAttribute()
    {
        return $this->tipo === self::TIPO_PARCIAL;
    }

    /**
     * Método helper: Verifica si el trámite es de tipo parcial
     * 
     * @return bool
     */
    public function esTipoParcial()
    {
        return $this->es_tipo_parcial;
    }

    /**
     * Accessor: Verifica si el trámite está registrado
     * 
     * @return bool
     */
    public function getEstaRegistradoAttribute()
    {
        return $this->estado === self::ESTADO_REGISTRADO;
    }

    /**
     * Método helper: Verifica si el trámite está registrado
     * 
     * @return bool
     */
    public function estaRegistrado()
    {
        return $this->esta_registrado;
    }

    /**
     * Accessor: Verifica si el trámite está observado
     * 
     * @return bool
     */
    public function getEstaObservadoAttribute()
    {
        return $this->estado === self::ESTADO_OBSERVADO;
    }

    /**
     * Método helper: Verifica si el trámite está observado
     * 
     * @return bool
     */
    public function estaObservado()
    {
        return $this->esta_observado;
    }

    /**
     * Accessor: Verifica si el trámite está anulado
     * 
     * @return bool
     */
    public function getEstaAnuladoAttribute()
    {
        return $this->estado === self::ESTADO_ANULADO;
    }

    /**
     * Método helper: Verifica si el trámite está anulado
     * 
     * @return bool
     */
    public function estaAnulado()
    {
        return $this->esta_anulado;
    }
}
