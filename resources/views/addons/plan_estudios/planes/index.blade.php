@extends('layouts.addons.plan_estudios.app')
@section('content')
    <div class="row" id="app">
        <div class="col-12 col-sm-10">
            @foreach ($planes->groupBy('grupo_id') as $grupo)
                
            <div class="panel panel-bordered-default">
                <div class="panel-heading text-center">
                    <h3 class="panel-title"><b>{{$grupo[0]->denominacion}}</b></h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th width="5%">N°</th>
                                        <th width="40%">Escuela</th>
                                        <th width="10%">Currícula</th>
                                        <th>Denominación</th>
                                        <th width="20%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($grupo as $key => $plan)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $plan->escuela->nombre }}</td>
                                            <td>{{ $plan->curricula }}</td>
                                            <td>{{ $plan->denominacion }}</td>
                                            <td>
                                                @if ($plan->id < 30)
                                                    <ui-button color="green" icon="edit"
                                                        href="{{ route('plan_estudios.plan.edit', [$plan, 'old' => 1]) }}">
                                                        Modificar</ui-button>
                                                @else
                                                    @if (user()->can('edit', $plan))
                                                        <ui-button color="primary" icon="edit"
                                                            href="{{ route('plan_estudios.plan.edit', [$plan]) }}">Modificar
                                                        </ui-button>
                                                        <!--ui-button color="green" type="secondary" href="/escuela/{{ $plan->escuela_id }}/plan_estudios" icon="edit">Modificar con formato antiguo</ui-button-->
                                                    @endif
                                                @endif
                                                @if (user()->esPlanesEstudios())
                                                    <ui-button color="green" icon="edit"
                                                        href="{{ route('plan_estudios.plan.observaciones', $plan) }}">
                                                        Observaciones</ui-button>
                                                @endif
                                                @if ($plan->id < 30)
                                                    <ui-button color="green" type="secondary"
                                                        href="/escuela/{{ $plan->escuela_id }}/verplan" icon="list">Ver
                                                        plan</ui-button>
                                                @else
                                                    @if ($plan->grupo_id != 3 && $plan->grupo_id != 4)
                                                        <ui-button color="primary" type="secondary"
                                                            href="{{ route('plan_estudios.plan.show', $plan) }}"
                                                            icon="list">
                                                            Resumen</ui-button>
                                                        @if (user()->administrador())
                                                            <ui-button color="primary" type="secondary"
                                                                href="{{ route('plan_estudios.plan.show', [$plan, 'download' => '1']) }}"
                                                                icon="list">Descargar</ui-button>
                                                        @endif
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
            @endforeach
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
