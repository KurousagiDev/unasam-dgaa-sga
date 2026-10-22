<?php

/**
 * Configuración de firmas en línea (versión demo / visual).
 */
return [

    /**
     * Clave simulada del certificado digital.
     * Definir CERTIFICADOS_FIRMA_DEMO_PASSWORD en .env para cambiarla.
     */
    'demo_password' => env('CERTIFICADOS_FIRMA_DEMO_PASSWORD', 'firma-demo'),

    /**
     * Imagen del sello visual por rol (ruta relativa a public/).
     * JPEG sin alpha para compatibilidad con TCPDF sin extensión GD.
     */
    'sello_imagen' => [
        'drca' => 'images/escudo-unasam-mono-drca.jpg',
        'oga' => 'images/escudo-unasam-mono-oga.jpg',
        'sg' => 'images/escudo-unasam-mono-sg.jpg',
    ],

    /**
     * Posiciones del sello sobre la última página del PDF (mm, origen arriba-izquierda).
     * Ajustar si el layout de print_digital cambia.
     *
     * - oga  → firma izquierda (Director DGAA)
     * - drca → firma derecha (Directora DRCA)
     * - sg   → firma inferior (Secretaría General)
     */
    'posiciones' => [
        'oga' => [
            'x' => 135,
            'y' => 223,
            'image_w' => 14,
            'image_h' => 14,
        ],
        'drca' => [
            'x' => 28,
            'y' => 223,
            'image_w' => 14,
            'image_h' => 14,
        ],
        'sg' => [
            'x' => 50,
            'y' => 255,
            'image_w' => 14,
            'image_h' => 14,
        ],
    ],

    /**
     * Etiquetas visibles en el sello por rol.
     */
    'etiquetas' => [
        'oga' => 'OGA / DGAA',
        'drca' => 'DRCA',
        'sg' => 'Secretaría General',
    ],

    /**
     * Fecha de emisión impresa en certificados.
     * - fecha_emision_dinamica = true  → usa la fecha del día (Carbon::now)
     * - fecha_emision_dinamica = false → usa fecha_emision_estatica (temporal)
     */
    'fecha_emision_dinamica' => false,
    'fecha_emision_estatica' => '13/10/2026',
];
