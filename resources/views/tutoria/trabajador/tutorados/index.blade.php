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
                                     flat bordered separator="vertical">
                                <template #top-right>
                                    <q-input dense debounce="300" v-model="filtro" placeholder="Buscar">
                                        <template #append>
                                            <q-icon name="search"></q-icon>
                                        </template>
                                    </q-input>
                                </template>
                                <q-tr slot="body" slot-scope="props" :props="props">
                                    <q-td key="foto" :props="props">
                                        <q-avatar>
                                            <q-img :src="'/res/fotos/'+props.row.alumno.codigo+'.jpg'"
                                                   class="fit">
                                                <template v-slot:error>
                                                    <q-img src="/images/av3.png"
                                                           v-if="props.row.alumno.sexo == 'M'"></q-img>
                                                    <q-img src="/images/av6.png"
                                                           v-if="props.row.alumno.sexo == 'F'"></q-img>
                                                </template>
                                            </q-img>
                                        </q-avatar>
                                    </q-td>
                                    <q-td key="codigo" :props="props">@{{ props.row.alumno.codigo }}</q-td>
                                    <q-td key="nombre_completo"
                                          :props="props">@{{ props.row.alumno.nombre_completo }}</q-td>

                                    <q-td key="celular" :props="props">@{{ props.row.alumno.celular }}</q-td>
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
                                    <q-td key="constancia" :props="props">
                                        <q-btn v-if="props.row.seguimientos > 0" size="sm" label="Constancia" color="primary" flat type="a" target="_blank"
                                               :href="'/tutoria/escuela/'+props.row.escuela_id+'/constancia/'+ props.row.id"></q-btn>
                                    </q-td>
                                </q-tr>
                            </q-table>
                        </div>
                    </div>
                </q-card-section>
            </q-card>
        </div>
    </div>
    <usako-exportar :columnas="columnas" :items="tutorados" :mostrar="exportar" @hide="exportar = false">
    <table id="tabla_exportar">
        <thead>
        <tr>
            <th v-for="columna in columnas" v-if="columna.exportable">@{{ columna.label }}</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="tutorado in tutorados">
            <td v-if="columnas[0].exportable">@{{ tutorado.alumno.codigo }}</td>
            <td v-if="columnas[1].exportable">@{{ tutorado.alumno.codigo }}</td>
            <td v-if="columnas[2].exportable">@{{ tutorado.alumno.nombre_completo }}</td>
            <td v-if="columnas[3].exportable">@{{ tutorado.alumno.celular }}</td>
            <td v-if="columnas[4].exportable">@{{ tutorado.alumno.sexo }}</td>
            <td v-if="columnas[5].exportable">@{{ tutorado.tiene_ficha?'Sí':'No' }}</td>
            <td v-if="columnas[6].exportable">@{{ tutorado.seguimientos }}</td>
            <td v-if="columnas[7].exportable">@{{ tutorado.informes }}</td>
        </tr>
        </tbody>
    </table>
    </usako-exportar>

@endsection
@section('js')
    <script src="{{asset('js/tutoria/trabajador/tutorados/index.js?3')}}"></script>
@endsection