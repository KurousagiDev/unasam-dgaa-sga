<?php

namespace App\Services\Alumno;

/**
 * Calcula el avance de notas de un curso a partir de su fórmula.
 *
 * El 21 (o un valor fuera de 0–20) es nota pendiente, no un 21 real.
 * El 0 sí es una nota válida.
 *
 * Promedio de avance: solo hojas ingresadas.
 * Promedio de cierre: las pendientes aportan 0, como en el acta.
 */
class AvanceNotasCalculator
{
    const NOTA_MINIMA = 0;
    const NOTA_MAXIMA = 20;
    const NOTA_PENDIENTE = 21;
    const NOTA_APROBATORIA = 11;
    const NOTA_MINIMA_APLAZADO = 8;

    /**
     * @param array $criterios Lista de criterios de primer nivel.
     *        Cada criterio: id, variable, descripcion, peso, nota, nota_id, detalles[]
     * @param array|null $sustitutorio formula_id, nota_id, variable, sustitutorio, aplazado
     * @param bool $permiteAplazado
     * @return array
     */
    public function calcular(array $criterios, $sustitutorio = null, $permiteAplazado = true)
    {
        $criterios = $this->normalizarCriterios($criterios);
        $criterios = $this->aplicarSustitutorio($criterios, $sustitutorio);

        $pesoCurso = 0;
        $sumaAvance = 0;
        $pesoAvance = 0;
        $sumaCierre = 0;
        $pesoCierre = 0;
        $pendientes = 0;
        $totalHojas = 0;
        $partesFormula = [];
        $partesMathml = [];

        foreach ($criterios as $i => $criterio) {
            $peso = $criterio['peso'];
            $pesoCurso += $peso;
            $partesFormula[] = $this->formatoPeso($peso) . '(' . $criterio['variable'] . ')';
            $partesMathml[] = [
                'peso' => $peso,
                'variable' => $criterio['variable'],
            ];

            $totalHojas += $criterio['total_hojas'];
            $pendientes += $criterio['pendientes'];

            if ($criterio['nota_avance'] !== null && $peso > 0) {
                $sumaAvance += $criterio['nota_avance'] * $peso;
                $pesoAvance += $peso;
            }

            if ($peso > 0) {
                $notaCierre = $criterio['nota_cierre'] !== null ? $criterio['nota_cierre'] : 0;
                $sumaCierre += $notaCierre * $peso;
                $pesoCierre += $peso;
            }

            $criterios[$i] = $criterio;
        }

        $promedioAvance = $pesoAvance > 0 ? $sumaAvance / $pesoAvance : null;
        $promedioCierre = $pesoCierre > 0 ? $sumaCierre / $pesoCierre : null;
        $completo = $totalHojas > 0 && $pendientes === 0;

        $promedioSustituido = null;
        $tieneSustitutorio = $this->notaIngresada(
            is_array($sustitutorio) && isset($sustitutorio['sustitutorio']) ? $sustitutorio['sustitutorio'] : null
        );
        if ($tieneSustitutorio !== null) {
            $promedioSustituido = $promedioCierre;
        }

        $notaAplazado = null;
        if ($permiteAplazado && is_array($sustitutorio) && isset($sustitutorio['aplazado'])) {
            $notaAplazado = $this->notaIngresada($sustitutorio['aplazado']);
        }

        $baseFinal = $promedioSustituido !== null ? $promedioSustituido : $promedioCierre;
        $promedioFinal = null;
        if ($completo && $baseFinal !== null) {
            $promedioFinal = $baseFinal;
            if ($notaAplazado !== null && $baseFinal >= self::NOTA_MINIMA_APLAZADO) {
                $promedioFinal = $notaAplazado;
            }
            $promedioFinal = round($promedioFinal);
        }

        return [
            'criterios' => $criterios,
            'formula_texto' => implode(' + ', $partesFormula),
            'formula_mathml' => $this->formulaMathml($partesMathml),
            'peso_total' => $pesoCurso,
            'promedio_avance' => $this->redondear($promedioAvance),
            'promedio_cierre' => $this->redondear($promedioCierre),
            'promedio_sustituido' => $this->redondear($promedioSustituido),
            'promedio_final' => $promedioFinal,
            'pendientes' => $pendientes,
            'total_hojas' => $totalHojas,
            'completo' => $completo,
            'aprobado' => $promedioFinal !== null ? $promedioFinal >= self::NOTA_APROBATORIA : null,
            'sustitutorio_nota' => $tieneSustitutorio,
            'sustitutorio_variable' => is_array($sustitutorio) && isset($sustitutorio['variable'])
                ? $sustitutorio['variable']
                : null,
            'aplazado_nota' => $notaAplazado,
        ];
    }

