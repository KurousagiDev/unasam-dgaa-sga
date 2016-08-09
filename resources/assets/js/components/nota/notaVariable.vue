<template>
    <tr style="page-break-inside: avoid;">
        <td style="padding-bottom: 1.5px; padding-top: 1.5px;">
            {{pagina*25 + index+1}}
        </td>
        <td style="padding-bottom: 1.5px; padding-top: 1.5px;">
            {{nota.alumno}}
        </td>
        <td style="padding-bottom: 1.5px; padding-top: 1.5px; vertical-align:middle"
            class="pad-no">{{ nota.nombre_alumno }}
        </td>
        <td is="detalle" v-for="variable in nota.variables" :variable="variable">

        </td>
        <td style="padding-bottom: 1px; padding-top: 1px; text-align: right">
            <p class="text-right text-bold mar-no">{{* nota.promedio_final =
                Math.round(getPromedioFinal(nota).toFixed(2)) }}</p>
        </td>
        <td style="padding-bottom: 1px; padding-top: 1px; text-align: right"> {{nota.sustitutorio>20?'--':nota.sustitutorio}}
            ({{nota.variable_sustituida}})
        </td>
        <td style="padding-bottom: 1px; padding-top: 1px; text-align: right">{{nota.aplazado>20?'--':nota.aplazado}}</td>
        <td style="padding-bottom: 1px; padding-top: 1px; text-align: right">{{ Math.round(getPromedioFinalReemplazo(nota, nota.sustitutorio, nota.nota_id).toFixed(2))}}</td>
    </tr>
    <!--

    <tr v-if="inde x==27 || (index>2 && (index%30 == 0))">
        <td style="padding-top: 65px" colspan="2" class="text-center">______________________________</td>
    </tr>
    <tr v-if="index==27 || (index>2 && (index%30 == 0))">
        <td colspan="2" class="text-center">{{docente}}</td>
    </tr>
    -->
</template>
<script>
    import detalle from './detalle.vue';
    export default{
        props: ['nota', 'index', 'docente', 'pagina'],
        components: {
            'detalle': detalle
        },
        methods: {
            promedioVariable: function (variable) {
                var peso = 0;
                var valor = 0;
                for (var i in variable) {
                    if (variable[i].valor == 21) {
                        return 0;
                    }
                    peso = parseFloat(variable[i].peso) + peso;
                    valor = valor + (variable[i].peso * variable[i].valor)
                }
                return valor / peso;
            },
            getPromedioFinal: function (nota) {
                var variables = nota.variables;
                for (var i in nota.variables) {
                    //  console.log(promedioVariable(variables[i].detalles));
                    if (variables[i].tipo == 1) {
                    }
                    else {
                        variables[i].valor = this.promedioVariable(variables[i].detalles);
                    }
                }

                var promedio = this.promedioVariable(nota.variables);
                if (promedio > 20 || promedio < 0) {
                    return '--'
                }
                return promedio;
            },
            getPromedioFinalReemplazo: function (nota, sustitutorio, nota_id) {
                if (nota.aplazado <= 20){
                    return nota.aplazado;
                }
                if (sustitutorio > 20){
                    return nota.promedio_final;
                }
                var original = nota.variables;
                console.log(nota.variables);
                var vars = nota.variables;
                for (var i in vars) {
                    if (vars[i].tipo == 1) {
                        if (vars[i].nota_id == nota_id){
                            console.log('Var: ' + vars[i].nota_id);
                            console.log('EX: ' + nota.variables[i].valor);
                            console.log('EX1: ' + vars[i].valor);
                            vars[i].valor = sustitutorio;
                            console.log('NEW: ' + nota.variables[i].valor);
                            console.log('NEW1: ' + vars[i].valor);
                        }
                    }
                }
                nota.variables = original;
                return this.promedioVariable(vars);
            }
        }
    }
</script>