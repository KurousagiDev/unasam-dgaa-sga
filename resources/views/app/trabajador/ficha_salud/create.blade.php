@extends('layout.principal')
@section('pagetitle','Crear ficha de salud - ' . utf8_encode($trabajador->NombreCompleto))
@section('title')
    <h1 class="page-header text-overflow">Fichas de salud</h1>
@endsection
@section('breadcrumb')
    <li>{{utf8_encode($trabajador->NombreCompleto)}}</li>
    <li class="active">Agregar</li>
@endsection
@section('content')
    <div class="row" id="app" data-target="#app">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary">
                <div class="panel-body">
                    <form action="{{route('trabajador.ficha_salud.store', $trabajador->Trabajador)}}" method="POST">
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <h2>INFORMACIÓN ADICIONAL DE SALUD</h2>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-justify">
                                <p>Ante la declaración del Decreto Supremo que declara Estado de Emergencia Nacional por
                                    las
                                    graves circunstancias que afectan la vida de la Nación a consecuencia del brote del
                                    COVID-19,
                                    que señala en el Artículo 1.-Declararacion de Estado de Emergencia Nacional:
                                    Declárese el
                                    Estado de emergencia Nacional por el plazo de quince (15) días calendario, y
                                    dispóngase el
                                    aislamiento social obligatorio (cuarentena), por las graves circunstancias que
                                    afectan la vida de
                                    la Nación a consecuencia del brote COVID-19. Bajo esta premisa es de suma
                                    importancia el
                                    recojo de información adicional de salud de nuestros colaboradores de nuestra
                                    universidad
                                    Santiago Antúnez de Mayolo, información que nos servirá para las siguientes
                                    decisiones en la
                                    prevención y mitigación del COVID-19.</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="text-uppercase">Datos personales</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="text-thin">{{utf8_encode($trabajador->NombreCompleto)}}</h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dni" class="control-label">Dni: </label>
                                    <input type="text" class="form-control" id="dni" name="dni"
                                           value="{{$trabajador->Dni}}" required minlength="8" maxlength="8">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="direccion" class="control-label">Dirección: </label>
                                    <input type="text" class="form-control" id="direccion" name="direccion"
                                           value="{{utf8_encode($trabajador->Direccion)}}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="celular" class="control-label">Celular: </label>
                                    <input type="text" class="form-control" id="celular" name="celular" required
                                           value="{{$trabajador->Celular}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="email" class="control-label">Email: </label>
                                    <input type="email" class="form-control" id="email" name="email"
                                           value="{{$trabajador->Email}}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="text-uppercase">Factores de riesgo</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                Marque la o las opciones que apliquen:
                            </div>
                        </div>
                        <div class="row mar-ver">
                            <div class="col-md-4">
                                <input type="checkbox" class="labelauty" name="ficha[hipertension_arterial]"
                                       value="1"
                                       data-labelauty="Hipertensión arterial" {{$ficha->hipertension_arterial?'checked':''}}>
                            </div>
                            <div class="col-md-4">
                                <input type="checkbox" class="labelauty" name="ficha[diabetes_mellitus]"
                                       value="1"
                                       data-labelauty="Diabetes mellitus" {{$ficha->diabetes_mellitus?'checked':''}}>
                            </div>
                            <div class="col-md-4">
                                <input type="checkbox" class="labelauty" name="ficha[ertc]"
                                       value="1" data-labelauty="ERTC" {{$ficha->ertc?'checked':''}}>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cancer" class="control-label">Cáncer: </label>
                                    <input type="checkbox" class="labelauty" name="ficha[cancer]" value="1" data-labelauty="Cáncer" {{$ficha->cancer?'checked':''}}>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="enfermedad_inmunologica" class="control-label">Enfermedades
                                        inmunológicas: </label>
                                    <textarea rows="5" type="text" class="form-control" id="enfermedad_inmunologica"
                                              maxlength="255"
                                              name="ficha[enfermedad_inmunologica]"
                                              v-model="enfermedad_inmunologica">{{utf8_encode($ficha->enfermedad_inmunologica)}}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5>Grupos de riesgo</h5>
                                    </div>
                                </div>
                                <div class="rwo">
                                    <div class="col-md-6">
                                        <input type="checkbox" class="labelauty" name="ficha[gestante]"
                                               value="1" data-labelauty="Gestante"{{$ficha->gestante?'checked':''}}>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="checkbox" class="labelauty" name="ficha[mayor_de_sesenta]"
                                               value="1"
                                               data-labelauty="Mayor de 60 años"{{$ficha->mayor_de_sesenta?'checked':''}}>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="otros" class="control-label">Otros: </label>
                                    <textarea rows="5" type="text" class="form-control" id="otros" maxlength="255"
                                              name="ficha[otros]" v-model="otros">{{utf8_encode($ficha->otros)}}</textarea>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <button type="submit" class="btn btn-primary btn-labeled fa fa-save">Guardar ficha
                                </button>
                            </div>
                        </div>
                       <div class="row mar-top">
                           <div class="col-md-12">
                               @if (count($errors) > 0)
                                   <div class="alert alert-danger">
                                       <ul>
                                           @foreach ($errors->all() as $error)
                                               <li>{{ $error }}</li>
                                           @endforeach
                                       </ul>
                                   </div>
                               @endif

                           </div>
                       </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            text-align: justify !important;
        }
    </style>
@endsection
@section('js')
    <script>
        @if (session('status'))
        $(document).ready(function () {
            swal('Completado', '{{ session("status") }}', 'success');
        });
        @endif
    </script>
@endsection