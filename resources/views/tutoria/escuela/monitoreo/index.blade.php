@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Monitoreo de sesiones de tutoría
            <div class="text-subtitle2 text-weight-light">
                {{ $escuela->nombre }}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <q-toolbar-title class="text-right">
        {{ $semestre }}
    </q-toolbar-title>
    <q-btn icon="print" flat dense @click="exportarAlumnosExcel()"></q-btn>
@endsection
@section('content')
    <div class="row justify-left relative-position">
        <div class="col-md-12">
            <q-card square>
                <q-card-section>
                    @include('tutoria.escuela._selector_escuelas', [
                        'ruta' => "'/tutoria/escuela/'+escuela_id+'/monitoreo?semestre='+semestre",
                    ])
                </q-card-section>
                <q-separator inset></q-separator>
                <q-card-section>
                    <input type="hidden" id="ruta_index"
                        value="{{ route('api.tutoria.escuela.monitoreo.index', [$escuela]) }}">
                    <div class="row">
                        <div class="col-md-12">
                            <q-table :columns="columnas" row-key="id" :data="tutorados" :filter="filtro"
                                flat bordered dense separator="vertical">
                                <template #top-right>
                                    <q-input dense debounce="300" v-model="filtro" placeholder="Buscar">
                                        <template #append>
                                            <q-icon name="search"></q-icon>
                                        </template>
                                    </q-input>
                                </template>
                                <q-tr slot="body" slot-scope="props" :props="props">
                                    <q-td key="codigo" :props="props">@{{ props.row.alumno.codigo }}</q-td>
                                    <q-td key="nombre_completo" :props="props">@{{ props.row.alumno.nombre_completo }}</q-td>
                                    <q-td key="tutor" :props="props">@{{ props.row.tutor.docente.nombre_completo }}</q-td>
                                    <q-td key="ficha" :props="props">
                                        <q-btn type="a"
                                            :href="'/tutoria/alumno/' + props.row.alumno.codigo + '/ficha/' + props.row
                                                .ficha_id"
                                            v-if="props.row.tiene_ficha" flat size="12px" target="_blank"
                                            label="Ver ficha" color="positive"></q-btn>
                                        <q-badge color="white" text-color="negative" label="NO TIENE" v-else></q-badge>
                                    </q-td>
                                    <q-td key="seguimientos" :props="props">
                                        <q-btn type="a" :href="'/tutoria/tutorado/' + props.row.id + '/seguimientos'"
                                            :label="props.row.seguimientos" color="primary" flat size="12px"></q-btn>
                                    </q-td>
                                    <q-td key="informes" :props="props">
                                        <q-btn type="a" :href="'/tutoria/tutorado/' + props.row.id + '/informes'"
                                            :label="props.row.informes" color="teal" flat size="12px"></q-btn>
                                    </q-td>
                                    <q-td key="constancia" :props="props">
                                        <q-btn v-if="props.row.seguimientos > 0" size="sm" label="Constancia"
                                            color="primary" flat type="a" target="_blank"
                                            :href="'/tutoria/escuela/{{ $escuela->id }}/constancia/' + props.row.id"></q-btn>
                                    </q-td>
                                </q-tr>
                            </q-table>
                        </div>
                    </div>
                </q-card-section>
                <q-inner-loading :showing="loading">
                    <q-spinner size="50px" color="primary"></q-spinner>
                </q-inner-loading>
            </q-card>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                escuela_id: '{{ $escuela->id }}',
                tutor_id: 0,
                semestre: '{{ $semestre }}',
                loading: false,
                escuelas: [],
                semestres: [],
                tutorados: [],
                filtro: '',
                columnas: [{
                        name: 'codigo',
                        align: 'left',
                        label: 'Código',
                        field: (row) => row.alumno.codigo,
                        sortable: true
                    },
                    {
                        name: 'nombre_completo',
                        align: 'left',
                        label: 'Alumno',
                        field: (row) => row.alumno.nombre_completo,
                        sortable: true
                    },
                    {
                        name: 'tutor',
                        align: 'left',
                        label: 'Tutor',
                        field: (row) => row.tutor.docente.nombre_completo,
                        sortable: true
                    },
                    {
                        name: 'ficha',
                        align: 'center',
                        label: 'Tiene ficha',
                        field: 'ficha',
                        sortable: true
                    },
                    {
                        name: 'seguimientos',
                        align: 'right',
                        label: 'Seguimientos',
                        field: 'seguimientos',
                        sortable: true
                    },
                    {
                        name: 'informes',
                        align: 'right',
                        label: 'Informes',
                        field: 'informes',
                        sortable: true
                    },
                    {
                        name: 'constancia',
                        align: 'right',
                        label: 'Constancia',
                        field: 'constancia',
                        sortable: true
                    }
                ]
            },
            created: function() {
                this.obtenerAlumnos();
            },
            methods: {
                exportarAlumnosExcel: function () {
                    const tutoradosFormateados = this.formateaTutoradosParaExcel(this.tutorados);
                    this.exportaExcel(tutoradosFormateados, 'Alumnos');
                },
                formateaTutoradosParaExcel: function (tutorados) {
                    // json_to_sheet no "aplana" objetos anidados; por eso normalizamos antes de exportar.
                    return (tutorados || []).map((row) => {
                        const alumno = row && row.alumno ? row.alumno : {};
                        const tutor = row && row.tutor ? row.tutor : {};
                        const docente = tutor && tutor.docente ? tutor.docente : {};

                        const tieneFicha = row && typeof row.tiene_ficha !== 'undefined' ? row.tiene_ficha : false;
                        const seguimientos = row && typeof row.seguimientos !== 'undefined' ? row.seguimientos : 0;
                        const informes = row && typeof row.informes !== 'undefined' ? row.informes : 0;

                        return {
                            codigo: alumno.codigo || '',
                            nombre_completo: alumno.nombre_completo || '',
                            tutor: docente.nombre_completo || '',
                            ficha: tieneFicha ? 'TIENE FICHA' : 'NO TIENE FICHA',
                            seguimientos: seguimientos,
                            informes: informes,
                            constancia: seguimientos > 0 ? 'EMITIDA' : ''
                        };
                    });
                },
                obtenerAlumnos: function() {
                    this.loading = true;
                    this.$http.get($("#ruta_index").val(), {
                        params: {
                            semestre: this.semestre
                        }
                    }).then(function(response) {
                        this.escuelas = response.data.escuelas;
                        this.escuela_id = response.data.escuela;
                        this.semestres = response.data.semestres;
                        this.semestre = response.data.semestre;
                        this.tutorados = response.data.tutorados;
                        this.loading = false;
                    }).catch(function(response) {
                        this.loading = false;
                    });
                },
                designarDocente: function(docente) {
                    let self = this;
                    docente.loading = true;
                    axios.post($("#ruta_index").val(), {
                        docente: docente.id,
                        semestre: self.semestre
                    }).then(function(response) {
                        docente.loading = false;
                        docente.es_tutor = response.data.es_tutor;
                        docente.tutor_id = response.data.tutor_id;
                    }).catch(function(response) {
                        docente.loading = false;
                    });
                },
                quitarDesignacion: function(docente) {
                    let self = this;
                    docente.loading = true;
                    axios.delete($("#ruta_index").val() + '/' + docente.tutor_id).then(function(response) {
                        docente.loading = false;
                        docente.es_tutor = response.data.es_tutor;
                        docente.tutor_id = response.data.tutor_id;
                    }).catch(function(response) {
                        docente.loading = false;
                    });
                }
            }
        });
    </script>
@endsection
