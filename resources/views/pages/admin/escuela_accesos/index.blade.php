@extends('layouts.nifty3.app')
@section('pagetitle', 'Accesos de escuelas')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Escuelas</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Accesos de escuelas</h1>
    <p class="lead mb-0">
        Vínculos del menú administrador, clasificados por proceso —
        escuela de referencia: <strong>{{ $escuela->nombre }}</strong>
        @if (!empty($semestre))
            · semestre {{ $semestre }}
        @endif
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="row g-2 align-items-end mb-3">
                <div class="col-md-8">
                    <label for="busqueda" class="form-label">Buscar acceso</label>
                    <input type="search" id="busqueda" class="form-control"
                           v-model.trim="busqueda"
                           placeholder="Nombre del vínculo o categoría…">
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="text-muted small"
                          v-text="totalVisibles + ' acceso(s)'"></span>
                </div>
            </div>
        </div>

        <div class="col-12" v-if="!gruposFiltrados.length">
            <div class="alert alert-warning mb-0">Ningún acceso coincide con la búsqueda.</div>
        </div>

        <div class="col-12 col-lg-6" v-for="grupo in gruposFiltrados" :key="grupo.titulo">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <i :class="grupo.icon + ' fs-4 text-primary'" v-if="grupo.icon"></i>
                    <div>
                        <h5 class="card-title mb-0" v-text="grupo.titulo"></h5>
                        <small class="text-muted" v-text="grupo.descripcion"></small>
                    </div>
                </div>
                <div class="list-group list-group-flush">
                    <a v-for="item in grupo.items" :key="item.text"
                       :href="item.url"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <span v-text="item.text"></span>
                        <i class="pli-arrow-right text-muted"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        Vue.createApp({
            data: function () {
                return {
                    busqueda: '',
                    grupos: {!! json_encode(array_values($grupos)) !!}
                };
            },
            computed: {
                gruposFiltrados: function () {
                    var q = (this.busqueda || '').toLowerCase();
                    if (!q) {
                        return this.grupos;
                    }
                    return this.grupos.map(function (grupo) {
                        var enTitulo = (grupo.titulo + ' ' + (grupo.descripcion || '')).toLowerCase().indexOf(q) !== -1;
                        var items = (grupo.items || []).filter(function (item) {
                            return enTitulo || String(item.text || '').toLowerCase().indexOf(q) !== -1;
                        });
                        if (!items.length) {
                            return null;
                        }
                        return {
                            titulo: grupo.titulo,
                            descripcion: grupo.descripcion,
                            icon: grupo.icon,
                            items: items
                        };
                    }).filter(Boolean);
                },
                totalVisibles: function () {
                    return this.gruposFiltrados.reduce(function (n, g) {
                        return n + (g.items ? g.items.length : 0);
                    }, 0);
                }
            }
        }).mount('#app');
    </script>
@endsection
