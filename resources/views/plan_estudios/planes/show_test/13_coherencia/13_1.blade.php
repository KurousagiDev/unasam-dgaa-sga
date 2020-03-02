<table class="table table-bordered table-small table-condensed">
    <thead>
    <tr>
        <th class="text-center" width="5%" rowspan="3">Ciclo</th>
        <th class="text-center" rowspan="3">Curso</th>
        <th class="text-center" colspan="{{count($datos_coherencias['competencias_genericas'])}}" rowspan="2">Competencias genéricas</th>
        <th class="text-center" colspan="{{count($datos_coherencias['competencias_especificas'])}}">Competencias específicas</th>
    </tr>
    <tr>
        @foreach($datos_coherencias['areas'] as $area)
            <th class="text-center" colspan="{{count($area['competenciasespecificas'])}}">
                {{ utf8_encode($area->descripcion) }}
            </th>
        @endforeach
    </tr>
    <tr>
        @foreach($datos_coherencias['competencias_genericas'] as $key=>$competencia_generica)
            <th width="5%" class="text-center">
                {{ $key + 1 }}
            </th>
        @endforeach
        <?php  $c = 0  ?>
        @foreach($datos_coherencias['areas'] as $key=>$area)
            @foreach($area['competenciasespecificas'] as $key2=>$competencia_especifica)
                <th width="5%" class="text-center">
                    {{ $c = $c +1 }}
                </th>
            @endforeach
        @endforeach
    </tr>
    </thead>
    <tbody>
    @foreach($datos_coherencias['cursos_coherencias'] as $key=>$curso_coherencia)
        <tr>
            <td class="text-center">{{ utf8_encode($curso_coherencia->ciclo) }}</td>
            <td class="">{{ utf8_encode($curso_coherencia->nombre_curso) }}</td>
            @foreach($datos_coherencias['competencias_genericas'] as $key=>$competencia_generica)
                <td class="text-center pad-no">
                    {{$datos_coherencias['coherencias']['G-'.$curso_coherencia->id.'-'.$competencia_generica->id]['calificacion']}}
                </td>
            @endforeach
            @foreach($datos_coherencias['competencias_especificas'] as $key=>$competencia_especifica)
                <td class="text-center pad-no">
                    {{$datos_coherencias['coherencias']['E-'.$curso_coherencia->id.'-'.$competencia_especifica->id]['calificacion']}}
                </td>
            @endforeach
        </tr>
    @endforeach
    </tbody>
</table>
