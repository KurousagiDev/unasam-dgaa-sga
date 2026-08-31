@extends('print.layout')

@section('title', 'Horario - ' . $trabajador->getId() . ' - ' . $semestre->Semestre)

@section('content')
    <div class="container">
        <?php
        if (!function_exists('format_horario_escuela_celda_html')) {
            function format_horario_escuela_celda_html($raw)
            {
                if ($raw === null || $raw === '') {
                    return '';
                }
                $raw = trim($raw);
                $e = static function ($s) {
                    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
                };
                if (!preg_match_all('/\[[^\]]+\]/u', $raw, $m) || empty($m[0])) {
                    return $e($raw);
                }
                $tokens = $m[0];
                $n = count($tokens);
                $out = '<div style="line-height:1.2;text-align:center;">';

                if (isset($tokens[0])) {
                    $out .= '<div style="font-weight:400;font-size:14px;">'.$e($tokens[0]).'</div>';
                }
                if (isset($tokens[1])) {
                    $out .= '<div style="font-weight:bold;font-size:15px;line-height:1.1; padding-top: 5px;">'.$e($tokens[1]).'</div>';
                }
                if (isset($tokens[2])) {
                    $out .= '<div style="font-weight:bold;font-size:10px;line-height:1.15;margin-top:2px;">'.$e($tokens[2]).'</div>';
                }
                $out .= '</div>';

                return $out;
            }
        }
        ?>
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h1>Horario
                    <small>{{$semestre->Semestre}}</small>
                </h1>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>{{encode($trabajador->NombreCompleto)}}
                    <small>{{$trabajador->getId()}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <p>
                    <strong>Departamento Académico: </strong>{{$trabajador->departamento->nombre}}
                </p>
            </div>
        </div>
        <hr>
        <table class="table table-bordered">
            <tr>
                <td style="width:15px"><b>Nro</b></td>
                <td style="width:80px;text-align:center"><b>Código</b></td>
                <td style="width:280px"><b>Escuela</b></td>
                <td style="width:15px"><b>Sec</b></td>
                <td style="width:250px"><b>Curso</b></td>
                <td style="width:15px"><b>Cre</b></td>
                <td style="width:15px"><b>Ht</b></td>
                <td style="width:15px"><b>Hp</b></td>
            </tr>
            <?php $color = 0; ?>
            @foreach ($cabecera as $cab)
                <?php $color = $color + 1; ?>
                <tr>
                    <td class="text-center" style="background:{{ $cab->codigo }}"> [0{{ $color }}]</td>
                    <td style="background:{{ $cab->codigo }}">{{ $cab->curricula }}-{{ $cab->curso }}</td>
                    <td>{{ encode(App\Escuela::find($cab->escuela)->nombre) }}</td>
                    <td>{{ $cab->seccion }}</td>
                    <td>{{ encode($cab->nombrecurso) }}</td>
                    <td class="text-center">{{ $cab->creditos }}</td>
                    <td class="text-center">{{ $cab->horasteoria }}</td>
                    <td class="text-center">{{ $cab->horaspractica }}</td>
                </tr>
            @endforeach
        </table>
        <table class="table table-bordered">
            <tr>
                <td style="width:100px">Hora</td>
                <td style="width:85px">Lunes</td>
                <td style="width:85px">Martes</td>
                <td style="width:85px">Miércoles</td>
                <td style="width:85px">Jueves</td>
                <td style="width:85px">Viernes</td>
                <td style="width:85px">Sábado</td>
            </tr>
            @foreach ($horarios as $cuerpo)
                <tr style="height:50px">
                    <td width="12.5%" class="text-center font-normal" style="font-size: 13px;">{{$cuerpo->horario}}</td>
                    <td width="12.5%" class="text-center font-normal"
                        style="background: {{ substr($cuerpo->lunes, 0, 7) }}"><?php echo format_horario_escuela_celda_html(substr($cuerpo->lunes, 7)); ?></td>
                    <td width="12.5%" class="text-center font-normal"
                        style="background: {{ substr($cuerpo->martes, 0, 7) }}"><?php echo format_horario_escuela_celda_html(substr($cuerpo->martes, 7)); ?></td>
                    <td width="12.5%" class="text-center font-normal"
                        style="background: {{ substr($cuerpo->miercoles, 0, 7) }}"><?php echo format_horario_escuela_celda_html(substr($cuerpo->miercoles, 7)); ?></td>
                    <td width="12.5%" class="text-center font-normal"
                        style="background: {{ substr($cuerpo->jueves, 0, 7) }}"><?php echo format_horario_escuela_celda_html(substr($cuerpo->jueves, 7)); ?></td>
                    <td width="12.5%" class="text-center font-normal"
                        style="background: {{ substr($cuerpo->viernes, 0, 7) }}"><?php echo format_horario_escuela_celda_html(substr($cuerpo->viernes, 7)); ?></td>
                    <td width="12.5%" class="text-center font-normal"
                        style="background: {{ substr($cuerpo->sabado, 0, 7) }}"><?php echo format_horario_escuela_celda_html(substr($cuerpo->sabado, 7)); ?></td>
              </tr>
              @if ($cuerpo->numeroloco == 113)
                  <tr style="background-color: #c8c8c8; color: #000000;" class="text-center">
                      <td colspan="7">
                          <h5 style="font-weight: medium; margin: 0; font-family: 'Ubuntu Condensed';">Descanso
                          </h5>
                      </td>
                  </tr>
              @endif
              @if ($cuerpo->numeroloco == 6)
                  <tr style="background-color: #8e8d96; color: #fff;" class="text-center">
                      <td colspan="7">
                          <h5 style="font-weight: bold; margin: 0; font-family: 'Ubuntu Condensed';">REFRIGERIO
                          </h5>
                      </td>
                  </tr>
              @endif
              @if ($cuerpo->numeroloco == 119)
                  <tr style="background-color: #c8c8c8; color: #000000;" class="text-center">
                      <td colspan="7">
                          <h5 style="font-weight: medium; margin: 0; font-family: 'Ubuntu Condensed';">Descanso
                          </h5>
                      </td>
                  </tr>
              @endif
            @endforeach
        </table>
    </div>
@endsection
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
            vertical-align: middle !important;
        }
    </style>
@endsection
