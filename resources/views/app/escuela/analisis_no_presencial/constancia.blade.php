@extends('layout.principal')
@section('pagetitle', 'Constancia de la adaptación de la educación NO presencial - ' . $escuela->nombre . ' - Currícula ' . $curricula->Curricula)
@section('title')
    <h1 class="page-header text-overflow">Constancia de la adaptación de la educación NO presencial con carácter excepcional de las asignaturas</h1>
@endsection
@section('breadcrumb')
    <li>{{$escuela->nombre}}</li>
    <li class="active">{{$curricula->Curricula}}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-6">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Subir constancia de análisis de la adaptación de la educación NO presencial</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h4>Archivo</h4>
                        </div>
                        <div class="col-md-12">
                            <form id="dni-dropzone" action="/escuela/{{$escuela->id}}/constancia_no_presencial"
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
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
          <div class="panel panel-bordered-primary">
               <div class="panel-heading">
                    <h3 class="panel-title"></h3>
               </div>
               <div class="panel-body">
                   <object id="silabo-container"
                           data="/res/constancias_no_presenciales/constancia{{$escuela->id}}.pdf"
                           type="application/pdf"
                           width="100%"
                           height="600px">
                   </object>
               </div>
          </div>
        </div>
    </div>

@endsection
@section('css')
    <style>
        td, th {
            vertical-align: middle !important;
        }

        input.labelauty + label {
            display: inline-block !important;
            margin-bottom: 0 !important;
            padding: 5px !important;
        }

    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/dropzone.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/dropzone.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                escuela_id: '{{$escuela->id}}',
                curricula_id: '{{$curricula->Curricula}}',
                cursos: []
            },
            ready: function () {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos() {
                    this.$http.get('/api/escuela/' + this.escuela_id + '/analisis_no_presencial/' + this.curricula_id).then(function (response) {
                        this.cursos = response.data.cursos;
                        setTimeout(function () {
                            $(".labelauty2").labelauty();
                        }, 100);
                    });
                },
                guardar() {
                    let self = this;
                    this.$http.post('/api/escuela/' + this.escuela_id + '/analisis_no_presencial', {
                        cursos: self.cursos
                    }).then(function (response) {
                        this.obtenerDatos();
                        swal('Guardado', 'Cambios registrados', 'success');
                    });
                },
                iniciarTabla() {
                    $("#tabla_silabos").DataTable();
                }
            }
        });
    </script>
@endsection