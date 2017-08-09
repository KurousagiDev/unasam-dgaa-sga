@extends('layout.principal')
@section('content')
    <div class="row">

        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        ENCUESTA SOBRE EL DESARROLLO DE COMPETENCIAS DE INVESTIGACIÓN
                    </h3>
                </div>
                <!-- Circular Form Wizard -->
                <!--===================================================-->
                <div id="demo-cir-wz">
                    <div class="wz-heading pad-ver">
                        <div class="progress progress-xs progress-light-base">
                            <div class="progress-bar progress-bar-primary" style="width: 0%; margin: 0px 12.5%;"></div>
                        </div>
                        @include('app.alumno.sondeo.create.wizard_heading')
                    </div>

                    <!--Form-->
                    <form class="form-horizontal" method="POST" action="{{route('alumno.sondeo.store', $alumno)}}">
                        {{csrf_field()}}
                        <div class="panel-body">
                            <div class="tab-content">

                                @include('app.alumno.sondeo.create.wizard_body')

                            </div>
                        </div>

                        <!--Footer button-->
                        <div class="panel-footer text-right">
                            <div class="box-inline">
                                <button type="button" class="previous btn btn-primary disabled">Anterior</button>
                                <button type="button" class="next btn btn-primary" style="">Siguiente</button>
                                <button type="submit" class="finish btn btn-warning" style="display: none;" disabled="">
                                    Finalizar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <!--===================================================-->
                <!-- End Circular Form Wizard -->

            </div>
        </div>
    </div>
@endsection
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/wizard_components.css')}}">
    <link rel="stylesheet" href="{{asset('temp/labelauty.css')}}">
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/wizard_components.js')}}"></script>
    <script src="{{asset('temp/labelauty.js')}}"></script>
    <script>


        $(document).ready(function () {
            $('.labelauty3').labelauty({icon: false});

            $('.labelauty2').labelauty();

            $('#demo-cir-wz').bootstrapWizard({
                tabClass: 'wz-steps',
                nextSelector: '.next',
                previousSelector: '.previous',
                onTabClick: function (tab, navigation, index) {
                    return false;
                },
                onInit: function () {
                    $('#demo-cir-wz').find('.finish').hide().prop('disabled', true);
                },
                onTabShow: function (tab, navigation, index) {
                    var $total = navigation.find('li').length;
                    var $current = index + 1;
                    var $percent = (index / $total) * 100;
                    var margin = (100 / $total) / 2;
                    $('#demo-cir-wz').find('.progress-bar').css({
                        width: $percent + '%',
                        'margin': 0 + 'px ' + margin + '%'
                    });

                    navigation.find('li:eq(' + index + ') a').trigger('focus');

                    if ($current >= $total) {
                        $('#demo-cir-wz').find('.next').hide();
                        $('#demo-cir-wz').find('.finish').show();
                        $('#demo-cir-wz').find('.finish').prop('disabled', false);
                    } else {
                        $('#demo-cir-wz').find('.next').show();
                        $('#demo-cir-wz').find('.finish').hide().prop('disabled', true);
                    }
                }
            });

        });

        var createAllErrors = function () {
            var form = $(this),
                    errorList = $("ul.errorMessages", form);

            var showAllErrorMessages = function () {
                errorList.empty();

                // Find all invalid fields within the form.
                var invalidFields = form.find(":invalid").each(function (index, node) {

                    // Find the field's corresponding label
                    var label = $("label[for=" + node.id + "] "),
                    // Opera incorrectly does not fill the validationMessage property.
                            message = node.validationMessage || 'Invalid value.';

                    swal('Error', 'Aun debes contestar la pregunta ' + $("#" + node.id).data('numero'), 'error');
                    errorList
                            .show()
                            .append("<li><span>" + label.html() + "</span> " + message + "</li>");
                });
            };

            // Support Safari
            form.on("submit", function (event) {
                if (this.checkValidity && !this.checkValidity()) {
                    $(this).find(":invalid").first().focus();
                    event.preventDefault();
                }
            });

            $("input[type=submit], button:not([type=button])", form)
                    .on("click", showAllErrorMessages);

            $("input", form).on("keypress", function (event) {
                var type = $(this).attr("type");
                if (/date|email|month|number|search|tel|text|time|url|week/.test (type)
                        && event.keyCode == 13) {
                    showAllErrorMessages();
                }
            });
        };

        $("form").each(createAllErrors);
    </script>
@endsection
