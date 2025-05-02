@extends('plan_estudios::layouts.app')

@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Todas las escuelas</a></li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Plan de estudios</h1>
    <p class="lead">Lista de todos los planes de estudios modificables de las escuelas.</p>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-12 col-sm-10">
            <div class="card mb-4 border">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="planesTab" role="tablist">
                        @php
                            $firstTab = true;
                            $gruposArray = $planes->groupBy('grupo_id')->toArray();
                            $grupoIds = array_keys($gruposArray);
                        @endphp
                        
                        @foreach ($planes->groupBy('grupo_id') as $grupo_id => $grupo)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $firstTab ? 'active' : '' }}" 
                                        id="grupo-{{ $grupo_id }}-tab" 
                                        data-bs-toggle="tab" 
                                        data-bs-target="#grupo-{{ $grupo_id }}" 
                                        type="button" 
                                        role="tab" 
                                        aria-controls="grupo-{{ $grupo_id }}" 
                                        aria-selected="{{ $firstTab ? 'true' : 'false' }}">
                                    {{ $grupo[0]->denominacion }}
                                </button>
                            </li>
                            @php
                                if ($firstTab) {
                                    $firstTab = false;
                                }
                            @endphp
                        @endforeach
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="planesTabContent">
                        @php
                            $firstTab = true;
                        @endphp
                        
                        @foreach ($planes->groupBy('grupo_id') as $grupo_id => $grupo)
                            <div class="tab-pane fade {{ $firstTab ? 'show active' : '' }}" 
                                 id="grupo-{{ $grupo_id }}" 
                                 role="tabpanel" 
                                 aria-labelledby="grupo-{{ $grupo_id }}-tab">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th style="width: 5%">N°</th>
                                                <th style="width: 40%">Escuela</th>
                                                <th style="width: 10%">Currícula</th>
                                                <th>Denominación</th>
                                                <th style="width: 20%"></th>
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
                            @php
                                if ($firstTab) {
                                    $firstTab = false;
                                }
                            @endphp
                        @endforeach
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
