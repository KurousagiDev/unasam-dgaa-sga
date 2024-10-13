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
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900|Material+Icons" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="//cdn.materialdesignicons.com/3.6.95/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="{{asset('fonts/material-design/material-design.min.css')}}">
    <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>
    <style>
        .border-bottom {
            border-bottom: 1px solid rgba(0,0,0,0.12);
        }
        .border-left {
            border-left: 1px solid rgba(0,0,0,0.12);
        }
        .border-right {
            border-right: 1px solid rgba(0,0,0,0.12);
        }
        .menu-border-left {
            border-left: 6px solid;
        }
    </style>
</head>
<body>

<div>
    <q-layout view="hHh LpR lFr" id="app">
        @include('layouts.calidad._header')
        @include('layouts.calidad._menubar')
        <q-drawer v-model="rightDrawerOpen" bordered side="right">
            <q-scroll-area class="fit">
                @yield('aside')
            </q-scroll-area>
        </q-drawer>

        <q-page-container {{--:class="$q.screen.gt.sm?'bg-grey-3':''"--}}>
            <q-page {{--:padding="$q.screen.gt.sm"--}} :style="$q.screen.gt.sm?'padding-top: 103px':'padding-top: 103px'">
               <q-scroll-area :style="$q.screen.gt.sm?'height: calc(100vh - 153px)':'height: calc(100vh - 153px)'">
                   @yield('content')
               </q-scroll-area>
                <q-page-sticky expand position="top">
                    @yield('title')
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

    window.quasarConfig = {
        brand: {
      //      primary: '#f44336',
        }
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/quasar@^1.0.0-beta.0/dist/quasar.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/quasar@^1.0.0-beta.0/dist/lang/es.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lodash@4.17.11/lodash.min.js"></script>
<script>

    Quasar.lang.set(Quasar.lang.es);
    Vue.mixin({
        data: function () {
            return {
                leftDrawerOpen: true,
                rightDrawerOpen: false,
                active_menu: '',
                initialPagination: {
                    rowsPerPage: 12
                }
            }
        },
        created: function(){
           // this.$q.dark.set('auto')
            this.$q.dark.set(false)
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
