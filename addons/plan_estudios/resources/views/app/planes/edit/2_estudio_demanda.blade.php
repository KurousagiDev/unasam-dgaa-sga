@extends('plan_estudios::layouts.app')
@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $plan->escuela->nombre }}</a></li>
            <li class="breadcrumb-item active">Estudio de la demanda social</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 display-6 fw-bold">Plan de estudios</h1>
    <p class="lead">Edición de plan de estudios</p>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body" id="panel_carga" data-target="#panel_carga">
                    <div class="anchor" id="demanda_ocupacional"></div>
                    <div class="card-title">
                        <h3>2.1 Estudio de la demanda ocupacional</h3>
                    </div>
                    <div class="card-text">
                        <div class="row">
                            <div class="col-md-12">
                                <ckeditor style="max-height: 200px" :editor="editor" v-model="plan.estudio_demanda.demanda_ocupacional" :config="editorConfig">
                                </ckeditor>
                            </div>
                        </div>
                    </div>
                    
                    <div class="anchor" id="oferta_formativa"></div>
                    <div class="card-title">
                        <h3>2.2 Estudio de la oferta formativa</h3>
                    </div>
                    <div class="card-text">
                        <div class="row">
                            <div class="col-md-12">
                                <ckeditor style="max-height: 200px" :editor="editor" v-model="plan.estudio_demanda.oferta_formativa" :config="editorConfig">
                                </ckeditor>
                            </div>
                        </div>
                    </div>
                    
                    <div class="anchor" id="balance"></div>
                    <div class="card-title">
                        <h3>2.3 Balance oferta y demanda</h3>
                    </div>
                    <div class="card-text">
                        <div class="row">
                            <div class="col-md-12">
                                <ckeditor style="max-height: 200px" :editor="editor" v-model="plan.estudio_demanda.balance" :config="editorConfig"></ckeditor>
                            </div>
                        </div>
                    </div>
                    
                    <div class="anchor" id="demanda_social"></div>
                    <div class="card-title">
                        <h3>2.4 Demanda social de la carrera en la UNASAM</h3>
                    </div>
                    <div class="card-text">
                        <div class="row">
                            <div class="col-md-12">
                                <ckeditor style="max-height: 200px" :editor="editor" v-model="plan.estudio_demanda.demanda_social" :config="editorConfig">
                                </ckeditor>
                            </div>
                        </div>
                    </div>
                    
                    <div class="anchor" id="evaluacion_objetivos"></div>
                    <div class="card-title">
                        <h3>2.5 Evaluación de los objetivos educacionales</h3>
                    </div>
                    <div class="card-text">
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
    </div>
@endsection
@section('aside')
    <div class="p-2 text-center">
        <button class="btn btn-primary btn-lg" @click="guardar" :disabled="loading">
            <i class="psi-save me-2"></i> Guardar
        </button>
    </div>
    <div class="p-2 text-center">
        <ui-button buttonType="a" style="width: 80%" size="small" href="{{ route('plan_estudios.plan.edit', [$plan]) }}"
                   type="secondary" color="black">
            <i class="psi-arrow-out-left me-2"></i> Atrás
        </ui-button>
    </div>
    <hr>
    <h5 class="p-3 text-uppercase fw-bold">Navegación</h5>
    <div class="list-group">
        <div class="list-group-item">
            <h6 class="text-uppercase mb-0">
                <span class="badge bg-success rounded-pill me-2">2</span>
                Estudio de la demanda social
            </h6>
        </div>
        <div class="list-group">
            <a href="#demanda_ocupacional" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                Estudio de la demanda ocupacional
            </a>
            <a href="#oferta_formativa" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                Estudio de la oferta formativa
            </a>
            <a href="#balance" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                Balance oferta y demanda
            </a>
            <a href="#demanda_social" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                Demanda social de la carrera en la UNASAM
            </a>
            <a href="#evaluacion_objetivos" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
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
                this.loading = true;
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    this.loading = true;
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/estudio_demanda').then(function(response) {
                        this.plan = response.data.plan;
                        this.loading = false;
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/estudio_demanda', this.plan)
                        .then(function(response) {
                            this.loading = false;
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
        .mar-btm-xs {
            margin-bottom: 3px;
        }

        .text-middle {
            vertical-align: middle !important;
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
