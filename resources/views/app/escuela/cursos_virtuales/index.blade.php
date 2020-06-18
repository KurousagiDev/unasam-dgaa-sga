@extends('layout.principal')
@section('pagetitle', 'Cursos virtuales - ' . $escuela->nombre . ' - Currícula ' . $curricula->Curricula)
@section('title')
    <h1 class="page-header text-overflow">Cursos virtuales</h1>
@endsection
@section('breadcrumb')
    <li>{{$escuela->nombre}}</li>
    <li class="active">{{$curricula->Curricula}}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Lista de cursos</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-4">
                        <h5 class="text-thin">Escuela</h5>
                        <select class="form-control" name="escuela_id" id="escuela_id" v-model="escuela_id">
                            @foreach($escuelas as $e)
                                <option value="{{$e->id}}">{{$e->nombre}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <h5 class="text-thin">Currícula</h5>
                        <select class="form-control" name="curricula" id="curricula"
                                v-model="curricula_id">
                            @foreach($curriculas as $c)
                                <option value="{{$c->Curricula}}">{{$c->Curricula}}{{$c->Vigente?' - Vigente':''}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <h5>&nbsp;</h5>
                        <a :href="'/escuela/'+escuela_id+'/virtuales?curricula='+curricula_id"
                           class="btn btn-default">Seleccionar
                        </a>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <h4>Proyecto de Directiva en tiempo de COVID-19 - Abril 2020</h4>
                            <p>
                                5.2.2. Bajo el criterio de adaptabilidad se ha considerado el uso del Sistema Virtual de
                                Aprendizaje (SVA) para el desarrollo de las asignaturas que cumplan los siguientes
                                requisitos:
                            </p>
                            <ol>
                                <li>
                                    Que sea de naturaleza teórica o teórica - práctica, pero que en dicha práctica pueda utilizarse
                                    técnicas, estrategias o recursos pedagógicos impartidos desde el entorno virtual con el que cuenta
                                    la universidad. Entre algunos de ellos: documentos digitales, videos, audios; capacidad para
                                    elaborar cuestionarios, encuestas; servicios de interactividad como: chat, mensajería entre otras
                                </li>
                                <li>
                                    Que no presenten las siguientes restricciones:
                                    <ul>
                                        <li>
                                            b.1 Que las asignaturas requieran del uso obligatorio, exclusivo e insustituible de ambientes o
                                            laboratorios especializados.</li>
                                        <li>
                                            b.2 Que las asignaturas requieran obligatoriamente el trabajo o salida al campo para el logro de
                                            capacidades propuesto en la asignatura.</li>
                                    </ul>
                                </li>
                            </ol>
                            <h4>
                                RESOLUCIÓN DEL CONSEJO DIREVTICO N° 039-2020-SUNEDU-CD
                            </h4>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="text-thin">Sílabos</h4>
                    </div>
                    <div class="col-md-4 text-right">
                        <button class="btn btn-default" @click="iniciarTabla">Opciones de exportación</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-condensed" id="tabla_silabos" style="font-size: 11px">
                            <thead>
                            <tr>
                                <th>N</th>
                                <th>Código</th>
                                <th>Cur.</th>
                                <th>Curso</th>
                                <th>Ciclo</th>
                                <th>Créd.</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <!--th>Formato</th-->
                                <!--th>Departamento</th-->
                                <th>¿Se puede dictar de manera virtual?</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in cursos">
                                <td>@{{ curso.n}}</td>
                                <td>@{{ curso.codigo}}</td>
                                <td>@{{ curso.curricula}}</td>
                                <td>@{{ curso.nombre}}</td>
                                <td>@{{ curso.ciclo.romano}}</td>
                                <td>@{{ curso.numero_creditos}}</td>
                                <td>@{{ curso.tipo}}</td>
                                <td class="text-center">
                                    <div v-if="curso.virtual" class="label label-success text-uppercase">
                                        Virtual
                                    </div>
                                    <div v-else class="label label-danger">Presencial</div>
                                </td>
                                <!--td>
                                    <select type="text" class="form-control" id="justificacion" name="justificacion"
                                            v-model="curso.formato">
                                        <option>Word</option>
                                        <option>Power Point</option>
                                        <option>Pdf</option>
                                        <option>Audio asíncrono</option>
                                        <option>Video de clase (streaming)</option>
                                        <option>Podcast</option>
                                        <option>Otro</option>
                                    </select>
                                </td-->
                                <!--td>@{{ curso.>departamento->nombre}}</td-->
                                <td class="text-center">
                                    <button v-if="!curso.virtual"
                                            class="btn btn-bordered-info btn-xs btn-labeled fa fa-check"
                                            @click="marcar(curso)">
                                        Marcar como VIRTUAL
                                    </button>
                                    <button v-else class="btn btn-bordered-danger btn-xs btn-labeled fa fa-remove"
                                            @click="quitar(curso)">Quitar marca
                                    </button>
                                </td>
                                <!--td v-if="curso.formato.length == ''">Seleccione formato</td-->
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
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
                    this.$http.get('/api/escuela/' + this.escuela_id + '/virtuales/' + this.curricula_id).then(function (response) {
                        this.cursos = response.data.cursos;
                    });
                },
                marcar(curso) {
                    this.$http.post('/api/escuela/' + this.escuela_id + '/virtuales', {
                        curso_id: curso.id,
                        formato: curso.formato
                    }).then(function (response) {
                        curso.virtual = true;
                    }).error(function (response) {
                        swal('Error', response.data ? response.data.mensaje : 'Proceso de requerimientos terminado', 'error');
                    });
                },
                quitar(curso) {
                    this.$http.delete('/api/escuela/' + this.escuela_id + '/virtuales/' + curso.id).then(function (response) {
                        curso.virtual = false;
                    });
                },
                iniciarTabla() {
                    //("#tabla_silabos").DataTable();
                }
            }
        });
    </script>
@endsection