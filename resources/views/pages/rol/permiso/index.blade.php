@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Permisos</h1>
@endsection
@section('content')
    <div class="row">
        <div class="panel" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Permisos - {{$rol->descripcion}}</h3>
            </div>
            <div class="panel-body">
                <input type="hidden" id="permisos" value="{{$permisos}}">

                <div class="table">
                    <table class="table table-bordered table-striped table-hover table-condensed" id="table_roles">
                        <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Nombre</th>
                            <th>Descripcion</th>
                            <th width="10%">Actions</th>
                            <th width="10%">Por defecto</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="permiso in permisos">
                            <td>@{{ $index+1 }}</td>
                            <td>@{{ permiso.nombre }}</td>
                            <td>@{{ permiso.descripcion }}</td>
                            <td>
                                <input type="checkbox" class="js-switch" v-model="permiso.pivot.permitido"
                                       v-on:change="setPermiso(permiso)">
                            </td>
                            <td>
                                <span v-if="permiso.permitido" class="label label-success"
                                      style="display: block">Sí</span>

                                <span v-else class="label label-danger" style="display: block">No</span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    {{-- <div class="pagination-wrapper"> {!! $permisos->render() !!} </div> --}}
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/datatables.css')}}">
    <link rel="stylesheet" href="{{asset('css/plugins/switchery.css')}}">
@endsection
@section('js')
    {{-- <script src="{{asset('js/plugins/bootbox.js')}}"></script>--}}
    <script src="{{asset('js/plugins/switchery.min.js')}}"></script>
    <script src="{{asset('js/plugins/datatables.js')}}"></script>
    <script>
        new Vue({
            el: '#app',
            data: {
                permisos: []
            },
            ready: function () {
                var permisos = $('#permisos');
                this.permisos = JSON.parse(permisos.val());

                permisos.remove();

                Vue.nextTick(function () {
                    $("#table_roles").DataTable({
                        pageLength: 50
                    });
                    var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));

                    elems.forEach(function (html) {
                        var switchery = new Switchery(html, {secondaryColor: '#e33a4b'});
                    });
                });
            },
            methods: {
                setPermiso: function (permiso) {
                    // alert('permiso');
                    this.$http.patch('./permiso/' + permiso.id).then(function () {
                        permiso.pivot.permitido = !permiso.pivot.permitido;
                    }).catch()
                }
            }
        });


    </script>
@endsection
