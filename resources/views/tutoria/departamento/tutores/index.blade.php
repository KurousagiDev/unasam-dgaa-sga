@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Designar tutores
            <div class="text-subtitle2 text-weight-light">
                {{$departamento->nombre}}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <q-toolbar-title class="text-right">
        {{$semestre}}
    </q-toolbar-title>
    <q-btn icon="print" flat dense></q-btn>
@endsection
@section('content')
    <q-card square class="relative-position">
        <q-card-section>
            @include('tutoria.departamento._selector_departamentos', ['ruta' => "'/tutoria/departamento/'+departamento_id+'/tutores?semestre='+semestre"])
        </q-card-section>
        <q-separator inset></q-separator>
        <q-card-section>
            <input type="hidden" id="departamento_id" value="{{$departamento->id}}">
            <input type="hidden" id="semestre" value="{{$semestre}}">
            <input type="hidden" id="ruta_index"
                   value="{{route('api.tutoria.departamento.tutores.index', [$departamento])}}">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <q-table :columns="columnas" :data="docentes" row-key="id" :filter="filtro"
                             flat dense bordered separator="vertical" :pagination="pagination">
                        <template #top-right>
                            <q-input dense debounce="300" v-model="filtro" placeholder="Buscar">
                                <template #append>
                                    <q-icon name="search"></q-icon>
                                </template>
                            </q-input>
                        </template>
                        <q-tr slot="body" slot-scope="props" :props="props">
                            <q-td key="codigo" :props="props">@{{ props.row.codigo }}</q-td>
                            <q-td key="nombre_completo" :props="props">@{{ props.row.nombre_completo }}</q-td>
                            <q-td key="condicion" :props="props">@{{ props.row.condicion.nombre }}</q-td>
                            <q-td key="tiene_carga" :props="props">
                                <q-badge v-if="props.row.tiene_carga" color="positive"
                                         label="Con carga"></q-badge>
                                <q-badge v-else color="negative" label="Sin carga"></q-badge>
                            </q-td>
                            <q-td key="es_tutor" :props="props">
                                <q-badge v-if="props.row.es_tutor" color="positive" label="Tutor"></q-badge>
                                <q-badge v-else color="negative" label="No es tutor"></q-badge>
                            </q-td>
                            <q-td key="tutorados" :props="props">
                                @{{ props.row.tutorados }}
                            </q-td>
                            <q-td key="designar" :props="props">
                                <q-btn v-if="props.row.es_tutor" label="Quitar designación"
                                       @click="quitarDesignacion(props.row)" :loading="props.row.loading"
                                       icon="close" flat size="sm" color="negative">
                                </q-btn>
                                <q-btn v-else label=" Designar como tutor"
                                       @click="designarDocente(props.row)" :loading="props.row.loading"
                                       icon="check" flat size="sm" color="secondary">
                                </q-btn>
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
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                departamento_id: '{{$departamento->id}}',
                semestre: '{{$semestre}}',
                semestre_seleccionado: '{{$semestre}}',
                loading: false,
                departamentos: [],
                semestres: [],
                docentes: [],
                columnas: [
                    {name: 'codigo', align: 'left', label: 'Código', field: 'codigo', sortable: true},
                    {
                        name: 'nombre_completo',
                        align: 'left',
                        label: 'Apellidos y Nombres',
                        field: 'nombre_completo',
                        sortable: true
                    },
                    {
                        name: 'condicion',
                        align: 'left',
                        label: 'Condición',
                        field: row => row.condicion.nombre,
                        sortable: true
                    },
                    {name: 'tiene_carga', align: 'center', label: 'Tiene carga', field: 'tiene_carga', sortable: true},
                    {name: 'es_tutor', align: 'center', label: 'Es tutor', field: 'es_tutor', sortable: true},
                    {name: 'tutorados', align: 'right', label: 'Tutorados', field: 'tutorados', sortable: true},
                    {name: 'designar', align: 'center', label: 'Designar', field: 'designar', sortable: true}
                ],
                filtro: '',
                pagination: {rowsPerPage: 20}
            },
            created: function () {
                this.departamento_id = $("#departamento_id").val();
                this.semestre = $("#semestre").val();
                this.semestre_seleccionado = $("#semestre").val();
            },
            mounted: function () {
                this.obtenerDocentes();
            },
            methods: {
                obtenerDocentes: function () {
                    this.loading = true;
                    this.$http.get($("#ruta_index").val(), {
                        params: {
                            semestre: this.semestre
                        }
                    }).then(function (response) {
                        this.docentes = response.data.docentes;
                        this.departamentos = response.data.departamentos;
                        this.departamento_id = response.data.departamento;
                        this.semestres = response.data.semestres;
                        this.semestre = response.data.semestre;
                        this.semestre_seleccionado = response.data.semestre;
                        this.loading = false;
                    }).catch(function (response) {
                        this.loading = false;
                    });
                },
                designarDocente: function (docente) {
                    docente.loading = true;
                    this.$http.post($("#ruta_index").val(), {
                        docente: docente.id,
                        semestre: this.semestre_seleccionado
                    }).then(function (response) {
                        docente.loading = false;
                        docente.es_tutor = response.data.es_tutor;
                        docente.tutor_id = response.data.tutor_id;
                    }).catch(function (response) {
                        docente.loading = false;
                    });
                },
                quitarDesignacion: function (docente) {
                    docente.loading = true;
                    this.$http.delete($("#ruta_index").val() + '/' + docente.tutor_id).then(function (response) {
                        docente.loading = false;
                        docente.es_tutor = response.data.es_tutor;
                        docente.tutor_id = response.data.tutor_id;
                    }).catch(function (response) {
                        docente.loading = false;
                    });
                }
            }
        });
    </script>
@endsection