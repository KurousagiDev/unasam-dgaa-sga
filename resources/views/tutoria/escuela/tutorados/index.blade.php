@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Asignar tutores
            <div class="text-subtitle2 text-weight-light">
                {{ $escuela->nombre }}, {{ $semestre }}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <q-btn icon="cloud_download" flat @click="exportar = !exportar">
        <q-tooltip anchor="center left" self="center right">Exportar datos</q-tooltip>
    </q-btn>
@endsection
@section('content')
    <div class="row justify-left relative-position">
        <div class="col-12">
            <q-card square>
                <q-card-section>
                    @include('tutoria.escuela._selector_escuelas', [
                        'ruta' => "'/tutoria/escuela/'+escuela_id+'/tutorados?semestre='+semestre",
                        'printable' => true,
                    ])
                </q-card-section>
                <q-separator inset></q-separator>
                <q-card-section>
                    <input type="hidden" id="escuela_id" value="{{ $escuela->id }}">
                    <input type="hidden" id="semestre" value="{{ $semestre }}">
                    <input type="hidden" id="ruta_index"
                           value="{{ route('api.tutoria.escuela.tutorados.index', [$escuela]) }}">
                    <div class="row">
                        <div class="col-12">
                            <q-table :columns="columnas" row-key="id" :data="alumnos" :pagination.sync="pagination"
                                     :filter="filtro" flat bordered dense separator="vertical" :visible-columns="visibleColumns">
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
                                    <q-td key="curricula" :props="props">@{{ props.row.curricula }}</q-td>
                                    <q-td key="sexo" :props="props">
                                        <q-avatar square v-if="props.row.sexo == 'M'" size="24px" color="primary"
                                                  text-color="white">M
                                        </q-avatar>
                                        <q-avatar square v-if="props.row.sexo == 'F'" size="24px" color="pink-12"
                                                  text-color="white">F
                                        </q-avatar>
                                    </q-td>
                                    <q-td key="vez_maxima" :props="props">@{{ props.row.vez_maxima }}</q-td>
                                    <q-td key="cursos_matriculados"
                                          :props="props">@{{ props.row.cursos_matriculados }}</q-td>
                                    <q-td key="creditos_matriculados"
                                          :props="props">@{{ props.row.creditos_matriculados }}</q-td>
                                    <q-td key="tutor_id" class="cursor-pointer">
                                        <q-btn size="12px" color="primary" flat>@{{ props.row.nombre_tutor }}</q-btn>
                                        <q-popup-edit v-model="props.row" persistent @cancel="cancelarDesignacion"
                                                      buttons @save="asignarTutor">
                                            <q-select v-model="props.row.tutor_id" dense square outlined
                                                      :options="tutores"
                                                      option-value="id" option-label="nombre_completo"
                                                      :options-dense="true"
                                                      emit-value map-options outlined dense square>
                                            </q-select>
                                        </q-popup-edit>

                                    </q-td>
                                </q-tr>
                            </q-table>
                        </div>
                    </div>
                </q-card-section>
                <q-inner-loading :showing="loading">
                    <q-spinner size="50px" color="primary"></q-spinner>
                </q-inner-loading>
            </q-card>
        </div>
    </div>
    <usako-exportar :columnas="columnas" :items="alumnos" :mostrar="exportar" @hide="exportar = false"
                    nombre_archivo="Tutorados por escuela {{ $escuela->nombre }}, {{ $semestre }}"></usako-exportar>
@endsection
@section('js')
    <script src="{{ asset('js/tutoria/escuela/tutorados/index.js?' . rand(1, 1000)) }}"></script>
@endsection
