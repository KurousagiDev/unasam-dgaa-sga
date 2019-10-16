@extends('layouts.plan_estudios.app')
@section('content')
    <div class="row" id="app" style="font-size: 16px !important">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de cursos en su departamento académico</h3>
                </div>
                <div class="panel-body" id="panel_carga" data-target="#panel_carga">
                    <div class="row">
                        <div class="col-md-12">
                            <ui-alert  v-show="true">
                                Hi everybody! This is the default alert.
                            </ui-alert>

                            <ui-button color="primary" >Normal</ui-button>
                            <ui-button color="primary" raised >Raised</ui-button>
                            <ui-button color="primary" loading="true" >Loading</ui-button>
                            <ui-button color="primary" disabled >Disabled</ui-button>
                            <ui-button color="primary" icon="add" :size="'large'">With Icon</ui-button>
                        </div>
                    </div>


                </div>
            </div>
       </div>
        <div class="col-12">
            <q-card square>
                <q-card-section>
                    <div class="row">
                        <div class="col-12">
                            <div class="text-h4"> {{$escuela->nombre}}</div>
                        </div>
                    </div>
                </q-card-section>
                <q-separator inset></q-separator>
                <q-card-section>
                    <div class="row">
                        <div class="col-md-4">
                            <q-field label="Currícula" stack-label square outlined dense>
                                <template #control>
                                    <div class="self-center full-width no-outline" tabindex="0">
                                        {{$escuela->curricula_vigente->Curricula}}
                                    </div>
                                </template>
                            </q-field>
                        </div>
                        <div class="col-md-4">
                            <q-input square outlined dense label="LABEL"></q-input>
                        </div>
                    </div>
                </q-card-section>
            </q-card>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app"
        });
    </script>
@endsection