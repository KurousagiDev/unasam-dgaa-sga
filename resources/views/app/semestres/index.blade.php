@extends('layout.principal')
@section('content')
    <h1 class="page-header text-overflow">Semestres
        <small>Listado general del recurso</small>
    </h1>
    <div class="row" id="app">
        <div class="col-md-8">
            <div class="panel panel-primary">
                <div class="panel-body">
                    <div class="table-responsive" data-target="#table_div" id="table_div">
                        <datatable :table-data.sync="semestres" api="/api/test" :headers="headers"
                                   primary_key="Semestre"></datatable>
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
                    <h4>Exportado Rápido</h4>
                    <div class="row" id="table_buttons_container"></div>
                </div>
            </div>
        </div>
        <modal title="Crear nuevo semestre" :show.sync="createModal" @ok="store" @cancel="closeCreateModal"
        :force="true">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Semestre') ? 'has-error' : ''}}">
                    {!! Form::label('Semestre', 'Semestre', ['class' => 'control-label']) !!}
                    {!! Form::text('Semestre', null, ['v-model'=> 'item.Semestre', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('Semestre', '<p class="help-block">:message</p>') !!}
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
                        {!! Form::radio('Activo', '0', null, ['v-model'=> 'item.Activo', 'class' => 'magic-radio', 'id' => 'Activo_0']) !!}
                        <label for="Activo_0">No</label>
                    </div>
                    {!! $errors->first('Activo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>

        </div>
        </modal>
        <modal :title="'Modificar semestre - ' + editItemKey" :show.sync="editModal" @ok="update" @cancel="closeEditModal"
        :force="true">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Semestre') ? 'has-error' : ''}}">
                    {!! Form::label('Semestre', 'Semestre', ['class' => 'control-label']) !!}
                    {!! Form::text('Semestre', null, ['v-model'=> 'item.Semestre', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('Semestre', '<p class="help-block">:message</p>') !!}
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
        <modal :title="'Semestre - ' + item.Semestre" :show.sync="showModal" @ok="update" @cancel="closeCreateModal" :force="true">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('Semestre') ? 'has-error' : ''}}">
                    {!! Form::label('Semestre', 'Semestre', ['class' => 'control-label']) !!}
                    {!! Form::text('Semestre', null, ['v-model'=> 'item.Semestre', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('Semestre', '<p class="help-block">:message</p>') !!}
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
        }

        table.dataTable td.select-checkbox:before {
            margin-top: -9px !important;
        }

        table.dataTable tr.selected td.select-checkbox:after {
            margin-top: -14px !important;
        }
        div.dt-button-collection {
            position: absolute;
            top: 0;
            left: 0;
            width: 150px;
            margin-top: 3px;
            padding: 8px 8px 4px 8px;
            border: 1px solid #ccc;
            border: 1px solid rgba(0, 0, 0, 0.4);
            background-color: white;
            overflow: auto;
            z-index: 2002;
            border-radius: 5px;
            box-shadow: 3px 3px 5px rgba(0, 0, 0, 0.3);
            z-index: 2002;
            -webkit-column-gap: 8px;
            -moz-column-gap: 8px;
            -ms-column-gap: 8px;
            -o-column-gap: 8px;
            column-gap: 8px;
        }
        div.dt-button-collection button.dt-button,
        div.dt-button-collection div.dt-button,
        div.dt-button-collection a.dt-button {
            position: relative;
            left: 0;
            right: 0;
            display: block;
            float: none;
            margin-bottom: 4px;
            margin-right: 0;
        }

        div.dt-button-collection button.dt-button:active:not(.disabled), div.dt-button-collection button.dt-button.active:not(.disabled),
        div.dt-button-collection div.dt-button:active:not(.disabled),
        div.dt-button-collection div.dt-button.active:not(.disabled),
        div.dt-button-collection a.dt-button:active:not(.disabled),
        div.dt-button-collection a.dt-button.active:not(.disabled) {
            background-color: #dadada;
            /* Fallback */
            background-image: -webkit-linear-gradient(top, #f0f0f0 0%, #dadada 100%);
            /* Chrome 10+, Saf5.1+, iOS 5+ */
            background-image: -moz-linear-gradient(top, #f0f0f0 0%, #dadada 100%);
            /* FF3.6 */
            background-image: -ms-linear-gradient(top, #f0f0f0 0%, #dadada 100%);
            /* IE10 */
            background-image: -o-linear-gradient(top, #f0f0f0 0%, #dadada 100%);
            /* Opera 11.10+ */
            background-image: linear-gradient(top, #f0f0f0 0%, #dadada 100%);
            filter: progid:DXImageTransform.Microsoft.gradient(GradientType=0,StartColorStr='#f0f0f0', EndColorStr='#dadada');
            box-shadow: inset 1px 1px 3px #666;
        }
        div.dt-button-collection.fixed {
            position: fixed;
            top: 50%;
            left: 50%;
            margin-left: -75px;
            border-radius: 0;
        }
        div.dt-button-collection.fixed.two-column {
            margin-left: -150px;
        }
        div.dt-button-collection.fixed.three-column {
            margin-left: -225px;
        }
        div.dt-button-collection.fixed.four-column {
            margin-left: -300px;
        }
        div.dt-button-collection > * {
            -webkit-column-break-inside: avoid;
            break-inside: avoid;
        }
        div.dt-button-collection.two-column {
            width: 300px;
            padding-bottom: 1px;
            -webkit-column-count: 2;
            -moz-column-count: 2;
            -ms-column-count: 2;
            -o-column-count: 2;
            column-count: 2;
        }
        div.dt-button-collection.three-column {
            width: 450px;
            padding-bottom: 1px;
            -webkit-column-count: 3;
            -moz-column-count: 3;
            -ms-column-count: 3;
            -o-column-count: 3;
            column-count: 3;
        }
        div.dt-button-collection.four-column {
            width: 600px;
            padding-bottom: 1px;
            -webkit-column-count: 4;
            -moz-column-count: 4;
            -ms-column-count: 4;
            -o-column-count: 4;
            column-count: 4;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/app/maestros/semestres.js')}}"></script>
@endsection

