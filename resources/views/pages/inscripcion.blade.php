<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta id="token" name="token" value="{{csrf_token()}}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','SIGA Unasam')</title>
    {{--CSS--}}
    <link href="{{elixir('css/main.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <style>
        .img-unasam {
            background-image: url('/images/portada.jpg');
        }
    </style>
</head>
<body class="nifty-ready">
<div id="container" class="cls-container">
    {{--Imagen de fondo--}}
    <div id="bg-overlay" class="bg-img img-unasam"></div>
    {{--Cabecera--}}
    <div class="cls-header">
        <div class="cls-brand">
            <a class="box-inline" href="#">
                <img alt="Nifty Admin" src='{{asset("images/logo.png")}}' class="brand-icon">
                <span class="brand-title">Fortalecimiento multidisciplinario de capacidades para la Sociedad de la Información y del Conocimiento en la Región Ancash</span>
            </a>
        </div>
    </div>
    <div class="cls-content" id="app" style="padding-top: 20px;">


        <div class="cls-content-lg panel">
            <div class="panel-body" style="padding-top: 5px">
                <h4 class="text-bold">Formulario de inscripción</h4>
                <hr>
                <form action="{{route('inscripcion.store')}}" method="POST" v-ajax>
                    <div class="row">
                        <div class="col-sm-8">
                            <div class="form-group">
                                <label for="institucion" class="control-label">Institución:  <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="institucion" name="institucion"
                                       v-model="institucion" placeholder="Institución">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="numero" class="control-label">Número:  <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="numero" name="numero" v-model="numero"
                                       placeholder="Número">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <h5>Autoridades
                                <button v-on:click="addAutoridad()"
                                        type="button" class="btn btn-success btn-xs btn-labeled fa fa-plus pull-right">
                                    Agregar
                                </button>
                            </h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>Apellidos y nombres</th>
                                    <th>Cargo</th>
                                    <th>Correo</th>
                                    <th width="10%">Control</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="autoridad in autoridades">
                                    <td style="padding-bottom: 1px; padding-top: 1px">@{{ autoridad.nombre }}</td>
                                    <td style="padding-bottom: 1px; padding-top: 1px">@{{ autoridad.cargo }}</td>
                                    <td style="padding-bottom: 1px; padding-top: 1px">@{{ autoridad.correo }}</td>
                                    <td style="padding-bottom: 1px; padding-top: 1px">
                                        <button data-title="Eliminar" v-on:click="remove(autoridad, autoridades)"
                                                class="pad-no add-tooltip btn btn-icon btn-danger btn-xs fa fa-remove"></button>
                                        <button data-title="Ver"
                                                class="pad-no add-tooltip btn btn-icon btn-info btn-xs fa fa-edit"></button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <h5>Equipo de gestión
                                <button v-on:click="addEquipo()"
                                        type="button" class="btn btn-success btn-xs btn-labeled fa fa-plus pull-right">
                                    Agregar
                                </button>
                            </h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>Apellidos y nombres</th>
                                    <th>Cargo</th>
                                    <th>Correo</th>
                                    <th width="10%">Control</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="equipo in equipos">
                                    <td style="padding-bottom: 1px; padding-top: 1px">@{{ equipo.nombre }}</td>
                                    <td style="padding-bottom: 1px; padding-top: 1px">@{{ equipo.cargo }}</td>
                                    <td style="padding-bottom: 1px; padding-top: 1px">@{{ equipo.correo }}</td>
                                    <td style="padding-bottom: 1px; padding-top: 1px">
                                        <button data-title="Eliminar" v-on:click="remove(equipo, equipos)"
                                                class="pad-no add-tooltip btn btn-icon btn-danger btn-xs fa fa-remove"></button>
                                        <button data-title="Ver"
                                                class="pad-no add-tooltip btn btn-icon btn-info btn-xs fa fa-edit"></button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <button class="btn btn-primary btn-lg btn-block" type="submit" v-if="autoridades.length > 0">
                        <i class="fa fa-save fa-fw"></i> Inscribirme
                    </button>
                    <p v-else class="text-danger text-bold">Necesita agregar al menos una autoridad para poder inscribirse</p>
                </form>
            </div>
        </div>
        <br>
        <br>
        <img alt="Nifty Admin" style="height: 175px" src='{{asset("images/logo_telecentro.png")}}'>
    </div>
