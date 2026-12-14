@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Configuración de impresión de actas
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    <q-card>
        <q-card-section>
            <q-btn label="Guardar" @click="guardarDatos"></q-btn>
        </q-card-section>
        <q-card-section>
            <div class="row q-col-gutter-sm">
                <div class="col-12 col-sm-6 row q-col-gutter-xs">
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Fuente', 'variable' => 'fuente', 'simple' => true])

                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Escuela', 'variable' => 'escuela'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Curso código', 'variable' => 'curso.codigo'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Curso nombre', 'variable' => 'curso.nombre'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Docente', 'variable' => 'docente'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Página actual', 'variable' => 'paginas.actual'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Página total', 'variable' => 'paginas.total'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Año', 'variable' => 'anio'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Semestre', 'variable' => 'semestre'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Ciclo', 'variable' => 'ciclo'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Currícula', 'variable' => 'curricula'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Créditos', 'variable' => 'creditos'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Sección', 'variable' => 'seccion'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Alumno código', 'variable' => 'alumnos.codigo'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Alumno nombre', 'variable' => 'alumnos.nombre'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Alumno nota', 'variable' => 'alumnos.nota'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Alumno aplazado', 'variable' => 'alumnos.aplazado'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Separador', 'variable' => 'separador'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Alumno espaciado', 'variable' => 'alumnos.espaciado', 'simple' => true])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Alumno cantidad', 'variable' => 'alumnos.cantidad', 'simple' => true])
                    @include('certificados::app.actas._item_configuracion', [
                        'nombre' => 'Matriculados cantidad',
                        'variable' => 'matriculados.cantidad',
                    ])
                    @include('certificados::app.actas._item_configuracion', [
                        'nombre' => 'Matriculados porcentaje',
                        'variable' => 'matriculados.porcentaje',
                    ])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Aprobados cantidad', 'variable' => 'aprobados.cantidad'])
                    @include('certificados::app.actas._item_configuracion', [
                        'nombre' => 'Aprobados porcentaje',
                        'variable' => 'aprobados.porcentaje',
                    ])
                    @include('certificados::app.actas._item_configuracion', [
                        'nombre' => 'Desaprobados cantidad',
                        'variable' => 'desaprobados.cantidad',
                    ])
                    @include('certificados::app.actas._item_configuracion', [
                        'nombre' => 'Desaprobados porcentaje',
                        'variable' => 'desaprobados.porcentaje',
                    ])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Día', 'variable' => 'fecha.dia'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Mes', 'variable' => 'fecha.mes'])
                    @include('certificados::app.actas._item_configuracion', ['nombre' => 'Año', 'variable' => 'fecha.anio'])
                </div>
                <div class="col-12 col-sm-6 row q-col-gutter-xs">
                    <iframe :src="'/certificaciones/escuelas/actas/161110?rand=' + random" width="100%" frameborder="0"></iframe>
                </div>
            </div>
        </q-card-section>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                random: 1,
                loading: false,
                c: {
                    fuente: 0,
                    escuela: {
                        x: 0,
                        y: 0,
                    },
                    curso: {
                        codigo: {
                            x: 0,
                            y: 0,
                        },
                        nombre: {
                            x: 0,
                            y: 0,
                        },
                    },
                    docente: {
                        x: 0,
                        y: 0,
                    },
                    paginas: {
                        actual: {
                            x: 0,
                            y: 0,
                        },
                        total: {
                            x: 0,
                            y: 0,
                        },
                    },
                    anio: {
                        x: 0,
                        y: 0,
                    },
                    semestre: {
                        x: 0,
                        y: 0,
                    },
                    ciclo: {
                        x: 0,
                        y: 0,
                    },
                    curricula: {
                        x: 0,
                        y: 0,
                    },
                    seccion: {
                        x: 0,
                        y: 0,
                    },
                    creditos: {
                        x: 0,
                        y: 0,
                    },
                    alumnos: {
                        codigo: {
                            x: 0,
                            y: 0,
                        },
                        nombre: {
                            x: 0,
                            y: 0,
                        },
                        nota: {
                            x: 0,
                            y: 0,
                        },
                        aplazado: {
                            x: 0,
                            y: 0,
                        },
                        espaciado: 0,
                        cantidad: 0,
                    },
                    separador: {
                        x: 0,
                        y: 0,
                    },
                    matriculados: {
                        cantidad: {
                            x: 0,
                            y: 0,
                        },
                        porcentaje: {
                            x: 0,
                            y: 0,
                        },
                    },
                    aprobados: {
                        cantidad: {
                            x: 0,
                            y: 0,
                        },
                        porcentaje: {
                            x: 0,
                            y: 0,
                        },
                    },
                    desaprobados: {
                        cantidad: {
                            x: 0,
                            y: 0,
                        },
                        porcentaje: {
                            x: 0,
                            y: 0,
                        },
                    },
                    fecha: {
                        dia: {
                            x: 0,
                            y: 0,
                        },
                        mes: {
                            x: 0,
                            y: 0,
                        },
                        anio: {
                            x: 0,
                            y: 0,
                        },
                    }
                }
            },
            created: function() {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    this.loading = true;
                    this.$http.get('/certificaciones/escuelas/actas/configuracion/datos').then(function(response) {

                        this.c.escuela.x = response.data.escuela.x;
                        this.c.escuela.y = response.data.escuela.y;
                        this.c.curso.codigo.x = response.data.curso.codigo.x;
                        this.c.curso.codigo.y = response.data.curso.codigo.y;
                        this.c.curso.nombre.x = response.data.curso.nombre.x;
                        this.c.curso.nombre.y = response.data.curso.nombre.y;
                        this.c.docente.x = response.data.docente.x;
                        this.c.docente.y = response.data.docente.y;
                        this.c.paginas.actual.x = response.data.paginas.actual.x;
                        this.c.paginas.actual.y = response.data.paginas.actual.y;
                        this.c.paginas.total.x = response.data.paginas.total.x;
                        this.c.paginas.total.y = response.data.paginas.total.y;
                        this.c.anio.x = response.data.anio.x;
                        this.c.anio.y = response.data.anio.y;
                        this.c.semestre.x = response.data.semestre.x;
                        this.c.semestre.y = response.data.semestre.y;
                        this.c.ciclo.x = response.data.ciclo.x;
                        this.c.ciclo.y = response.data.ciclo.y;
                        this.c.curricula.x = response.data.curricula.x;
                        this.c.curricula.y = response.data.curricula.y;
                        this.c.seccion.x = response.data.seccion.x;
                        this.c.seccion.y = response.data.seccion.y;
                        this.c.creditos.x = response.data.creditos.x;
                        this.c.creditos.y = response.data.creditos.y;
                        this.c.alumnos.codigo.x = response.data.alumnos.codigo.x;
                        this.c.alumnos.codigo.y = response.data.alumnos.codigo.y;
                        this.c.alumnos.nombre.x = response.data.alumnos.nombre.x;
                        this.c.alumnos.nombre.y = response.data.alumnos.nombre.y;
                        this.c.alumnos.nota.x = response.data.alumnos.nota.x;
                        this.c.alumnos.nota.y = response.data.alumnos.nota.y;
                        this.c.alumnos.aplazado.x = response.data.alumnos.aplazado.x;
                        this.c.alumnos.aplazado.y = response.data.alumnos.aplazado.y;
                        this.c.alumnos.espaciado = response.data.alumnos.espaciado;
                        this.c.alumnos.cantidad = response.data.alumnos.cantidad;
                        this.c.matriculados.cantidad.x = response.data.matriculados.cantidad.x;
                        this.c.matriculados.cantidad.y = response.data.matriculados.cantidad.y;
                        this.c.matriculados.porcentaje.x = response.data.matriculados.porcentaje.x;
                        this.c.matriculados.porcentaje.y = response.data.matriculados.porcentaje.y;
                        this.c.aprobados.cantidad.x = response.data.aprobados.cantidad.x;
                        this.c.aprobados.cantidad.y = response.data.aprobados.cantidad.y;
                        this.c.aprobados.porcentaje.x = response.data.aprobados.porcentaje.x;
                        this.c.aprobados.porcentaje.y = response.data.aprobados.porcentaje.y;
                        this.c.desaprobados.cantidad.x = response.data.desaprobados.cantidad.x;
                        this.c.desaprobados.cantidad.y = response.data.desaprobados.cantidad.y;
                        this.c.desaprobados.porcentaje.x = response.data.desaprobados.porcentaje.x;
                        this.c.desaprobados.porcentaje.y = response.data.desaprobados.porcentaje.y;
                        this.c.fecha.dia.x = response.data.fecha.dia.x;
                        this.c.fecha.dia.y = response.data.fecha.dia.y;
                        this.c.fecha.mes.x = response.data.fecha.mes.x;
                        this.c.fecha.mes.y = response.data.fecha.mes.y;
                        this.c.fecha.anio.x = response.data.fecha.anio.x;
                        this.c.fecha.anio.y = response.data.fecha.anio.y;

                        this.c.separador.x = response.data.separador.x;
                        this.c.separador.y = response.data.separador.y;
                        this.c.fuente = response.data.fuente;

                        this.loading = false;
                    }).catch(function() {
                        this.loading = false;
                    });
                },
                guardarDatos: function() {
                    this.loading = true;
                    this.$http.post('/certificaciones/escuelas/actas/configuracion/datos', this.c).then(function(response) {
                        this.cursos = response.data.cursos;
                        this.random = Math.random();
                        this.loading = false;
                    }).catch(function() {
                        this.loading = false;
                    });
                }
            },
            watch: {
                idCompuesto: function() {
                    this.obtenerActas();
                },
            },
            computed: {
                idCompuesto() {
                    return this.escuela + this.semestre;
                }
            }
        });
    </script>
@endsection


