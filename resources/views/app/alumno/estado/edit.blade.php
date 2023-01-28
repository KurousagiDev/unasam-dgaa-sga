@extends('layout.principal')

@section('title')
    <h1 class="page-header text-overflow">Modificar estado del alumno - {{$estado->semestre}}</h1>
    <p class="text-light">{{$alumno->NombreCompleto}}</p>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-">
                <div class="panel-heading">
                    <h3 class="panel-title"></h3>
                </div>
                <div class="panel-body">
                    <input type="hidden" id="ruta_update"
                           value="{{route('alumno.estado.update', [$alumno->getId(), $estado->id])}}">
                    <input type="hidden" id="activo" value="{{$alumno->Activo?'1':'0'}}">
                    <input type="hidden" id="estado" value="{{$estado}}">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="panel media middle pad-all"
                                 :class="{'panel-bordered-success':activo, 'panel-bordered-danger':!activo}">
                                <div class="media-left">
                                    <a href="#" class="box-inline">
                                        <img alt="Foto de perfil" class="img-md img-circle"
                                             src="/res/fotos/{{$alumno->alumno}}.jpg"
                                             onerror="{{'this.src="'.asset("images/av".(!$alumno->Varon==1?'6':'1').".png".'"')}}"></a>
                                </div>
                                <div class="media-body">
                                    <div class="col-md-8">
                                        <p class="text-2x mar-no text-semibold text-main">  @{{activo?'Activo':'No activo'}}</p>
                                        <p class="text-muted mar-no">Estado general del alumno</p>
                                    </div>
                                    <div class="col-md-4" style="vertical-align: middle">
                                        <button class="btn"
                                                :class="{'btn-bordered-mint':!activo, 'btn-bordered-danger':activo}"
                                                @click="activar">
                                            <i :class="{'ti-check':!activo, 'ti-close':activo}"></i> @{{ activo?'Desactivar':'Activar' }}
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <h4>Estado del alumno</h4>
                        </div>
                    </div>
                    <form action="{{route('alumno.estado.update', [$alumno->getId(), $estado->id])}}" method="POST">
                        {{csrf_field()}}
                        {{method_field('PATCH')}}
                        <div class="row">
                            <div class="col-md-3">
                                <label>Disponibilidad de matrícula</label>
                                <input type="hidden" name="puede_matricularse" value="0">
                                <input type="checkbox" class="labelauty2" v-model="estado.puede_matricularse"
                                       name="puede_matricularse" value="1"
                                       data-labelauty="No puede matricularse|Sí puede matricularse">
                            </div>
                            <div class="col-md-3">
                                <label>Tipo de matrícula</label>
                                <select v-model="estado.tipo_matricula" id="tipo_matricula" name="tipo_matricula"
                                        class="form-control">
                                    <option value="normal">Normal</option>
                                    <option value="condicionado">Condicionada</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Detalle</label>
                                <select v-model="estado.estado_id" id="estado_id" name="estado_id"
                                        class="form-control">
                                    @foreach($estados_posibles as $e)
                                        <option value="{{$e->id}}">{{$e->descripcion}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>&nbsp;</label><br>
                                <button class="btn btn-labeled fa fa-save btn-primary">
                                    Actualizar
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
        new Vue({
            el: '#app',
            data: {
                activo: '',
                estado: {}
            },
            created: function () {
                this.activo = $("#activo").val() == 1;
                this.estado = JSON.parse($("#estado").val());
            },
            ready: function () {
                setTimeout(function () {
                    $(".labelauty2").labelauty();
                }, 250);
            },
            methods: {
                activar: function () {
                    this.$http.patch('/alumno/{{$alumno->getId()}}/activar', {
                        Activo: !this.activo
                    }).then(function (response) {
                        swal('Completado', 'Verificado', 'success');
                        this.activo = !this.activo;
                    }).catch(function () {
                        swal('Error', '', 'error');
                    });
                }
            }
        });
    </script>
@endsection