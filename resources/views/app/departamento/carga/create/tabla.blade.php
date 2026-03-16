<div class="col-12 table-responsive">
    <table class="table table-hover table-sm table-bordered" id="table_teoria" style="width: 100%; font-size: 11px">
        <thead>
            <tr>
                <th>N°</th>
                <th>Escuela</th>
                <th>Código</th>
                <th>Cur</th>
                <th>Curso</th>
                <th>Ci</th>
                <th>HT</th>
                <th>HP</th>
                <th>Tipo</th>
                <th><span data-bs-title="Prematriculados + Ingresantes" data-bs-toggle="tooltip">Alu.</span></th>
                <th><span data-bs-title="Ingresantes" data-bs-toggle="tooltip">Ingre</span></th>
                <th>T</th>
                <th>Secciones (T)</th>
                <th>I</th>
                <th>Grupos (P)</th>
                <th>P</th>
            </tr>
        </thead>
        <tbody>
            <template v-for="(curso, index) in {{ $cursos }}">
                <template v-if="curso.secciones && curso.secciones.length != 0">
                    <template v-for="(seccion, index2) in curso.secciones">
                        <tr v-for="(grupo, index3) in seccion.grupos">
                        <td style="white-space: nowrap;" v-if="index2 == 0 && index3 == 0" class="text-thin"
                            :rowspan="obtenerLongitud(curso)">
                            @{{ index + 1 }}
                        </td>
                        <td style="white-space: nowrap;" v-if="index2 == 0 && index3 == 0" class="text-thin"
                            :rowspan="obtenerLongitud(curso)">@{{ curso.abreviatura_escuela }}</td>
                        <td style="" v-if="index2 == 0 && index3 == 0"
                            :rowspan="obtenerLongitud(curso)">@{{ curso.Curso }}</td>
                        <td v-if="index2 == 0 && index3 == 0" class="text-thin"
                            :rowspan="obtenerLongitud(curso)">@{{ curso.Curricula }}</td>
                        <td width="30%" v-if="index2 == 0 && index3 == 0" class="text-bold"
                            :rowspan="obtenerLongitud(curso)">
                            <b>@{{ curso.Nombre }}</b>
                        </td>
                        <td v-if="index2 == 0 && index3 == 0" class="text-thin"
                            :rowspan="obtenerLongitud(curso)">@{{ curso.Ciclo }}</td>
                        <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                            class="text-end">@{{ curso.HorasTeoria }}</td>
                        <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                            class="text-end">@{{ curso.HorasPractica }}</td>
                        <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                            class="text-center text-thin">
                            <div class="badge bg-secondary"
                                 :data-bs-title=" curso.virtual == 0 ? 'Presencial' : (curso.virtual == 1 ? 'No Presencial' : 'Semipresencial')"
                                 data-bs-toggle="tooltip">
                                @{{ curso.virtual == 0 ? 'P' : (curso.virtual == 1 ? 'NP' : 'SP') }}
                            </div>
                        </td>

                        @if (existe_semestre_adelanto() && $semestre === semestre_adelanto())
                            <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                                class="text-center text-thin">
                                <span class="badge bg-success"
                                      data-bs-title="Suficientes secciones programadas"
                                      data-bs-toggle="tooltip"
                                      v-if="curso.prediccion_matriculados <= curso.secciones.length * 40">@{{ curso.prediccion_matriculados }}</span>
                                <span class="badge bg-warning text-dark"
                                      data-bs-title="No hay suficientes secciones programadas"
                                      data-bs-toggle="tooltip"
                                      v-if="curso.prediccion_matriculados > curso.secciones.length * 40">@{{ curso.prediccion_matriculados }}</span>
                                {{-- }}
                                                                       <span class="label label-primary" style="font-size:11px" data-bs-toggle="tooltip"
                                                                             data-bs-title="Matriculados / Prematriculados">
                                                                           @{{ curso.pre_matriculados_con_pago }}/
                                                                           @{{ curso.pre_matriculados + curso.ingresantes }}</span> --}}
                            </td>
                        @else
                            <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                                class="text-center text-thin">
                                <span class="badge bg-success"
                                      data-bs-title="Suficientes secciones programadas"
                                      data-bs-toggle="tooltip"
                                      v-if="curso.pre_matriculados + curso.ingresantes<= curso.secciones.length * 40">@{{ curso.pre_matriculados + curso.ingresantes }}</span>
                                <span class="badge bg-warning text-dark"
                                      data-bs-title="No hay suficientes secciones programadas"
                                      data-bs-toggle="tooltip"
                                      v-if="curso.pre_matriculados + curso.ingresantes> curso.secciones.length * 40">@{{ curso.pre_matriculados + curso.ingresantes }}</span>
                                {{-- }}
                                                                   <span class="label label-primary" style="font-size:11px" data-bs-toggle="tooltip"
                                                                         data-bs-title="Matriculados / Prematriculados">
                                                                       @{{ curso.pre_matriculados_con_pago }}/
                                                                       @{{ curso.pre_matriculados + curso.ingresantes }}</span> --}}
                            </td>
                        @endif

                        <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                            class="text-center text-thin">
                            <span class="badge bg-info"
                                 data-bs-title="Número de ingresantes según Oficina de Admisión"
                                 data-bs-toggle="tooltip">@{{ curso.ingresantes }}</span>
                        </td>
                        <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)">
                            <button class="btn btn-sm btn-outline-primary"
                                    @click.prevent="agregarSeccion(curso.secciones, curso)"
                                    title="Agregar sección"><i class="pli-add"></i>
                            </button>
                        </td>
                        <td v-if="index3 == 0"
                            :rowspan="seccion.grupos ? seccion.grupos.length : 1">
                            <a href="#" v-if="seccion.modificable" class="btn-link"
                               @click.prevent="modificarSeccion(seccion, curso.secciones, curso)">
                                (@{{ seccion.Seccion }})
                                - @{{ seccion.nombre_docente }} - (@{{ seccion.Matriculado }}) -
                                [@{{ seccion.tipo }}]</a>
                            <span v-if="!seccion.modificable">(@{{ seccion.Seccion }}
                                ) - @{{ seccion.nombre_docente }} - (@{{ seccion.Matriculado }}
                                ) - [@{{ seccion.tipo }} ]</span>
                        </td>
                        <td>
                            <button class="btn btn-primary btn-sm w-100"
                                    @click="integrarSeccion(seccion, curso, true)"
                                    v-if="seccion.tipo != 'H'">
                                I
                            </button>
                        </td>
                        <td>
                            <a href="#" v-if="grupo.modificable" class="btn-link text-decoration-none"
                               @click.prevent="modificarGrupo(grupo, seccion.grupos)">
                                (@{{ grupo.Grupo }}) - @{{ grupo.Nombredocente }}
                            </a>
                            <span v-if="!grupo.modificable">(@{{ grupo.Grupo }}
                                ) - @{{ grupo.Nombredocente }}</span>
                        </td>
                        <td v-if="index3 == 0"
                            :rowspan="seccion.grupos ? seccion.grupos.length : 1">
                            <button class="btn btn-sm btn-outline-primary"
                                    @click.prevent="agregarGrupo(seccion, curso)"
                                    title="Agregar grupo"><i class="pli-add"></i>
                            </button>
                        </td>
                    </tr>
                    <tr v-if="seccion.grupos.length == 0 && !(cursos_con_carga && (curso.pre_matriculados + curso.ingresantes) <= 0)">
                        <td style="white-space: nowrap;" v-if="index2 == 0"
                            :rowspan="obtenerLongitud(curso)">@{{ index + 1 }}
                        </td>
                        <td style="white-space: nowrap;" v-if="index2 == 0 "
                            :rowspan="obtenerLongitud(curso)">@{{ curso.abreviatura_escuela }}</td>
                        <td style="" v-if="index2 == 0 "
                            :rowspan="obtenerLongitud(curso)">@{{ curso.Curso }}</td>
                        <td v-if="index2 == 0 "
                            :rowspan="obtenerLongitud(curso)">@{{ curso.Curricula }}</td>
                        <td width="30%" v-if="index2 == 0 "
                            :rowspan="obtenerLongitud(curso)">
                            <b>@{{ curso.Nombre }}</b>
                        </td>
                        <td v-if="index2 == 0 "
                            :rowspan="obtenerLongitud(curso)">@{{ curso.Ciclo }}</td>
                        <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)"
                            class="text-end">@{{ curso.HorasTeoria }}</td>
                        <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)"
                            class="text-end">@{{ curso.HorasPractica }}</td>
                        <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)"
                            class="text-center">
                            <div class="badge bg-secondary"
                                 :data-bs-title=" curso.virtual == 0 ? 'Presencial' : (curso.virtual == 1 ? 'No Presencial' : 'Semipresencial')"
                                 data-bs-toggle="tooltip">
                                @{{ curso.virtual == 0 ? 'P' : (curso.virtual == 1 ? 'NP' : 'SP') }}
                            </div>
                        </td>

                        @if (existe_semestre_adelanto() && $semestre === semestre_adelanto())
                            <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)"
                                class="text-center">
                                <div class="badge bg-success"
                                     data-bs-title="Suficientes secciones programadas"
                                     data-bs-toggle="tooltip"
                                     v-if="curso.prediccion_matriculados <= curso.secciones.length * 40">@{{ curso.prediccion_matriculados }}</div>
                                <div class="badge bg-warning text-dark"
                                     data-bs-title="No hay suficientes secciones programadas"
                                     data-bs-toggle="tooltip"
                                     v-if="curso.prediccion_matriculados > curso.secciones.length * 40">@{{ curso.prediccion_matriculados }}</div>
                                {{-- }}        <span class="label label-primary" style="font-size:11px"
                                      data-bs-toggle="tooltip"
                                      data-bs-title="Matriculados / Prematriculados">
                                    @{{ curso.pre_matriculados_con_pago }}/
                                    @{{ curso.pre_matriculados + curso.ingresantes }}</span> --}}
                            </td>
                        @else
                            <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)"
                                class="text-center">
                                <div class="badge bg-success"
                                     data-bs-title="Suficientes secciones programadas"
                                     data-bs-toggle="tooltip"
                                     v-if="curso.pre_matriculados + curso.ingresantes<= curso.secciones.length * 40">@{{ curso.pre_matriculados + curso.ingresantes }}</div>
                                <div class="badge bg-warning text-dark"
                                     data-bs-title="No hay suficientes secciones programadas"
                                     data-bs-toggle="tooltip"
                                     v-if="curso.pre_matriculados + curso.ingresantes> curso.secciones.length * 40">@{{ curso.pre_matriculados + curso.ingresantes }}</div>
                                {{-- }}        <span class="label label-primary" style="font-size:11px"
                                  data-bs-toggle="tooltip"
                                  data-bs-title="Matriculados / Prematriculados">
                                @{{ curso.pre_matriculados_con_pago }}/
                                @{{ curso.pre_matriculados + curso.ingresantes }}</span> --}}
                            </td>
                        @endif
                        <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)">
                            <div class="badge bg-info"
                                 data-bs-title="Número de ingresantes según Oficina de Admisión al 01 de abril de 2019"
                                 data-bs-toggle="tooltip">@{{ curso.ingresantes }}</div>
                        </td>
                        <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)">
                            <button class="btn btn-sm btn-outline-primary"
                                    @click.prevent="agregarSeccion(curso.secciones, curso)"
                                    title="Agregar sección"><i class="pli-add"></i>
                            </button>
                        </td>
                        <td>
                            <a href="#" v-if="seccion.modificable"
                               @click.prevent="modificarSeccion(seccion, curso.secciones, curso)">(@{{ seccion.Seccion }}
                                )
                                - @{{ seccion.nombre_docente }} - (@{{ seccion.Matriculado }}) -
                                [@{{ seccion.tipo }}]</a>
                            <span v-if="!seccion.modificable">(@{{ seccion.Seccion }}
                                )
                                - @{{ seccion.nombre_docente }} - (@{{ seccion.Matriculado }}) -
                                [@{{ seccion.tipo }}]</span>
                        </td>
                        <td>
                            <button class="btn btn-info btn-sm w-100"
                                    v-on:click="integrarSeccion(seccion, curso, true)"
                                    v-if="seccion.tipo != 'H'">
                                I
                            </button>
                        </td>
                        <td>
                            <a href="#"
                               @click.prevent="modificarGrupo(grupo, seccion.grupos)">
                                No hay grupos en esta sección
                            </a>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary"
                                    @click.prevent="agregarGrupo(seccion, curso)"
                                    title="Agregar grupo"><i class="pli-add"></i>
                            </button>
                        </td>
                    </tr>
                    </template>
                </template>
                <template v-if="curso.secciones.length == 0 && !(cursos_con_carga && (curso.pre_matriculados + curso.ingresantes) <= 0)">
                    <tr>
                        <td style="white-space: nowrap;">@{{ index + 1 }}
                        </td>
                        <td style="white-space: nowrap;">@{{ curso.abreviatura_escuela }}</td>
                        <td style="white-space: nowrap;">@{{ curso.Curso }}</td>
                        <td>@{{ curso.Curricula }}</td>
                        <td width="30%">
                            <b>@{{ curso.Nombre }}</b>
                        </td>
                        <td>@{{ curso.Ciclo }}</td>
                        <td class="text-end">@{{ curso.HorasTeoria }}</td>
                        <td class="text-end">@{{ curso.HorasPractica }}</td>
                        <td class="text-center">
                            <div class="badge bg-secondary"
                                 :data-bs-title=" curso.virtual == 0 ? 'Presencial' : (curso.virtual == 1 ? 'No Presencial' : 'Semipresencial')"
                                 data-bs-toggle="tooltip">
                                @{{ curso.virtual == 0 ? 'P' : (curso.virtual == 1 ? 'NP' : 'SP') }}
                            </div>
                        </td>
                        @if (existe_semestre_adelanto() && $semestre === semestre_adelanto())
                            <td class="text-center">
                                <span class="badge bg-danger"
                                      data-bs-title="No hay secciones programadas"
                                      data-bs-toggle="tooltip">@{{ curso.prediccion_matriculados }}</span>
                            </td>
                        @else
                            <td class="text-center">
                                <span class="badge bg-danger"
                                      data-bs-title="No hay secciones programadas"
                                      data-bs-toggle="tooltip">@{{ curso.pre_matriculados + curso.ingresantes }}</span>
                            </td>
                        @endif
                        <td class="text-center">
                            <div class="badge bg-info"
                                 data-bs-title="Número de ingresantes según Oficina de Admisión"
                                 data-bs-toggle="tooltip">@{{ curso.ingresantes }}</div>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary"
                                    @click.prevent="agregarSeccion(curso.secciones, curso)"
                                    title="Agregar sección"><i class="pli-add"></i>
                            </button>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </template>
            </template>
        </tbody>
    </table>
</div>
