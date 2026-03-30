@extends('layouts.nifty3.app')

@section('content')
    <div id="app" data-target="#app">
        @if (Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif

        <div class="row g-3">
            <div class="col-12 col-xl-4">
                @include('app.trabajador/_show/perfil', ['trabajador' => $trabajador])
            </div>
            <div class="col-12 col-xl-4">
                @include('app.trabajador/_show/reportes', ['trabajador' => $trabajador])
            </div>
            @if (user()->getId() == $trabajador->Trabajador || user()->administrador() || user()->id === 53)
                <div class="col-12 col-xl-4">
                    @include('app.trabajador/_show/procesos', ['trabajador' => $trabajador])
                </div>
            @endif

            <div class="col-12 col-xl-6">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <p>
                            SE RESUELVE. APROBAR LA DIRECTIVA N°006-2017-UNASAM-VRACD-OGE <strong>"Procedimiento de subsanación de ingreso de notas e impresión
                                de atas de notas finales fuera de fecha según calendario académico"</strong>, disponible en el siguiente enlace:
                        </p>
                        <p class="text-end mb-3">OGE / VICERRECTORADO ACADÉMICO</p>
                        <a href="/res/DirectivaNotas.pdf" class="btn btn-danger w-100">Ver directiva de subsanación</a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-6">
                <div class="card">
                    <div class="card-body">
                        @if (!is_null($cursos))
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 11px;">
                                    <tbody>
                                        <tr>
                                            <th colspan="9">
                                                Carga académica
                                                <span class="float-end">AÑO Y SEMESTRE ACADÉMICO: {{ config('settings')->semestre }}</span>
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
                                                        <td style="background-color: {{ $curso->color }}">{{ $x }}. {{ encode($hora->nombre) }}</td>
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
                                            <td colspan="8" class="text-end fw-bold">Total de horas asignadas:</td>
                                            <td class="text-center">{{ $cursos->flatten()->sum('horasteoria') + $cursos->flatten()->sum('horaspractica') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        .table td,
        .table th {
            vertical-align: middle;
        }

        .profile-widget {
            overflow: hidden;
        }

        .profile-cover {
            height: 88px;
            background: linear-gradient(135deg, #0ea5e9, #6366f1);
        }

        .profile-header {
            margin-top: -46px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .profile-avatar {
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 8px 22px rgba(2, 6, 23, 0.18);
            background: #fff;
        }

        .profile-stat {
            background: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 10px;
            padding: 10px 12px;
            min-height: 72px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .profile-stat__label {
            color: #475569;
            font-size: 12px;
            margin-bottom: 4px;
            display: inline-flex;
            align-items: center;
        }

        .profile-stat__value {
            color: #0f172a;
            font-weight: 600;
            font-size: 13px;
            line-height: 1.25;
        }

        .action-link {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .action-link__icon {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            flex-shrink: 0;
        }

        .action-link__text {
            display: inline-flex;
            flex-direction: column;
            min-width: 0;
        }

        .action-link__text strong {
            font-size: 13px;
            line-height: 1.3;
            color: #0f172a;
        }

        .action-link__text small {
            color: #64748b;
            line-height: 1.25;
        }

        .icon-primary { background-color: #0d6efd; }
        .icon-success { background-color: #198754; }
        .icon-warning { background-color: #f59e0b; }
        .icon-danger { background-color: #dc3545; }
        .icon-info { background-color: #0dcaf0; }
        .icon-mint { background-color: #14b8a6; }
        .icon-purple { background-color: #7c3aed; }
        .icon-pink { background-color: #ec4899; }
    </style>
@endsection

@section('js')
    <script>
        const app = Vue.createApp({
            data() {
                return {
                    semestres: [],
                    semestre: '',
                    inscrito: {{ $inscrito }}
                };
            },
            mounted() {
                axios.get('/api/semestres').then((response) => {
                    this.semestres = response.data.semestres;
                    this.semestre = response.data.semestre_actual;
                }).catch(() => {});
            },
            methods: {
                inscribirse() {
                    axios.get('/api/inscripcion', {
                        params: { trabajador_id: '{{ $trabajador->Trabajador }}' }
                    }).then((response) => {
                        this.inscrito = response.data.inscripcion;
                    }).catch(() => {});
                }
            }
        });
        app.mount('#app');
    </script>
    <script>
        $('#trabajador_show').attr('class', 'active');
    </script>
@endsection
