<template>
    <div v-if="indice == 0 && (horario.disponible || (!horario.disponible && mostrar))" class="btn-group">
        <button class="btn btn-bordered-info btn-hover-warning btn-xs mar-5-all btn-labeled" data-trigger="hover"
                data-toggle="popover" :data-content="texto_cruces" data-html="true"
                v-if="!estaOcupado() && !cargando && horario.alumnos" @click="agregarHorario()">
            <i class="pli-add"></i> {{horario.alumnos}} cruce(s)
        </button>
        <button class="btn btn-info btn-xs btn-icon mar-5-all" data-trigger="hover"
                data-toggle="popover" :data-content="texto_cruces" data-html="true"
                v-if="!estaOcupado() && !cargando && !horario.alumnos" @click="agregarHorario()">
            <i class="pli-add"></i>
        </button>
        <button class="btn btn-danger btn-bordered-danger btn-xs btn-labeled alineado-medio btn-hover-danger"
                data-trigger="hover" :id="'btn_ocupado_'+horario.hora"
                data-toggle="popover" title="Ocupado en:"
                :data-content="datosOcupado()" style="font-size: 10px"
                v-if="estaOcupado() && !cargando"
                @click="eliminarHorario()"
                data-html="true">
            <i class="pli-remove"></i> Ocupado
        </button>
        <button class="btn btn-bordered-info btn-hover-info btn-xs alineado-medio" data-trigger="hover"
                data-toggle="popover" :data-content="texto_cruces" data-html="true" style="font-size: 10px"
                v-if="estaOcupado() && !cargando && admin" @click="agregarHorario()">
            <i class="pli-add"></i>
        </button>
        <i v-if="cargando" class="pli-refresh pli-spin alineado-medio text-muted" style="font-size: 1.5rem;"></i>
    </div>
    <div v-if="indice != 0 && (horario.disponible || (!horario.disponible && mostrar))" class="btn-group">
        <button class="btn btn-danger btn-bordered-danger btn-xs btn-icon alineado-medio btn-hover-danger"
                data-trigger="hover" :id="'btn_ocupado_'+horario.hora"
                data-toggle="popover" title="Ocupado en:"
                :data-content="datosOcupado()" style="font-size: 10px"
                v-if="estaOcupado() && !cargando"
                @click="eliminarHorario()"
                data-html="true">
            <i class="pli-remove"></i>
        </button>
        <i v-if="cargando" class="pli-refresh pli-spin alineado-medio text-muted" style="font-size: 1.5rem;"></i>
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
    @keyframes pli-spin {
        to { transform: rotate(360deg); }
    }
    .pli-spin {
        animation: pli-spin 0.8s linear infinite;
    }
</style>
<script>
    export default{
        ready: function () {
            Vue.nextTick(function () {
                $('[data-toggle="popover"]').popover();
            });
        },
        data: function () {
            return {
                cargando: false
            }
        },
        props: {
            horario: {}, seccion: {}, ambiente: {}, indice: {}, escuela: {}, mostrar: {},
            admin: {
                default: false, type: Boolean
            }
        },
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
                this.$http.post('/api/escuela/' + this.escuela + '/horario', {
                    seccion: this.seccion,
                    horario: this.horario,
                    ambiente: this.ambiente
                }).then(function (response) {
                    this.cargando = false;
                  //  this.horario = response.data.horario;
                    this.$dispatch('updateHoras', response.data.horarios);
                    this.notify('info', '', response.data.mensaje);
                    $(".popover").remove();
                    Vue.nextTick(function () {
                        $('[data-toggle="popover"]').popover();
                    });
                }).catch(function (response) {
                    this.cargando = false;
                    this.notify('info', response.data.mensaje)
                });
            }, eliminarHorario: function () {
                if (this.cargando) {
                    return alert('No se puede completar la acción');
                }
                this.cargando = true;
                this.$http.delete('/api/escuela/' + this.escuela + '/horario/1', {
                    seccion: this.seccion,
                    horario: this.horario,
                    ambiente: this.ambiente,
                    cargas: this.horario.cargas
                }).then(function (response) {
                    this.cargando = false;
                    this.$dispatch('updateHoras', response.data.horarios);
                    this.notify('info', '', response.data.mensaje);
                    $(".popover").remove();
                    Vue.nextTick(function () {
                        $('[data-toggle="popover"]').popover();
                    });
                 //   this.$dispatch('updateHoras');
                }).catch(function (response) {
                    this.cargando = false;
                    this.notify('danger', response.data.mensaje);
                });
            }
        },
        computed: {
            texto_cruces: function () {
                var texto = this.horario.alumnos ? (this.horario.alumnos + ' alumnos tiene(n) cruces de horario en esta hora') : 'Sin cruces de horarios con los alumnos';
                return '<span class="label label-info">' + texto + '</span>';
            }
        }
    }
</script>