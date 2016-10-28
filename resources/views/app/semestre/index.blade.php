@extends('layout.principal')
@section('content')
    <h1 class="page-header text-overflow">Semestre
        <small>Listado general del recurso</small>
    </h1>
    <div class="col-md-4 col-md-push-8">
        <div class="row">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <button class="btn btn-default" data-target="#panel_controles" data-toggle="collapse">
                            <i class="fa fa-chevron-down"></i>
                        </button>
                    </div>
                    <h3 class="panel-title">Controles</h3>
                </div>
                <div id="panel_controles" class="collapse in">
                    <div class="panel-body">
                        <div class="row" id="">

                        </div>
                        <a href="{{ url('/semestre/create') }}"
                           class="btn btn-mint btn-labeled fa fa-plus">
                            Agregar
                        </a>
                        <button class="btn btn-danger btn-labeled fa fa-trash" id="delete_items"
                                type="button">
                            Eliminar
                        </button>
                        <button class="btn btn-info btn-labeled fa fa-refresh" id="delete_items"
                                type="button">
                            Actualizar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <button class="btn btn-default" data-target="#panel_agregar" data-toggle="collapse">
                            <i class="fa fa-chevron-down"></i>
                        </button>
                    </div>
                    <h3 class="panel-title">Agregado rápido</h3>
                </div>
                <div id="panel_agregar" class="collapse in">
                    <div class="panel-body">
                        {!! Form::open(['url' => '/semestre', 'class' => 'form-horizontal']) !!}
                        <div class="row">
                                        <div class="form-group {{ $errors->has('Semestre') ? 'has-error' : ''}}">
                <div class="col-md-12">
                    {!! Form::label('Semestre', 'Semestre', ['class' => 'control-label']) !!}
                    {!! Form::text('Semestre', null, ['class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('Semestre', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="form-group {{ $errors->has('Descripcion') ? 'has-error' : ''}}">
                <div class="col-md-12">
                    {!! Form::label('Descripcion', 'Descripcion', ['class' => 'control-label']) !!}
                    {!! Form::text('Descripcion', null, ['class' => 'form-control']) !!}
                    {!! $errors->first('Descripcion', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="form-group {{ $errors->has('Activo') ? 'has-error' : ''}}">
                <div class="col-md-12">
                    {!! Form::label('Activo', 'Activo', ['class' => 'control-label']) !!}
                                <div class="radio">
                {!! Form::radio('Activo', '1', null ,['class' => 'magic-radio', 'id' => 'Activo_1']) !!} <label for="Activo_1">Sí</label>
                 {!! Form::radio('Activo', '0',true, ['class' => 'magic-radio', 'id' => 'Activo_0']) !!} <label for="Activo_0">No</label>
            </div>
                    {!! $errors->first('Activo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>

                        </div>
                        <div class="row">
                            {!! Form::button('Guardar', ['class' => 'btn btn-primary btn-labeled fa fa-save', 'type' => 'submit']) !!}
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8 col-md-pull-4">
        <div class="panel panel-primary" id="app">
            <div class="panel-body">
                <input type="hidden" id="semestre" value="{{$semestre}}">

                <div class="table-responsive">
                    <table class="table table-hover table-condensed" id="table_semestre"
                           style="width: 100%">
                        <thead>
                        <tr>
                            <th></th>
                            <th>N°</th><th> Semestre </th><th> Descripcion </th><th> Activo </th>
                            <th width="10%">Control</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(key, item) in semestre">
                            <td class="pad-no">@{{ key + 1 }}</td>
                            <td class="pad-no">@{{ item?(item.Semestre.length>30?item.Semestre.substring(0,30)+"...":item.Semestre):"No encontrado" }}</td><td class="pad-no">@{{ item?(item.Descripcion.length>30?item.Descripcion.substring(0,30)+"...":item.Descripcion):"No encontrado" }}</td><td class="pad-no">@{{ item?(item.Activo.length>30?item.Activo.substring(0,30)+"...":item.Activo):"No encontrado" }}</td>
                            <td class="pad-no">
                                <div class="btn-toolbar">
                                    <div class="btn-group" role="group" style="position: inherit">
                                        <a href="semestre/@{{item.Semestre}}"
                                           class="btn btn-default btn-hover-success btn-xs btn-icon fa fa-eye"
                                           title="Ver semestre"></a>
                                        <a href="semestre/@{{item.Semestre}}/edit"
                                           class="btn btn-default btn-hover-primary btn-xs btn-icon fa fa-edit"
                                           title="Modificar semestre"></a>
                                        <button class="btn btn-default btn-hover-danger btn-xs btn-icon fa fa-trash"
                                                title="Eliminar semestre"
                                                v-on:click="deleteItem(item)">
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('js')
    <script>
        $(document).ready(function () {
            var table = $('#table_semestre').DataTable({
                select: {
                    style:    'os',
                    selector: 'td:first-child'
                },
                rowId: 'Semestre',
                data: JSON.parse($("#semestre").val()),
                columns: [
                    {
                        data: null,
                        defaultContent: "",
                        orderable: false,
                        className: 'select-checkbox'
                    },
                    {
                        data: null,
                        render: function (data, type, full, meta) {
                            return (meta.row + 1);
                        },
                        className: 'text-center'
                    },
                    {"required":true,"data":"Semestre"},{"required":false,"data":"Descripcion"},{"required":false,"data":"Activo"},
                    {
                        data: null,
                        className: 'text-center',
                        render: function (data, type, full, meta) {
                            return '<div class="btn-group" role="group" style="position: inherit"> ' +
                                    '<a href="semestre/'+data.Semestre+'" class="btn btn-default btn-hover-success btn-xs btn-icon fa fa-eye" ' +
                                    'title="Ver semestre"></a> <a href="semestre//edit" ' +
                                    'class="btn btn-default btn-hover-primary btn-xs btn-icon fa fa-edit" title="Modificar semestre"></a> ';
                        }
                    }
                ]
            });


            $('#demo-dt-delete tbody').on('click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            $('#delete_items').click(function () {
                swal({
                    title: "¿Seguro que desea eliminar los elementos seleccionados?",
                    text: "Esta operación no puede ser revertida",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Sí, eliminar",
                    cancelButtonText: "Cancelar",
                    closeOnConfirm: false
                }, function () {
                    $.ajax({
                        url: "",
                        method: 'DELETE',
                        dataType: 'json',
                        data: {
                            items: table.rows({selected: true}).ids().toArray()
                        }
                    }).success(function() {
                        swal("Eliminado", "Operación completada", "success");
                        table.rows({selected: true}).remove().draw(false);
                    }).error(function (response) {
                        swal("Error", response.responseJSON.message, "error");
                    });
                });

            });

        });
    </script>

@endsection