    /**
     * @param mixed $valor
     * @return float|null
     */
    public function notaIngresada($valor)
    {
        if ($valor === null || $valor === '') {
            return null;
        }
        if (!is_numeric($valor)) {
            return null;
        }
        $nota = (float) $valor;
        if ($nota < self::NOTA_MINIMA || $nota > self::NOTA_MAXIMA) {
            return null;
        }
        return $nota;
    }

    /**
     * @param float|null $nota
     * @param int $decimales
     * @return float|null
     */
    public function redondear($nota, $decimales = 2)
    {
        if ($nota === null) {
            return null;
        }
        return round((float) $nota, $decimales);
    }

    /**
     * @param float|null $nota
     * @return string
     */
    public function formatear($nota)
    {
        if ($nota === null) {
            return '—';
        }
        return number_format((float) $nota, 2, '.', '');
    }

    /**
     * @param array $criterios
     * @return array
     */
    private function normalizarCriterios(array $criterios)
    {
        $normalizados = [];
        foreach ($criterios as $criterio) {
            $normalizados[] = $this->normalizarCriterio($criterio);
        }
        return $normalizados;
    }

    /**
     * @param array $criterio
     * @return array
     */
    private function normalizarCriterio(array $criterio)
    {
        $peso = $this->pesoNumerico(isset($criterio['peso']) ? $criterio['peso'] : 0);
        $detalles = [];
        if (!empty($criterio['detalles']) && is_array($criterio['detalles'])) {
            foreach ($criterio['detalles'] as $detalle) {
                $detalles[] = $this->normalizarHoja($detalle);
            }
        }

        if (!empty($detalles)) {
            $resumen = $this->resumenGrupo($detalles);
            return [
                'id' => isset($criterio['id']) ? $criterio['id'] : null,
                'variable' => isset($criterio['variable']) ? $criterio['variable'] : '',
                'descripcion' => isset($criterio['descripcion']) ? $criterio['descripcion'] : '',
                'peso' => $peso,
                'nota_id' => isset($criterio['nota_id']) ? $criterio['nota_id'] : null,
                'es_contenedor' => true,
                'detalles' => $detalles,
                'nota_avance' => $resumen['nota_avance'],
                'nota_cierre' => $resumen['nota_cierre'],
                'estado' => $resumen['estado'],
                'pendientes' => $resumen['pendientes'],
                'total_hojas' => $resumen['total_hojas'],
                'formula_texto' => $resumen['formula_texto'],
                'formula_mathml' => $resumen['formula_mathml'],
            ];
        }

        $hoja = $this->normalizarHoja($criterio);
        $hoja['es_contenedor'] = false;
        $hoja['detalles'] = [];
        $hoja['nota_avance'] = $hoja['nota'];
        $hoja['nota_cierre'] = $hoja['nota'] !== null ? $hoja['nota'] : 0;
        $hoja['pendientes'] = $hoja['nota'] === null ? 1 : 0;
        $hoja['total_hojas'] = 1;
        $hoja['formula_texto'] = '';
        $hoja['formula_mathml'] = '';
        $hoja['peso'] = $peso;
        return $hoja;
    }

    /**
     * @param array $hoja
     * @return array
     */
    private function normalizarHoja(array $hoja)
    {
        $nota = $this->notaIngresada(isset($hoja['nota']) ? $hoja['nota'] : null);
        $estado = 'pendiente';
        if ($nota !== null) {
            $estado = $nota == 0.0 ? 'cero' : 'ingresada';
        }

        return [
            'id' => isset($hoja['id']) ? $hoja['id'] : null,
            'variable' => isset($hoja['variable']) ? $hoja['variable'] : '',
            'descripcion' => isset($hoja['descripcion']) ? $hoja['descripcion'] : '',
            'peso' => $this->pesoNumerico(isset($hoja['peso']) ? $hoja['peso'] : 0),
            'nota_id' => isset($hoja['nota_id']) ? $hoja['nota_id'] : null,
            'nota' => $nota,
            'estado' => $estado,
        ];
    }

