@extends('layout.principal')
{{-- Titulo --}}
{{-- Contenido --}}
@section('content')
    <div class="fixed-fluid" id="app" data-target="#app">
        @if (Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        <div class="fluid">
            @if (guard() == 'docente' && $trabajador->tiene_aviso == 1)
                <div class="col-md-12">
                    <div class="diplomado-hero">
                        <div class="diplomado-hero__content">
                            <div class="diplomado-hero__text">
                                <h2 class="diplomado-title">Diplomado en Orientación y Tutoría en el Sistema Universitario</h2>
                                <p class="diplomado-subtitle">Invitación dirigida a docentes para registrarse en el diplomado.</p>
                                <a href="https://docs.google.com/forms/d/e/1FAIpQLSf9o9gq1FdfifPsg11WiXbxJvS3DlTASkJARe-fpXJaEBIOJw/viewform"
                                   target="_blank" rel="noopener"
                                   class="cta-button" aria-label="Inscribirse al Diplomado en Orientación y Tutoría">
                                    Inscribirse ahora
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-md-12">

                <div class="col-md-12">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-body">
                            <div class="row" style="display: flex; align-items: center;">
                                <div class="col-md-4">
                                    <h3 class="text-left" style="margin: 0;"><strong>COMUNICADO</strong></h3>
                                </div>
                                <div class="col-md-4">

                                </div>
                                <div class="col-md-4">
                                    <img src="/images/logo_frase.png"
                                         alt="Logo Institucional"
                                         class="img-responsive center-block"
                                         style="max-height: 100px;">
                                </div>
                            </div>
                            <hr>

                            <!-- Contenido -->
                            <p>
                                La <strong>Oficina General de Gestión Académica (Antes Oficina General de Estudios)</strong> informa a los docente de la UNASAM que,
                                en el marco de
                                los protocolos de control de calidad de la información y ante la detección de incidentes relacionados con la seguridad del
                                <strong>Sistema
                                    de Gestión Académica (SGA)</strong>, se vienen implementando acciones preventivas orientadas a salvaguardar la integridad de los
                                registros
                                académicos.
                            </p>

                            <p>
                                En ese sentido, se pide a los docentes a verificar oportuna y exhaustivamente las notas de los cursos a su cargo registradas en el
                                SGA antes de realizar el proceso de validación de las actas de notas finales. Asimismo, como medida de fortalecimiento de la
                                seguridad digital, se recomienda realizar el cambio de su contraseña de acceso al SGA, las cuales deberán contar con un mínimo de
                                <strong>doce (12) caracteres</strong>, combinando letras y números.
                            </p>

                            <p>
                                En caso de presentarse alguna dificultad o inconveniente durante estos procesos, los docentes podrán comunicarse con los
                                administradores del SGA de la OGE o a través del canal de WhatsApp
                                <strong>N° 953 509 517</strong>.
                            </p>

                            <p>
                                Agradecemos su colaboración y compromiso con la protección de la información académica institucional.
                            </p>

                            <!-- Firma -->
                            <p class="text-right" style="margin-top: 30px;">
                                <strong>Oficina General de Gestión Académica</strong>
                            </p>

                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    @include('app.trabajador/_show/perfil', ['trabajador' => $trabajador])
                </div>
                <div class="col-md-4">
                    @include('app.trabajador/_show/reportes', ['trabajador' => $trabajador])
                </div>
                @if (user()->getId() == $trabajador->Trabajador || user()->administrador() || user()->id === 53)
                    <div class="col-md-4">
                        @include('app.trabajador/_show/procesos', ['trabajador' => $trabajador])
                    </div>
                @endif
                <div class="col-md-6">
                    <div class="panel panel-colorful panel-info">
                        <div class="panel-body">
                            <h2 class="text-light">RESOLUCIÓN RECTORAL N° 826 - 2017 - UNASAM <br>
                            </h2>
                            <hr>
                            <h4 class="text-light  ">
                                SE RESUELVE. APROBAR LA DIRECTIVA N°006-2017-UNASAM-VRACD-OGE <strong>"Procedimiento de
                                    subsanación de ingreso de notas e impresión de atas de notas finales fuera de fecha
                                    según calendario académico", disponible en el siguiente enlace:</strong>
                            </h4>
                            <hr>
                            <p class=text-right>
                                OGE / VICERRECTORADO ACADÉMICO
                            </p>
                            <hr>
                            <a href="/res/DirectivaNotas.pdf" class="btn btn-danger btn-block">Ver directiva de
                                subsanación</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xs-12">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-heading">
                            <h3 class="panel-title">Mi carga académica</h3>
                            <input type="hidden" id="actividad_semestre" value="{{ $actividad_semestre }}">
                            <input type="hidden" id="titulos" value="{{ $titulos }}">
                        </div>
                        <div class="panel-body">
                            @if (!is_null($cursos))
                                <table class="table table-condensed table-bordered" style="font-size: 11px">
                                    <tbody>
                                        <tr>
                                            <th colspan="9">Carga académica <span
                                                      class="text-right pull-right">AÑO Y SEMESTRE ACADEMICO: {{ config('settings')->semestre }}</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th width="35%">Cursos asignados</th>
                                            <th width="5%">Ciclo</th>
                                            <th width="30%">Escuela</th>
                                            <th width="5%">Cred.</th>
                                            <th width="5%">Sec.</th>
                                            <th width="5%">Grup.</th>
                                            <th width="5%">HT</th>
                                            <th width="5%">HP</th>
                                            <th width="5%">Total</th>
                                        </tr>
                                        {{-- */$x=0;/* --}}
                                        @foreach ($cursos as $curso)
                                            {{-- */$x++;/* --}}
                                            @foreach ($curso as $key => $hora)
                                                <tr>
                                                    @if ($key == 0)
                                                        <td style="background-color: {{ $curso->color }}">{{ $x }}
                                                            . {{ encode($hora->nombre) }}</td>
                                                        <td class="text-center">{{ $hora->ciclo }}</td>
                                                        <td>{{ encode($hora->escuelita) }}</td>
                                                        <td class="text-center">{{ $hora->numerocreditos }}</td>
                                                    @else
                                                        <td colspan="4"></td>
                                                    @endif
                                                    <td class="text-center">{{ $hora->seccion ?: '--' }}</td>
                                                    <td class="text-center">{{ $hora->grupo ?: '--' }}</td>
                                                    <td class="text-center">{{ $hora->horasteoria ?: '--' }}</td>
                                                    <td class="text-center">{{ $hora->horaspractica ?: '--' }}</td>
                                                    <td class="text-center">{{ $hora->horasteoria + $hora->horaspractica }}</td>
                                                </tr>
                                            @endforeach
                                        @endforeach

                                        <tr>
                                            <td colspan="8" class="text-right text-bold">Total de horas asignadas:</td>
                                            <td class="text-center">{{ $cursos->flatten()->sum('horasteoria') + $cursos->flatten()->sum('horaspractica') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <br>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xs-12">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-heading">
                            <h3 class="panel-title">Declaración de actividad semestral</h3>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                Total de horas: {{-- $actividad_semestre->sum('value') --}}
                            </div>
                            <div class="row" id="grafico_actividad_semestral" style="width: 100%; height:500px"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    {{-- Custom Imports --}}
    @section('css')
        <style>
            #page-title,
            .breadcrumb {
                padding: 0;
                margin: 0;
            }

            .text-center {
                vertical-align: middle !important;
            }

            /* Hero diplomado (tema claro) */
            .diplomado-hero {
                position: relative;
                overflow: hidden;
                border-radius: 14px;
                background: radial-gradient(1200px 600px at 10% -10%, rgba(13, 110, 253, 0.08), rgba(13, 110, 253, 0) 40%),
                    linear-gradient(135deg, #ffffff 0%, #f7fafc 60%, #eef2f7 100%);
                color: #0f172a;
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08), inset 0 0 0 1px rgba(15, 23, 42, 0.06);
                padding: 34px 28px;
                margin-bottom: 20px;
                isolation: isolate;
            }

            .diplomado-hero::before {
                content: "";
                position: absolute;
                right: -120px;
                top: -120px;
                width: 360px;
                height: 360px;
                background: radial-gradient(circle at 30% 30%, rgba(147, 197, 253, 0.35), rgba(147, 197, 253, 0) 60%),
                    radial-gradient(circle at 70% 70%, rgba(253, 230, 138, 0.3), rgba(253, 230, 138, 0) 60%);
                filter: blur(10px);
                z-index: 0;
            }

            .diplomado-hero__content {
                position: relative;
                z-index: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 160px;
            }

            .diplomado-hero__text {
                text-align: center;
                max-width: 920px;
            }

            .diplomado-title {
                color: #0f172a;
                font-weight: 800;
                letter-spacing: 0.3px;
                margin: 0 0 10px;
                line-height: 1.25;
                font-size: clamp(22px, 3vw, 34px);
                text-shadow: none;
            }

            .diplomado-subtitle {
                color: #334155;
                margin: 0 0 18px;
                font-size: clamp(14px, 1.6vw, 18px);
            }

            .cta-button {
                display: inline-block;
                background: linear-gradient(135deg, #2563eb, #1d4ed8);
                color: #ffffff !important;
                font-weight: 800;
                padding: 12px 22px;
                border-radius: 999px;
                text-decoration: none !important;
                box-shadow: 0 10px 20px rgba(37, 99, 235, 0.25);
                transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
                letter-spacing: .3px;
            }

            .cta-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 18px 30px rgba(29, 78, 216, 0.35);
                filter: none;
            }

            .cta-button:active {
                transform: translateY(0);
            }

            .cta-button:focus {
                outline: none;
            }

            .cta-button:focus-visible {
                box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.25), 0 10px 20px rgba(37, 99, 235, 0.25);
            }
        </style>
    @endsection
    @section('js')
        <script src="{{ asset('js/plugins/echarts/dist/echarts-all-english-v2.js') }}"></script>
        <script>
            new Vue({
                el: "#app",
                data: {
                    semestres: [],
                    semestre: '',
                    inscrito: {{ $inscrito }}
                },
                created: function() {
                    // niftyOverlay no disponible en la nueva versión
                    // $('#app').niftyOverlay();
                    // $('#app').niftyOverlay('show');
                    this.$http.get('/api/semestres').then(function(response) {
                        this.semestres = response.data.semestres;
                        this.semestre = response.data.semestre_actual;
                        // $('#app').niftyOverlay('hide');
                    }).catch(function(response) {
                        // $('#app').niftyOverlay('hide');
                    });
                },
                methods: {
                    inscribirse: function() {
                        // niftyOverlay no disponible
                        // $('#app').niftyOverlay('show');
                        this.$http.get('/api/inscripcion', {
                            trabajador_id: '{{ $trabajador->Trabajador }}'
                        }).then(function(response) {
                            this.inscrito = response.data.inscripcion;
                            // $('#app').niftyOverlay('hide');
                        }).catch(function(response) {
                            // $('#app').niftyOverlay('hide');
                        });
                    }
                }
            });
        </script>
        <script>
            $('#trabajador_show').attr('class', 'active');

            var chart_actividad_semestral = echarts.init(document.getElementById('grafico_actividad_semestral'));

            var option = {
                title: {
                    text: 'Actividad Semestral',
                    subtext: '{{ config('settings.semestre') }}',
                    x: 'left'
                },
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b} : {c} ({d}%)"
                },
                legend: {
                    x: 'center',
                    orientation: 'vertical',
                    y: 'bottom',
                    data: JSON.parse($("#titulos").val())
                },
                toolbox: {
                    show: true,
                    feature: {
                        dataView: {
                            show: true,
                            readOnly: false
                        },
                        magicType: {
                            show: true,
                            type: ['pie', 'funnel']
                        },
                        restore: {
                            show: true
                        },
                        saveAsImage: {
                            show: true
                        }
                    }
                },
                calculable: true,
                series: [{
                    name: 'Horas',
                    type: 'pie',
                    radius: [30, 110],
                    //  center: ['75%', 200],
                    roseType: 'area',
                    //x: '50%',               // for funnel
                    max: 40, // for funnel
                    sort: 'ascending', // for funnel
                    data: JSON.parse($("#actividad_semestre").val())
                }]
            };

            chart_actividad_semestral.setOption(option);
        </script>
    @endsection
