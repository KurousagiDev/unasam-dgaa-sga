@extends('layout.principal')

@section('pagetitle', 'Horario - ' . $escuela->abreviatura)
@section('title')
    <div class="row">
        <div class="col-md-6">
            <h1 class="page-header text-overflow">Horarios - {{$escuela->nombre}}</h1>
        </div>
        <div class="col-md-6">
            <h4>Nota: Los ambientes del pabellón <b>N</b> están habilitados (I Ciclo).</h4>
        </div>
    </div>
@endsection
@section('content')
    <div id="app" class="row">
        <div class="col-md-8">
            <div class="panel panel-bordered-primary" id="tabla_horarios" data-target="#tabla_horarios">
                <div class="panel-heading">
                    <h3 class="panel-title" v-if="curso_iniciado">  @{{curso.nombre}}
                        <small>{{$escuela->abreviatura}}</small>
                        |
                        <span class="label label-primary">Horas Teoría: @{{ curso.horas_teoria }}</span>
                           <span class="label label-danger">Horas Práctica: @{{ curso.horas_practica }}
                               (@{{ (curso.horas_reales - curso.horas_teoria)}})</span>
                    </h3>
                    <h3 class="panel-title" v-else>
                        Curso no seleccionado
                    </h3>
                    <input type="hidden" id="escuela_datos" value="{{$escuela}}">
                </div>
                <div class="panel-body" v-if="curso">
                    <div class="row">
                        <div class="col-xs-6" v-for="(key, seccion) in secciones">
                            <div class="row"><h4>Sección @{{ key }}</h4></div>
                            <div class="" v-for="grupo in seccion"
                                 :data-original-title="grupo.integrado == 'H'?'No se puede programar, este grupo corresponde a un grupo HIJO.':'Seleccionar'"
                                 :data-toggle="grupo.integrado == 'H'?'tooltip':'none'">
                                <input type="radio" name="seccion" :id="'seccion'+key+grupo.grupo"
                                       class="labelauty" v-model="selecciones.seccion" :value="grupo"
                                       :disabled="grupo.integrado == 'H'"
                                       :data-labelauty="grupo.tipo + ' - ' + (grupo.tipo=='P'?grupo.grupo:'')+ ' - ' + grupo.docente">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-heading">
                    <div class="panel-control">
                        <a :href="'/ambiente/'+selecciones.ambiente.codigo+'/horario/{{config('settings.semestre')}}'"
                           class="btn btn-default btn-labeled" target="_blank">
                            Horario Ambiente
                        </a>
                        <a :href="'/trabajador/'+selecciones.seccion.docente_id+'/horario/{{config('settings.semestre')}}'"
                           class="btn btn-default btn-labeled" target="_blank">
                            Horario docente
                        </a>
                        <a :href="'/escuela/'+{{$escuela->id}}+'/horario/{{config('settings.semestre')}}?ciclo='+selecciones.curso.ciclo"
                           class="btn btn-default btn-labeled" target="_blank">
                            Horario del ciclo
                        </a>
                    </div>
                    <h3 class="panel-title">
                        <span class="label label-default">@{{ curso.nombre }}</span> | <span
                                class="label label-info">@{{ selecciones.ambiente.codigo }}</span>
                        | <span class="label label-mint">@{{ selecciones.seccion.tipo }}
                            - @{{ selecciones.seccion.seccion }} - @{{ selecciones.seccion.grupo }}</span>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-if="horariosInicializados">
                        <table class="table table-bordered table-condensed">
                            <thead>
                            <tr>
                                <th class="text-center" v-on:click="hora_12 = !hora_12">Hora</th>
                                <th class="text-center">Lunes</th>
                                <th class="text-center">Martes</th>
                                <th class="text-center">Miércoles</th>
                                <th class="text-center">Jueves</th>
                                <th class="text-center">Viernes</th>
                                <th class="text-center">Sábado</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="i in 15">
                                <td class="text-center">
                                    <span class="label label-success" v-if="hora_12">@{{ i+7 }}:00 - @{{ i+8 }}
                                        :00</span>
                                    <span class="label label-success" v-if="!hora_12">@{{ i + 7 > 12?i-5+':00':i+7+':00'}}
                                        - @{{ i + 7 > 11?i-4+':00' + 'pm':i+8+':00' + i+8>=12?'pm':'am' }}</span>

                                </td>
                                <td v-for="j in 6" class="text-center pad-no">
                                    <horario v-for="(index, hora) in horarios[i+1 + 15*j]"
                                             :indice="index" :escuela="escuela.id"
                                             :horario="hora" :seccion="selecciones.seccion"
                                             :ambiente="selecciones.ambiente.codigo"></horario>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <button v-on:click="toggleListaHoras()" class="btn btn-default btn-labeled fa fa-refresh">
                            @{{ lista_horas_visible?'Ver cursos y ambientes':'Ver lista de horas' }}
                        </button>
                    </div>
                    <h3 class="panel-title">
                        @{{ lista_horas_visible?'Horario':'Cursos' }}
                    </h3>
                </div>
                <div class="panel-body" v-if="! lista_horas_visible">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="input-group mar-btm">
                                    <input type="text" v-model="filtro.cursos" class="form-control"
                                           placeholder="Filtrar">
                                    <span class="input-group-addon"><i class="ti-search "></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="nano" style="height: 200px;" id="lista_cursos" data-target="#lista_cursos">
                                <div class="nano-content">
                                    <div class="list-group bg-trans" style="font-size: 11px">
                                        <a href="#" class="list-group-item"
                                           v-for="curso in cursos | filterBy filtro.cursos in 'nombre' 'codigo'"
                                           :class="{'active' : curso.seleccionado}"
                                           v-on:click="seleccionarCurso(curso)">
                                            <div class="media-left pos-rel">
                                                <span class="badge badge-info">@{{ curso.ciclo }}</span>
                                            </div>
                                            <div class="media-body">
                                                <p class="mar-no text-bold">@{{ curso.nombre }}</p>
                                            </div>
                                            <div class="media-right pos-rel">
                                                <span class="badge badge-mint">@{{ curso.matriculados }}
                                                    | @{{ curso.secciones }}</span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-heading" v-if="!lista_horas_visible">
                    <h3 class="panel-title">
                        Ambientes
                    </h3>
                </div>
                <div class="panel-body" v-if="!lista_horas_visible">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="input-group mar-btm">
                                    <input type="text" v-model="filtro.ambientes" class="form-control"
                                           placeholder="Filtrar">
                                    <span class="input-group-addon"><i class="ti-search "></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="nano" style="height: 200px;" id="lista_ambientes"
                                 data-target="#lista_ambientes">
                                <div class="nano-content">
                                    <div class="list-group bg-trans" style="font-size: 11px">
                                        <a href="#" class="list-group-item"
                                           v-on:click="seleccionaAmbiente(ambiente)"
                                           v-for="ambiente in ambientes | filterBy filtro.ambientes in 'nombre' 'codigo'"
                                           :class="{'active' : ambiente.seleccionado}">
                                            <div class="media-left pos-rel">
                                                <span class="badge badge-purple">@{{ ambiente.codigo }}</span>
                                            </div>
                                            <div class="media-body">
                                                <p class="mar-no text-bold">@{{ ambiente.nombre }}</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">

                    </div>
                </div>
                <div class="panel-body" v-if="lista_horas_visible" id="panel_horario_curso"
                     data-target="#panel_horario_curso">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-condensed">
                                <thead>
                                <tr>
                                    <th>Día</th>
                                    <th>Hora</th>
                                    <th>Tipo</th>
                                    <th>Ambiente</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="horario in horario_curso">
                                    <td>@{{horario.dia}}</td>
                                    <td>@{{horario.hinicio}} - @{{horario.hfin}}</td>
                                    <td>@{{horario.tipohora}}</td>
                                    <td>@{{horario.ambiente}}</td>
                                    <td>
                                        <button class="btn btn-danger btn-xs btn-icon fa fa-remove"
                                                :onclick="'$(\'#btn_ocupado_'+horario.horario+'\').click()'"></button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            border-color: #7f7f7f !important;
        }

    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script src="{{asset('js/app/escuela/horario.js')}}"></script>
@endsection