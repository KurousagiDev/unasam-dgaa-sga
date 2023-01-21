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