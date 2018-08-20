@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Consultar requerimientos de materias
    </h1>
    <p1 class="text-light">{{$departamento->nombre}}</p1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        @foreach($semestres->where('activo', true) as $semestre)
            <div class="col-md-6">
                <div class="panel">
                    <div class="panel-body text-center clearfix">
                        <div class="col-sm-6 pad-top">
                            <div class="text-lg">
                                <p class="text-4x text-thin text-main">{{$semestre->semestre}}</p>
                                <p class="text-sm text-bold text-uppercase">Semestre activo</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{route('departamento.requerimiento_materia.show', [$departamento->id, $semestre->semestre])}}"
                               class="btn btn-info mar-ver btn-block">Ver requerimientos</a>
                            <p class="text-xs">
                                Ver los requerimientos de materias solicitadas por las direcciones de escuela.
                            </p>
                            <ul class="list-unstyled text-center bord-top pad-top mar-no row">
                                <li class="col-xs-4">
                                    <span class="text-lg text-semibold text-main">{{$semestre->escuelas_count}}</span>
                                    <p class="text-sm text-muted mar-no">Escuelas</p>
                                </li>
                                <li class="col-xs-4">
                                    <span class="text-lg text-semibold text-main">{{$semestre->cursos_count}}</span>
                                    <p class="text-sm text-muted mar-no">Cursos</p>
                                </li>
                                <li class="col-xs-4">
                                    <span class="text-lg text-semibold text-main">{{$semestre->alumnos_count}}</span>
                                    <p class="text-sm text-muted mar-no">Alumnos</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <form action="">
            <div class="col-md-4">
                <label class="text-light text-bold">Departamento académico</label>
                <select class="form-control" name="departamento_id" id="departamento_id" v-model="departamento_id">
                    @foreach(user()->departamentos as $departamento)
                        <option value="{{$departamento->id}}">{{$departamento->nombre}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>&nbsp;</label><br>
                <a :href="'/departamento/' + departamento_id + '/requerimiento_materia'" class="btn btn-default">Seleccionar</a>
            </div>
        </form>
    </div>
    <div class="row">
        <div class="col-md-12">
            <h3>Otros semestres</h3>

        </div>
    </div>
    <div class="row">
        @foreach($semestres->where('activo', false) as $semestre)
            <div class="col-md-3">
                <div class="panel">
                    <div class="panel-heading">
                        <div class="panel-control">
                        <!--a href="#fakelink" class="add-tooltip fa fa-exclamation-circle icon-lg unselectable"
                               data-html="true"
                               data-title="<h5>Resumen</h5><p style='width:150px'>Escuelas: {{$semestre->escuelas_count}}<br>Cursos: {{$semestre->cursos_count}}<br>Alumnos: {{$semestre->alumnos_count}}</p>"
                               data-original-title="" title=""></a-->
                        </div>
                        <h3 class="panel-title">Semestre {{$semestre->semestre}}</h3>
                    </div>
                    <div class="panel-body pad-no">
                        <div class="row mar-all">
                            <div class="col-md-7 text-center">
                                <a href="{{route('departamento.requerimiento_materia.show', [$departamento->id, $semestre->semestre])}}"
                                   class="btn btn-primary btn-block">Ver detalles</a>
                            </div>
                            <div class="col-md-5">
                                <p style='width:150px'>Escuelas: {{$semestre->escuelas_count}}
                                    <br>Cursos: {{$semestre->cursos_count}}<br>Alumnos: {{$semestre->alumnos_count}}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                departamento_id: '{{$departamento->id}}'
            }
        })
    </script>
@endsection