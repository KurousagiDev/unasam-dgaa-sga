@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Validación de sílabos</h1>
@endsection
@section('breadcrumb')
    <li>{{$escuela->nombre}}</li>
    <li>{{$silabo->curso_programado->Semestre}}</li>
    <li class="active">{{$silabo->curso_programado->datoscurso->Nombre}}</li>
@endsection
@section('content')
    <div class="row" id="app" data-target="#app">
        <input type="hidden" id="ruta_update"
               value="{{route('escuela.validacion_silabo.update', [$escuela->escuela_id, $silabo->id])}}">
        <input type="hidden" id="silabo_validado" value="{{$silabo->validado}}">
        <div class="col-md-9">
            @include('app.escuela.silabo.validacion.edit._panel_ver_silabo')
        </div>
        <div class="col-md-3">
            @include('app.escuela.silabo.validacion.edit._panel_validacion')
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                validado: false
            },
            ready: function () {
                $("#app").niftyOverlay();
                this.validado = !!$("#silabo_validado").val();
            },
            methods: {
                validar: function (valido) {
                    let ruta = $("#ruta_update").val();
                    let self = this;

                    let titulo = valido ? '¿Validar sílabo?' : '¿Quitar validación?';
                    let subtitulo = valido ? '¿Está seguro de que desea validar este sílabo? El docente podrá socializar el sílabo una vez que esté validado.' : '';
                    swal({
                            title: titulo, text: subtitulo, type: "warning", showCancelButton: true, closeOnConfirm: false,
                            cancelButtonText: 'Cancelar', confirmButtonText: 'Sí', showLoaderOnConfirm: true
                        }, function () {
                            self.$http.patch(ruta).then(function (response) {
                                swal('Correcto', 'Sílabo validado', 'success');
                                self.validado = response.data.validado;
                            }).catch(function (response) {
                                swal('Error', response.data.message, 'error');
                            });
                        }
                    );
                }
            }
        });
    </script>
@endsection