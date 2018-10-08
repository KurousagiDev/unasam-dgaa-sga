<div class="panel-body">

    <div class="row">
        <div class="col-md-12">
            <div class="col-md-6">

                <div class="form-group"><label for="demo-msk-resol">Número de
                        Resolución:</label>
                    <input type="text" style="text-transform:uppercase"
                           name="Resoluciones"
                           class="form-control" maxlength="13"
                           placeholder="FAC/XXXXXX">
                </div>
            </div>

            <div class="col-md-6">

                <div class="form-group"><label>Fecha de Resolución:</label>
                    <input type="date" name="fecharesol" class="form-control"
                           min=”1900-10-08″
                    ></div>
            </div>
            <div class="form-group">
                <label>Tipo:
                </label>

                <div class="pad-ver">
                    <label class="form-radio form-icon btn btn-primary form-text active">CONVALIDACION
                        POR CAMBIO
                        CURRICULAR
                        <input type="radio" name="tiporesol" checked="checked"
                               value="CE">
                    </label>
                    <!--<label class="form-radio form-icon btn btn-primary form-text active">GRADOS
                        Y TITULOS
                        <input type="radio" name="tiporesol" value="GR">
                    </label>
                    <label class="form-radio form-icon btn btn-primary form-text active">RESERVA
                        <input type="radio" name="tiporesol" value="RE">
                    </label>-->
                    <label class="form-radio form-icon btn btn-primary form-text active">SUFICIENCIA
                        <input type="radio" name="tiporesol" value="SU">
                    </label>
                    <label class="form-radio form-icon btn btn-primary form-text active">CONVALIDACIÓN
                        POR TRASLADO
                        INTERNO
                        <input type="radio" name="tiporesol" value="TI">
                    </label>
                    <label class="form-radio form-icon btn btn-primary form-text active">CONVALIDACIÓN
                        POR TRASLADO
                        EXTERNO
                        <input type="radio" name="tiporesol" value="TX">
                    </label>
                    <label class="form-radio form-icon btn btn-primary form-text active">
                        AYUDANTÍA DE CÁTEDRA
                        <input type="radio" name="tiporesol" value="CA">
                    </label>
                    <label class="form-radio form-icon btn btn-primary form-text active">TRABAJADOR
                        EN PLANILLA
                        <input type="radio" name="tiporesol" value="CT">
                    </label>


                    <label class="form-radio form-icon btn btn-primary form-text active">OTRO
                        MOTIVO
                        <input type="radio" id="tiporesolOT" name="tiporesol" value="OT"
                               onchange="displayTextBox()">

                    </label>
                    <br>
                    <label>Otros: Detalle el motivo de la resolución</label>
                    <input type="text" name="razon" id="razon" class="form-control"
                           placeholder="Motivo de la Resolución" disabled>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="panel-footer text-right">
    <button class="btn btn-info" type="submit">Guardar</button>
    @if (user()->administrador())
        <a href="/certificados/public/registrarIngreso/1"
           class="btn btn-warning" data-toggle="tooltip"
           title="Aceptar Solicitud">
            Aceptar Solicitud
        </a>
    @endif
</div>
<div class="panel-body">
    <div class="row">
        <div class="col-md-12">

            <table id="example3" class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>Manejar</th>
                    <th>Resolucion</th>
                    <th>Tipo</th>
                    <th>Fecha</th>
                    <th>Razon</th>
                </tr>
                </thead>
                {{--}}    <tbody>
                    @foreach($resoluciones as $resolucion)
                        <tr>
                            <td>
                                <div class="btn-group btn-group-xs">
                                    <form method='post'
                                          action="eliminar/res">
                                        {!! csrf_field() !!}
                                        <input type="hidden" name="numeroRes"
                                               value="{{$resolucion->nroresolucion  }}">
                                        <button type="submit"
                                                class="btn bg-purple" data-toggle="tooltip"
                                                title="Eliminar">
                                            <i
                                                    class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td>{{ $resolucion->nroresolucion }} </td>
                            <td>{{ $resolucion->TipoResolucion}}</td>
                            <td>{{ $resolucion->fecharesol}}</td>
                            <td>{{ $resolucion->razonresol}}</td>
                        </tr>
                    @endforeach
                    </tbody>--}}
            </table>
        </div>
    </div>
</div>