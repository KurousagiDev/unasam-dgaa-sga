@extends('layout.principal')
@section('title')
    <div class="text-center">
        <h1 class="page-header text-center">Sistema Virtual de Aprendizaje</h1>
        <p1 class="text-light text-center">Universidad Nacional Santiago Antúnez de Mayolo</p1>
    </div>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-purple">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        ¿Cómo ingresar al Sistema Virtual de Aprendizaje?
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <p>
                                        Para ingresar al SVA (Sistema Virtual de Aprendizaje), se usan las mismas
                                        credenciales de acceso del SGA. En caso no las recuerde puede consultarlas en el
                                        siguiente módulo:
                                    </p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Credenciales de acceso</h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <b>Usuario:</b> {{user()->getUsername()}}
                                </div>
                            </div>
                            <div class="row" v-cloak>
                                <div class="col-md-12">
                                    <b>Password:</b> <span v-if="ver_password">{{user()->getPassword()}}</span>
                                    <span v-else>******</span>
                                    <button class="btn btn-default btn-xs" @click="ver_password = !ver_password">Ver
                                    </button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <p>Esta contraseña es válida <b>solamente</b> si no ha hecho ninguna modificación de
                                        contraseña. En caso contrario puede cambiar su contraseña del campus en el siguiente menú: </p>
                                </div>
                            </div>
                            <div class="row mar-top">
                                <div class="col-md-12">
                                    <h4>Cambiar contraseña del campus</h4>
                                </div>
                            </div>
                            <form action="/sva/reset_password" method="POST">
                                {{csrf_field()}}
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="password">Ingrese nueva contraseña</label>
                                        <input type="password" id="password" v-model="password" name="password"
                                               class="form-control"
                                               required maxlength="15" min="6">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="password_confirmation">Repita nueva contraseña</label>
                                        <input type="password" id="password_confirmation"
                                               v-model="password_confirmation"
                                               name="password_confirmation" required maxlength="15" min="6"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="row mar-top">
                                    <div class="col-md-5">
                                        <button type="submit" class="btn btn-default btn-hover-info"
                                                v-if="password === password_confirmation && password.length > 6">Cambiar
                                            contraseña
                                        </button>
                                        <p v-if="password.length <= 6">Debe tener más de 6 caracteres</p>
                                        <p v-if="password !== password_confirmation && password.length > 6">Las
                                            contraseñas no coinciden</p>
                                    </div>
                                </div>
                            </form>
                            @if (session('status'))
                                <div class="row mar-top">
                                    <div class="col-md-12">
                                        <div class="alert alert-{{session('color')}}">
                                            {{ session('status') }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(guard()=='docente' || user()->administrador())
                                <hr>
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4>Videotutoriales</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <iframe  width="100%" height="500px" src="https://www.youtube.com/embed/6StRUahDpfU" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <iframe width="100%" src="https://www.youtube.com/embed/QEYGs6hmsME"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    </div>
                                    <div class="col-md-4">
                                        <iframe width="100%"
                                                src="https://www.youtube.com/embed/SCH3LRnYf94"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    </div>
                                    <div class="col-md-4">
                                        <iframe width="100%" src="https://www.youtube.com/embed/QEYGs6hmsME"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6 text-center" style="vertical-align: middle !important;">
                            <div class="row">
                                <div class="col-md-12">
                                    <img src="/images/sva_bg.png" width="100%" alt="">
                                </div>
                            </div>
                            <div class="row mar-top">
                                <div class="col-md-6 col-md-offset-3">
                                    <a target="_blank" href="http://campus.unasam.edu.pe"
                                       class="btn btn-info btn-block">Ir al SVA
                                        &nbsp;&nbsp;<i class="fa fa-external-link"></i></a>
                                </div>
                            </div>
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
            el: "#app",
            data: {
                ver_password: false,
                password: '',
                password_confirmation: ''
            }
        });
    </script>
@endsection
@section('css')
    <style>
        [v-cloak] {
            display: none;
        }
    </style>
@endsection