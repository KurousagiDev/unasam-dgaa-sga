<?php

namespace Certificados\Models;

use Illuminate\Database\Eloquent\Model;
use App\Alumno;
use App\Models\Sga\Constancia;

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
    const ESTADO_EMITIDO = 'EMITIDO';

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
        'consolidado_uuid',
        'no_adeudo_biblioteca_uuid',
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
        return $this->belongsTo(Alumno::class, 'alumno_id', 'codigo');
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

    /**
     * Accessor: Verifica si el trámite está anulado
     * 
     * @return bool
     */
    public function getEstaEmitidoAttribute()
    {
        return $this->estado === self::ESTADO_EMITIDO;
    }

    /**
     * Método helper: Verifica si el trámite está anulado
     * 
     * @return bool
     */
    public function estaEmitido()
    {
        return $this->esta_emitido;
    }

    

    /**
     * Accessor: Obtiene el UUID del consolidado
     * Si consolidado_url es un UUID, lo devuelve directamente
     * Si es una ruta antigua, busca la constancia relacionada
     * 
     * @return string|null
     */
    public function getConsolidadoUuidAttribute()
    {
        if (empty($this->consolidado_url)) {
            return null;
        }

        // Si consolidado_url parece ser un UUID (contiene guiones y es largo), devolverlo directamente
        if (strlen($this->consolidado_url) > 30 && strpos($this->consolidado_url, '-') !== false) {
            return $this->consolidado_url;
        }

        // Si es una ruta antigua, buscar la constancia relacionada
        if ($this->alumno) {
            $tipoConstancia = 'consolidado/' . $this->semestre;
            $constancia = Constancia::where('tipo', $tipoConstancia)
                ->where('receptor_id', $this->alumno->getId())
                ->where('receptor_type', get_class($this->alumno))
                ->orderBy('created_at', 'desc')
                ->first();
            
            if ($constancia) {
                return $constancia->uuid;
            }
        }

        return null;
    }

    /**
     * Obtiene la URL de verificación del consolidado
     * 
     * @return string|null
     */
    public function getConsolidadoVerificacionUrl()
    {
        $uuid = $this->consolidado_uuid;
        if ($uuid) {
            return config('app.url') . '/constancias/verificar/' . $uuid;
        }
        return null;
    }

    /**
     * Verifica si el trámite tiene consolidado generado
     * 
     * @return bool
     */
    public function tieneConsolidado()
    {
        return !empty($this->consolidado_url);
    }

    /**
     * Accessor: Obtiene el UUID de la constancia de no adeudo de biblioteca
     * Si no_adeudo_biblioteca_url es un UUID, lo devuelve directamente
     * Si es una ruta antigua, busca la constancia relacionada
     * 
     * @return string|null
     */
    public function getNoAdeudoBibliotecaUuidAttribute()
    {
        if (empty($this->no_adeudo_biblioteca_url)) {
            return null;
        }

        // Si no_adeudo_biblioteca_url parece ser un UUID (contiene guiones y es largo), devolverlo directamente
        if (strlen($this->no_adeudo_biblioteca_url) > 30 && strpos($this->no_adeudo_biblioteca_url, '-') !== false) {
            return $this->no_adeudo_biblioteca_url;
        }

        // Si es una ruta antigua, buscar la constancia relacionada
        if ($this->alumno) {
            $tipoConstancia = 'no_adeudo_biblioteca/' . $this->semestre;
            $constancia = Constancia::where('tipo', $tipoConstancia)
                ->where('receptor_id', $this->alumno->getId())
                ->where('receptor_type', get_class($this->alumno))
                ->orderBy('created_at', 'desc')
                ->first();
            
            if ($constancia) {
                return $constancia->uuid;
            }
        }

        return null;
    }

    /**
     * Obtiene la URL de verificación de la constancia de no adeudo de biblioteca
     * 
     * @return string|null
     */
    public function getNoAdeudoBibliotecaVerificacionUrl()
    {
        $uuid = $this->no_adeudo_biblioteca_uuid;
        if ($uuid) {
            return config('app.url') . '/constancias/verificar/' . $uuid;
        }
        return null;
    }

    /**
     * Verifica si el trámite tiene constancia de no adeudo de biblioteca generada
     * 
     * @return bool
     */
    public function tieneNoAdeudoBiblioteca()
    {
        return !empty($this->no_adeudo_biblioteca_url);
    }

    /**
     * Obtiene la versión final del certificado (con todas las firmas - SG_FIRMADO)
     * 
     * @return \Certificados\Models\CertificadoVersion|null
     */
    public function getCertificadoFinal()
    {
        return \Certificados\Models\CertificadoVersion::where('tramite_id', $this->id)
            ->where('etapa', \Certificados\Models\CertificadoVersion::ETAPA_SG_FIRMADO)
            ->orderBy('fecha', 'desc')
            ->first();
    }

    /**
     * Obtiene la URL del certificado final para descarga
     * 
     * @return string|null
     */
    public function getCertificadoFinalUrl()
    {
        $version = $this->getCertificadoFinal();
        if ($version && $version->documento_url) {
            return url($version->documento_url);
        }
        return null;
    }
}
