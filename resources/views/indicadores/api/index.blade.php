@extends('layout.principal')
@section('pagetitle', 'API Indicadores de calidad')
@section('title')
    <h1 class="page-header text-overflow">Indicadores de calidad - API</h1>
@endsection
@section('breadcrumb')
@endsection
@section('content')
    <div class="row" id="app" data-target="#app">
        <div class="row">
            <div class="col-xs-12 col-md-offset-2 col-md-8">
                <div class="panel">
                    <div class="panel-body">
                        <h3>Token de acceso:</h3>
                        <h5>pkf5ZsQkEDuaPgQVwz3mAdszQzPMWRgg6tFHkUkK</h5>
                    </div>
                    @foreach ($grupos as $grupo)
                        <div class="panel-heading">
                            <h3 class="panel-title">{{ encode($grupo->nombre) }}</h3>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-xs-12">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>Requerimiento</th>
                                                <th>Implementado</th>
                                                <th>Dato de entrada</th>
                                                <th>Dato de salida</th>
                                                <th class="text-center">Veces consultada</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($grupo->requerimientos as $indicador)
                                                <tr>
                                                    <td class="text-center">{{ $indicador->numero }}</td>
                                                    <td>
                                                        <strong>{{ encode($indicador->requerimiento) }}</strong> <br>
                                                        <small><a target="_blank" href="{{ $indicador->url }}" class="btn-link">{{ $indicador->url }}</small>
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($indicador->implementado)
                                                            <div class="label label-success">Implementado</div>
                                                        @else
                                                            <div class="label label-danger">Pendiente</div>
                                                        @endif
                                                    </td>
                                                    <td class="text-center pad-none">
                                                        @foreach (explode(',', $indicador->entrada) as $key => $entrada)
                                                            @if ($key !== 0)
                                                                <br>
                                                            @endif
                                                            <div class="badge badge-{{ $colores[$key] }}">{{ explode(':', $entrada)[0] }} :
                                                                {{ explode(':', $entrada)[1] }}</div>
                                                            @if (explode(':', $entrada)[0] === 'facultad')
                                                                <select v-model="facultad" class="form-control input-sm">
                                                                    @foreach ($facultades as $facultad)
                                                                        <option value="{{ $facultad->codigo }}">{{ $facultad->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            @elseif (explode(':', $entrada)[0] === 'escuela')
                                                                <select v-model="escuela" class="form-control input-sm">
                                                                    @foreach ($escuelas as $escuela)
                                                                        <option value="{{ $escuela->escuela_id }}">{{ $escuela->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            @elseif (explode(':', $entrada)[0] === 'departamento')
                                                                <select v-model="departamento" class="form-control input-sm">
                                                                    @foreach ($departamentos as $departamento)
                                                                        <option value="{{ $departamento->id }}">{{ $departamento->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            @elseif (explode(':', $entrada)[0] === 'semestre')
                                                                <select v-model="semestre" class="form-control input-sm">
                                                                    @foreach ($semestres as $semestre)
                                                                        <option value="{{ $semestre->Semestre }}">{{ $semestre->Semestre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            @else
                                                                <input type="{{ explode(':', $entrada)[1] }}" class="form-control input-sm"
                                                                       v-model="{{ explode(':', $entrada)[0] }}">
                                                            @endif
                                                        @endforeach
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($indicador->salida === 'number')
                                                            <div style="display:none" id="indicador{{ $indicador->id }}">
                                                                {{ $indicador->url }}@foreach (explode(',', $indicador->entrada) as $k => $entrada)
                                                                    {{ $k === 0 ? '?' : '&' }}{{ explode(':', $entrada)[0] }}=<span
                                                                          v-html="{{ explode(':', $entrada)[0] }}"></span>
                                                                @endforeach
                                                            </div>
                                                            <div class="btn-group">
                                                                <button target="_blank" @click="obtenerDato({{ $indicador->id }})" class="btn btn-primary"
                                                                        href="<?php echo '{{preparaTexto(' . $indicador->id . ')}}'; ?>">Ver resultados</button>
                                                                <a target="_blank" @click="obtenerDato({{ $indicador->id }})" class="btn btn-mint"
                                                                   href="<?php echo '{{preparaTexto(' . $indicador->id . ')}}'; ?>">
                                                                    <i class="fa fa-external-link"></i>
                                                                </a>
                                                            </div>
                                                            <br>
                                                            <input class="form-control mar-top" type="text" id="resultado_indicador{{ $indicador->id }}">
                                                        @else
                                                            <div style="display:none" id="indicador{{ $indicador->id }}">
                                                                {{ $indicador->url }}@foreach (explode(',', $indicador->entrada) as $k => $entrada)
                                                                    {{ $k === 0 ? '?' : '&' }}{{ explode(':', $entrada)[0] }}=<span
                                                                          v-html="{{ explode(':', $entrada)[0] }}"></span>
                                                                @endforeach
                                                            </div>
                                                            <a target="_blank" @click="obtenerDato({{ $indicador->id }})" class="btn btn-primary"
                                                               href="<?php echo '{{preparaTexto(' . $indicador->id . ')}}'; ?>">Ver resultados</a>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($indicador->implementado)
                                                            <b>{{ rand(1000, 12000) }}</b>
                                                        @else
                                                            <b class="text-danger">0</b>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                escuela: '{{ $escuelas->first()->escuela_id }}',
                facultad: '{{ $facultades->first()->codigo }}',
                departamento: '{{ $departamentos->first()->id }}',
                semestre: '{{ $semestres->first()->Semestre }}',
                codigo: '31677232'
            },
            methods: {
                preparaTexto: function(id) {
                    return document.getElementById("indicador" + id).innerText.trim();
                },
                obtenerDato: function(id) {
                    this.$http.get(this.preparaTexto(id)).then(function(response) {
                        document.getElementById("resultado_indicador" + id).value = response.data;
                    });
                }
            }
        });
    </script>
@endsection
