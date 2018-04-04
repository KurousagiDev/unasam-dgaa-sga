@extends('layout.principal')
@section('content')
    <div class="row" id="app">
        <div class="col-md-4">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Cambio de contraseña
                    </h3>
                </div>
                <div class="panel-body">
                    <form action="{{route('alumno.password.store', $alumno)}}" method="POST" v-ajax
                          complete="Completado">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group has-feedback"
                                     :class="{'has-success': validPassword }">
                                    <label for="password" class="control-label">Nuevo password</label>
                                    <input type="password" class="form-control" id="password" v-model="password"
                                           maxlength="15"
                                           placeholder="Password">
                            <span class="fa fa-lg form-control-feedback"
                                  :class="validPassword?'fa-check':'fa-lock'"></span>
                                    <small class="help-block" v-if="password.length < 4">El password es muy corto
                                    </small>
                                </div>
                                <div class="form-group has-feedback"
                                     :class="{'has-success': validPassword }">
                                    <label for="password_confirmation" class="control-label">Confirmar password:</label>
                                    <input type="password" class="form-control" id="password_confirmation" maxlength="15"
                                           v-model="password_confirmation" placeholder="Confirmacion de password">
                        <span class="fa  fa-lg form-control-feedback"
                              :class="validPassword?'fa-check':'fa-archive'"></span>
                                    <small class="help-block" v-if="!validPassword">Los password no concuerdan</small>
                                </div>
                                <hr>
                                <div class="form-group" :class="{'has-error': !currentPassword}">
                                    <label for="currentPassword" class="control-label">Password actual</label>
                                    <input type="password" class="form-control" id="currentPassword"
                                           v-model="currentPassword"
                                           placeholder="Password actual">
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary pull-right btn-labeled fa fa-save">
                                        Guardar
                                    </button>
                                </div>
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
                password: '',
                password_confirmation: '',
                currentPassword: '',
            },
            ready: function () {
            },
            computed: {
                validPassword: function () {
                    return (this.password == this.password_confirmation && this.password != '');
                },
                validLength: function () {
                    return this.password.length >= 4;
                },
                valid: function () {
                    return this.validPassword && this.validLength
                }
            },
            methods: {
                submit: function () {
                    return true;
                }, reset: function () {
                }, error: function () {
                }
            }

        });
    </script>
@endsection