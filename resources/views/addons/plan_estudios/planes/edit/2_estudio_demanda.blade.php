@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{ route('plan_estudios.plan.edit', ['plan' => $plan->id]) }}">{{ $plan->escuela->abreviatura }}</a>
    </li>
    <li class="active">Estudio de la demanda social</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="anchor" id="demanda_ocupacional"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">2.1 Estudio de la demanda ocupacional
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ckeditor style="max-height: 200px" :editor="editor" v-model="plan.estudio_demanda.demanda_ocupacional" :config="editorConfig">
                            </ckeditor>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="oferta_formativa"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">2.2 Estudio de la oferta formativa
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ckeditor style="max-height: 200px" :editor="editor" v-model="plan.estudio_demanda.oferta_formativa" :config="editorConfig">
                            </ckeditor>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="balance"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">2.3 Balance oferta y demanda
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ckeditor style="max-height: 200px" :editor="editor" v-model="plan.estudio_demanda.balance" :config="editorConfig"></ckeditor>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="demanda_social"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">2.4 Demanda social de la carrera en la UNASAM
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ckeditor style="max-height: 200px" :editor="editor" v-model="plan.estudio_demanda.demanda_social" :config="editorConfig">
                            </ckeditor>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="evaluacion_objetivos"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">2.5 Evaluación de los objetivos educacionales
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ckeditor style="max-height: 200px" :editor="editor" v-model="plan.estudio_demanda.evaluacion_objetivos" :config="editorConfig">
                            </ckeditor>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('containerclass', 'aside-in aside-bright')
@section('aside')
    <div class="pad-all text-center">
        <ui-button style="width: 100%; height: 4rem; font-size: 1.2rem;" size="large" :loading="loading" color="primary"
                   @click="guardar">Guardar
        </ui-button>
    </div>
    <div class="pad-all text-center">
        <ui-button buttonType="a" style="width: 100%; height: 4rem; font-size: 1.2rem" size="small" href="{{ route('plan_estudios.plan.edit', [$plan]) }}"
                   type="secondary" color="red" raised>Atrás
        </ui-button>
    </div>
    <hr>
    <h5 class="pad-all text-main text-uppercase text-bold">Navegación</h5>
    <div class="list-group bg-trans">
        <div class="list-group-item list-item-sm">
            <h6 class="text-uppercase">
                <div class="badge badge-success badge-icon badge-fw pull-left">2</div>
                Estudio de la demanda social
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#demanda_ocupacional" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Estudio de la demanda ocupacional
            </a>
            <a href="#oferta_formativa" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Estudio de la oferta formativa
            </a>
            <a href="#balance" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Balance oferta y demanda
            </a>
            <a href="#demanda_social" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Demanda social de la carrera en la UNASAM
            </a>
            <a href="#evaluacion_objetivos" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Evaluación de los objetivos educacionales
            </a>
        </div>
    </div>
@endsection
@section('js')
    <script src="/js/ckeditor5/build/ckeditor.js"></script>
    <script src="/js/ckeditor5/build/ckeditor5-vue.js"></script>
    <script>
        Vue.use(CKEditor);
        new Vue({
            el: "#main_app",
            data: {
                editor: ClassicEditor,
                editorData: '<p>Content of the editor.</p>',
                editorConfig: {
                    toolbar: {
                        items: [
                            'heading',
                            '|',
                            'alignment',
                            'fontSize',
                            'fontFamily',
                            'fontColor',
                            'bold',
                            'italic',
                            'underline',
                            '|',
                            'superscript',
                            'subscript',
                            'bulletedList',
                            'numberedList',
                            'removeFormat',
                            'link',
                            'highlight',
                            '|',
                            'indent',
                            'outdent',
                            'pageBreak',
                            '|',
                            'imageUpload',
                            'blockQuote',
                            'insertTable',
                            'mediaEmbed',
                            'undo',
                            'redo',
                            'CKFinder',
                            'horizontalLine',
                            'code'
                        ]
                    },
                    language: 'es',
                    image: {
                        toolbar: [
                            'imageTextAlternative',
                            'imageStyle:full',
                            'imageStyle:side'
                        ]
                    },
                    table: {
                        contentToolbar: [
                            'tableColumn', 'tableRow', 'mergeTableCells',
                            'tableProperties', 'tableCellProperties'
                        ]
                    },
                },
                plan: {
                    estudio_demanda: {
                        demanda_ocupacional: '',
                        oferta_formativa: '',
                        balance: '',
                        demanda_social: '',
                        evaluacion_objetivos: ''
                    }
                },
                loading: false,
                filtro: ''
            },
            mounted: function() {
                $("#panel").niftyOverlay();
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/estudio_demanda').then(function(response) {
                        this.plan = response.data.plan;
                        $("#panel").niftyOverlay('hide');
                    });
                },
                agregar: function(arreglo) {
                    this.plan[arreglo].push({});
                },
                quitar: function(arreglo, index) {
                    this.plan[arreglo].splice(index, 1);
                },
                guardar: function() {
                    this.loading = true;
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/estudio_demanda', this.plan).then(function(response) {
                        this.loading = false;
                        $("#panel").niftyOverlay('hide');
                        this.obtenerDatos();
                        $.niftyNoty({
                            type: 'success',
                            container: "floating",
                            title: 'Completado',
                            message: 'Datos guardados',
                            closeBtn: true,
                            timer: 500
                        });
                    }).catch(function(response) {
                        this.loading = false;
                        $("#panel").niftyOverlay('hide');
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'No guardado',
                            closeBtn: true,
                            timer: 500
                        });
                    });
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        .table-control {
            border-radius: 0;
            border-color: rgba(0, 0, 0, 0);
        }

        .mar-btm-xs {
            margin-bottom: 3px;
        }

        .text-middle {
            vertical-align: middle !important;
        }

        .panel-title {
            font-weight: 500;
        }

        .anchor {
            display: block;
            height: 92px;
            margin-top: -92px;
            visibility: hidden;
        }

        html {
            scroll-behavior: smooth;
        }

        #aside-container,
        #navbar,
        #mainnav-container {
            position: fixed !important;
        }

        textarea {
            overflow: auto !important;
        }

        .ck-editor__editable_inline {
            height: 400px;
        }
    </style>
@endsection
