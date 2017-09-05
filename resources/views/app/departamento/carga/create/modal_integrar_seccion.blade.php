<div class="modal fade" tabindex="-1" id="modal_integrar_seccion" role="dialog">
    <div class="modal-dialog modal-lg" role="document" id="modal_modificar_seccion" data-target="#modal_modificar_seccion">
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
                <hr>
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
