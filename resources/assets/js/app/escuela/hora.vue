<template>
    <div>
        <button class="btn btn-primary btn-xs btn-icon mar-5-all btn-icon fa fa-plus"
                v-if="!estaOcupado()">
        </button>
        <button data-toggle="tooltip" data-original-title="Eliminar"
                class="add-tooltip btn btn-danger btn-xs pull-right btn-icon fa fa-remove"
                v-if="estaOcupado()">
        </button>
        <div class="label label-default alineado-medio" data-trigger="hover click"
             data-toggle="popover" title="Ocupado en:"
             :data-content="datosOcupado()"
             v-if="estaOcupado()"
             data-html="true">
            Ocupado
        </div>
    </div>
</template>
<style>
    .alineado-medio {
        position: relative;
        top: 5px;
    }

    .mar-5-all {
        margin: 5px;
    }
</style>
<script>
    export default{
        ready: function(){

        },
        props: ['horario'],
        methods: {
            estaOcupado: function () {
                if (this.horario)
                    return this.horario.ciclo.ocupado || this.horario.docente.ocupado || this.horario.ambiente.ocupado;
            },
            ocupado: function (tipo) {
                if (this.horario)
                    return this.horario[tipo].ocupado;
            },
            datosCiclo: function () {
                if (this.ocupado('ciclo'))
                    return '<span class="label label-primary">' + this.horario.ciclo.curso.nombre + ' - ' + this.horario.ciclo.curso.escuela + ' - ' + this.horario.ciclo.curso.ambiente + '</span>';

                return '<span class="label label-default">Libre</span>'
            },
            datosDocente: function () {
                if (this.ocupado('docente'))
                    return '<span class="label label-danger">' + this.horario.docente.curso.nombre + ' - ' + this.horario.docente.curso.escuela + '</span>';

                return '<span class="label label-default">Libre</span>'
            },
            datosAmbiente: function () {
                if (this.ocupado('ambiente'))
                    return '<span class="label label-success">' + this.horario.ambiente.curso.nombre + ' - ' + this.horario.ambiente.curso.escuela + '</span>';

                return '<span class="label label-default">Libre</span>'
            },
            datosOcupado: function () {
                return '<h5>Ciclo: </h5>' + this.datosCiclo() + ' <hr> <h5>Docente: </h5> ' + this.datosDocente() + '<hr> <h5>Ambiente: </h5> ' + this.datosAmbiente();

            }
        }
    }
</script>