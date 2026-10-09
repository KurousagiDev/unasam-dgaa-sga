@php
    $periodo = isset($periodo) ? $periodo : false;
    $fecha = isset($fecha) ? $fecha : false;
@endphp

<h6 class="mb-2 {{ isset($titulo) && $titulo !== reset(array_filter([$titulo])) ? 'mt-4' : '' }}">{{ $titulo }}</h6>
@if ($items->count())
    <div class="table-responsive {{ $periodo || $fecha ? 'mb-0' : 'mb-0' }}">
        <table class="table table-sm table-bordered align-middle mb-4">
            <thead>
                <tr>
                    @foreach ($campos as $label)
                        <th>{{ $label }}</th>
                    @endforeach
                    @if ($periodo)
                        <th>Período</th>
                    @endif
                    @if ($fecha)
                        <th>Fecha</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        @foreach ($campos as $attr => $label)
                            <td>{{ $item->{$attr} }}</td>
                        @endforeach
                        @if ($periodo)
                            <td class="text-nowrap">
                                {{ $item->inicio ? \Carbon\Carbon::parse($item->inicio)->format('d/m/Y') : '' }}
                                —
                                {{ $item->fin ? \Carbon\Carbon::parse($item->fin)->format('d/m/Y') : '' }}
                            </td>
                        @endif
                        @if ($fecha)
                            <td class="text-nowrap">
                                {{ $item->fecha ? \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') : '—' }}
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="text-muted mb-4">Sin registros.</p>
@endif
