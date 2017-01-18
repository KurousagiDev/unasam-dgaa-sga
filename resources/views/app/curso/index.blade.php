@extends('layout.principal')
@section('content')
    <h1 class="page-header text-overflow">Cursos
        <small>Listado general del recurso</small>
    </h1>
    <div class="row" id="app">
        <div class="col-md-9">
            <div class="panel panel-primary">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="hidden" value="{{$escuelas}}" id="escuelas">
                            <h4>Escuela</h4>
                            <select class="form-control" id="escuela_id" v-model="escuela">
                                <option value="0">Seleccionar Escuela...</option>
                                <option v-for="escuela in escuelas" :value="escuela">@{{escuela.nombre}}</option>
                            </select>
                        </div>
                        <div v-if="escuela != 0" class="col-md-3">
                            <h4>Planes activos</h4>
                            <ul class="pagination mar-no">
                                <li v-for="curricula in escuela.curriculas | filterBy true in 'Activo'"
                                    :class="{'active': curricula.seleccionado}" style="cursor: pointer">
                                    <a @click.prevent="seleccionarCurricula(curricula)"
                                       target="_blank">
                                        @{{ curricula.Curricula }}
                                        <span v-if="!curricula.antiguo"> - Reciente
                                    </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div v-if="escuela != 0" class="col-md-3">
                            <h4>Planes no activos</h4>
                            <ul class="pagination mar-no">
                                <li v-for="curricula in escuela.curriculas | filterBy false in 'Activo'"
                                    style="cursor: pointer"
                                    :class="{'active': curricula.seleccionado}">
                                    <a @click.prevent="seleccionarCurricula(curricula)"
                                       target="_blank">
                                        @{{ curricula.Curricula }}
                                        <span v-if="curricula.antiguo"> - Anterior
                                    </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6" v-if="escuela == 0">
                            <h4 class="text-danger">Seleccione una escuela</h4>
                        </div>
                        <div class="col-md-2">
                            <h4>&nbsp;</h4>
                            <button @click.prevent="fetchCursos()"
                                    class="btn btn-default btn-hover-primary btn-labeled fa fa-search">Buscar
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="table-responsive" data-target="#table_div" id="table_div" style="font-size: 12px">
                        <datatable :table-data.sync="cursos"
                                   :api="'/api/cursos?curricula='+curricula.Curricula+'&escuela='+escuela.escuela_id"
                                   :headers="headers"
                                   primary_key="Curso"></datatable>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Controles</h3>
                </div>
                <div class="panel-body">
                    <h4>Manejo de datos</h4>

                    <button v-on:click="create()"
                            class="btn btn-mint btn-labeled fa fa-plus">
                        Agregar
                    </button>
                    <button class="btn btn-danger btn-labeled fa fa-trash"
                            @click.prevent="deleteSelectedItems()"
                            type="button">
                        Eliminar
                    </button>
                    <button class="btn btn-info btn-labeled fa fa-edit"
                            @click.prevent="edit()"
                            type="button">
                        Editar
                    </button>
                    <button class="btn btn-primary btn-labeled fa fa-eye"
                            @click.prevent="show()"
                            type="button">
                        Ver
                    </button>
                    <button class="btn btn-warning btn-labeled fa fa-copy"
                            @click.prevent="copy()"
                            type="button">
                        Copiar
                    </button>
                    <button class="btn btn-success btn-labeled fa fa-refresh"
                            @click.prevent="refresh()"
                            type="button">
                        Recargar
                    </button>
                    <hr>
                    <h4>Exportado rápido</h4>
                    <div class="row" id="table_buttons_container"></div>
                </div>
            </div>
        </div>
        <modal title="Crear nuevo Curso" :show.sync="createModal" @ok="store" @cancel="closeCreateModal"
        :force="true">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Curso') ? 'has-error' : ''}}">
                    {!! Form::label('Curso', 'Curso', ['class' => 'control-label']) !!}
                    {!! Form::text('Curso', null, ['v-model'=> 'item.Curso', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('Curso', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Nombre') ? 'has-error' : ''}}">
                    {!! Form::label('Nombre', 'Nombre', ['class' => 'control-label']) !!}
                    {!! Form::text('Nombre', null, ['v-model'=> 'item.Nombre', 'class' => 'form-control']) !!}
                    {!! $errors->first('Nombre', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Activo') ? 'has-error' : ''}}">
                    {!! Form::label('Activo', 'Activo', ['class' => 'control-label']) !!}
                    <div class="radio">
                        {!! Form::radio('Activo', '1', null ,['v-model'=> 'item.Activo', 'class' => 'magic-radio', 'id' => 'Activo_1']) !!}
                        <label for="Activo_1">Sí</label>
                        {!! Form::radio('Activo', '0',null, ['v-model'=> 'item.Activo', 'class' => 'magic-radio', 'id' => 'Activo_0']) !!}
                        <label for="Activo_0">No</label>
                    </div>
                    {!! $errors->first('Activo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>

        </div>
        </modal>
        <modal :title="'Modificar Curso - ' + editItemKey" :show.sync="editModal" @ok="update" @cancel="closeEditModal"
        :force="true">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Curso') ? 'has-error' : ''}}">
                    {!! Form::label('Curso', 'Curso', ['class' => 'control-label']) !!}
                    {!! Form::text('Curso', null, ['v-model'=> 'item.Curso', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('Curso', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Descripcion') ? 'has-error' : ''}}">
                    {!! Form::label('Descripcion', 'Descripcion', ['class' => 'control-label']) !!}
                    {!! Form::text('Descripcion', null, ['v-model'=> 'item.Descripcion', 'class' => 'form-control']) !!}
                    {!! $errors->first('Descripcion', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Activo') ? 'has-error' : ''}}">
                    {!! Form::label('Activo', 'Activo', ['class' => 'control-label']) !!}
                    <div class="radio">
                        {!! Form::radio('Activo', '1', null ,['v-model'=> 'item.Activo', 'class' => 'magic-radio', 'id' => 'Activo_1']) !!}
                        <label for="Activo_1">Sí</label>
                        {!! Form::radio('Activo', '0',null, ['v-model'=> 'item.Activo', 'class' => 'magic-radio', 'id' => 'Activo_0']) !!}
                        <label for="Activo_0">No</label>
                    </div>
                    {!! $errors->first('Activo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>

        </div>
        </modal>
        <modal :title="'Curso - ' + item.Curso" :show.sync="showModal" @ok="update" @cancel="closeShowModal" :force="
        false">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Curso') ? 'has-error' : ''}}">
                    {!! Form::label('Curso', 'Curso', ['class' => 'control-label']) !!}
                    {!! Form::text('Curso', null, ['v-model'=> 'item.Curso', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('Curso', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Descripcion') ? 'has-error' : ''}}">
                    {!! Form::label('Descripcion', 'Descripcion', ['class' => 'control-label']) !!}
                    {!! Form::text('Descripcion', null, ['v-model'=> 'item.Descripcion', 'class' => 'form-control']) !!}
                    {!! $errors->first('Descripcion', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Activo') ? 'has-error' : ''}}">
                    {!! Form::label('Activo', 'Activo', ['class' => 'control-label']) !!}
                    <div class="radio">
                        {!! Form::radio('Activo', '1', null ,['v-model'=> 'item.Activo', 'class' => 'magic-radio', 'id' => 'Activo_1']) !!}
                        <label for="Activo_1">Sí</label>
                        {!! Form::radio('Activo', '0',null, ['v-model'=> 'item.Activo', 'class' => 'magic-radio', 'id' => 'Activo_0']) !!}
                        <label for="Activo_0">No</label>
                    </div>
                    {!! $errors->first('Activo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>

        </div>
        </modal>
    </div>
@endsection
@section('css')
    <style>
        .btn-labeled {
            margin: 3px 1px 3px 1px !important;
        }

        .dt-button {
            margin: 3px 3px 3px 3px !important;
        }

        td {
            padding: 2px !important;
            white-space: nowrap !important;
        }

        table.dataTable td.select-checkbox:before {
            margin-top: -9px !important;
        }

        table.dataTable tr.selected td.select-checkbox:after {
            margin-top: -14px !important;
        }

        th {
            vertical-align: middle !important;
            text-align: center;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/app/maestros/cursos.js')}}"></script>
@endsection