    /**
     * @param array $hojas
     * @return array
     */
    private function resumenGrupo(array $hojas)
    {
        $sumaAvance = 0;
        $pesoAvance = 0;
        $sumaCierre = 0;
        $pesoCierre = 0;
        $pendientes = 0;
        $partes = [];
        $partesMathml = [];

        foreach ($hojas as $hoja) {
            $peso = $hoja['peso'];
            $partes[] = $this->formatoPeso($peso) . '(' . $hoja['variable'] . ')';
            $partesMathml[] = [
                'peso' => $peso,
                'variable' => $hoja['variable'],
            ];
            if ($peso <= 0) {
                if ($hoja['nota'] === null) {
                    $pendientes++;
                }
                continue;
            }
            if ($hoja['nota'] !== null) {
                $sumaAvance += $hoja['nota'] * $peso;
                $pesoAvance += $peso;
                $sumaCierre += $hoja['nota'] * $peso;
            } else {
                $pendientes++;
            }
            $pesoCierre += $peso;
        }

        $notaAvance = $pesoAvance > 0 ? $sumaAvance / $pesoAvance : null;
        $notaCierre = $pesoCierre > 0 ? $sumaCierre / $pesoCierre : null;
        $total = count($hojas);
        $estado = 'pendiente';
        if ($pendientes === 0 && $total > 0) {
            $estado = 'completo';
        } elseif ($pendientes < $total) {
            $estado = 'parcial';
        }

        return [
            'nota_avance' => $notaAvance,
            'nota_cierre' => $notaCierre,
            'estado' => $estado,
            'pendientes' => $pendientes,
            'total_hojas' => $total,
            'formula_texto' => implode(' + ', $partes),
            'formula_mathml' => $this->formulaMathml($partesMathml),
        ];
    }

    /**
     * @param array $criterios
     * @param array|null $sustitutorio
     * @return array
     */
    private function aplicarSustitutorio(array $criterios, $sustitutorio)
    {
        if (!is_array($sustitutorio)) {
            return $criterios;
        }
        $notaSust = $this->notaIngresada(isset($sustitutorio['sustitutorio']) ? $sustitutorio['sustitutorio'] : null);
        if ($notaSust === null) {
            return $criterios;
        }

        foreach ($criterios as $i => $criterio) {
            if (!empty($criterio['detalles'])) {
                foreach ($criterio['detalles'] as $j => $detalle) {
                    if ($this->coincideSustitutorio($detalle, $sustitutorio)) {
                        $criterios[$i]['detalles'][$j]['nota'] = $notaSust;
                        $criterios[$i]['detalles'][$j]['estado'] = 'sustituida';
                    }
                }
                $resumen = $this->resumenGrupo($criterios[$i]['detalles']);
                $criterios[$i]['nota_avance'] = $resumen['nota_avance'];
                $criterios[$i]['nota_cierre'] = $resumen['nota_cierre'];
                $criterios[$i]['estado'] = $resumen['estado'];
                $criterios[$i]['pendientes'] = $resumen['pendientes'];
            } elseif ($this->coincideSustitutorio($criterio, $sustitutorio)) {
                $criterios[$i]['nota'] = $notaSust;
                $criterios[$i]['nota_avance'] = $notaSust;
                $criterios[$i]['nota_cierre'] = $notaSust;
                $criterios[$i]['estado'] = 'sustituida';
                $criterios[$i]['pendientes'] = 0;
            }
        }

        return $criterios;
    }

    /**
     * @param array $hoja
     * @param array $sustitutorio
     * @return bool
     */
    private function coincideSustitutorio(array $hoja, array $sustitutorio)
    {
        if (!empty($sustitutorio['formula_id']) && !empty($hoja['id'])
            && (int) $sustitutorio['formula_id'] === (int) $hoja['id']
        ) {
            return true;
        }
        if (!empty($sustitutorio['nota_id']) && !empty($hoja['nota_id'])
            && (int) $sustitutorio['nota_id'] === (int) $hoja['nota_id']
        ) {
            return true;
        }
        if (!empty($sustitutorio['variable']) && !empty($hoja['variable'])
            && (string) $sustitutorio['variable'] === (string) $hoja['variable']
        ) {
            return true;
        }
        return false;
    }

    /**
     * @param mixed $peso
     * @return float
     */
    private function pesoNumerico($peso)
    {
        if (!is_numeric($peso)) {
            return 0.0;
        }
        return (float) $peso;
    }

    /**
     * @param float $peso
     * @return string
     */
    private function formatoPeso($peso)
    {
        if (abs($peso - round($peso)) < 0.001) {
            return (string) (int) round($peso);
        }
        return rtrim(rtrim(number_format($peso, 2, '.', ''), '0'), '.');
    }

    /**
     * Representa la fórmula ponderada en MathML para la vista previa.
     *
     * @param array $partes Cada parte: peso, variable
     * @return string
     */
    private function formulaMathml(array $partes)
    {
        if (empty($partes)) {
            return '';
        }

        $nodos = [];
        foreach ($partes as $parte) {
            $peso = htmlspecialchars($this->formatoPeso($parte['peso']), ENT_QUOTES, 'UTF-8');
            $variable = htmlspecialchars(isset($parte['variable']) ? $parte['variable'] : '', ENT_QUOTES, 'UTF-8');
            $nodos[] = '<mn>' . $peso . '</mn><mo>(</mo><mi>' . $variable . '</mi><mo>)</mo>';
        }

        return '<math xmlns="http://www.w3.org/1998/Math/MathML" class="formula-math"><mrow>'
            . implode('<mo>+</mo>', $nodos)
            . '</mrow></math>';
    }
}
