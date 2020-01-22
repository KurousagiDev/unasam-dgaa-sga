<!DOCTYPE html>
<html class="no-js css-menubar" lang="{{ app()->getLocale() }}" xmlns:v-slot="http://www.w3.org/1999/XSL/Transform">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="bootstrap material admin template">
    <meta name="author" content="Jorge Carbajulca">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Calidad UNASAM') }}</title>

    <link rel="shortcut icon" href="{{asset('images/favicon.ico')}}">

    <!-- Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/quasar@^1.0.0-beta.0/dist/quasar.min.css" rel="stylesheet" type="text/css">
@yield('css')

<!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900|Material+Icons" rel="stylesheet"
          type="text/css">
    <link rel="stylesheet" href="//cdn.materialdesignicons.com/3.6.95/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="{{asset('fonts/material-design/material-design.min.css')}}">
    <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>
</head>
<body>

<div>
    <q-layout view="hHh LpR lFr" id="app">
        @include('layouts.calidad._header')
        @include('layouts.calidad._menubar')

        <q-page-container :class="$q.screen.gt.sm?'bg-grey-1':''">
            <q-page :padding="$q.screen.gt.sm" :style="$q.screen.gt.sm?'padding-top: 75px':'padding-top: 56px'">
                @yield('content')
                <q-page-sticky expand position="top">
                    <q-toolbar class="bg-white text-black shadow-1">
                        @yield('title')
                    </q-toolbar>
                </q-page-sticky>
            </q-page>
        </q-page-container>
    </q-layout>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@latest/dist/vue.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vue-resource@1.5.1"></script>
<script>
    Vue.http.headers.common['X-CSRF-TOKEN'] = document.head.querySelector('meta[name="csrf-token"]').content;
</script>
<script src="https://cdn.jsdelivr.net/npm/quasar@^1.0.0-beta.0/dist/quasar.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/quasar@^1.0.0-beta.0/dist/lang/es.umd.min.js"></script>
<script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lodash@4.17.11/lodash.min.js"></script>
<script type="text/x-template" id="usako_exportar">
    <q-dialog v-model="mostrar" position="right" v-on:hide="hideDialog" persistent>
        <q-card>
            <q-card-section class="row items-center no-wrap">
                <div class="text-h6">Exportar datos</div>
                <q-space></q-space>
                <q-btn icon="close" @click="hideDialog" flat dense></q-btn>
            </q-card-section>
            <q-separator inset></q-separator>
            <q-card-section>
                <q-field label="Número de datos a exportar" stack-label>
                    <template v-slot:control>
                        <div class="self-center full-width no-outline" tabindex="0">
                            @{{items.length}}
                        </div>
                    </template>
                </q-field>
                <q-list dense bordered class="q-mt-md">
                    <q-item-label header>Columnas</q-item-label>
                    <q-item v-for="columna in columnas" clickable v-ripple :key="columna.name"
                            @click="columna.exportable = !columna.exportable">
                        <q-item-section avatar style="min-width: 10px">
                            <q-avatar color="primary" text-color="white" size="18px"
                                      icon="mdi-check" v-if="columna.exportable">
                            </q-avatar>
                            <q-avatar color="negative" text-color="white" size="18px"
                                      icon="mdi-close" v-else>
                            </q-avatar>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>@{{ columna.label }}</q-item-label>
                        </q-item-section>
                    </q-item>
                </q-list>
            </q-card-section>
            <q-card-actions align="center">
                <q-btn color="primary" flat label="Excel" icon="mdi-file-excel"
                       @click="exportaTablaExcel(id_tabla,nombre_archivo)"></q-btn>
                <!--q-btn color="primary" flat label="Pdf" icon="mdi-file-pdf"></q-btn>
                <q-btn color="primary" flat label="Copiar" icon="file_copy"></q-btn-->
            </q-card-actions>
            <q-card-section v-show="ver_tabla_exportar">
                <q-scroll-area style="height: 100px;">
                    <slot>
                        <table id="tabla_exportar">
                            <thead>
                            <tr>
                                <th v-for="columna in columnas" v-if="columna.exportable">@{{ columna.label }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="item in items">
                                <td v-for="columna in columnas" v-if="columna.exportable">
                                    @{{ item[columna.field] }}
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </slot>
                </q-scroll-area>
            </q-card-section>
        </q-card>
    </q-dialog>
</script>
<script>
    Quasar.lang.set(Quasar.lang.es);
    Vue.component('usakoExportar', {
        props: {
            mostrar: {type: Boolean, default: false},
            items: {type: Array},
            columnas: {type: Array},
            ver_tabla_exportar: {type: Boolean, default: false},
            nombre_archivo: {type: String, default: 'Exportar'},
            id_tabla: {type: String, default: 'tabla_exportar'}
        },
        template: "#usako_exportar",
        methods: {
            hideDialog: function () {
                this.$emit('hide');
            }
        }
    });
    Vue.mixin({
        data: function () {
            return {
                leftDrawerOpen: true
            }
        },
        methods: {
            obtenerEscuelas: function () {
                this.loading = true;
                this.$http.get('/api/escuela').then(function (response) {
                    this.escuelas = response.data.escuelas;
                    this.escuela_id = response.data.escuela;
                    this.loading = false;
                }).catch(function (error) {
                    console.log(error);
                    this.loading = false;
                });
            },
            formateaDecimales: function (numero, decimales) {
                decimales = decimales || 2;
                return parseFloat(numero).toFixed(decimales);
            },
            exportaExcel: function (datos, title) {
                title = title || 'Libro1';

                var datos = XLSX.utils.json_to_sheet(datos)
                var wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, datos, 'Hoja1');

                XLSX.writeFile(wb, title + '.xlsx');
            },
            exportaTablaExcel: function (tabla, title) {
                title = title || 'Libro1';
                var tbl = document.getElementById(tabla);
                var wb = XLSX.utils.table_to_book(tbl);
                XLSX.writeFile(wb, title + '.xlsx');
            },
            getIndexByString: function (items, string) {
                return _.get(items, string);
            }
        }
    })
</script>
<!-- Page -->
<script src="{{asset('js/plugins/lodash.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.1/Chart.min.js"></script>
<script src="https://unpkg.com/vue-chartjs/dist/vue-chartjs.min.js"></script>
@yield('js')
</body>
</html>
