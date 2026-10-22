<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Formula extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'curso_programado_id', 'variable', 'peso', 'descripcion', 'tipo', 'variable_id', 'fecha_programada',
        'modificable_hasta', 'id', 'valor', 'nota', 'sustituible'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $dates = [];
    protected $appends = [
        'es_en_el_futuro'
    ];

    protected $casts = [
        'modificado' => 'boolean',
        'sustituible' => 'boolean'
    ];

    /**
     * Boot.
     * Itera softDeletes en las tablas hijo.
     */
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($formula) {
            foreach ($formula->notas()->get() as $nota) {
                $nota->delete();
            }
        });
    }


    public function getEsEnElFuturoAttribute()
    {
        return Carbon::createFromFormat('d/m/Y', $this->fecha_programada)->isFuture();
    }


    public function cursoprogramado()
    {
        return $this->belongsTo(\App\CursoProgramado::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function notas()
    {
        return $this->hasMany(\App\Nota::class);
    }
    public function notas_ingresadas()
    {
        return $this->hasMany(\App\Nota::class)->where('valor', '!=', '21');
    }

    public function notaAlumno()
    {
        return $this->hasOne(Nota::class);
    }

    public function nota($alumno)
    {
        return $this->hasOne(\App\Nota::class)->where('alumno', $alumno);
    }

    public function detalles()
    {
        return $this->hasMany(Formula::class, 'variable_id');
    }

    /**
     * Consistencia de tipo:
     * - tipo 1 = hoja (sin subvariables; recibe notas)
     * - tipo 0 = contenedor (tiene subvariables; no recibe notas)
     */
    public function sincronizarTipoPorHijos()
    {
        $hijos = static::where('variable_id', $this->id)->count();
        $tipoEsperado = $hijos > 0 ? 0 : 1;

        if ((int) $this->tipo !== $tipoEsperado) {
            $this->tipo = $tipoEsperado;
            $this->save();
        }

        return $tipoEsperado;
    }

    public function esContenedor()
    {
        return (int) $this->tipo === 0;
    }

    public function esHoja()
    {
        return (int) $this->tipo === 1;
    }

    /**
     * Días posteriores a fecha_programada en que la variable sigue siendo editable.
     */
    const DIAS_MODIFICABLE = 7;

    /**
     * Formatea fechas para su salida de la BD y sincroniza modificable_hasta.
     */
    public function setFechaProgramadaAttribute($value)
    {
        // Acepta d/m/Y (UI) o Y-m-d (BD / bulk)
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $value)) {
            $fecha = Carbon::parse($value);
        } else {
            $fecha = Carbon::createFromFormat('d/m/Y', $value);
        }
        $this->attributes['fecha_programada'] = $fecha->format('Y-m-d');
        $this->attributes['modificable_hasta'] = $fecha->copy()->addDays(static::DIAS_MODIFICABLE)->format('Y-m-d');
    }

    public function getFechaProgramadaAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    /**
     * Fecha límite efectiva de edición (corrige default histórico 2100-01-01).
     */
    public function modificableHastaEfectivo()
    {
        $rawHasta = isset($this->attributes['modificable_hasta']) ? $this->attributes['modificable_hasta'] : null;
        $rawFecha = isset($this->attributes['fecha_programada']) ? $this->attributes['fecha_programada'] : null;

        if ($rawFecha && (!$rawHasta || Carbon::parse($rawHasta)->year >= 2100)) {
            return Carbon::parse($rawFecha)->addDays(static::DIAS_MODIFICABLE)->startOfDay();
        }

        return $rawHasta ? Carbon::parse($rawHasta)->startOfDay() : null;
    }

    /**
     * Plazo inclusivo: el día de modificable_hasta aún permite ingresar/editar notas.
     * Ej.: si el límite es 02/10, el 02/10 sigue abierto; cierra desde el 03/10.
     *
     * @param \Carbon\Carbon|string|null $referencia Fecha de comparación (default: hoy)
     * @return bool
     */
    public function sigueModificable($referencia = null)
    {
        $hasta = $this->modificableHastaEfectivo();
        if (!$hasta) {
            return false;
        }
        $dia = $referencia
            ? Carbon::parse($referencia)->startOfDay()
            : Carbon::today()->startOfDay();

        return $hasta->gte($dia);
    }

    /**
     * Inversa de sigueModificable(): ya pasó el día límite inclusivo.
     *
     * @param \Carbon\Carbon|string|null $referencia
     * @return bool
     */
    public function estaVencida($referencia = null)
    {
        return !$this->sigueModificable($referencia);
    }

    /**
     * Accesor: fecha efectiva como Carbon (corrige default 2100).
     * Para JSON de arrays usar normalizarArrayModificable().
     */
    public function getModificableHastaAttribute($value)
    {
        return $this->modificableHastaEfectivo();
    }

    /**
     * Recalcula y persiste modificable_hasta desde fecha_programada.
     */
    public function recalcularModificableHasta()
    {
        $raw = isset($this->attributes['fecha_programada']) ? $this->attributes['fecha_programada'] : null;
        if (!$raw) {
            return false;
        }
        $hasta = Carbon::parse($raw)->addDays(static::DIAS_MODIFICABLE)->format('Y-m-d');
        return static::where($this->getKeyName(), $this->getKey())->update([
            'modificable_hasta' => $hasta
        ]) > 0;
    }

    /**
     * Normaliza un array (p.ej. toArray de detalle) para UI/JSON de notas.
     */
    public static function normalizarArrayModificable(array $item)
    {
        $fecha = isset($item['fecha_programada']) ? $item['fecha_programada'] : null;
        $hasta = isset($item['modificable_hasta']) ? $item['modificable_hasta'] : null;

        if ($fecha && (!$hasta || strpos((string) $hasta, '2100') === 0)) {
            try {
                if (preg_match('/^\d{4}-\d{2}-\d{2}/', $fecha)) {
                    $base = Carbon::parse($fecha);
                } else {
                    $base = Carbon::createFromFormat('d/m/Y', substr($fecha, 0, 10));
                }
                $item['modificable_hasta'] = $base->addDays(static::DIAS_MODIFICABLE)->format('Y-m-d');
            } catch (\Exception $e) {
                // deja el valor original
            }
        } elseif ($hasta instanceof Carbon) {
            $item['modificable_hasta'] = $hasta->format('Y-m-d');
        } elseif (is_array($hasta) && isset($hasta['date'])) {
            $item['modificable_hasta'] = Carbon::parse($hasta['date'])->format('Y-m-d');
        }

        return $item;
    }
}
