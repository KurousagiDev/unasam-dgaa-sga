@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">{{$alumno->NombreCompleto}}</h1>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Modificar mi perfil</h3>
                </div>
                <div class="panel-body">
                    <form action="{{route('alumno.update',$alumno)}}" method="POST" v-ajax complete="Datos modificados">
                        {{method_field('PATCH')}}
                        <div class="row">
                            <div class="col-md-4">
                                <label for="Dni" class="control-label">Dni <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Dni" v-model="Dni" placeholder="Dni"
                                       value="{{$alumno->Dni}}" required maxlength="8">
                            </div>
                            <div class="col-md-4">
                                <label for="Email" class="control-label">Correo personal <span
                                            class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="Email" v-model="Email" placeholder="Email"
                                       value="{{$alumno->Email}}">
                            </div>
                            <div class="col-md-4">
                                <label for="Email" class="control-label">Correo institucional <span
                                            class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="correo_institucional" v-model="correo_institucional" placeholder="correo_institucional"
                                       value="{{$alumno->correo_institucional}}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <label for="Direccion" class="control-label">Dirección <span
                                            class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Direccion" v-model="Direccion"
                                       placeholder="Dirección" value="{{$alumno->Direccion}}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="Telefono" class="control-label">Teléfono <span
                                            class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="Telefono" v-model="Telefono"
                                       placeholder="Teléfono" value="{{$alumno->Telefono}}">
                            </div>
                            <div class="col-md-4">
                                <label for="Celular" class="control-label">Celular</label>
                                <input type="number" class="form-control" id="Celular" v-model="Celular"
                                       placeholder="Celular"
                                       value="{{$alumno->Celular}}">
                            </div>
                            <div class="col-md-4">
                                <label for="sexo" class="control-label">Sexo</label>
                                <select class="form-control" id="Varon" name="Varon" v-model="Varon">
                                    <option value="1" {{$alumno->Varon=='1'?'selected':''}}>Masculino</option>
                                    <option value="0" {{$alumno->Varon=='0'?'selected':''}}>Femenino</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="FechaNacimiento" class="control-label">Fecha de nacimiento: <span
                                            class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="FechaNacimiento" v-model="FechaNacimiento"
                                       placeholder="Fecha de nacimiento"
                                       value="{{\Carbon\Carbon::parse($alumno->FechaNacimiento)->toDateString()}}">
                            </div>
                            <div class="col-md-3">
                                <label for="PaginaWeb" class="control-label">Pagina Web</label>
                                <input type="text" class="form-control" id="PaginaWeb" v-model="PaginaWeb"
                                       placeholder="Pagina Web" value="{{$alumno->PaginaWeb}}">
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="ubigeo" class="control-label">Ubigeo</label>
                                    <input type="text" class="form-control" id="ubigeo" name="Ubigeo" v-model="Ubigeo"
                                           value="{{$alumno->Ubigeo}}"
                                           placeholder="Ubigeo">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-md-offset-6">
                                <label class="control-label">&nbsp;</label><br>
                                <button class="btn btn-primary btn-labeled fa fa-save pull-right"
                                        id="btn_guardar" data-target="#app" data-toggle="panel-overlay">Guardar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Subir mi DNI digitalizado</h3>
                </div>
                <div class="panel-body">
                    <form id="dni-dropzone" action="{{route('alumno.dni.store', $alumno)}}"
                          class="dropzone dz-clickable">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">

                        <div class="dz-default dz-message">
                            <div class="dz-icon">
                                <i class="ti-cloud-up icon-5x"></i>
                            </div>
                            <div>
                                <span class="dz-text">Arrastra los archivos para subir</span>

                                <p class="text-sm text-muted">o haz click para seleccionarlos manualmente</p>
                            </div>
                        </div>

                    </form>
                </div>
                <div class="panel-footer">
                    <form action="{{route('alumno.dni.destroy', [$alumno,'1'])}}" method="POST" id="delete_fotos">
                        {{csrf_field()}}
                        {{method_field('DELETE')}}
                        <button type="submit" id="btn_submit" class="btn btn-labeled btn-danger fa fa-remove">Eliminar
                            imagenes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
    <link rel="stylesheet" href="{{asset('css/plugins/dropzone.css')}}">
    <style>
        .breadcrumb {
            padding: 0;
            margin: 0;
        }</style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/bootstrap-datepicker.js')}}"></script>
    <script src="{{asset('js/plugins/dropzone.js')}}"></script>

    <script>
        new Vue({
            el: '#app',
            data: {
                visible: true,
                Dni: '',
                Direccion: '',
                Telefono: '',
                Celular: '',
                FechaNacimiento: '',
                Email: '',
                correo_institucional: '',
                PaginaWeb: '',
                dropzone: ''
            },
            ready: function () {
                var self = this;
                $(function () {
                    $.ajaxSetup({
                        headers: {'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')}
                    });
                });

                $('#btn_guardar').niftyOverlay({
                    title: 'Guardando...',
                    desc: 'Por favor espere un momento.'
                });
                $('#btn_guardar').niftyOverlay('hide');
                Dropzone.options.dniDropzone = {
                    autoProcessQueue: true,
                    addRemoveLinks: false,
                    headers: {
                        'X-CSRF-Token': $('input[name="_token"]').val()
                    },
                    // The setting up of the dropzone
                    init: function () {
                        var myDropzone = this;
                                @foreach($alumno->dnis as $dni)
                        var mockFile{{$dni->id}}  = {name: "{{$dni->slug}}", size: 12345};
                        myDropzone.emit("addedfile", mockFile{{$dni->id}});
                        myDropzone.emit("thumbnail", mockFile{{$dni->id}}, '/res/dnis/{{$dni->slug}}');
                        myDropzone.createThumbnailFromUrl(mockFile{{$dni->id}}, '/res/dnis/{{$dni->slug}}');
                        @endforeach
                    },
                }

            },
            methods: {
                submit: function () {
                    $('#btn_guardar').niftyOverlay('show');
                    return true;
                }, error: function () {
                    $('#btn_guardar').niftyOverlay('hide');
                }, reset: function () {
                    $('#btn_guardar').niftyOverlay('hide');
                }
            }
        });


        @if (Session::has('error'))

        /* $(document).ready(function () {
         swal('Atención', '{{Session::get('error')}}', 'warning');
         });*/
        @endif
         @if ($alumno->dnis()->count() <1)
             $(document).ready(function () {
            swal('Atención', 'Debes subir una imagen de tu DNI y actualizar tus datos para poder continuar', 'warning');
        });

        @endif
         @if ($alumno->dnis()->count() > 0)

 @if ($alumno->dnis()->first()->revisado && !$alumno->dnis()->first()->validado)
           $(document).ready(function () {
            swal('Atención', 'La imagen de DNI que subiste no es válida, por favor sube una imagen clara y legible de tu DNI (Ambas caras) y espera a que sea validada.', 'error');
        });
        @endif
        @endif
        $("#btn_submit").on('click', function (e) {
            e.preventDefault();

            swal({
                    title: "Eliminar imágenes",
                    text: "Esto eliminará las imágenes que subiste. Esta operación no es reversible",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Sí, eliminar",
                    cancelButtonText: "No",
                    closeOnConfirm: true,
                    closeOnCancel: false
                },
                function (isConfirm) {
                    if (isConfirm) {
                        $("#delete_fotos").submit();
                    } else {
                        swal("Cancelado", "Tus fotos están a salvo!", "error");
                    }
                });

            return false;
        });
        $('#alumno_edit').attr('class', 'active');
        $(document).ready(function () {
            $(function () {
                var dtToday = new Date();

                var month = dtToday.getMonth() + 1;
                var day = dtToday.getDate();
                var year = dtToday.getFullYear();

                if (month < 10)
                    month = '0' + month.toString();
                if (day < 10)
                    day = '0' + day.toString();

                var maxDate = year + '-' + month + '-' + day;
                $('#FechaNacimiento').attr('max', maxDate);
            });
        });
    </script>
@endsection
