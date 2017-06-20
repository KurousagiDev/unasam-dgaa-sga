@extends('auth.main')
@section('form')

    <div class="col-md-5 col-md-offset-1">
        <div class="panel media pad-all">
            <a href="/login">
                <div class="media-left">
<span class="icon-wrap icon-wrap-sm icon-bar bg-mint">
									<i class="fa fa-edit fa-2x"></i>
									</span>

                </div>
                <div class="media-body">
                    <p class="text-2x mar-no text-thin" style="color: #000000">Sistema de Gestión Académica (SGA UNASAM)</p>

                  {{--  <p class="mar-no text-thin" style="color: #000000">Silabos, fórmulas, notas, bienestar universtario...</p>--}}
                </div>
            </a>
        </div>
    </div>

    <div class="col-md-5 ">
        <div class="panel media pad-all">
            <a href="http://104.196.164.66">
                <div class="media-left">
									<span class="icon-wrap icon-wrap-sm icon-bar bg-danger">
									<i class="fa fa-book fa-2x"></i>
									</span>
                </div>
                <div class="media-body">
                    <p class="text-2x mar-no text-thin" style="color: #000000">SIGA - Recuperación Ciclo 2017-0</p>

                    <p class="mar-no text-thin" style="color: #000000">Para consulta de datos, horarios, carga académica, etc.</p>

                </div>
            </a>
        </div>
    </div>

    <div class="col-md-5 col-md-offset-1">
        <div class="panel media pad-all">
            <a href="http://www.licenciamientounasam.com">
                <div class="media-left">

									<span class="icon-wrap icon-wrap-sm icon-bar bg-purple">
									<i class="fa fa-book fa-2x"></i>
									</span>

                </div>
                <div class="media-body">
                    <p class="text-2x mar-no text-thin" style="color: #000000">Licenciamiento UNASAM</p>

                    <p class="mar-no text-thin" style="color: #000000">Formatos para el licenciamiento de la Universidad</p>
                </div>
            </a>
        </div>
    </div>


    <div class="col-md-5">
        <div class="panel media pad-all">
            <a href="/reportes">
                <div class="media-left">
									<span class="icon-wrap icon-wrap-sm icon-bar bg-info">
									<i class="fa fa-list fa-2x"></i>
									</span>
                </div>
                <div class="media-body">
                    <p class="text-2x mar-no text-thin" style="color: #000000">Reportes de licenciamiento</p>
                    <p class="mar-no text-thin" style="color: #000000">Información pública</p>
                </div>
            </a>
        </div>
    </div>
@endsection