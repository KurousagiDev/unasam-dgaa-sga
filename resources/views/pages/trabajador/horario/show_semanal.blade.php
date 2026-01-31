@extends('print.layout')

@section('title', 'Horario Semanal - ' . $trabajador->getId() . ' - ' . $semestre->Semestre)

@section('content')
    <div class="container">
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
                <h1>Horario Semanal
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
            <div class="col-xs-4">
                <p>
                    <strong>Departamento Académico: </strong>{{$trabajador->departamento?$trabajador->departamento->nombre:''}}
                </p>
            </div>
        </div>
        <hr>
        
        {{-- Tabla de cabecera con cursos --}}
        <table class="table table-bordered table-condensed">
            <tr>
                <td style="width:15px"><b>Nro</b></td>
                <td style="width:20px">&nbsp;&nbsp;</td>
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
                    <td> 0{{ $color }}</td>
                    <td style="background:{{ $cab->codigo }}"></td>
                    <td>{{ $cab->curricula }}-{{ $cab->curso }}</td>
                    <td>{{ encode(App\Escuela::find($cab->escuela)->nombre) }}</td>
                    <td>{{ $cab->seccion }}</td>
                    <td>{{ encode($cab->nombrecurso) }}</td>
                    <td>{{ $cab->creditos }}</td>
                    <td>{{ $cab->horasteoria }}</td>
                    <td>{{ $cab->horaspractica }}</td>
                </tr>
            @endforeach
        </table>

        {{-- Horarios por semana --}}
        @for($semana = 1; $semana <= 4; $semana++)
            <div style="page-break-after: {{ $semana < 4 ? 'always' : 'auto' }}; margin-top: 20px;">
                <h2 class="text-center" style="margin-bottom: 15px;">SEMANA {{ $semana }}</h2>
                
                <table class="table table-bordered table-condensed">
                    <tr>
                        <td style="width:100px"><b>Hora</b></td>
                        <td style="width:85px"><b>Lunes</b></td>
                        <td style="width:85px"><b>Martes</b></td>
                        <td style="width:85px"><b>Miércoles</b></td>
                        <td style="width:85px"><b>Jueves</b></td>
                        <td style="width:85px"><b>Viernes</b></td>
                        <td style="width:85px"><b>Sábado</b></td>
                        <td style="width:85px"><b>Domingo</b></td>
                    </tr>
                    @foreach ($semanas[$semana] as $fila)
                        <tr style="height:20px">
                            <td width="12.5%" class="text-center">{{ $fila['hora'] }}</td>
                            <td width="12.5%" class="text-center"
                                style="background: {{ $fila['lunes'] ? substr($fila['lunes'], 0, 7) : '#FFFFFF' }}">
                                {{ $fila['lunes'] ? substr($fila['lunes'], 7) : '' }}
                            </td>
                            <td width="12.5%" class="text-center"
                                style="background: {{ $fila['martes'] ? substr($fila['martes'], 0, 7) : '#FFFFFF' }}">
                                {{ $fila['martes'] ? substr($fila['martes'], 7) : '' }}
                            </td>
                            <td width="12.5%" class="text-center"
                                style="background: {{ $fila['miercoles'] ? substr($fila['miercoles'], 0, 7) : '#FFFFFF' }}">
                                {{ $fila['miercoles'] ? substr($fila['miercoles'], 7) : '' }}
                            </td>
                            <td width="12.5%" class="text-center"
                                style="background: {{ $fila['jueves'] ? substr($fila['jueves'], 0, 7) : '#FFFFFF' }}">
                                {{ $fila['jueves'] ? substr($fila['jueves'], 7) : '' }}
                            </td>
                            <td width="12.5%" class="text-center"
                                style="background: {{ $fila['viernes'] ? substr($fila['viernes'], 0, 7) : '#FFFFFF' }}">
                                {{ $fila['viernes'] ? substr($fila['viernes'], 7) : '' }}
                            </td>
                            <td width="12.5%" class="text-center"
                                style="background: {{ $fila['sabado'] ? substr($fila['sabado'], 0, 7) : '#FFFFFF' }}">
                                {{ $fila['sabado'] ? substr($fila['sabado'], 7) : '' }}
                            </td>
                            <td width="12.5%" class="text-center"
                                style="background: {{ $fila['domingo'] ? substr($fila['domingo'], 0, 7) : '#FFFFFF' }}">
                                {{ $fila['domingo'] ? substr($fila['domingo'], 7) : '' }}
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @endfor
    </div>
@endsection
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }
        .table {
            margin-bottom: 30px;
        }
    </style>
@endsection

