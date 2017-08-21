@extends('layout.principal')
@section('content')
    <h1 class="page-header text-overflow">Sondeo
        <small>Listado general del recurso</small>
    </h1>
    <div class="row" id="app">
        <div class="col-md-8">
            <div class="panel panel-primary">
                <div class="panel-body">
                    <div class="table-responsive" data-target="#table_div" id="table_div">
                        <datatable :table-data.sync="sondeo" api="/api/sondeo" :headers="headers"
                                   primary_key="id"></datatable>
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
        <modal title="Crear nuevo Sondeo" :show.sync="createModal" @ok="store" @cancel="closeCreateModal"
        :force="true">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('alumno_id') ? 'has-error' : ''}}">
                    {!! Form::label('alumno_id', 'Alumno Id', ['class' => 'control-label']) !!}
                    {!! Form::text('alumno_id', null, ['v-model'=> 'item.alumno_id', 'class' => 'form-control']) !!}
                    {!! $errors->first('alumno_id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('semestre') ? 'has-error' : ''}}">
                    {!! Form::label('semestre', 'Semestre', ['class' => 'control-label']) !!}
                    {!! Form::text('semestre', null, ['v-model'=> 'item.semestre', 'class' => 'form-control']) !!}
                    {!! $errors->first('semestre', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('codigo') ? 'has-error' : ''}}">
                    {!! Form::label('codigo', 'Codigo', ['class' => 'control-label']) !!}
                    {!! Form::text('codigo', null, ['v-model'=> 'item.codigo', 'class' => 'form-control']) !!}
                    {!! $errors->first('codigo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('nombre') ? 'has-error' : ''}}">
                    {!! Form::label('nombre', 'Nombre', ['class' => 'control-label']) !!}
                    {!! Form::text('nombre', null, ['v-model'=> 'item.nombre', 'class' => 'form-control']) !!}
                    {!! $errors->first('nombre', '<p class="help-block">:message</p>') !!}
                </div>
            </div>

        </div>
        </modal>
        <modal :title="'Modificar Sondeo - ' + editItemKey" :show.sync="editModal" @ok="update" @cancel="
        closeEditModal()"
        :force="true">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('id') ? 'has-error' : ''}}">
                    {!! Form::label('id', 'Id', ['class' => 'control-label']) !!}
                    {!! Form::number('id', null, ['v-model'=> 'item.id', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('alumno_id') ? 'has-error' : ''}}">
                    {!! Form::label('alumno_id', 'Alumno Id', ['class' => 'control-label']) !!}
                    {!! Form::text('alumno_id', null, ['v-model'=> 'item.alumno_id', 'class' => 'form-control']) !!}
                    {!! $errors->first('alumno_id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('semestre') ? 'has-error' : ''}}">
                    {!! Form::label('semestre', 'Semestre', ['class' => 'control-label']) !!}
                    {!! Form::text('semestre', null, ['v-model'=> 'item.semestre', 'class' => 'form-control']) !!}
                    {!! $errors->first('semestre', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('codigo') ? 'has-error' : ''}}">
                    {!! Form::label('codigo', 'Codigo', ['class' => 'control-label']) !!}
                    {!! Form::text('codigo', null, ['v-model'=> 'item.codigo', 'class' => 'form-control']) !!}
                    {!! $errors->first('codigo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('nombre') ? 'has-error' : ''}}">
                    {!! Form::label('nombre', 'Nombre', ['class' => 'control-label']) !!}
                    {!! Form::text('nombre', null, ['v-model'=> 'item.nombre', 'class' => 'form-control']) !!}
                    {!! $errors->first('nombre', '<p class="help-block">:message</p>') !!}
                </div>
            </div>

        </div>
        </modal>
        <modal :title="'Sondeo - ' + item.id" :show.sync="showModal" @ok="update" @cancel="closeShowModal()" :force="
        false">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('id') ? 'has-error' : ''}}">
                    {!! Form::label('id', 'Id', ['class' => 'control-label']) !!}
                    {!! Form::number('id', null, ['v-model'=> 'item.id', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('alumno_id') ? 'has-error' : ''}}">
                    {!! Form::label('alumno_id', 'Alumno Id', ['class' => 'control-label']) !!}
                    {!! Form::text('alumno_id', null, ['v-model'=> 'item.alumno_id', 'class' => 'form-control']) !!}
                    {!! $errors->first('alumno_id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('semestre') ? 'has-error' : ''}}">
                    {!! Form::label('semestre', 'Semestre', ['class' => 'control-label']) !!}
                    {!! Form::text('semestre', null, ['v-model'=> 'item.semestre', 'class' => 'form-control']) !!}
                    {!! $errors->first('semestre', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('codigo') ? 'has-error' : ''}}">
                    {!! Form::label('codigo', 'Codigo', ['class' => 'control-label']) !!}
                    {!! Form::text('codigo', null, ['v-model'=> 'item.codigo', 'class' => 'form-control']) !!}
                    {!! $errors->first('codigo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('nombre') ? 'has-error' : ''}}">
                    {!! Form::label('nombre', 'Nombre', ['class' => 'control-label']) !!}
                    {!! Form::text('nombre', null, ['v-model'=> 'item.nombre', 'class' => 'form-control']) !!}
                    {!! $errors->first('nombre', '<p class="help-block">:message</p>') !!}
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
        }

        table.dataTable td.select-checkbox:before {
            margin-top: -9px !important;
        }

        table.dataTable tr.selected td.select-checkbox:after {
            margin-top: -14px !important;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/app/maestros/sondeo.js')}}"></script>
@endsection

