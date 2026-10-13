<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;

class EscuelaAccesosController extends Controller
{
    /**
     * Panel de accesos de escuelas (vínculos del menú administrador), clasificados y ordenados.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $escuela = user()->escuelas()->first();
        if (!$escuela) {
            abort(404, 'No hay escuela asociada al usuario.');
        }

        $semestre = config('settings.semestre');

        $grupos = [
            [
                'titulo' => 'Programación y oferta',
                'descripcion' => 'Solicitud, requerimiento y programación de la carga académica.',
                'icon' => 'pli-calendar-4',
                'items' => [
                    [
                        'text' => 'Solicitud de cursos',
                        'url' => route('escuela.virtuales.index', [$escuela]),
                    ],
                    [
                        'text' => 'Requerimiento de cursos',
                        'url' => route('escuela.requerimientos.index', [$escuela, 'semestre' => $semestre]),
                    ],
                    [
                        'text' => 'Oferta de cursos',
                        'url' => route('escuela.curso_semestre.index', [$escuela, 'semestre' => $semestre]),
                    ],
                    [
                        'text' => 'Cursos críticos',
                        'url' => '/escuelas/' . $escuela->id . '/criticos_virtuales',
                    ],
                    [
                        'text' => 'Programación de carga',
                        'url' => route('escuela.carga.create', $escuela),
                    ],
                ],
            ],
            [
                'titulo' => 'Horarios y grupos',
                'descripcion' => 'Elaboración de horarios y ajustes de secciones.',
                'icon' => 'pli-clock',
                'items' => [
                    [
                        'text' => 'Horarios',
                        'url' => route('escuela.horario.index', $escuela),
                    ],
                    [
                        'text' => 'Cambio de grupos',
                        'url' => route('escuela.cambio_grupos.index', $escuela),
                    ],
                ],
            ],
            [
                'titulo' => 'Validaciones',
                'descripcion' => 'Control de pagos y matrícula.',
                'icon' => 'pli-check',
                'items' => [
                    [
                        'text' => 'Validación de váuchers',
                        'url' => '/escuela/' . $escuela->id . '/voucher',
                    ],
                    [
                        'text' => 'Validación de matrícula',
                        'url' => '/escuela/' . $escuela->id . '/validacion_matricula',
                    ],
                ],
            ],
            [
                'titulo' => 'Planes y currículo',
                'descripcion' => 'Planes de estudio, índices y trayectorias.',
                'icon' => 'pli-book',
                'items' => [
                    [
                        'text' => 'Índice de escuelas',
                        'url' => route('escuela.index'),
                    ],
                    [
                        'text' => 'Plan curricular',
                        'url' => route('escuela.plancurricular.index', $escuela),
                    ],
                    [
                        'text' => 'Planes actualizados',
                        'url' => '/escuela/verplanes',
                    ],
                    [
                        'text' => 'Ver planes',
                        'url' => route('plan_calidad'),
                    ],
                    [
                        'text' => 'Reportes curriculares',
                        'url' => route('escuela.equivalencias.index', $escuela),
                    ],
                    [
                        'text' => 'Convalidaciones internas',
                        'url' => route('escuela.convalidacion_interna.index', $escuela),
                    ],
                    [
                        'text' => 'Egresados',
                        'url' => route('escuela.egresados.index', $escuela),
                    ],
                ],
            ],
            [
                'titulo' => 'Notas y evaluación',
                'descripcion' => 'Preactas, reapertura de fórmulas y encuestas.',
                'icon' => 'pli-file',
                'items' => [
                    [
                        'text' => 'Impresión de preactas',
                        'url' => route('escuela.preactas.index', $escuela),
                    ],
                    [
                        'text' => 'Habilitar fórmulas vencidas',
                        'url' => route('escuela.habilitar_formulas.index', $escuela),
                    ],
                    [
                        'text' => 'Encuestas por alumno',
                        'url' => route('escuela.encuesta.index', $escuela),
                    ],
                ],
            ],
            [
                'titulo' => 'Reportes',
                'descripcion' => 'Consolidado, méritos y constancias.',
                'icon' => 'pli-bar-chart',
                'items' => [
                    [
                        'text' => 'Fórmulas vencidas por escuela',
                        'url' => route('escuelas.formulas_vencidas.index', ['semestre' => $semestre]),
                    ],
                    [
                        'text' => 'Reporte consolidado',
                        'url' => route('escuela.reporte.consolidado.index', [$escuela, 'semestre' => '2019-1']),
                    ],
                    [
                        'text' => 'Reporte de cuadro de méritos',
                        'url' => route('escuela.cuadro_meritos.index', $escuela),
                    ],
                    [
                        'text' => 'Constancia de rendimiento académico',
                        'url' => route('app.escuela.reportes.orden_merito', $escuela),
                    ],
                ],
            ],
        ];

        return view('pages.admin.escuela_accesos.index', compact('grupos', 'escuela', 'semestre'));
    }
}
