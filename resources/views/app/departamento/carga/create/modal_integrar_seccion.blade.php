<div class="modal fade" tabindex="-1" id="modal_integrar_seccion" role="dialog">
    <div class="modal-dialog modal-lg" role="document" id="modal_modificar_seccion"
         data-target="#modal_modificar_seccion">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Integrar sección</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="text-thin">Integraciones: </h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-condensed" style="font-size: 11px">
                            <thead>
                            <tr>
                                <td colspan="8" class="bold" style="text-align: right">Total Padre</td>
                                <td>@{{integrados.total_padre}}</td>
                                <td></td>
                            </tr>
                            <tr>
                                <th>Cur</th>
                                <th>Curso</th>
                                <th>Nombre</th>
                                <th>Sec</th>
                                <th>Escuela</th>
                                <th>Ht</th>
                                <th>Hp</th>
                                <th>Cre</th>
                                <th>Tot</th>
                                <th>-</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in integrados.cursos">

                                <td>@{{curso.curriculai}}</td>
                                <td>@{{curso.cursoi}}</td>
                                <td>@{{curso.nombrei}}</td>
                                <td>@{{curso.seccioni}}</td>
                                <td>@{{curso.descripcion}}</td>
                                <td>@{{curso.numeroCreditosi}}</td>
                                <td>@{{curso.horasTeoriai}}</td>
                                <td>@{{curso.horasPracticai}}</td>
                                <td>@{{curso.totalhijo}}</td>
                                <td style="width:2px">
                                    <button type="submit"
                                            value="@{{curso.cursointegrado+'@@'+escuela_integrar}}"
                                            name="btnEliminarIntegracion"
                                            class="btn btn-hover-danger btn-xs"><i class="fa fa-remove"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="8" class="bold" style="text-align: right">Total</td>
                                <td>@{{ 'TOTAL' }}</td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
<h4>Cursos para integrar:</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="escuela">Escuela: </label>
                            <select v-model="escuela_integrar" class="form-control"
                                    id="escuela_integrar">
                                @foreach($escuelas as $escuela)
                                    <option value="{{$escuela->escuela_id}}">{{$escuela->nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label><br>
                        <button class="btn btn-labeled btn-primary fa fa-send">Seleccionar</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="escuela">Cursos: </label>
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>Escuela</th>
                                    <th>Curso</th>
                                    <th>Nombre</th>
                                    <th>Matriculados</th>
                                    <th></th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="row">
                    <div class="col-md-12 text-right">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
