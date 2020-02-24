<div class="row break-after">
    <div class="col-xs-12">
        <p><b>1. Descripción de la carrera</b></p><br>
        <div class="row mar-lft">
            <p><b>1.1. Datos generales de la carrera</b></p><br>
            <div class="row mar-lft">
                <div class="col-xs-6">
                    <p><b>A.</b> Facultad</p>
                </div>
                <div class="col-xs-6">
                    <p>: {{$plan->escuela->facultad->nombre}}</p>
                </div>
            </div>
            <div class="row mar-lft">
                <div class="col-xs-6">
                    <p><b>B.</b> Escuela Académico Profesional</p>
                </div>
                <div class="col-xs-6">
                    <p>: {{$plan->escuela->nombre_alt}}</p>
                </div>
            </div>
            <div class="row mar-lft">
                <div class="col-xs-6">
                    <p><b>C.</b> Carrera profesional</p>
                </div>
                <div class="col-xs-6">
                    <p>: {{$plan->escuela->nombre}}</p>
                </div>
            </div>
            <div class="row mar-lft">
                <div class="col-xs-6">
                    <p><b>D.</b> Año de creación</p>
                </div>
                <div class="col-xs-6">
                    <p>: {{$plan->creacion}}</p>
                </div>
            </div>
            <br>
            <div class="col-xs-12">
                <p><b>1.2. Bases legales</b></p>
                @foreach($plan->baseslegales as $base)
                    <div class="row mar-lft">
                        <div class="col-xs-12">
                            <p><b>- </b>{{utf8_encode($base->nombre)}}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <br><br>
            <div class="col-xs-12">
                <p><b>1.3. Misión y visión de la universidad</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>1.3.1. Nuestra Misión</b></p>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p>{{utf8_encode($plan->misionu->descripcion_mision)}}</p>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="col-xs-12">
                        <p><b>1.3.2. Nuestra Visión</b></p>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p>{{utf8_encode($plan->visionu->descripcion_vision)}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br><br>
            <div class="col-xs-12">
                <p><b>1.4. Misión y visión de la facultad</b></p>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>1.4.1. Nuestra Misión</b></p>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p>{{utf8_encode($plan->mision->descripcion_mision)}}</p>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="col-xs-12">
                        <p><b>1.4.2. Nuestra Visión</b></p>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p>{{utf8_encode($plan->vision->descripcion_vision)}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br><br>
            <div class="col-xs-12 no-break">
                <p><b>1.5. Justificación de la Actualización del Plan de Estudios </b></p>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p>{!! nl2br($plan->justificacion) !!}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>