<?php

namespace Certificados\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo para la tabla certificados.certificado_versiones
 * Representa las versiones firmadas del certificado en diferentes etapas
 */
class CertificadoVersion extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'certificados.certificado_versiones';
    protected $primaryKey = 'id';
    public $timestamps = false;

    // Etapas del certificado
    const ETAPA_SIN_FIRMAS = 'SIN_FIRMAS';
    const ETAPA_DRCA_FIRMADO = 'DRCA_FIRMADO';
    const ETAPA_OGA_FIRMADO = 'OGA_FIRMADO';
    const ETAPA_SG_FIRMADO = 'SG_FIRMADO';

    protected $fillable = [
        'tramite_id',
        'etapa',
        'documento_url',
        'user_id',
        'user_type',
        'fecha',
    ];

    protected $appends = [
        'es_sin_firmas',
        'es_drca',
        'es_oga',
        'es_sg',
    ];

    /**
     * Relación con el trámite
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function tramite()
    {
        return $this->belongsTo(Tramite::class, 'tramite_id', 'id');
    }

    /**
     * Scope para filtrar por etapa
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $etapa
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeEtapa($query, $etapa)
    {
        return $query->where('etapa', $etapa);
    }

    /**
     * Accessor: Verifica si es la etapa sin firmas
     *
     * @return bool
     */
    public function getEsSinFirmasAttribute()
    {
        return $this->etapa === self::ETAPA_SIN_FIRMAS;
    }

    /**
     * Método helper: Verifica si es la etapa sin firmas
     *
     * @return bool
     */
    public function esSinFirmas()
    {
        return $this->es_sin_firmas;
    }

    /**
     * Accessor: Verifica si es la etapa DRCA
     * 
     * @return bool
     */
    public function getEsDrcaAttribute()
    {
        return $this->etapa === self::ETAPA_DRCA_FIRMADO;
    }

    /**
     * Método helper: Verifica si es la etapa DRCA
     * 
     * @return bool
     */
    public function esDRCA()
    {
        return $this->es_drca;
    }

    /**
     * Accessor: Verifica si es la etapa OGA
     * 
     * @return bool
     */
    public function getEsOgaAttribute()
    {
        return $this->etapa === self::ETAPA_OGA_FIRMADO;
    }

    /**
     * Método helper: Verifica si es la etapa OGA
     * 
     * @return bool
     */
    public function esOGA()
    {
        return $this->es_oga;
    }

    /**
     * Accessor: Verifica si es la etapa Secretaría General
     * 
     * @return bool
     */
    public function getEsSgAttribute()
    {
        return $this->etapa === self::ETAPA_SG_FIRMADO;
    }

    /**
     * Método helper: Verifica si es la etapa Secretaría General
     * 
     * @return bool
     */
    public function esSG()
    {
        return $this->es_sg;
    }
}
