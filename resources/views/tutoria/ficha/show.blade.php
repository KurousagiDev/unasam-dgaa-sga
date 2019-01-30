@extends('print.layout')
@section('title', 'Ficha')
@section('content')
    <div class="panel panel-bordered-primary" id="app" data-target="#app">
        <div class="panel-body">
            <div class="row">
                <div class="col-xs-4">
                    <img src="{{ public_path() .'/images/escudo_peru.png'}}"
                         style="float: left;"
                         width="90px" height="90px" alt="Unasam">
                </div>
                <div class="col-xs-4">
                    <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                         style="float: left;"
                         width="350px" height="90px" alt="Unasam">
                </div>

            </div>
            <div class="row">
                <div class="col-md-4 col-md-offset-4 text-center">
                    <h4>ANEXO N° 01</h4>
                </div>
                <div class="col-md-4 col-md-offset-4 text-center">
                    <h5>FICHA DE PERFIL DE ESTUDIANTE</h5>
                </div>
            </div>
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">I. Datos generales</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._datos_generales')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">II. Datos personales</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._datos_personales')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">III. ¿Cómo apoya tu familia tu rol como universitario?</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._apoyo_familiar')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">IV. Hábitos de estudio</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._habitos_estudio')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">V. ¿Cuál es la razón mas importante por la que quieres estudiar?</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._razones_estudio')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">VI. ¿Qué cosas afectan tu aprendizaje?</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._riesgos_aprendizaje')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">VII. Principales pasatiempos</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._pasatiempos')
        </div>
        <div class="panel-heading">
            <h3 class="panel-title">VIII. Desarrollo personal</h3>
        </div>
        <div class="panel-body">
            @include('tutoria.ficha._show._desarrollo_personal')
        </div>
    </div>
@endsection
@section('js')
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                ruta_alumno_show: '',
                alumno: {
                    NombreCompleto: '',
                    ModalidadIngreso: 'A',
                    FechaNacimiento: '',
                    Direccion: '',
                    Telefono: '',
                    Celular: '',
                    Email: '',
                    Varon: 0,
                    escuela: {
                        facultad: {}
                    }
                },
                ficha: {
                    alumno_id: '',
                    tutor_id: 'EFC432',
                    semestre: '2018-2',
                    persona_contacto: '',
                    telefono_contacto: '',
                    hermanos: 0,
                    lugar_nacimiento: '',
                    observaciones: '',
                    familiares: [{
                        nombre_familiar: 'Padre',
                        nivel_instruccion_id: 1,
                        telefono: '',
                        idiomas: [],
                        vivo: 1
                    }],
                    apoyos_familiares: [],
                    habitos_estudio: [],
                    razones_estudio: [],
                    riesgos_aprendizaje: [],
                    pasatiempos: [],
                    desarrollos_personales: []
                }
            },
            ready: function () {
                $("#app").niftyOverlay();
                this.obtenerDatos();
            },
            created: function () {
                this.ruta_alumno_show = $("#ruta_alumno_show").val();
            },
            methods: {
                obtenerDatos: function () {
                    $("#app").niftyOverlay('show');
                    this.$http.get(this.ruta_alumno_show).then(function (response) {
                        $("#app").niftyOverlay('hide');
                        this.alumno = response.data.alumno;
                    }).catch(function () {
                        $("#app").niftyOverlay('hide');
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                },
                agregarFamiliar: function () {
                    this.ficha.familiares.push({
                        nombre_familiar: '',
                        nivel_instruccion_id: 1,
                        telefono: '',
                        idiomas: [],
                        vivo: 1
                    });
                },
                guardarFicha: function () {
                    if (!$('#form_1')[0].checkValidity()) {
                        $('<input type="submit">').hide().appendTo('#form_1').click().remove();
                        return;
                    }

                    $("#app").niftyOverlay('show');
                    this.$http.post(this.ruta_alumno_show + '/ficha', this.$data).then(function () {
                        $("#app").niftyOverlay('hide');
                        swal('Completado', 'Ficha guardada', 'success');
                    }).catch(function () {
                        $("#app").niftyOverlay('hide');
                        swal('Error', 'No se pudo guardar', 'error');
                    });
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        .control-label {
            font-weight: bold;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">

@endsection