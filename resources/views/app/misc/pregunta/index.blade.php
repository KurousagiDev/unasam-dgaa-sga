@extends('layout.principal')
@section('content')
    <h1 class="page-header text-overflow">Pregunta
        <small>Listado general del recurso</small>
    </h1>
    <div class="row" id="app">
        <div class="col-md-8">
            <div class="panel panel-primary">
                <div class="panel-body">
                    <div class="table-responsive" data-target="#table_div" id="table_div">
                        <datatable :table-data.sync="pregunta" api="/api/pregunta" :headers="headers"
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
        <modal title="Crear nuevo Preguntum" :show.sync="createModal" @ok="store" @cancel="closeCreateModal"
        :force="true">
        <div class="row">
                        <div class="col-md-6">
                 <div class="form-group {{ $errors->has('sondeo_id') ? 'has-error' : ''}}">
                    {!! Form::label('sondeo_id', 'Sondeo Id', ['class' => 'control-label']) !!}
                    {!! Form::number('sondeo_id', null, ['v-model'=> 'item.sondeo_id', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('sondeo_id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('titulo') ? 'has-error' : ''}}">
                    {!! Form::label('titulo', 'Titulo', ['class' => 'control-label']) !!}
                    {!! Form::text('titulo', null, ['v-model'=> 'item.titulo', 'class' => 'form-control']) !!}
                    {!! $errors->first('titulo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('descripcion') ? 'has-error' : ''}}">
                    {!! Form::label('descripcion', 'Descripcion', ['class' => 'control-label']) !!}
                    {!! Form::text('descripcion', null, ['v-model'=> 'item.descripcion', 'class' => 'form-control']) !!}
                    {!! $errors->first('descripcion', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('tipo') ? 'has-error' : ''}}">
                    {!! Form::label('tipo', 'Tipo', ['class' => 'control-label']) !!}
                    {!! Form::text('tipo', null, ['v-model'=> 'item.tipo', 'class' => 'form-control']) !!}
                    {!! $errors->first('tipo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>

        </div>
        </modal>
        <modal :title="'Modificar Preguntum - ' + editItemKey" :show.sync="editModal" @ok="update" @cancel="closeEditModal"
        :force="true">
        <div class="row">
                        <div class="col-md-6">
                 <div class="form-group {{ $errors->has('sondeo_id') ? 'has-error' : ''}}">
                    {!! Form::label('sondeo_id', 'Sondeo Id', ['class' => 'control-label']) !!}
                    {!! Form::number('sondeo_id', null, ['v-model'=> 'item.sondeo_id', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('sondeo_id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('titulo') ? 'has-error' : ''}}">
                    {!! Form::label('titulo', 'Titulo', ['class' => 'control-label']) !!}
                    {!! Form::text('titulo', null, ['v-model'=> 'item.titulo', 'class' => 'form-control']) !!}
                    {!! $errors->first('titulo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('descripcion') ? 'has-error' : ''}}">
                    {!! Form::label('descripcion', 'Descripcion', ['class' => 'control-label']) !!}
                    {!! Form::text('descripcion', null, ['v-model'=> 'item.descripcion', 'class' => 'form-control']) !!}
                    {!! $errors->first('descripcion', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('tipo') ? 'has-error' : ''}}">
                    {!! Form::label('tipo', 'Tipo', ['class' => 'control-label']) !!}
                    {!! Form::text('tipo', null, ['v-model'=> 'item.tipo', 'class' => 'form-control']) !!}
                    {!! $errors->first('tipo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>

        </div>
        </modal>
        <modal :title="'Preguntum - ' + item.id" :show.sync="showModal" @ok="update" @cancel="closeShowModal" :force="false">
        <div class="row">
                        <div class="col-md-6">
                 <div class="form-group {{ $errors->has('sondeo_id') ? 'has-error' : ''}}">
                    {!! Form::label('sondeo_id', 'Sondeo Id', ['class' => 'control-label']) !!}
                    {!! Form::number('sondeo_id', null, ['v-model'=> 'item.sondeo_id', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('sondeo_id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('titulo') ? 'has-error' : ''}}">
                    {!! Form::label('titulo', 'Titulo', ['class' => 'control-label']) !!}
                    {!! Form::text('titulo', null, ['v-model'=> 'item.titulo', 'class' => 'form-control']) !!}
                    {!! $errors->first('titulo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('descripcion') ? 'has-error' : ''}}">
                    {!! Form::label('descripcion', 'Descripcion', ['class' => 'control-label']) !!}
                    {!! Form::text('descripcion', null, ['v-model'=> 'item.descripcion', 'class' => 'form-control']) !!}
                    {!! $errors->first('descripcion', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('tipo') ? 'has-error' : ''}}">
                    {!! Form::label('tipo', 'Tipo', ['class' => 'control-label']) !!}
                    {!! Form::text('tipo', null, ['v-model'=> 'item.tipo', 'class' => 'form-control']) !!}
                    {!! $errors->first('tipo', '<p class="help-block">:message</p>') !!}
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
    <script src="{{asset('js/app/maestros/pregunta.js')}}"></script>
@endsection

