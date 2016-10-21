<template>
    <td v-for="detalle in variable.detalles"
        style="padding-bottom: 1px; padding-top: 1px; vertical-align:middle;  text-align: right">
        <div class="form-group mar-no" v-if="detalle.tipo == 1">
            <input type="hidden" class="form-control" v-model="detalle.valor"

                   :placeholder="detalle.descripcion" min="0" max="20" required>
            {{ detalle.valor>=21?'--':detalle.valor}}
        </div>
    </td>
    <td style="padding-bottom: 1px; padding-top: 1px; vertical-align:middle; text-align: right;"
        class="bg-gray-light pad-no">
        <div class="form-group mar-no" v-if="variable.tipo == 1" style="color: #1d1d1d">
            <input type="hidden" class="form-control" v-model="variable.valor"
                   :placeholder="variable.descripcion" min="0" max="20" required>
            {{* variable.valor>=21?'--':variable.valor}}
        </div>
        <p v-else class="text-right text-bold  pad-no mar-no" style="color: #1d1d1d">
            {{ promedioVariable(variable.detalles).toFixed(2) }}
        </p>
    </td>
</template>
<script>
    export default{
        props: ['variable'],
        methods: {
            promedioVariable: function (variable) {
                var peso = 0;
                var valor = 0;
                for (var i in variable) {
                    if (variable[i].valor < 21) {
                        peso = parseFloat(variable[i].peso) + peso;
                        valor = valor + (variable[i].peso * variable[i].valor)
                    }
                  //  peso = parseFloat(variable[i].peso) + peso;
                  //  valor = valor + (variable[i].peso * variable[i].valor)
                }
                return valor / peso;
            },
            randomNumber: function () {
                return Math.round(Math.random() * 20);
            }
        }
    }
</script>