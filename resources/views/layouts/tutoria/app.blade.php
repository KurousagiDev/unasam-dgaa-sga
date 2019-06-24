<!DOCTYPE html>
<html class="no-js css-menubar" lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="bootstrap material admin template">
    <meta name="author" content="Jorge Carbajulca">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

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
        @include('layouts.tutoria._header')
        @include('layouts.tutoria._menubar')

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
<script>
    Quasar.lang.set(Quasar.lang.es);
    Vue.mixin({
        data: function () {
            return {
                leftDrawerOpen: true
            }
        },
        methods: {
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
            }
        }
    })
</script>
<!-- Page -->
@yield('js')
</body>
</html>
