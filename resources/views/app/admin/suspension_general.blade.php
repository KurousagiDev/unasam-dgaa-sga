@extends('layout.principal')
@section('content')
    <div class="fluid" id="app" data-target="#app">
        <div class="col-md-7">
            <div class="panel" id="panel_suspension" data-target="#panel_suspension">
                <div class="pad-all bg-success">
                    <div class="media">
                        <div class="media-left">
                            <img alt="Profile Picture" class="img-md img-circle" src="/images/av3.png">
                        </div>
                        <div class="media-body pad-top">
                            <span class="text-lg text-semibold">Escuela</span>
                            <p class="text-sm">Facultad</p>
                        </div>
                    </div>
                </div>
                <hr>
                <p class="mar-all text-muted" style="font-size: 11px">En este modulo puede registrar la suspensión de todas las clases de la
                    universidad.
                </p>
                <hr>
                <div class="panel-body">
                    <form id="suspension" name="suspension"  action="{{route('suspension.suspender_general')}}"
                          method="POST" complete="Suspensión registrada" v-ajax>
                        {{method_field('PATCH')}}
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Registrar el motivo de suspensión:</label>

                                    <select id="motivo" class="form-control" style="width:280px" name="motivo"
                                            v-model="motivo" required>
                                        <option value="0">Seleccione...</option>
                                        <option value="Toma de local">Toma de local</option>
                                        <option value="Aniversario">Aniversario</option>
                                        <option value="Congreso">Congreso</option>
                                        <option value="Feriado">Feriado</option>
                                        <option value="Otro">Otro...</option>
                                    </select>
                                </div>
                                <div class="form-group" v-if="motivo == 'Otro'">
                                    <label for="otro" class="control-label">Otro:</label>
                                    <input type="text" class="form-control" id="otro" name="otro" v-model="otro" placeholder="Ingrese otro motivo" required>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-5">
                                <label for="fecha_inicio" class="control-label">Fecha de inicio de la suspensión: <span
                                            class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" id="fecha_inicio" v-model="fecha_inicio" name="fecha_inicio" required>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-5">
                                <label for="fecha_fin" class="control-label">Fecha de finalización de la suspensión: <span
                                            class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" id="fecha_fin" v-model="fecha_fin" name="fecha_fin" required>
                            </div>
                        </div>
                        <div class="row" v-show="motivo != 0">
                            <div class="col-md-6 col-md-offset-6">
                                <label class="control-label">&nbsp;</label><br>
                                <button type="submit" class="btn btn-primary btn-labeled fa fa-save pull-right"
                                        id="btn_guardar" data-target="#app" data-toggle="panel-overlay">Guardar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>

        function valida()
        {
            if (suspension.motivo.options[suspension.motivo.selectedIndex].value=="Seleccione"){
                alert ("Seleccione un motivo de suspensión");
                suspension.motivo.focus();
                return false;
            }
            return true
        }

        new Vue({
            el: "#app",
            data: {
                fecha_inicio: '',
                fecha_fin: '',
                motivo:0,
                otro: ''
            },
            ready: function () {
                $("#panel_suspension").niftyOverlay();
            },
            methods: {
                submit: function () {

                    $("#panel_suspension").niftyOverlay('show');
                    return true;
                },
                reset: function(){
                    this.motivo=0;
                    this.fecha_inicio='';
                    this.fecha_fin='';
                    $("#panel_suspension").niftyOverlay('hide');
                },
                error:function(){}
            }
        });

        function habilitarOtros() {
            var estado = document.getElementById('motivo');
            var inputotro = document.getElementById('otro');
            if (estado.options[estado.selectedIndex].text == 'Otro...') {
                inputotro.disabled = false;
                inputotro.value = '';
            } else {
                inputotro.disabled = true;
                inputotro.value = '';
            }
        }
    </script>
@endsection
