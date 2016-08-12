<template>
    <tr :class="estado.class" v-if="curso.valor != 1">
        <td>{{curso.Nombre}}</td>
        <td>{{curso.Ciclo}}</td>
        <td>{{curso.NumeroCreditos}}</td>
        <td>{{curso.TipoCurso}}</td>
        <td>{{curso.veces}}</td>
        <td>
            <button class="btn btn-xs" :class="estado.btn_class"
                    v-on:click="changeEstado(estado.accion)">
                {{estado.btn_text}}
            </button>
        </td>
    </tr>
</template>
<script>
    export default{
        props: ['curso', 'creditos'],
        data: function () {
            return {
                msg: 'hello vue'
            }
        },
        methods: {
            changeEstado: function (accion) {
                if (accion == 0) {
                    this.notify('danger', 'Prohibido', 'Usted está obligado a seleccionar este curso. No se puede eliminar');
                    return;
                }
                if (accion == 1) {
                    if (!this.curso.seleccionado){
                        if (this.creditos + this.curso.NumeroCreditos > 24) {
                            this.notify('danger', 'Prohibido', 'Solo puede seleccionar hasta 24 créditos');
                            return;
                        }
                    }
                    this.curso.seleccionado = !this.curso.seleccionado;
                   // this.notify('success', 'Completado', 'Curso seleccionado');
                    return;
                }
            }
        },
        computed: {
            estado: function () {
                if (this.curso.bloqueado) {
                    return {
                        'class': 'success',
                        'btn_class': 'btn-danger',
                        'btn_text': 'Curso obligatorio',
                        'accion': 0
                    };
                }
                if (this.curso.seleccionado) {
                    return {
                        'class': 'success',
                        'btn_class': 'btn-mint',
                        'btn_text': 'Prematriculado',
                        'accion': 1
                    };
                }
                return {'class': 'mint', 'btn_class': 'btn-success', 'btn_text': 'Seleccionar', 'accion': 1};
            }
        }
    }
</script>