<template>
    <div class="row">
        <div class="col-md-12">
            <h4>Datos Generales</h4>
        </div>
    </div>
    <div class="well">
        <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-8">
                <p><span class="text-bold"> Alumno:</span> {{alumno.NombreCompleto}}</p>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-4">
                <p><span class="text-bold"> Código:</span> {{alumno.id}}</p>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-8">
                <p><span class="text-bold"> Escuela:</span> {{alumno.escuela?alumno.escuela.nombre:''}}
                </p>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-4">
                <p><span class="text-bold"> Currícula:</span> {{alumno.Curricula}}</p>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-8">
                <p><span class="text-bold"> Promedio Ponderado:</span>
                    {{Math.round(promedios.promediogeneral * 100) / 100}}
                </p>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-4">
                <p><span class="text-bold"> Semestre:</span> {{semestre}}</p>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-8">
                <p><span class="text-bold"> Promedio semestre anterior:</span>
                    {{Math.round(promedios.promediosemestreanterior * 100) / 100}}
                </p>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-4">
                <p><span class="text-bold"> Creditos Matriculados en el semestre anterior:</span> {{promedios.creditosaprobados}}</p>
            </div>
        </div>
        <div class="row">
            <p class="text text-{{getEstadoEstudiante.estilo}}">Usted es un estudiante
                {{getEstadoEstudiante.estado}}. Puede matricularse a:
                <span class="text-bold">{{getEstadoEstudiante.creditos}}</span> créditos
            </p>
        </div>
    </div>
</template>

<script>
    export default{
        props: ['promedios', 'semestre', 'alumno'],
        computed: {
            getEstadoEstudiante: function () {
                if (this.promedios.creditosaprobados > 11) {
                    if (this.promedios.promediosemestreanterior > 14) {
                        return {creditos: 29, estado: 'regular', estilo: 'success'};
                    }
                    return {creditos: 24, estado: 'regular', estilo: 'success'};
                }
                return {creditos: 16, estado: 'irregular', estilo: 'danger'};
            },
        }
    };
</script>

<style>
</style>