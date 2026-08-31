@extends('print.layout')

@section('title', 'Horario - ' . $ambiente->Ambiente)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-5">
                <img src="{{ public_path() . '/images/logo_frase_md.png' }}" style="float: left;" width="350px" alt="Unasam">
            </div>
            <div class="col-xs-2 text-center">
                <h1 style="font-size: 56px; font-weight: medium;">{{ $ambiente->Ambiente }}</h1>
            </div>
            <div class="col-xs-5 font-condensed">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Dirección General de Asuntos Académicos</small>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4"">
                <h2 class="report-title">Horario por ambiente</small></h2>
            </div>
            <div class="col-xs-4 text-center">
                <h2>{{ $semestre }}</h2>
            </div>
            <div class="col-xs-4 pull-right" style="font-size: 10px">
                <div class="text-right">
                    {{ Carbon::now() }}
                    <br>
                    {{ user()->getId() }}
                </div>
            </div>
        </div>

        <?php
        if (!function_exists('format_horario_ambiente_html')) {
            function format_horario_ambiente_html($raw)
            {
                if ($raw === null || $raw === '') {
                    return '';
                }
                $raw = trim($raw);
                $e = static function ($s) {
                    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
                };
                if (strpos($raw, '->') === false) {
                    return $e($raw);
                }
                $parts = array_values( array_filter(array_map('trim', explode('->', $raw)), static function ($p) { return $p !== ''; }) );
                $n = count($parts);
                if ($n === 0) {
                    return '';
                }
                if ($n === 1) {
                    return $e($parts[0]);
                }
                $out = '<div style="line-height:1.2;text-align:center;">';
                if (isset($parts[0])) {
                    $out .= '<div style="font-weight:600;font-size:10px;line-height:1.1;">' . $e($parts[0]) . '</div>';
                }
                if (isset($parts[1])) {
                    $out .= '<div style="font-size:8px;color: #3a3a3a;">' . $e($parts[1]) . '</div>';
                }
                if (isset($parts[2])) {
                    $out .= '<div style="font-weight:bold;font-size:10px;line-height:1.15;margin:1px 0;">' . $e($parts[2]) . '</div>';
                }
                if (isset($parts[3])) {
                    $out .= '<div style="font-size:8px;line-height:1.1;color: #3a3a3a;">' . $e($parts[3]) . '</div>';
                }
                if (isset($parts[4])) {
                    for ($i = 4; $i < $n; $i++) {
                        $out .= '<div style="font-size:6.5px;line-height:1.1;color: #3a3a3a;">' . $e($parts[$i]) . '</div>';
                    }
                }
                $out .= '</div>';
        
                return $out;
            }
        }
        ?>

        <div class="row" style="page-break-after: always; margin-top: 20px;">
            <table class="table table-bordered table-condensed" width="100%" style="font-size: 9px">
                <tr>
                    <th class="text-center" style="font-size: 14px; font-weight: medium;">Hora</th>
                    <th class="text-center" style="font-size: 14px; font-weight: medium;">Lunes</th>
                    <th class="text-center" style="font-size: 14px; font-weight: medium;">Martes</th>
                    <th class="text-center" style="font-size: 14px; font-weight: medium;">Miércoles</th>
                    <th class="text-center" style="font-size: 14px; font-weight: medium;">Jueves</th>
                    <th class="text-center" style="font-size: 14px; font-weight: medium;">Viernes</th>
                    <th class="text-center" style="font-size: 14px; font-weight: medium;">Sábado</th>
                </tr>
                <?php
                $horasProgramadas = DB::connection('sqlsrv')->select('spIT_CAReporteHorarioAmbienteNuevo ?,?,?', [$sede, $semestre, $ambiente->Ambiente]);
                ?>
                @if (!is_null($horasProgramadas))
                    @foreach ($horasProgramadas as $hora)
                        <tr>
                            <td class="text-center font-normal" style="font-size:12px;line-height:1.15;margin:1px 0;">
                                {{ encode($hora->horario) }}</td>
                            <td width="14.28%" class="text-center"
                                style="background-color: {{ substr($hora->lunes, 0, 7) }}">{!! format_horario_ambiente_html(substr($hora->lunes, 15)) !!}</td>
                            <td width="14.28%" class="text-center"
                                style="background-color: {{ substr($hora->martes, 0, 7) }}">{!! format_horario_ambiente_html(substr($hora->martes, 15)) !!}</td>
                            <td width="14.28%" class="text-center"
                                style="background-color: {{ substr($hora->miercoles, 0, 7) }}">{!! format_horario_ambiente_html(substr($hora->miercoles, 15)) !!}</td>
                            <td width="14.28%" class="text-center"
                                style="background-color: {{ substr($hora->jueves, 0, 7) }}">{!! format_horario_ambiente_html(substr($hora->jueves, 15)) !!}</td>
                            <td width="14.28%" class="text-center"
                                style="background-color: {{ substr($hora->viernes, 0, 7) }}">{!! format_horario_ambiente_html(substr($hora->viernes, 15)) !!}</td>
                            <td width="14.28%" class="text-center"
                                style="background-color: {{ substr($hora->sabado, 0, 7) }}">{!! format_horario_ambiente_html(substr($hora->sabado, 15)) !!}</td>
                        </tr>
                        @if ($hora->numeroloco == 113)
                            <tr style="background-color: #c8c8c8; color: #000000;" class="text-center">
                                <td colspan="7">
                                    <h5 style="font-weight: medium; margin: 0; font-family: 'Ubuntu Condensed';">Descanso
                                    </h5>
                                </td>
                            </tr>
                        @endif
                        @if ($hora->numeroloco == 6)
                            <tr style="background-color: #8e8d96; color: #fff;" class="text-center">
                                <td colspan="7">
                                    <h5 style="font-weight: bold; margin: 0; font-family: 'Ubuntu Condensed';">REFRIGERIO
                                    </h5>
                                </td>
                            </tr>
                        @endif
                        @if ($hora->numeroloco == 119)
                            <tr style="background-color: #c8c8c8; color: #000000;" class="text-center">
                                <td colspan="7">
                                    <h5 style="font-weight: medium; margin: 0; font-family: 'Ubuntu Condensed';">Descanso
                                    </h5>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                @endif
            </table>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td,
        th,
        tr,
        thead,
        tbody {
            border-color: #7f7f7f !important;
            vertical-align: middle !important;
        }
    </style>
@endsection
