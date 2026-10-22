<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CertificadoFirmante extends Model
{
    protected $table = 'certificado_firmantes';

    protected $fillable = [
        'clave',
        'etiqueta',
        'nombre',
        'cargo',
        'orden',
    ];

    /**
     * Valores por defecto (los que estaban hardcodeados en las plantillas).
     *
     * @return array
     */
    public static function defaults()
    {
        return [
            'dgaa' => [
                'clave' => 'dgaa',
                'etiqueta' => 'Dirección General de Asuntos Académicos',
                'nombre' => 'Mag. Walter Junior Medina López',
                'cargo' => 'Director de la Dirección General de Asuntos Académicos',
                'orden' => 1,
            ],
            'drca' => [
                'clave' => 'drca',
                'etiqueta' => 'Registro y Certificación Académica',
                'nombre' => 'Mag. Victoria Miriam Garro Condezo',
                'cargo' => 'Directora de Registro y Certificación Académica',
                'orden' => 2,
            ],
            'sg' => [
                'clave' => 'sg',
                'etiqueta' => 'Secretaría General',
                'nombre' => 'Mag. Yosselyn Angélica Flores Montalvo',
                'cargo' => 'Secretaria General de la UNASAM',
                'orden' => 3,
            ],
        ];
    }

    /**
     * Devuelve los firmantes indexados por clave, con defaults si falta alguno.
     *
     * @return \Illuminate\Support\Collection
     */
    public static function mapa()
    {
        static $cache = null;

        if ($cache !== null) {
            return $cache;
        }

        $defaults = collect(static::defaults());

        try {
            $rows = static::orderBy('orden')->get()->keyBy('clave');
        } catch (\Exception $e) {
            $rows = collect();
        }

        $cache = $defaults->map(function ($default, $clave) use ($rows) {
            $row = $rows->get($clave);
            if ($row) {
                return $row;
            }

            return new static($default);
        });

        return $cache;
    }

    /**
     * @param  string  $clave
     * @return static
     */
    public static function de($clave)
    {
        $mapa = static::mapa();

        return $mapa->get($clave) ?: new static(array_get(static::defaults(), $clave, [
            'clave' => $clave,
            'etiqueta' => $clave,
            'nombre' => '',
            'cargo' => '',
            'orden' => 99,
        ]));
    }

    /**
     * Asegura que existan las filas base en BD.
     *
     * @return \Illuminate\Support\Collection
     */
    public static function asegurarRegistros()
    {
        foreach (static::defaults() as $clave => $data) {
            $existente = static::where('clave', $clave)->first();
            if (!$existente) {
                static::create($data);
            }
        }

        // invalidar cache de request
        return static::orderBy('orden')->get();
    }
}
