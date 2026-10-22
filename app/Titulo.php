<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Titulo extends Model
{
    protected $table = 'docente_titulos';

    protected $casts = [
        'estudios_concluidos' =>  'boolean',
        'graduado' =>  'boolean'
    ];
    protected $fillable = [
        'nivel', 'estudios_concluidos', 'graduado', 'titulo', 'mencion', 'universidad_titulo', 'pais_titulo', 'anio_graduacion',
    ];

    /**
     * Mapea el payload del formulario nifty3 (denominacion/universidad/ano)
     * a las columnas reales de docente_titulos.
     */
    public static function atributosDesdeFormulario(array $grado)
    {
        $titulo = isset($grado['titulo']) && $grado['titulo'] !== ''
            ? $grado['titulo']
            : (isset($grado['denominacion']) ? $grado['denominacion'] : '');
        $universidad = isset($grado['universidad_titulo']) && $grado['universidad_titulo'] !== ''
            ? $grado['universidad_titulo']
            : (isset($grado['universidad']) ? $grado['universidad'] : '');
        $ano = isset($grado['anio_graduacion']) && $grado['anio_graduacion'] !== '' && $grado['anio_graduacion'] !== null
            ? (int) $grado['anio_graduacion']
            : (isset($grado['ano']) && $grado['ano'] !== '' && $grado['ano'] !== null ? (int) $grado['ano'] : 0);

        return [
            'nivel' => isset($grado['nivel']) && $grado['nivel'] !== '' ? $grado['nivel'] : 'Maestría',
            'estudios_concluidos' => !empty($grado['estudios_concluidos']) ? 1 : 0,
            'graduado' => !empty($grado['graduado']) ? 1 : 0,
            'titulo' => $titulo,
            'mencion' => isset($grado['mencion']) ? $grado['mencion'] : '',
            'universidad_titulo' => $universidad,
            'pais_titulo' => isset($grado['pais_titulo']) && $grado['pais_titulo'] !== '' ? $grado['pais_titulo'] : 'Perú',
            'anio_graduacion' => $ano,
        ];
    }

    /**
     * Omite filas vacías agregadas en la UI sin datos.
     */
    public static function esFilaVacia(array $grado)
    {
        $titulo = isset($grado['titulo']) ? trim($grado['titulo']) : '';
        $denominacion = isset($grado['denominacion']) ? trim($grado['denominacion']) : '';
        $universidad = isset($grado['universidad']) ? trim($grado['universidad']) : '';
        $universidadTitulo = isset($grado['universidad_titulo']) ? trim($grado['universidad_titulo']) : '';
        $ano = isset($grado['ano']) ? $grado['ano'] : (isset($grado['anio_graduacion']) ? $grado['anio_graduacion'] : '');

        return $titulo === '' && $denominacion === '' && $universidad === '' && $universidadTitulo === ''
            && ($ano === '' || $ano === null);
    }
}
