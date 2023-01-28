<div class="col-md-12 table-responsive">
    <table class="table table-hover table-condensed table-bordered" id="table_teoria"
           style="width: 100%; font-size: 11px">
        <thead>
            <tr class="bg-gray-dark">
                <th>N°</th>
                <th>Escuela</th>
                <th>Código</th>
                <th>Cur</th>
                <th>Curso</th>
                <th>Ci</th>
                <th>HT</th>
                <th>HP</th>
                <th>Tipo</th>
                <th><span data-original-title="Prematriculados + Ingresantes" data-toggle="tooltip" data-placement="bottom">Alu.</span></th>
                <th><span data-original-title="Ingresantes" data-toggle="tooltip" data-placement="bottom">Ingre</span></th>
                <th>T</th>
                <th>Secciones (T)</th>
                <th>I</th>
                <th>Grupos (P)</th>
                <th>P</th>
            </tr>
        </thead>
        <tbody>
            <template
                      v-for="(index, curso) in {{ $cursos }} | filterBy escuela in 'Escuela'">
                <template v-for="(index2, seccion) in curso.secciones"
                          v-if="curso.secciones.length != 0">
                    <tr v-for="(index3, grupo) in seccion.grupos">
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
                            class="text-right text-thin">@{{ curso.HorasTeoria }}</td>
                        <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                            class="text-right text-thin">@{{ curso.HorasPractica }}</td>
                        <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                            class="text-center text-thin">
                            <div class="label label-default"
                                 :data-original-title=" curso.virtual == 0 ? 'Presencial' : (curso.virtual == 1 ? 'No Presencial' : 'Semipresencial')"
                                 data-toggle="tooltip">
                                @{{ curso.virtual == 0 ? 'P' : (curso.virtual == 1 ? 'NP' : 'SP') }}
                            </div>
                        </td>

                        @if (existe_semestre_adelanto() && $semestre === semestre_adelanto())
                            <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                                class="text-center text-thin">
                                <span class="label label-success"
                                      data-original-title="Suficientes secciones programadas"
                                      data-toggle="tooltip"
                                      v-if="curso.prediccion_matriculados <= curso.secciones.length * 40">@{{ curso.prediccion_matriculados }}</span>
                                <span class="label label-warning"
                                      data-original-title="No hay suficientes secciones programadas"
                                      data-toggle="tooltip"
                                      v-if="curso.prediccion_matriculados > curso.secciones.length * 40">@{{ curso.prediccion_matriculados }}</span>
                                {{-- }}
                                                                       <span class="label label-primary" style="font-size:11px" data-toggle="tooltip"
                                                                             data-original-title="Matriculados / Prematriculados">
                                                                           @{{ curso.pre_matriculados_con_pago }}/
                                                                           @{{ curso.pre_matriculados + curso.ingresantes }}</span> --}}
                            </td>
                        @else
                            <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                                class="text-center text-thin">
                                <span class="label label-success"
                                      data-original-title="Suficientes secciones programadas"
                                      data-toggle="tooltip"
                                      v-if="curso.pre_matriculados + curso.ingresantes<= curso.secciones.length * 40">@{{ curso.pre_matriculados + curso.ingresantes }}</span>
                                <span class="label label-warning"
                                      data-original-title="No hay suficientes secciones programadas"
                                      data-toggle="tooltip"
                                      v-if="curso.pre_matriculados + curso.ingresantes> curso.secciones.length * 40">@{{ curso.pre_matriculados + curso.ingresantes }}</span>
                                {{-- }}
                                                                   <span class="label label-primary" style="font-size:11px" data-toggle="tooltip"
                                                                         data-original-title="Matriculados / Prematriculados">
                                                                       @{{ curso.pre_matriculados_con_pago }}/
                                                                       @{{ curso.pre_matriculados + curso.ingresantes }}</span> --}}
                            </td>
                        @endif

                        <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                            class="text-center text-thin">
                            <div class="label label-info"
                                 data-original-title="Número de ingresantes según Oficina de Admisión al 01 de abril de 2019"
                                 data-toggle="tooltip">@{{ curso.ingresantes }}</div>
                        </td>
                        <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)">
                            <button class="btn btn-xs btn-default btn-hover-primary btn-icon fa fa-plus mar-no"
                                    @click.prevent="agregarSeccion(curso.secciones, curso)"
                                    title="Agregar sección">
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
                            <button class="btn btn-primary btn-block btn-xs"
                                    v-on:click="integrarSeccion(seccion, curso, true)"
                                    v-if="seccion.tipo != 'H'">
                                I
                            </button>
                        </td>
                        <td>
                            <a href="#" v-if="grupo.modificable" class="btn-link"
                               @click.prevent="modificarGrupo(grupo, seccion.grupos)">
                                (@{{ grupo.Grupo }}) - @{{ grupo.Nombredocente }}
                            </a>
                            <span v-if="!grupo.modificable">(@{{ grupo.Grupo }}
                                ) - @{{ grupo.Nombredocente }}</span>
                        </td>
                        <td v-if="index3 == 0"
                            :rowspan="seccion.grupos ? seccion.grupos.length : 1">
                            <button class="btn btn-xs btn-default btn-hover-primary btn-icon fa fa-plus mar-no"
                                    @click.prevent="agregarGrupo(seccion, curso)"
                                    title="Agregar grupo">
                            </button>
                        </td>
                    </tr>
                    <tr v-if="seccion.grupos.length == 0  && !(cursos_con_carga && (curso.pre_matriculados + curso.ingresantes) <= 0)">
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
                            class="text-right">@{{ curso.HorasTeoria }}</td>
                        <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)"
                            class="text-right">@{{ curso.HorasPractica }}</td>
                        <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)"
                            class="text-center">
                            <div class="label label-default"
                                 :data-original-title=" curso.virtual == 0 ? 'Presencial' : (curso.virtual == 1 ? 'No Presencial' : 'Semipresencial')"
                                 data-toggle="tooltip">
                                @{{ curso.virtual == 0 ? 'P' : (curso.virtual == 1 ? 'NP' : 'SP') }}
                            </div>
                        </td>

                        @if (existe_semestre_adelanto() && $semestre === semestre_adelanto())
                            <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)"
                                class="text-center">
                                <div class="label label-success"
                                     data-original-title="Suficientes secciones programadas"
                                     data-toggle="tooltip"
                                     v-if="curso.prediccion_matriculados <= curso.secciones.length * 40">@{{ curso.prediccion_matriculados }}</div>
                                <div class="label label-warning"
                                     data-original-title="No hay suficientes secciones programadas"
                                     data-toggle="tooltip"
                                     v-if="curso.prediccion_matriculados > curso.secciones.length * 40">@{{ curso.prediccion_matriculados }}</div>
                                {{-- }}        <span class="label label-primary" style="font-size:11px"
                                      data-toggle="tooltip"
                                      data-original-title="Matriculados / Prematriculados">
                                    @{{ curso.pre_matriculados_con_pago }}/
                                    @{{ curso.pre_matriculados + curso.ingresantes }}</span> --}}
                            </td>
                        @else
                            <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)"
                                class="text-center">
                                <div class="label label-success"
                                     data-original-title="Suficientes secciones programadas"
                                     data-toggle="tooltip"
                                     v-if="curso.pre_matriculados + curso.ingresantes<= curso.secciones.length * 40">@{{ curso.pre_matriculados + curso.ingresantes }}</div>
                                <div class="label label-warning"
                                     data-original-title="No hay suficientes secciones programadas"
                                     data-toggle="tooltip"
                                     v-if="curso.pre_matriculados + curso.ingresantes> curso.secciones.length * 40">@{{ curso.pre_matriculados + curso.ingresantes }}</div>
                                {{-- }}        <span class="label label-primary" style="font-size:11px"
                                  data-toggle="tooltip"
                                  data-original-title="Matriculados / Prematriculados">
                                @{{ curso.pre_matriculados_con_pago }}/
                                @{{ curso.pre_matriculados + curso.ingresantes }}</span> --}}
                            </td>
                        @endif
                        <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)">
                            <div class="label label-info"
                                 data-original-title="Número de ingresantes según Oficina de Admisión al 01 de abril de 2019"
                                 data-toggle="tooltip">@{{ curso.ingresantes }}</div>
                        </td>
                        <td v-if="index2 == 0 " :rowspan="obtenerLongitud(curso)">
                            <button class="btn btn-xs btn-default btn-hover-primary btn-icon fa fa-plus mar-no"
                                    @click.prevent="agregarSeccion(curso.secciones, curso)"
                                    title="Agregar sección">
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
                            <button class="btn btn-info btn-block btn-xs"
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
                            <button class="btn btn-xs btn-default btn-hover-primary btn-icon fa fa-plus mar-no"
                                    @click.prevent="agregarGrupo(seccion, curso)"
                                    title="Agregar grupo">
                            </button>
                        </td>
                    </tr>
                </template>
                <template
                          v-if="curso.secciones.length == 0 && !(cursos_con_carga && (curso.pre_matriculados + curso.ingresantes) <= 0)">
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
                        <td class="text-right">@{{ curso.HorasTeoria }}</td>
                        <td class="text-right">@{{ curso.HorasPractica }}</td>
                        <td class="text-center">
                            <div class="label label-default"
                                 :data-original-title=" curso.virtual == 0 ? 'Presencial' : (curso.virtual == 1 ? 'No Presencial' : 'Semipresencial')"
                                 data-toggle="tooltip">
                                @{{ curso.virtual == 0 ? 'P' : (curso.virtual == 1 ? 'NP' : 'SP') }}
                            </div>
                        </td>
                        @if (existe_semestre_adelanto() && $semestre === semestre_adelanto())
                            <td class="text-center">
                                <span class="label label-danger"
                                      data-original-title="No hay secciones programadas"
                                      data-toggle="tooltip">@{{ curso.prediccion_matriculados }}</span>
                            </td>
                        @else
                            <td class="text-center">
                                <span class="label label-danger"
                                      data-original-title="No hay secciones programadas"
                                      data-toggle="tooltip">@{{ curso.pre_matriculados + curso.ingresantes }}</span>
                            </td>
                        @endif
                        <td class="text-center">
                            <div class="label label-info"
                                 data-original-title="Número de ingresantes según Oficina de Admisión"
                                 data-toggle="tooltip">@{{ curso.ingresantes }}</div>
                        </td>
                        <td>
                            <button class="btn btn-xs btn-default btn-hover-primary btn-icon fa fa-plus mar-no"
                                    @click.prevent="agregarSeccion(curso.secciones, curso)"
                                    title="Agregar sección">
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
