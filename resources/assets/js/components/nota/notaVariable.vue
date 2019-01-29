<template>
    <tr style="page-break-inside: avoid;">
        <td style="padding: 1.5px;" class="text-center">
            {{pagina*25 + index+1}}
        </td>
        <td style="padding-bottom: 1px; padding-top: 1px; width: 200px;">
            {{nota.alumno}}
        </td>
        <td style="padding-bottom: 2px; padding-top: 2px; padding-left: 2px; vertical-align:middle; white-space: nowrap"
            class="pad-no">{{ nota.nombre_alumno }}
        </td>
        <td is="detalle" v-for="variable in nota.variables" :variable="variable">

        </td>
        <td style="padding-bottom: 1px; padding-top: 1px; text-align: right" class="bg-gray">
            <p class="text-right text-bold mar-no" style="color: #1d1d1d">{{* nota.promedio_final =
                Math.round(getPromedioFinal(nota).toFixed(2)) }}</p>
        </td>
        <td style="padding-bottom: 1px; padding-top: 1px; text-align: right">
            {{nota.sustitutorio>20?'':nota.sustitutorio}}({{nota.variable_sustituida}})
        </td>
        <td style="padding-bottom: 1px; padding-top: 1px; text-align: right" class="bg-gray">
            <p v-if="nota.sustitutorio <= 20 && nota.sustitutorio >= 0" class="text-right text-bold mar-no"
               style="color: #1d1d1d">
                {{ nota.promedio_sustituido = Math.round(getPromedioFinalReemplazo(nota, nota.sustitutorio,
                nota.nota_id))}}
            </p>

            <p v-else class="text-right text-bold mar-no"></p>
        </td>
        <td style="padding-bottom: 1px; padding-top: 1px; text-align: right">
            {{calculaAplazado(nota)}}

        </td>
        <td style="padding-bottom: 1px; padding-top: 1px; text-align: right" class="bg-gray-dark">
            <p style="color: #000000" class="pad-no mar-no">
                <!--b>{{ nota.p_final = Math.round(getPromedioFinalReemplazo(nota, nota.sustitutorio,
                    nota.nota_id).toFixed(2))}}</b-->
                <b>{{ nota.promedio_calculado_final = calculaFinal(nota)}}</b>
                <!--b> -- </b-->
            </p>
        </td>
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
            calculaAplazado: function (nota) {
                var apla = '';
                if (nota.sustitutorio <= 20 && nota.sustitutorio >= 0) {
                    if (nota.promedio_sustituido < 8) {
                        apla = '--';
                    }
                    if (nota.promedio_sustituido >= 8) {
                        apla = nota.aplazado > 20 ? '--' : nota.aplazado;
                    }
                }
                else {
                    if (nota.promedio_final < 8) {
                        apla = '--';
                    }
                    if (nota.promedio_final >= 8) {
                        apla = nota.aplazado > 20 ? '--' : nota.aplazado;
                    }
                }

                return apla;
            },
            calculaFinal: function (nota) {
                var sustituido = Math.round(this.getPromedioFinalReemplazo(nota, nota.sustitutorio, nota.nota_id));

  if (nota.aplazado <= 20 && nota.aplazado != "") {
                    if (nota.sustitutorio <= 20 && nota.sustitutorio >= 0) {
                        if (nota.promedio_sustituido < 8) {
              //              apla = '--';
                        }
                        if (nota.promedio_sustituido >= 8) {
                            return nota.aplazado;
                        }
                    }
                    else {
                        if (nota.promedio_final < 8) {
                //            apla = '--';
                        }
                        if (nota.promedio_final >= 8) {
                            return nota.aplazado;
                        }
                    }
                 //   return nota.aplazado;
                }
                if (nota.sustitutorio <= 20 && nota.sustitutorio >= 0) {
                    return sustituido;
                }
                return nota.promedio_final;
            },
            getPromedioFinalReemplazo: function (nota, sustitutorio, nota_id) {
                // console.log('1');
                /*if (parseFloat(nota.aplazado) <= 20) {
                 return parseFloat(nota.aplazado);
                 }
                 if (sustitutorio > 20) {
                 return Math.round(this.getPromedioFinal(nota).toFixed(2));
                 }
                 */
                for (var i in nota.variables) {
                    var variables = nota.variables;
                    if (variables[i].tipo == 1) {
                    }
                    else {
                        var suma_pesos = 0;
                        var suma_nota = 0;
                        for (var j in variables[i].detalles) {
                            if (nota_id == variables[i].detalles[j].nota_id) {
                                suma_pesos = suma_pesos + parseFloat(variables[i].detalles[j].peso);
                                suma_nota = suma_nota + parseFloat((parseFloat(variables[i].peso) * parseFloat(sustitutorio)).toFixed(2));
                            }
                            else {
                                if (parseFloat(variables[i].detalles[j].valor) <= 20) {
                                    suma_pesos = suma_pesos + parseFloat(variables[i].detalles[j].peso);
                                    suma_nota = suma_nota + parseFloat((parseFloat(variables[i].peso) * parseFloat(variables[i].valor)).toFixed(2));
                                }
                            }
                        }
                        nota.variables[i].valor = suma_nota / suma_pesos;
                    }
                }

                var suma_pesos = 0;
                var suma_nota = 0;
                for (var i in nota.variables) {
                    var variables = nota.variables;
                    if (nota_id == variables[i].nota_id) {
                        suma_pesos = suma_pesos + parseFloat(variables[i].peso);
                        suma_nota = suma_nota + parseFloat(variables[i].peso) * parseFloat(sustitutorio);
                    }
                    else {

                        if (parseFloat(variables[i].valor) <= 20) {
                            suma_pesos = suma_pesos + parseFloat(variables[i].peso);
                            suma_nota = suma_nota + parseFloat(variables[i].peso) * parseFloat(variables[i].valor);
                        }
                    }
                }
                return suma_nota / suma_pesos;
            }
        }
    }

</script>
