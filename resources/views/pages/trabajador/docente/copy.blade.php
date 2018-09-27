@extends('layout.principal')
@section('pagetitle', 'Ficha docente')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Ficha del docente</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="edit">
        <div class="panel-heading">
            <h3 class="panel-title">
                Ficha del docente
            </h3>
        </div>
        <div class="panel-body">
            <form action="{{route('docente.store', $docente)}}" method="POST" @submit.prevent="guardarFicha()">
                {{csrf_field()}}
                <input type="hidden" id="docente" value="{{$docente}}">
                <input type="hidden" id="grados" value="{{$docente->grados}}">
                <input type="hidden" id="idiomas" value="{{$docente->idiomas}}">
                @include('pages.trabajador.docente.datos_personales')
                @include('pages.trabajador.docente.informacion_unasam')
                @include('pages.trabajador.docente.grados_titulos')
                @include('pages.trabajador.docente.idiomas')
                <button type="submit" class="btn btn-primary btn-labeled fa fa-save">Guardar</button>
            </form>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
@endsection
@section('js')
    <script src="{{asset('js//plugins/bootstrap-datepicker.js')}}"></script>
    <script>

        new Vue({
            el: '#edit',
            ready: function () {
                $('#docente_fechanacimiento').datepicker();
                $('#informacion_fecha_ingreso').datepicker();
                $('#informacion_fecha_resolucion').datepicker();
                this.docente = JSON.parse($('#docente').val());
                this.grados = JSON.parse($('#grados').val());
                this.idiomas = JSON.parse($('#idiomas').val());
            },
            data: {
                docente: {
                    fecha_nacimiento: '',
                    celular: '',
                    telefono: '',
                    dedicacion: 'Tiempo completo',
                    categoria: 'Auxiliar',
                    nacionalidad: '',
                    email: '',
                    dni: '',
                    nombres: '',
                    apellido_materno: '',
                    apellido_paterno: '',
                    titulo_profesional: '',
                    bachiller: '',
                    fecha_ingreso_unasam: '',
                    num_resolucion_ingreso: '',
                    docencia_postgrado_maestria: false,
                    docencia_postgrado_doctorado: false,
                    docencia_pregrado: false,
                    fecha_resolucion_ingreso: '',
                    tiene_cargo_administrativo: false,
                    tiene_proyecto: false
                },
                grados: [],
                idiomas: [],
                nivel: ''
            },
            components: {grados},
            methods: {
                guardarFicha: function () {
                    this.$http.post('../docente', this.$data).then(function () {
                        swal('Completado', 'Guardado', 'success');
                    });
                },
                addIdioma: function () {
                    this.idiomas.push({});
                },
                reset: function () {
                    window.location = "./";
                },
                submit: function () {
                },
                error: function () {
                }
            }
        });
    </script>
@endsection