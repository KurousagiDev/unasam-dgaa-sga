@extends('layout.principal')

@section('pagetitle', 'Horario - ' . $escuela->abreviatura)
@section('title')
    <div class="row">
        <div class="col-md-6">
            <h1 class="page-header text-overflow">Horarios - {{ $escuela->nombre }}</h1>
        </div>
    </div>
@endsection
@section('content')
    <div id="app" class="row">
        <div class="col-md-8">
            <div class="panel panel-bordered-primary" id="tabla_horarios" data-target="#tabla_horarios">
                <div class="panel-heading">
                    <div class="panel-control" v-if="curso_iniciado" style="font-size: 20px">
                        <span class="label label-default text-uppercase float-right" v-if="curso.virtual == 0">Presencial</span>
                        <span class="label label-default text-uppercase float-right" v-if="curso.virtual == 1">No presencial</span>
                        <span class="label label-default text-uppercase float-right" v-if="curso.virtual == 2">Semipresencial</span>
                    </div>
                    <h3 class="panel-title" v-if="curso_iniciado"> @{{ curso.nombre }}
                        <small>{{ $escuela->abreviatura }}</small>
                        |
                        <span class="label label-primary">Horas Teoría: @{{ curso.horas_teoria }}</span>
                        <span class="label label-danger">Horas Práctica: @{{ curso.horas_practica }}
                            (@{{ (curso.horas_reales - curso.horas_teoria) }})</span>
                    </h3>
                    <h3 class="panel-title" v-else>
                        Curso no seleccionado
                    </h3>
                    <input type="hidden" id="escuela_datos" value="{{ $escuela }}">
                </div>
                <div class="panel-body" v-if="curso">
                    <div class="row">
                        <div class="col-xs-12 col-sm-6" v-for="(key, seccion) in secciones">
                            <div class="row">
                                <h4>Sección @{{ key }}</h4>
                            </div>
                            <div class="" v-for="grupo in seccion"
                                 :data-original-title="grupo.integrado == 'H' ? 'No se puede programar, este grupo corresponde a un grupo HIJO.' : 'Seleccionar'"
                                 :data-toggle="grupo.integrado == 'H' ? 'tooltip' : 'none'">
                                <input type="radio" name="seccion" :id="'seccion' + key + grupo.grupo"
                                       class="labelauty" v-model="selecciones.seccion" :value="grupo"

                                       :data-labelauty="grupo.tipo + ' - ' + (grupo.tipo == 'P' ? grupo.grupo : '') + ' - ' + grupo.docente">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-heading">
                    <div class="panel-control">
                        <div class="btn-group">
                            <a :href="'/ambiente/' + selecciones.ambiente.codigo + '/horario/{{ semestre_adelanto() }}'"
                               class="btn btn-default btn-labeled" target="_blank">
                                Horario Ambiente
                            </a>
                            <a :href="'/trabajador/' + selecciones.seccion.docente_id + '/horario/{{ semestre_adelanto() }}'"
                               class="btn btn-default btn-labeled" target="_blank">
                                Horario docente
                            </a>
                            <a :href="'/escuela/' + {{ $escuela->id }} + '/horario/{{ semestre_adelanto() }}?curricula=' + curso.curricula + '&ciclo=' + selecciones.curso.ciclo"
                               class="btn btn-default btn-labeled" target="_blank">
                                Horario del ciclo
                            </a>
                            @if(user()->administrador())
                            <button class="btn btn-labeled" :class="is_admin?'btn-info':'btn-bordered-danger'" target="_blank" @click="is_admin = !is_admin">
                                Habilitar cruces 
                            </button>
                            @endif
                        </div>
                    </div>
                    <h3 class="panel-title">
                        <span class="label label-default">@{{ curso.nombre }}</span> | <span
                              class="label label-info">@{{ selecciones.ambiente.codigo }}</span>
                        | <span class="label label-mint">@{{ selecciones.seccion.tipo }}
                            - @{{ selecciones.seccion.seccion }} - @{{ selecciones.seccion.grupo }}</span>
                    </h3>
                </div>
                <div class="panel-body">
                    @if (user()->administrador() || user()->esJefeLaboratorio())
                        <input type="hidden" id="mostrar_todo" value="1">
                    @else
                        <input type="hidden" id="mostrar_todo" value="0">
                    @endif


                    <div class="row" v-if="horariosInicializados">
                        <table class="table table-bordered table-condensed">
                            <thead>
                                <tr>
                                    <th class="text-center" @click="hora_12 = !hora_12">Hora</th>
                                    <th class="text-center">Lunes</th>
                                    <th class="text-center">Martes</th>
                                    <th class="text-center">Miércoles</th>
                                    <th class="text-center">Jueves</th>
                                    <th class="text-center">Viernes</th>
                                    <th class="text-center">Sábado</th>
                                </tr>
                            </thead>
                            <tbody v-show="selecciones.seccion.integrado != 'H'">
                                <tr v-for="i in 7">
                                    @include('app.escuela.horario._edit.horario')
                                </tr>
                                <tr>
                                    <td class="text-bold text-center" colspan="7">Cambio de turno</td>
                                </tr>
                                <tr v-for="i in 15" v-if="i>=7">
                                    @include('app.escuela.horario._edit.horario')
                                </tr>
                            </tbody>
                            <tbody v-show="selecciones.seccion.integrado == 'H'">
                                <tr>
                                    <td colspan="7">
                                        No se puede programar, este curso corresponde a una sección o grupo HIJO. <br>
                                        <span class="text-semibold">Por favor modifique el horario en el curso padre.</span>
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
                            @{{ lista_horas_visible ? 'Ver cursos y ambientes' : 'Ver lista de horas' }}
                        </button>
                    </div>
                    <h3 class="panel-title">
                        @{{ lista_horas_visible ? 'Horario' : 'Cursos' }}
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
                                           :class="{ 'active': curso.seleccionado }"
                                           v-on:click="seleccionarCurso(curso)">
                                            <div class="media-left pos-rel">
                                                <span class="badge badge-info">@{{ curso.ciclo }}</span>
                                            </div>
                                            <div class="media-body">
                                                <p class="mar-no text-bold">@{{ curso.nombre }} <small class="text-weight-medium">Cur: @{{curso.curricula}}</small>   </p>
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
                                        <td>@{{ horario.dia }}</td>
                                        <td>@{{ horario.hinicio }} - @{{ horario.hfin }}</td>
                                        <td>@{{ horario.tipohora }}</td>
                                        <td>@{{ horario.ambiente }}</td>
                                        <td>
                                            <button class="btn btn-danger btn-xs btn-icon fa fa-remove"
                                                    :onclick="'$(\'#btn_ocupado_' + horario.horario + '\').click()'"></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Ambientes
                    </h3>
                </div>
                <div class="panel-body">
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
                        <div class="col-xs-12">
                            <h5>Presenciales</h5>
                        </div>
                        <div class="col-md-12">
                            <div class="nano" style="height: 200px;" id="lista_ambientes"
                                 data-target="#lista_ambientes">
                                <div class="nano-content">
                                    <div class="list-group bg-trans" style="font-size: 11px">
                                        <a href="#" class="list-group-item"
                                           v-on:click="seleccionaAmbiente(ambiente)"
                                           v-for="ambiente in ambientes | filterBy filtro.ambientes in 'nombre' 'codigo'" v-if="ambiente.codigo != 'VIRT'"
                                           :class="{ 'active': ambiente.seleccionado }">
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
                        <div class="col-xs-12">
                            <h5>No presenciales</h5>
                        </div>
                        <div class="col-xs-12">
                            <div class="list-group bg-trans" style="font-size: 11px">
                                <a href="#" class="list-group-item"
                                   v-on:click="seleccionaAmbiente(ambiente)"
                                   v-for="ambiente in ambientes" v-if="ambiente.codigo == 'VIRT'"
                                   :class="{ 'active': ambiente.seleccionado }">
                                    <div class="media-left pos-rel">
                                        <span class="badge badge-danger">@{{ ambiente.codigo }}</span>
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
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            border-color: #7f7f7f !important;
        }

    </style>
    <link rel="stylesheet" href="{{ asset('css/plugins/select2.css') }}">
@endsection
@section('js')
    <script src="{{ asset('js/plugins/lodash.js') }}"></script>
    <script src="{{ asset('js/app/escuela/horario.js?902') }}"></script>
@endsection
