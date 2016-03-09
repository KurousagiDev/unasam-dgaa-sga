@extends('layout.principal')
@section('pagetitle', 'Ficha socioeconómica')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar nueva ficha</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-mint panel-mint">
        <div id="ficha-wizard">
            {{-- Wizard heading --}}
            @include('pages.ficha.wizard_heading')

            {{--Wizard body--}}
            <form id="ficha-wizard-form">
                <div class="panel-body">
                    <div class="tab-content">
                        {{--Datos generales--}}
                        <div id="datos-generales" class="tab-pane active in">
                            @include('pages.ficha.datos_generales')
                        </div>

                        <!--Second tab-->
                        <div id="demo-cir-tab2" class="tab-pane fade">
                            <div class="form-group">
                                <label class="col-md-3 control-label">First name</label>

                                <div class="col-md-7">
                                    <input type="text" placeholder="First name" name="firstName" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-3 control-label">Last name</label>

                                <div class="col-md-7">
                                    <input type="text" placeholder="Last name" name="lastName" class="form-control">
                                </div>
                            </div>
                        </div>

                        <!--Third tab-->
                        <div id="demo-cir-tab3" class="tab-pane">
                            <div class="form-group">
                                <label class="col-md-3 control-label">Phone Number</label>

                                <div class="col-md-7">
                                    <input type="text" placeholder="Phone number" name="phoneNumber"
                                           class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-3 control-label">Address</label>

                                <div class="col-md-7">
                                    <input type="text" placeholder="Address" name="address" class="form-control">
                                </div>
                            </div>
                        </div>

                        <!--Fourth tab-->
                        <div id="demo-cir-tab4" class="tab-pane  mar-btm text-center">
                            <h4>Thank you</h4>

                            <p class="text-muted">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam
                                nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. </p>
                        </div>

                    </div>
                </div>

                <!--Footer button-->
                <div class="panel-footer text-right">
                    <div class="box-inline">
                        <button type="button" class="previous btn btn-primary disabled">Previous</button>
                        <button type="button" class="next btn btn-primary">Next</button>
                        <button type="button" class="finish btn btn-warning" disabled="" style="display: none;">Finish
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <!--===================================================-->
        <!-- End Circular Form Wizard -->

    </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap.validator.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/bootstrap.wizard.js')}}"></script>
    <script src="{{asset('js/plugins/bootstrap.validator.js')}}"></script>
    <script src="{{asset('js/paginas/ficha.js')}}"></script>
@endsection