@extends('layout.principal')
@section('pagetitle', 'Alcances de la adaptación de la educación NO presencial - ' . $escuela->nombre . ' - Currícula ' . $curricula->Curricula)
@section('title')
    <h1 class="page-header text-overflow">Alcances de la adaptación de la educación NO presencial con carácter excepcional de las asignaturas (Art 7)</h1>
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
                    <div class="col-md-2 bord-rgt">
                        <h5>&nbsp;</h5>
                        <a :href="'/escuela/'+escuela_id+'/adaptacion_no_presencial?curricula='+curricula_id"
                           class="btn btn-default">Seleccionar
                        </a>
                    </div>
                    <div class="col-md-4 text-center">
                        <label>&nbsp;</label><br>
                        <button class="btn btn-primary btn-lg btn-labeled fa fa-save" @click="guardar">Guardar cambios
                        </button>
                    </div>
                </div>
                <hr>
                <!--div class="row">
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
                </div-->
                <hr>
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="text-thin">Sílabos</h4>
                    </div>
                    <div class="col-md-4 text-right">
                        <a class="btn btn-default btn-labeled fa fa-print" :href="'/escuela/'+escuela_id+'/adaptacion_no_presencial/'+curricula_id" target="_blank">Imprimir</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-condensed table-bordered" id="tabla_silabos" style="font-size: 11px">
                            <thead>
                            <tr class="bg-gray">
                                <th class="text-center" rowspan="3">N°</th>
                                <th class="text-center" rowspan="3" width="25%">
                                    7.1 Identifica las asignaturas de programas de pregrado
                                </th>
                                <th class="text-center" rowspan="3">
                                    Ciclo <br> Créd. <br> Tipo
                                </th>
                                <th class="text-center" rowspan="3">
                                    Declarado como virtual?
                                </th>
                                <th class="text-center" colspan="7">
                                    7.2. Requieran de un ambiente o instalación especializado y su uso se
                                    vea imposibilitado de ejecutarse por el COVID-19
                                </th>
                            </tr>
                            <tr class="bg-gray">
                                <th width="5%" class="text-center" rowspan="2">Laboratorio</th>
                                <th width="5%" class="text-center" rowspan="2">Taller</th>
                                <th width="5%" class="text-center" rowspan="2"><b>[1]</b> <br>Centro de cómputo <br></th>
                                <th class="text-center" colspan="2">Responder en caso la respuesta en <b>[1]</b> sea Sí, caso contrario seguir con Trabajo de campo</th>
                                <th class="text-center" rowspan="2">Trabajo de campo (Sí o No)</th>
                                <th class="text-center" rowspan="2">Por lo tanto, se identifica que la asignatura puede ser impartida de forma no presencial - Curso virtualizado (Sí o No)</th>
                            </tr>
                            <tr class="bg-gray">
                                <th class="text-center">Se cuenta con sistemas basados en TIC, como oportunidad para ser impartido como curso virtualizado (Sí o No)</th>
                                <th class="text-center">No se cuenta con sistemas basados en TIC (Sí o No)</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in cursos">
                                <td>@{{ curso.n}}</td>
                                <td>@{{ curso.nombre}} <small class="text-muted">@{{ curso.codigo}}</small> </td>
                                <td class="text-center"><span class="label label-info">@{{ curso.ciclo.romano}} - @{{ curso.numero_creditos}} - @{{ curso.tipo}}</span></td>
                                <td class="text-center">
                                    <div v-if="curso.virtual" class="label label-success text-uppercase">
                                        Virtual
                                    </div>
                                    <div v-else class="label label-danger">Presencial</div>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" v-model="curso.laboratorio" name="laboratorio"
                                           value="1" style="text-align: center" data-labelauty="No|Sí" class="labelauty2">
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" v-model="curso.taller" name="taller"
                                           value="1" style="text-align: center" data-labelauty="No|Sí" class="labelauty2">
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" v-model="curso.centro_computo" name="centro_computo"
                                           value="1" style="text-align: center" data-labelauty="No|Sí" class="labelauty2">
                                </td>
                                <td v-show="curso.centro_computo" class="text-center">
                                    <input type="checkbox" v-model="curso.sistemas_tic" name="sistemas_tic"
                                           value="1" style="text-align: center" data-labelauty="No|Sí" class="labelauty2">
                                </td>
                                <td v-else></td>
                                <td v-show="curso.centro_computo" class="text-center">
                                    <input type="checkbox" v-model="curso.no_sistemas_tic" name="no_sistemas_tic"
                                           value="1" style="text-align: center" data-labelauty="No|Sí" class="labelauty2">
                                </td>
                                <td v-else></td>
                                <td class="text-center">
                                    <input type="checkbox" v-model="curso.trabajo_campo" name="trabajo_campo"
                                           value="1" style="text-align: center" data-labelauty="No|Sí" class="labelauty2">
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" v-model="curso.virtualizable" name="virtualizable"
                                           value="1" style="text-align: center" data-labelauty="No|Sí" class="labelauty2">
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
                                <!--td>@{{ curso.>departamento->nombre}}</td>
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
                                <td v-if="curso.formato.length == ''">Seleccione formato</td-->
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
        td, th {
            vertical-align: middle !important;
        }

        input.labelauty + label {
            display: inline-block !important;
            margin-bottom: 0 !important;
            padding: 5px !important;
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
                    this.$http.get('/api/escuela/' + this.escuela_id + '/adaptacion_no_presencial/' + this.curricula_id).then(function (response) {
                        this.cursos = response.data.cursos;
                        setTimeout(function () {
                            $(".labelauty2").labelauty();
                        }, 100);
                    });
                },
                guardar() {
                    let self = this;
                    this.$http.post('/api/escuela/' + this.escuela_id + '/adaptacion_no_presencial', {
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