</div>
{{--JS--}}
<script src="{{elixir('js/main.js')}}"></script>
<script src="{{asset('js/plugins/bootbox.js')}}"></script>
<script>
    new Vue({
        el: '#app',
        data: {
            institucion: '',
            numero: '',
            autoridades: [],
            equipos: []
        },
        methods: {
            submit: function () {
            },
            reset: function () {
                this.notify('success', 'Completado', 'Su inscripción fue guardada');
               window.location = '/gracias';
            },
            error: function () {
            },
            remove: function (item, array) {
                array.$remove(item);
            },
            add: function (item, array) {
                array.push({
                    nombre: item.nombre,
                    cargo: item.cargo,
                    correo: item.correo,
                    celular: item.celular,
                    numero: item.numero,
                    anexo: item.anexo,
                    tipo: item.tipo
                });
            },
            addAutoridad: function () {
                var self = this;
                bootbox.dialog({
                            title: "Agregar autoridad",
                            size: 'large',
                            message: '<div class="row">  ' +
                            '<div class="col-md-8">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Apellidos y nombres:  <span class="text-danger">*</span></label>' +
                            '<input id="nombre" type="text" placeholder="Nombres" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Cargo:  <span class="text-danger">*</span></label>' +
                            '<input id="cargo" type="text" placeholder="Cargo" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="row">  ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Celular:  <span class="text-danger">*</span></label>' +
                            '<input id="celular" type="text" placeholder="Celular" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Correo:  <span class="text-danger">*</span></label>' +
                            '<input id="correo" type="text" placeholder="Correo" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Número institución: </label>' +
                            '<input id="num" type="text" placeholder="Número institución" class="form-control"> ' +
                            '<span class="help-block">Su número de contacto dentro de su institución</span> </div> ' +
                            '</div> ' +
                            '</div> ' +
                            '</div> ',
                            buttons: {
                                success: {
                                    label: "Guardar",
                                    className: "btn-success",
                                    callback: function () {
                                        var nombre = $('#nombre').val();
                                        var cargo = $('#cargo').val();
                                        var celular = $('#celular').val();
                                        var correo = $('#correo').val();
                                        var numero = $('#num').val();
                                        var anexo = $('#anexo').val();
                                        self.add({
                                            nombre: nombre,
                                            cargo: cargo,
                                            celular: celular,
                                            correo: correo,
                                            numero: numero,
                                            anexo: anexo,
                                            tipo: 'Autoridad'
                                        }, self.autoridades);
                                    }
                                }
                            }
                        }
                );
            },
            addEquipo: function () {
                var self = this;
                bootbox.dialog({
                            title: "Agregar un miembro del equipo de gestión",
                            size: 'large',
                            message: '<div class="row">  ' +
                            '<div class="col-md-8">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Apellidos y nombres:  <span class="text-danger">*</span></label>' +
                            '<input id="nombre" type="text" placeholder="Nombres" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Cargo:  <span class="text-danger">*</span></label>' +
                            '<input id="cargo" type="text" placeholder="Cargo" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="row">  ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Celular:  <span class="text-danger">*</span></label>' +
                            '<input id="celular" type="text" placeholder="Celular" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Correo:  <span class="text-danger">*</span></label>' +
                            '<input id="correo" type="text" placeholder="Correo" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="numero">Número institución: </label>' +
                            '<input id="num" type="text" placeholder="Número institución" class="form-control"> ' +
                            '<span class="help-block">Su número de contacto dentro de su institución</span> </div> ' +
                            '</div> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="row">  ' +
                            '<div class="col-md-6">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Anexo: </label>' +
                            '<input id="anexo" type="text" placeholder="Anexo" class="form-control"> ' +
                            '<span class="help-block">Su anexo de contacto dentro de su institución</span> </div> ' +
                            '</div> ' +
                            '</div> ' +
                            '</div> ',
                            buttons: {
                                success: {
                                    label: "Guardar",
                                    className: "btn-success",
                                    callback: function () {
                                        var nombre = $('#nombre').val();
                                        var cargo = $('#cargo').val();
                                        var celular = $('#celular').val();
                                        var correo = $('#correo').val();
                                        var numero = $('#num').val();
                                        var anexo = $('#anexo').val();
                                        self.add({
                                            nombre: nombre,
                                            cargo: cargo,
                                            celular: celular,
                                            correo: correo,
                                            numero: numero,
                                            anexo: anexo,
                                            tipo: 'Equipo'
                                        }, self.equipos);
                                    }
                                }
                            }
                        }
                );
            }
        }
    });
</script>
</body>
</html>