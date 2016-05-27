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
                <h2 class="text-bold">¡Gracias por su inscripción!</h2>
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
            reset: function (response) {
                this.notify('success', 'Completado', response.data.message);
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
                            '<label class="control-label" for="name">Apellidos y nombres: </label>' +
                            '<input id="nombre" type="text" placeholder="Nombres" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Cargo: </label>' +
                            '<input id="cargo" type="text" placeholder="Cargo" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="row">  ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Celular: </label>' +
                            '<input id="celular" type="text" placeholder="Celular" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Correo: </label>' +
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
                            '<label class="control-label" for="name">Apellidos y nombres: </label>' +
                            '<input id="nombre" type="text" placeholder="Nombres" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Cargo: </label>' +
                            '<input id="cargo" type="text" placeholder="Cargo" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="row">  ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Celular: </label>' +
                            '<input id="celular" type="text" placeholder="Celular" class="form-control"> ' +
                            '</div> ' +
                            '</div> ' +
                            '<div class="col-md-4">' +
                            '<div class="form-group"> ' +
                            '<label class="control-label" for="name">Correo: </label>' +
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