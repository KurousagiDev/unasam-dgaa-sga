<div class="modal fade" id="modal_mostrar_cruces" role="dialog">
    <div class="modal-dialog modal-lg" role="document" id="modal_mostrar_cruces_alumno"
         data-target="#modal_mostrar_cruces_alumno">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Cruces de horarios
                    <small>@{{ curso.datos.curso }}</small>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <h4>Alumnos que tienen cruces de horarios con este curso</h4>
                </div>
                <div class="row">
                    <table class="table table-bordered" style="font-size: 12px">
                        <thead>
                        <tr>
                            <th>Código</th>
                            <th>Alumno</th>
                            <th>Cursos con los que se cruza</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(index, cursos) in curso.cruces">
                            <td>@{{ index }}</td>
                            <td>@{{ cursos[0].alumno }}</td>
                            <td>
                                <p v-for="curso in cursos">@{{ curso.curso }}
                                    <span class="label label-bordered-danger">@{{ curso.hora_inicio }}
                                        - @{{ curso.hora_fin }}</span></p>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a target="_blank" :href="'/alumno/'+index+'/horario/{{$horario->semestre}}'"
                                       class="btn btn-primary">Ver
                                        horario</a>
                                    <button class="btn btn-primary dropdown-toggle dropdown-toggle-icon"
                                            data-toggle="dropdown" type="button" aria-expanded="false">
                                        <i class="dropdown-caret"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a target="_blank" :href="'/alumno/'+index+'/matricula/{{$horario->semestre}}'">Ficha de
                                                matrícula</a></li>
                                        <li><a target="_blank" :href="'/alumno/'+index+'/reportes'">Otros
                                                reportes</a></li>
                                        <li class="divider"></li>
                                        <li>
                                            <a href="#"></i>
                                                Eliminar</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-hover-danger" data-dismiss="modal">Cerrar
                </button>
            </div>
        </div>
    </div>
</div>