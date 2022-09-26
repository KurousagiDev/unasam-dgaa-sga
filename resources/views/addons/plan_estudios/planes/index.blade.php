@extends('layouts.addons.plan_estudios.app')
@section('content')
    <div class="row" id="app">
        <div class="col-12">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Planes de estudio</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Escuela</th>
                                        <th>Currícula</th>
                                        <th>Denominación</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($planes as $key => $plan)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $plan->escuela->nombre }}</td>
                                            <td>{{ $plan->curricula }}</td>
                                            <td>{{ $plan->denominacion }}</td>
                                            <td>
                                                @if ($plan->id < 30)
                                                    <ui-button color="green" icon="edit" href="{{ route('plan_estudios.plan.edit', [$plan, 'old' => 1]) }}">
                                                        Modificar</ui-button>
                                                @else
                                                    @if (user()->can('edit', $plan))
                                                        <ui-button color="primary" icon="edit" href="{{ route('plan_estudios.plan.edit', [$plan]) }}">Modificar
                                                        </ui-button>
                                                        <!--ui-button color="green" type="secondary" href="/escuela/{{ $plan->escuela_id }}/plan_estudios" icon="edit">Modificar con formato antiguo</ui-button-->
                                                    @endif
                                                @endif
                                                @if (user()->esPlanesEstudios())
                                                    <ui-button color="green" icon="edit" href="{{ route('plan_estudios.plan.observaciones', $plan) }}">
                                                        Observaciones</ui-button>
                                                @endif
                                                @if ($plan->id < 30)
                                                    <ui-button color="green" type="secondary" href="/escuela/{{ $plan->escuela_id }}/verplan" icon="list">Ver
                                                        plan</ui-button>
                                                @else
                                                    <ui-button color="primary" type="secondary" href="{{ route('plan_estudios.plan.show', $plan) }}" icon="list">
                                                        Resumen</ui-button>
                                                    @if (user()->administrador())
                                                        <ui-button color="primary" type="secondary"
                                                                   href="{{ route('plan_estudios.plan.show', [$plan, 'download' => '1']) }}"
                                                                   icon="list">Descargar</ui-button>
                                                    @endif
                                                @endif

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app"
        });
    </script>
@endsection
