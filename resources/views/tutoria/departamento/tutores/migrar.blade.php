@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Designar tutores
            <div class="text-subtitle2 text-weight-light">
                {{ $departamento->nombre }}, {{ $semestre }}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    <q-card square class="relative-position" :flat="$q.screen.lt.md">
        <q-card-section>
            @include('tutoria.departamento._selector_departamentos', [
                'ruta' => "'/tutoria/departamento/'+departamento_id+'/migrar?semestre='+semestre",
                'printable' => true,
            ])
        </q-card-section>
        <q-separator inset></q-separator>
        <q-card-section>
            <input type="hidden" id="departamento_id" value="{{ $departamento->id }}">
            <input type="hidden" id="semestre" value="{{ $semestre }}">
            <input type="hidden" id="ruta_index"
                value="{{ route('api.tutoria.departamento.tutores.index', [$departamento]) }}">
            <div class="row q-col-gutter-md items-center">
                <div class="col-12">
                    <q-banner :class="$q.dark.isActive ? 'bg-grey-9' : 'bg-grey-3'">
                        <template v-slot:avatar>
                            <q-icon name="info" color="primary" />
                        </template>
                        Seleccione el semestre del cual desea migrar los tutorados, compruebe las asignaciones
                        en la vista previa y presione migrar para completar el proceso.
                    </q-banner>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <q-select label="Semestre del que migrar" v-model="semestre_nuevo" :options="semestres"
                        option-value="Semestre" option-label="Semestre" :options-dense="true" emit-value outlined dense
                        square>
                    </q-select>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <q-checkbox label="Incluir docentes nombrados" v-model="incluir_nombrados" outlined dense square>
                    </q-checkbox>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <q-checkbox label="Incluir docentes contratados" v-model="incluir_contratados" outlined dense square>
                    </q-checkbox>
                </div>
                <div class="col-8" v-if="docentes.length > 0">
                    <div class="text-h5">Docentes que se migrarán</div>
                </div>
                <div class="col-4 text-right" v-if="docentes.length > 0">
                    <q-btn color="primary" label="Migrar tutores" @click="migrarTutores"></q-btn>
                </div>
                <div class="col-md-12 col-xs-12" v-if="docentes.length > 0">
                    <q-table :columns="columnas" :data="docentes" row-key="id" :filter="filtro"
                        title="Docentes" flat dense bordered separator="vertical" :pagination.sync="pagination"
                        :visible-columns="visibleColumns">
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
                                <q-badge v-if="props.row.tiene_carga" color="positive" label="Con carga"></q-badge>
                                <q-badge v-else color="negative" label="Sin carga"></q-badge>
                            </q-td>
                            <q-td key="es_tutor" :props="props">
                                <q-badge v-if="props.row.es_tutor" color="positive" label="Sí"></q-badge>
                                <q-badge v-else color="negative" label="No"></q-badge>
                            </q-td>
                            <q-td key="tutorados" :props="props">
                                @{{ props.row.tutorados }}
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
  
@endsection
@section('js')
    <script src="{{ asset('js/tutoria/departamento/tutores/migrar.js?2') }}"></script>
@endsection
