<template>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group inline">
                <h4>
                    <slot></slot>
                    &nbsp;&nbsp;&nbsp;
                    <button data-original-title="Agregar"
                            class="add-tooltip btn btn-info btn-xs btn-icon fa fa-plus float-rigth"
                            @click.prevent="addDetalle()"></button>
                </h4>
            </div>
        </div>
        <div class="col-md-4">

        </div>
    </div>
    <detalle-grado v-for="detalle in grados | filterBy nivel in 'nivel'" v-if="grados.length > 0"
                   :nivel="nivel"
                   :grados="detalle" :index="grados.length">
        <button class="btn btn-danger btn-xs btn-labeled fa fa-remove" @click.prevent="removeDetalle(detalle)">Quitar
        </button>
    </detalle-grado>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group inline">
                <button class="btn btn-info btn-xs btn-labeled fa fa-plus" @click.prevent="addDetalle()">
                    Agregar {{nivel}}
                </button>
            </div>
        </div>
    </div>
</template>
<style>
</style>
<script>

    import detalle from './grados_titulos_detalle.vue';

    export default{
        props: ['nivel', 'grados'],
        data: function () {
            return {
                cursando: '0'
            }
        },
        components: {
            'detalle-grado': detalle
        },
        methods: {
            addDetalle: function () {
                this.grados.push({
                    nivel: this.nivel,
                    estudios_concluidos: "0",
                    titulo: '',
                    mencion: '',
                    universidad_titulo: '',
                    graduado: 0,
                    pais_titulo: '',
                    anio_graduacion: ''
                });
            },
            removeDetalle: function (detalle) {
                this.grados.$remove(detalle);
            }
        }
    }
</script>