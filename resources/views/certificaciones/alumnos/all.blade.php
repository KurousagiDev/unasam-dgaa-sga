@extends('layouts.certificados.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Certificados emitidos - Pregrado
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    <q-card>
        <q-card-section>
            <q-select label="Año de emisión" v-model="anio" square dense outlined :options="anios"></q-select>
        </q-card-section>
        <q-separator inset></q-separator>
        <q-card-section>
            <q-table title="Resultados" square dense flat bordered :data="certificados" :columns="columns" separator="vertical"
                     :pagination="{ rowsPerPage: 10 }" :filter="filtro">
                <template v-slot:top-right>
                    <q-input borderless dense debounce="300" v-model="filtro" placeholder="Buscar">
                        <template v-slot:append>
                            <q-icon name="search" />
                        </template>
                    </q-input>
                </template>
                <template v-slot:body="props">
                    <q-tr :props="props">
                        <q-td key="codigo" :props="props"> @{{ props.row.alumno.alumno }} </q-td>
                        <q-td key="alumno" :props="props"> @{{ props.row.alumno.NombreCompleto }} </q-td>
                        <q-td key="numero" :props="props"> @{{ pad(props.row.numero, 4) }} </q-td>
                        <q-td key="acciones" :props="props">
                            <q-btn @click="deleteItem(props)" label="Eliminar" icon="close" color="red" flat></q-btn>
                            <q-btn flat label="Ver" icon="print" color="primary" type="a" target="_blank"
                                   :href="'/certificaciones/certificados/'+props.row.id"></q-btn>
                        </q-td>
                    </q-tr>
                </template>
            </q-table>
        </q-card-section>
        <q-inner-loading :showing="loading">
            <q-spinner-gears size="50px" color="primary" />
        </q-inner-loading>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                loading: false,
                filtro: '',
                certificados: [],
                anios: [],
                anio: 0,
                columns: [{
                        name: 'codigo',
                        label: 'Código',
                        field: row => row.alumno.alumno,
                        align: 'center'
                    },
                    {
                        name: 'alumno',
                        label: 'Alumno',
                        field: row => row.alumno.NombreCompleto,
                        align: 'left'
                    },
                    {
                        name: 'numero',
                        label: 'Número',
                        field: 'numero',
                        align: 'center'
                    },
                    {
                        name: 'acciones',
                        label: 'Acciones',
                        field: 'acciones',
                        align: 'center'
                    },
                ]
            },
            created: function() {
                this.obtenerAnios();
            },
            methods: {
                obtenerAnios: function() {
                    this.loading = true;
                    this.$http.get('/certificaciones/pregrado/anios').then(function(response) {
                        this.anios = response.data.anios;
                        this.anio = response.data.anio;
                        this.loading = false;
                    }).catch(function() {
                        this.loading = false;
                    });
                },
                obtenerCertificados: function() {

                    this.loading = true;
                    this.$http.get('/certificaciones/pregrado/certificados', {
                        params: {
                            anio: this.anio
                        }
                    }).then(function(response) {
                        this.certificados = response.data.certificados;
                        this.loading = false;
                    }).catch(function() {
                        this.loading = false;
                    });
                },
                pad(num, size) {
                    num = num.toString();
                    while (num.length < size) num = "0" + num;
                    return num;
                },
                deleteItem: function(props) {
                    let self = this;
                    this.$q.dialog({
                        title: 'Eliminar',
                        message: '¿Confirma que desea eliminar este elemento?',
                        cancel: {
                            label: 'Cancelar',
                            color: 'red',
                            flat: true
                        },
                        ok: {
                            label: 'Eliminar'
                        }
                    }).onOk(() => {
                        self.loading = true;
                        self.$http.delete('/certificaciones/certificados/' + props.row.id).then(function() {
                            self.loading = false;
                            self.certificados.splice(props.rowIndex, 1);
                        }).catch(function() {
                            self.loading = false;
                        });
                    });
                }
            },
            watch: {
                anio: function() {
                    this.obtenerCertificados();
                }
            }
        });
    </script>
@endsection
