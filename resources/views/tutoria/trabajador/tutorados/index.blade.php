@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Estudiantes tutorados
            <div class="text-subtitle2 text-weight-light">
                {{$trabajador->NombreCompleto}}, {{$semestre}}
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
        <div class="col-md-12 col-xs-12">
            <q-card :flat="$q.screen.lt.md">
                <q-card-section>
                    <input type="hidden" id="ruta_index"
                           value="{{route('api.tutoria.trabajador.tutorados.index', $trabajador->Trabajador)}}">
                    <input type="hidden" id="semestre" value="{{$semestre}}">
                    @include('tutoria.tutorado._selector_semestre', ['ruta' => "'/tutoria/trabajador/".$trabajador->Trabajador."/tutorados?semestre='+semestre"])
                </q-card-section>
                <q-separator inset></q-separator>
                <q-card-section>
                    <div class="row">
                        <div class="col-xs-12 col-md-12">
                            <q-table :columns="columnas" :data="tutorados" row-key="id" :filter="filtro"
                                     flat bordered dense separator="vertical">
                                <template #top-right>
                                    <q-input dense debounce="300" v-model="filtro" placeholder="Buscar">
                                        <template #append>
                                            <q-icon name="search"></q-icon>
                                        </template>
                                    </q-input>
                                </template>
                                <q-tr slot="body" slot-scope="props" :props="props">
                                    <q-td key="codigo" :props="props">@{{ props.row.alumno.codigo }}</q-td>
                                    <q-td key="nombre_completo"
                                          :props="props">@{{ props.row.alumno.nombre_completo }}</q-td>
                                    <q-td key="sexo" :props="props">
                                        <q-avatar square v-if="props.row.alumno.sexo == 'M'" size="24px" color="primary"
                                                  text-color="white">M
                                        </q-avatar>
                                        <q-avatar square v-if="props.row.alumno.sexo == 'F'" size="24px" color="pink-12"
                                                  text-color="white">F
                                        </q-avatar>
                                    </q-td>
                                    <q-td key="ficha" :props="props">
                                        <q-btn type="a"
                                               :href="'/tutoria/alumno/'+ props.row.alumno.codigo +'/ficha/'+props.row.ficha_id"
                                               v-if="props.row.tiene_ficha" flat size="12px" target="_blank"
                                               label="Ver ficha" color="positive"></q-btn>
                                        <q-badge color="white" text-color="negative" label="NO TIENE" v-else></q-badge>
                                    </q-td>
                                    <q-td key="seguimientos" :props="props">
                                        <q-btn type="a" :href="'/tutoria/tutorado/'+ props.row.id +'/seguimientos'"
                                               :label="props.row.seguimientos" color="primary" flat size="12px"></q-btn>
                                    </q-td>
                                    <q-td key="informes" :props="props">
                                        <q-btn type="a" :href="'/tutoria/tutorado/'+ props.row.id +'/informes'"
                                               :label="props.row.informes" color="teal" flat size="12px"></q-btn>
                                    </q-td>
                                </q-tr>
                            </q-table>
                        </div>
                    </div>
                </q-card-section>
            </q-card>
        </div>
    </div>
    <q-dialog v-model="exportar" position="right">
        <q-card>
            <q-card-section class="row items-center no-wrap">
                <div class="text-h6">Exportar datos</div>
            </q-card-section>
            <q-separator inset></q-separator>
            <q-card-section>
                <q-field label="Número de datos a exportar" stack-label>
                    <template v-slot:control>
                        <div class="self-center full-width no-outline" tabindex="0">
                            @{{tutorados.length}}
                        </div>
                    </template>
                </q-field>
                <q-list dense bordered class="q-mt-md">
                    <q-item-label header>Columnas exportables</q-item-label>
                    <q-item v-for="columna in columnas" clickable v-ripple :key="columna.name">
                        <q-item-section avatar style="min-width: 10px">
                            <q-avatar color="primary" text-color="white" size="18px"
                                      icon="mdi-arrow-right-thick">
                            </q-avatar>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>@{{ columna.label }}</q-item-label>
                        </q-item-section>
                    </q-item>
                </q-list>
            </q-card-section>
            <q-card-actions align="between">
                <q-btn color="primary" flat label="Excel" icon="mdi-file-excel"
                       @click="exportaTablaExcel('tabla_exportar','Tutorados')"></q-btn>
                <q-btn color="primary" flat label="Pdf" icon="mdi-file-pdf"></q-btn>
                <q-btn color="primary" flat label="Copiar" icon="file_copy"></q-btn>
            </q-card-actions>
            <q-card-section>
                <table id="tabla_exportar" class="q-table" v-show="ver_tabla_exportar">
                    <thead>
                    <tr>
                        <th v-for="columna in columnas">@{{ columna.label }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="tutorado in tutorados">
                        <td>@{{ tutorado.alumno.codigo }}</td>
                        <td>@{{ tutorado.alumno.nombre_completo }}</td>
                        <td>@{{ tutorado.alumno.sexo }}</td>
                        <td>@{{ tutorado.tiene_ficha?'Sí':'No' }}</td>
                        <td>@{{ tutorado.seguimientos }}</td>
                        <td>@{{ tutorado.informes }}</td>
                    </tr>
                    </tbody>
                </table>
            </q-card-section>
        </q-card>
    </q-dialog>
@endsection
@section('js')
    <script src="{{asset('js/tutoria/trabajador/tutorados/index.js')}}"></script>
@endsection