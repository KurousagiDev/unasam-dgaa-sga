@extends('layout.principal')
{{-- Titulo --}}
{{-- Contenido --}}
@section('content')
    @if ($beca && $alumno->pronabec)
        <div class="fixed-fluid">
            <div class="col-md-12">
                <div class="panel panel-bordered-primary">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6 text-center">
                                <img src="/images/bg/bg_pronabec_2022_1.png" style="width: 100%" alt="">
                            </div>
                            <div class="col-md-6 text-center">
                                <img src="/images/bg/bg_pronabec_2022_2.png" style="height: 600px" alt="">
                            </div>
                            <!--div class="col-md-6" style="vertical-align: middle">
            <div class="row">
             <div class="col-md-12  text-center">
              <h4>Estimado estudiante cumples con los requisitos para la Beca continuidad Convocatoria 2021 del PRONABEC, por ello la UNASAM ha precargado tu
              información académica para tu postulación electrónica en el Módulo de postulación del PRONABEC que lo encontrarás la siguiente dirección:</h4>
              <br>
              <a class="btn-link" target="_blank" href="https://www.pronabec.gob.pe/beca-continuidad-de-estudios/">https://www.pronabec.gob.pe/beca-continuidad-de-estudios/</a>
             </div>
            </div>
            <div class="row">
             <div class="col-md-12  text-center">
              <h4>Si el sistema de PRONABEC te solicita subir tu Certificado de antecedentes penales, judiciales o policiales puedes tramitarlo en la página
              del Ministerio de Trabajo y Promoción del Empleo de manera gratuita:</h4> <br>
              <a class="btn-link" target="_blank" href="https://www.empleosperu.gob.pe/#/nuevo-usuario">https://www.empleosperu.gob.pe/#/nuevo-usuario</a>
             </div>
            </div>
            <div class="row">
             <div class="col-md-12  text-center">
              <h4>Aquí tiene un tutorial de cómo registrarte y tramitar su CERTIJOVEN (documento que contiene los tres Certificados, Penales, Judiciales y
              Policiales):</h4> <br>
              <a class="btn-link" target="_blank" href="https://www.youtube.com/watch?v=OSvN_YHeKFo&t=8s">https://www.youtube.com/watch?v=OSvN_YHeKFo&t=8s</a>
             </div>
            </div>
            <div class="row">
             <div class="col-md-12  text-center">
              <h4>¡No pierdas esta gran oportunidad!
              Para consultas al Equipo de PRONABEC Ancash a los celulares: 975552622, 926309223, 975097515.</h4>
             </div>
            </div>
             <hr>
             <div class="row">
              <div class="col-xs-12 text-center">
               <a class="btn btn-primary" href="{{ route('pages.alumno.constancia_especial', [$alumno, 'pdf' => 1]) }}">Emitir constancia
                de rendimiento</a>
              </div>
             </div>
           </!--div-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{--  --}}
    @if (false)
        <div class="fixed-fluid">
            <div class="col-md-12">
                <div class="panel panel-bordered-primary">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <img src="/images/bg/bg_pronabec_2022.jpg" style="width: 100%" alt="">
                            </div>
                            <div class="col-md-6" style="vertical-align: middle">
                                <div class="row">
                                    <div class="col-md-12  text-center">
                                        <h3>Concurso de Beca Continuidad de Estudios Educación Superior - Convocatoria 2022</h3>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12  text-center">
                                        <p>
                                            AVISO: "Usted cumple con el criterio de selección establecido y puede participar en el concurso de beca de continuidad;
                                            consulte las bases y puede descargar su constancia de alto rendimiento en el siguiente link.
                                        </p>
                                        <ul class="list-inline">
                                            <li class="tag tag-sm">#UNASAM</li>
                                            <li class="tag tag-sm">#OGRSU</li>
                                            <li class="tag tag-sm">#RSU</li>
                                            <li class="tag tag-sm">#Pronabec</li>
                                        </ul>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-xs-12 text-center">
                                        <a class="btn btn-primary" href="{{ route('pages.alumno.constancia', [$alumno, 'pdf' => 1]) }}">Emitir constancia
                                            de rendimiento</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    {{-- <div class="fixed-fluid">
			<div class="col-md-12">
				<div class="panel panel-bordered-primary">
					<div class="panel-body">
						<div class="row">
							<div class="col-md-6">
								<object id="silabo-container"
										data="/res/instructivo20201.pdf"
										type="application/pdf"
										width="100%"
										height="500px">
								</object>
							</div>
							<div class="col-md-6" style="vertical-align: middle">
								<div class="row">
									<div class="col-md-12  text-center">
										<h3>Instructivo Digital - N° 004-OGE-2020</h3>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12  text-center">
										<p><b>Proceso:  </b>Matricula regular a través del SGA</p>
										<p><b>Contexto: </b>Continuidad del servicio educativo superior universitario, en el marco de la emergencia sanitaria por la COVID-19</p>
										<p><b>Temporalidad: </b>Semestre Académico 2020-1</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div> --}}
    <div class="fixed-fluid">
        <div class="fixed-sm-200 fixed-lg-250 pull-sm-left">
            @include('app.alumno._show.perfil', ['alumno' => $alumno])
        </div>
        <div class="fluid">
            @include('app.alumno._show.resumen_curricular', ['alumno' => $alumno])

            <div class="fixed-fluid">
                <div class="fixed-lg-300 pull-lg-right">
                    {{-- Plan Curricular
					@include('app.alumno._show.plan_curricular', ['alumno' => $alumno]) --}}
                    {{-- Reportes --}}
                    @include('app.alumno._show.reportes', ['alumno' => $alumno, 'prematricula' => false])
                </div>
                <div class="fluid">
                    {{-- Estado
					@include('app.alumno._show.estado', ['alumno' => $alumno]) --}}
                    @if (config('settings.prematricula'))
                        <div class="panel">
                            <div class="panel-body">
                                <h2>La prematrícula del ciclo 2022-1 está activa:</h2>
                                <a href="{{ route('alumno.prematricula.create', [$alumno]) }}"
                                   class="btn btn-sm btn-primary pull-right" type="submit"><i
                                       class="psi-right-4 icon-fw"></i> Ir a la prematrícula
                                </a>
                            </div>
                        </div>
                    @endif
                    @if (config('settings.matricula'))
                        <div class="panel">
                            <div class="panel-body">
                                <h2>La intención de matrícula del ciclo {{config('settings.semestre')}} está activa:</h2>
                                <a href="{{ route('alumno.matricula.create', [$alumno]) }}"
                                   class="btn btn-sm btn-primary pull-right" type="submit"><i
                                       class="psi-right-4 icon-fw"></i> Ir a la matrícula
                                </a>
                            </div>
                        </div>
                    @endif
                    {{-- Cursos matrículados
					 @include('app.alumno._show.cursos', ['alumno' => $alumno]) --}}

                    @include('app.alumno._show.dnis', ['alumno' => $alumno])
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
    </style>
@endsection
@section('js')
    <script>
        $('#alumno_show').attr('class', 'active');
    </script>
@endsection
