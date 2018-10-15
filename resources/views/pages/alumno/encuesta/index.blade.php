@extends('layout.principal')
@section('pagetitle', 'Encuesta estudiantil ' . $semestre)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Encuesta estudiantil {{$semestre}}</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{route('alumno.encuesta.index', $alumno)}}">Encuesta {{$semestre}}</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="panel panel-bordered-primary panel-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Mis Cursos</h3>
            </div>
            <div class="panel-body">
                <div class="col-md-12">
                    <p class="text-bold">
                        Se les hace de conocimiento a todos los estudiantes que la aplicación de Encuesta Académica del
                        Desempeño Docente se realiza en la décimocuarta semana de desarrollo de clases.{{-- en forma
                        OBLIGATORIA, según la directiva correspondiente aquellos estudiantes que no realicen dicha
                        encuesta académica serán IMPEDIDOS DE RENDIR LOS EXÁMENES PARCIALES--}}
                    </p>
                </div>
                <div class="col-md-12 table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead class="text-bold">
                        <tr>
                            <td>Código</td>
                            <td>Sección</td>
                            <td>Grupo</td>
                            <td>Curso</td>
                            <td>Ciclo</td>
                            <td>Estado</td>
                            <td>Control</td>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cursos as $curso)
                            <tr>
                                <td>{{$curso->Curso}}</td>
                                <td>{{$curso->Seccion}}</td>
                                <td>{{$curso->Grupo}}</td>
                                <td>{{$curso->curso->Nombre}}</td>
                                <td>{{$curso->curso->Ciclo}}</td>
                                <td>
                                    @if ($curso->Encuesta)
                                        <div class="label label-table label-success">Completada</div>
                                    @else
                                        <div class="label label-table label-danger">Pendiente</div>
                                    @endif
                                </td>
                                <td>
                                    @unless ($curso->Encuesta)
                                        <a class="btn btn-xs btn-mint btn-labeled fa fa-external-link"
                                           href="{{route('alumno.mostrarencuesta.create', [$alumno, 'curso' => $curso])}}">
                                            Ir a la encuesta
                                        </a>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')
    <script>

    </script>
@endsection