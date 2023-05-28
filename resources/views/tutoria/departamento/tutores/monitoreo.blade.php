@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Designar tutores
            <div class="text-subtitle2 text-weight-light">
                {{$departamento->nombre}}, {{$semestre}}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <q-btn icon="cloud_download" flat @click="exportar = !exportar">
        <q-tooltip anchor="center left" self="center right">Exportar datos</q-tooltip>
    </q-btn>
@endsection
@section('content')
    <q-card square class="relative-position" :flat="$q.screen.lt.md">
        <q-card-section>
            @include('tutoria.departamento._selector_departamentos', [
            'ruta' => "'/tutoria/departamento/'+departamento_id+'/tutores/monitoreo?semestre='+semestre", 'printable' => true
            ])
        </q-card-section>
        <q-separator inset></q-separator>
        <q-card-section>
            <input type="hidden" id="departamento_id" value="{{$departamento->id}}">
            <input type="hidden" id="semestre" value="{{$semestre}}">
            <input type="hidden" id="ruta_index"
                   value="{{route('api.tutoria.departamento.tutores.monitoreo', [$departamento])}}">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <q-table :columns="columnas" :data="docentes" row-key="id" :filter="filtro" title="Docentes"
                             flat dense bordered separator="vertical" :pagination.sync="pagination" :visible-columns="visibleColumns">
                        <template #top-right>
                            <q-input dense debounce="300" v-model="filtro" placeholder="Buscar">
                                <template #append>
                                    <q-icon name="search"></q-icon>
                                </template>
                            </q-input>
                        </template>
                        <q-tr slot="body" slot-scope="props" :props="props">
                            <q-td key="codigo" :props="props">@{{ props.row.codigo }}</q-td>
                            <q-td key="nombre_completo" :props="props">@{{ props.row.nombre_completo }}</q-td>
                            <q-td key="condicion" :props="props">@{{ props.row.condicion.nombre }}</q-td>
                            <q-td key="tiene_carga" :props="props">
                                <q-badge v-if="props.row.tiene_carga" color="positive"
                                         label="Con carga"></q-badge>
                                <q-badge v-else color="negative" label="Sin carga"></q-badge>
                            </q-td>
                            <q-td key="es_tutor" :props="props">
                                <q-badge v-if="props.row.es_tutor" color="positive" label="Tutor"></q-badge>
                                <q-badge v-else color="negative" label="No es tutor"></q-badge>
                            </q-td>
                            <q-td key="tutorados" :props="props"> @{{ props.row.tutorados }} </q-td>
                            <q-td key="seguimientos_tutorados" :props="props"> @{{ props.row.seguimientos_tutorados }} </q-td>
                            <q-td key="seguimientos_tutorados_sin" :props="props"> @{{props.row.tutorados - props.row.seguimientos_tutorados }} </q-td>
                            <q-td key="seguimientos" :props="props"> @{{ props.row.seguimientos }} </q-td>
                            <q-td key="informes_tutorados" :props="props"> @{{ props.row.informes_tutorados }} </q-td>
                            <q-td key="informes_tutorados_sin" :props="props"> @{{ props.row.tutorados - props.row.informes_tutorados }} </q-td>
                            <q-td key="informes" :props="props"> @{{ props.row.informes }} </q-td>
                        </q-tr>
                    </q-table>
                </div>
            </div>
        </q-card-section>
        <q-inner-loading :showing="loading">
            <q-spinner size="50px" color="primary"></q-spinner>
        </q-inner-loading>
    </q-card>
    <usako-exportar :columnas="columnas" :items="docentes" :mostrar="exportar" @hide="exportar = false" persistent
                    nombre_archivo="Tutores por departamento {{$departamento->nombre}}, {{$semestre}}">
        <table id="tabla_exportar">
            <thead>
            <tr>
                <th v-for="columna in columnas" v-if="columna.exportable">@{{ columna.label }}</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="docente in docentes">
                <td v-if="columnas[0].exportable">@{{ docente.codigo }}</td>
                <td v-if="columnas[1].exportable">@{{ docente.nombre_completo }}</td>
                <td v-if="columnas[2].exportable">@{{ docente.condicion.nombre}}</td>
                <td v-if="columnas[3].exportable">@{{ docente.tiene_carga?'Sí':'No' }}</td>
                <td v-if="columnas[4].exportable">@{{ docente.es_tutor?'Sí':'No' }}</td>
                <td v-if="columnas[5].exportable">@{{ docente.tutorados }}</td>
                <td v-if="columnas[6].exportable">@{{ docente.seguimientos_tutorados }}</td>
                <td v-if="columnas[7].exportable">@{{ docente.tutorados - docente.seguimientos_tutorados }}</td>
                <td v-if="columnas[8].exportable">@{{ docente.seguimientos }}</td>
                <td v-if="columnas[9].exportable">@{{ docente.informes_tutorados }}</td>
                <td v-if="columnas[7].exportable">@{{ docente.tutorados - docente.informes_tutorados }}</td>
                <td v-if="columnas[11].exportable">@{{ docente.informes }}</td>
            </tr>
            </tbody>
        </table>
    </usako-exportar>
@endsection
@section('js')
    <script src="{{asset('js/tutoria/departamento/tutores/monitoreo.js')}}"></script>
@endsection