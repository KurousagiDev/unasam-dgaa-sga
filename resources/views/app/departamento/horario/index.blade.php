@extends('layout.principal')
@section('content')
    <div class="row" id="app">
        <div class="col-md-10">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Reportes de horarios para departamentos académicos
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <h4>Por Escuela</h4>
                    </div>
                    <div class="row">
                        <input type="hidden" id="escuelas" value="{{ $escuelas }}">
                        <div class="col-md-4">
                            <label for="escuela" class="control-label">Escuela: </label>
                            <select v-model="escuela" name="escuela" id="escuela" class="form-control">
                                @foreach ($escuelas as $key => $escuela)
                                    <option value="{{ $escuela->id }}">{{ $escuela->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="semestre" class="control-label">Semestre: </label>
                            <select name="semestre" id="semestre" v-model="semestre" class="form-control">
                                @foreach ($semestres as $key => $semestre)
                                    <option value="{{ $semestre->Semestre }}">{{ $semestre->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="semestre" class="control-label">Currícula: </label>
                            <select name="curricula" id="curricula" v-model="curricula_id" class="form-control">
                                <option :value="curricula.Curricula" v-for="curricula in curriculas">@{{ curricula.Curricula }} @{{curricula.Vigente?' - Vigente':''}}</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <a :href="'/escuela/' + escuela + '/horario/' + semestre + '?curricula=' + curricula_id"
                               target="_blank"
                               class="btn btn-primary">Consultar</a>
                        </div>
                    </div>
                    <div class="row">
                        <h4>Por Ambiente</h4>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label for="ambiente" class="control-label">Ambiente: </label>
                            <select v-model="ambiente" name="ambiente" id="ambiente" class="form-control">
                                @foreach ($ambientes as $key => $ambiente)
                                    <option value="{{ $ambiente->Ambiente }}">{{ $ambiente->Ambiente }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="semestre" class="control-label">Semestre: </label>
                            <select v-model="semestre" name="semestre" id="semestre" class="form-control">
                                @foreach ($semestres as $key => $semestre)
                                    <option value="{{ $semestre->Semestre }}">{{ $semestre->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <a :href="'/ambiente/' + ambiente + '/horario/' + semestre"
                               target="_blank"
                               class="btn btn-primary">Consultar</a>
                        </div>
                    </div>
                    <div class="row">
                        <h4>Por Docente</h4>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label for="docente" class="control-label">Docente: </label>
                            <select v-model="docente" name="docente" id="docente" class="form-control">
                                <option value="0">Seleccione el docente:</option>
                                @foreach ($docentes as $key => $docente)
                                    <option value="{{ $docente->Trabajador }}">{{ encode($docente->NombreCompleto) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="semestre" class="control-label">Semestre: </label>
                            <select v-model="semestre" name="semestre" id="semestre" class="form-control">
                                @foreach ($semestres as $key => $semestre)
                                    <option value="{{ $semestre->Semestre }}">{{ $semestre->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <a :href="'/trabajador/' + docente + '/horario/' + semestre"
                               target="_blank"
                               class="btn btn-primary">Consultar</a>
                        </div>
                    </div>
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
                semestre: "{{ config('settings.semestre') }}",
                escuela: "{{ $escuela_id }}",
                ambiente: 'B202',
                docente: 0,
                curricula_id: '',
                escuelas: [],
                curriculas: []
            },
            created() {
                this.escuelas = JSON.parse($("#escuelas").val());
                this.getCurriculas();
            },
            methods: {
                getCurriculas() {
                    let self = this;
                    let escuela = this.escuelas.find(function(e) {
                        return e.id == self.escuela;
                    });

                    this.curriculas = escuela.curriculas_activas;
                    this.curricula_id = this.curriculas.length > 0 ? this.curriculas[0].Curricula : '-';

                }
            },
            watch: {
                escuela(e) {
                    this.getCurriculas();
                }
            }
        });
    </script>
@endsection
