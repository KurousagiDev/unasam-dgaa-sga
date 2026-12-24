<?php

namespace App\Support;

/**
 * Paleta de 12 colores para identificar cursos de un alumno.
 * El índice se recorre con módulo 12.
 */
class ColoresCurso
{
    const MAXIMO = 12;

    /**
     * Fondos suaves, pensados para celdas y cabeceras.
     *
     * @var array
     */
    private static $fondos = [
        '#c5ddf5', '#c8ead4', '#f8e3b0', '#f5cfc8',
        '#ddd0f0', '#c5ece8', '#f5d4e4', '#e4e0c4',
        '#d4e4f5', '#f0dcc8', '#d8e8c8', '#e8d4d4',
    ];

    /**
     * Tonos oscuros de la misma paleta, pensados para texto y bordes.
     *
     * @var array
     */
    private static $fuentes = [
        '#2b6cb0', '#2f855a', '#b7791f', '#c53030',
        '#6b46c1', '#2c7a7b', '#b83280', '#744210',
        '#2c5282', '#9c4221', '#3f6212', '#9b2c2c',
    ];

    /**
     * @return array
     */
    public static function fondos()
    {
        return self::$fondos;
    }

    /**
     * @return array
     */
    public static function fuentes()
    {
        return self::$fuentes;
    }

    /**
     * @param int $indice
     * @return string
     */
    public static function fondo($indice)
    {
        return self::$fondos[self::normalizar($indice)];
    }

    /**
     * @param int $indice
     * @return string
     */
    public static function fuente($indice)
    {
        return self::$fuentes[self::normalizar($indice)];
    }

    /**
     * @param int $indice
     * @return int
     */
    private static function normalizar($indice)
    {
        $indice = (int) $indice;
        if ($indice < 0) {
            $indice = 0;
        }
        return $indice % self::MAXIMO;
    }
}
