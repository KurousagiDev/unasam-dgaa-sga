@extends('layouts.plan_estudios.app')
@section('content')
    <div class="row" id="app">
        <div class="col-12">
            <q-card square>
                <q-card-section>
                    <div class="row">
                        <div class="col-12">
                            <div class="text-h4">Planes de estudio</div>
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