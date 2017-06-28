@extends('layout.principal')
@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="panel">
                <div class="panel-body">
                    Horarios
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Agregar horario</h3>
                </div>
                <div class="panel-body">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="horario_id" class="control-label">Horario</label>
                            <select class="form-control" id="horario_id" v-model="horario_id">
                                @foreach($horarios as $horario)
                                    <option value="{{$horario->Horario}}">{{$horario->HoraInicio}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="Curso" class="control-label">Curso: </label>
                            <input type="text" class="form-control" id="Curso" v-model="Curso"
                                   placeholder="Curso">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="trabajador_id" class="control-label">Docente</label>
                            <select class="form-control" id="trabajador_id" v-model="trabajador_id">
                                @foreach($docentes as $docente)
                                    <option value="{{$docente->Trabajador}}">{{utf8_encode($docente->NombreCompleto)}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <button type="button" class="btn btn-primary">Agregar</button>
                        </div>
                    </div>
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
                    style: 'os',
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
                    {"required": true, "data": "Semestre"}, {
                        "required": false,
                        "data": "Descripcion"
                    }, {"required": false, "data": "Activo"},
                    {
                        data: null,
                        className: 'text-center',
                        render: function (data, type, full, meta) {
                            return '<div class="btn-group" role="group" style="position: inherit"> ' +
                                    '<a href="semestre/' + data.Semestre + '" class="btn btn-default btn-hover-success btn-xs btn-icon fa fa-eye" ' +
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
                    }).success(function () {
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

