<template>
    <div>
        <button class="btn btn-primary btn-xs btn-icon mar-5-all btn-icon fa fa-plus"
                v-if="!estaOcupado() && !cargando" @click="agregarHorario()">
        </button>

        <button class="add-tooltip btn btn-danger btn-xs btn-labeled fa fa-remove alineado-medio"
                data-trigger="hover click"
                data-toggle="popover" title="Ocupado en:"
                :data-content="datosOcupado()" style="font-size: 10px"
                v-if="estaOcupado() && !cargando"
                data-html="true">
            Ocupado
        </button>
        <i v-if="cargando" class="fa fa-cog fa-spin fa-2x alineado-medio text-muted"></i>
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

    .popover {
        max-width: 100%; /* Max Width of the popover (depending on the container!) */
    }
</style>
<script>
    export default{
        ready: function () {
        },
        data: function () {
            return {
                cargando: false
            }
        },
        props: ['horario', 'seccion', 'ambiente'],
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
                    return '<span class="label label-primary">' + this.horario.ciclo.curso.curso + ' - ' + this.horario.ciclo.curso.escuela + ' - ' + this.horario.ciclo.curso.ambiente + '</span>';

                return '<span class="label label-default">Libre</span>'
            },
            datosDocente: function () {
                if (this.ocupado('docente'))
                    return '<span class="label label-danger">' + this.horario.docente.curso.curso + ' - ' + this.horario.docente.curso.escuela + '</span>';

                return '<span class="label label-default">Libre</span>'
            },
            datosAmbiente: function () {
                if (this.ocupado('ambiente'))
                    return '<span class="label label-success">' + this.horario.ambiente.curso.curso + ' - ' + this.horario.ambiente.curso.escuela + '</span>';

                return '<span class="label label-default">Libre</span>'
            },
            datosOcupado: function () {
                return '<h5>Ciclo: </h5>' + this.datosCiclo() + ' <hr> <h5>Docente: </h5> ' + this.datosDocente() + '<hr> <h5>Ambiente: </h5> ' + this.datosAmbiente();

            },
            agregarHorario: function () {
                if (this.cargando) {
                    return alert('No se puede completar la acción');
                }
                this.cargando = true;
                this.$http.post('/api/escuela/25/horario', {
                    seccion: this.seccion,
                    horario: this.horario,
                    ambiente: this.ambiente
                }).then(function (response) {
                    this.cargando = false;
                    this.horario = response.data.horario;
                });
            }
        }
    }
</script>