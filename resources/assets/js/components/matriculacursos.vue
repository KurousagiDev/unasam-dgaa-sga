<template>
    <tr :class="estadoCurso.clase">
        <td>
            <span class="label label-{{estadoCurso.clase}}">{{estadoCurso.etiqueta}}</span>
        </td>
        <td>
            <div class="form-group mar-no">
                <select v-model="curso.gruposeccion" name="secciongrupo" id="secciongrupo" class="form-control">
                    <option v-for="(key, grupo) in curso.grupos" :value="grupo|json"
                            :selected="key == getMenorGrupo(curso.grupos)">
                        {{grupo.seccion + ' - ' + grupo.grupo}}
                    </option>
                </select>
            </div>
        </td>
        <td>{{ curso.nombre}}</td>
        <td>{{ curso.ciclito}}</td>
        <td class="hidden-xs">{{ curso.numerocreditos}}</td>
        <td class="hidden-xs">{{ curso.tipocurso}}</td>
        <td class="hidden-xs">{{ curso.vez}}</td>
        <td class="hidden-xs">{{ curso.veces}}</td>
        <td>
            <button v-if="estadoCurso.claseboton" class="btn btn-xs btn-{{estadoCurso.claseboton}}"
                    @click="handleMatricula(estadoCurso.accion)">
                {{estadoCurso.textoboton}}
            </button>
        </td>
    </tr>
</template>

<script>
    export default {
        props: ['curso', 'alumno', 'semestre', 'creditos', 'ciclominimo', 'promedios', 'vezmaxima', 'tipomatricula'],

        methods: {
            notify: function (type, text) {
                switch (type) {
                    case 'warning':
                        $.niftyNoty({
                            type: "warning",
                            container: "floating",
                            icon: 'fa fa-bolt fa-2x',
                            title: "No disponible",
                            message: text,
                            closeBtn: true,
                            timer: 3000
                        });
                        break;
                    case 'danger':
                        $.niftyNoty({
                            type: "danger",
                            container: "floating",
                            icon: 'fa fa-warning fa-2x',
                            title: "Error",
                            message: text,
                            closeBtn: true,
                            timer: 3000
                        });
                        break;
                }
            },
            getCreditosMaximos: function () {
                // return 24;
                if (this.promedios.creditosaprobados >= 12) {
                    if (this.promedios.promediosemestreanterior >= 13) {
                        return 29;
                    }
                    return 24;
                }
                return 16;
            },
            esCursoObligatorio: function () {
                return this.curso.tipocurso == 'O';
            },
            handleMatricula: function ($type) {
                if (!$type) {
                    return;
                }
                if ($type == 'consecutivo') {
                    this.notify('danger', 'Solo puede matricularse a 3 ciclos consecutivos.<br>' +
                            'Directiva de implementaciòn 2016-1. Capitulo VII. Art 7.4 c')
                }
                if (this.estados == 5) {
                    if (this.curso.vez > 1) {
                        this.notify('warning', 'Debe matricularse primero a los cursos que desaprobó más veces.<br> ' +
                                'Directiva de implementaciòn 2016-1. Capitulo VII. Art 7.4 d');
                        return;
                    }
                    this.notify('warning', 'Debe matricularse primero a los cursos OBLIGATORIOS de menor ciclo.<br>' +
                            'Directiva de implementaciòn 2016-1. Capitulo VII. Art 7.4 e');
                    return;
                }
                if (this.creditos + parseInt(this.curso.numerocreditos) > this.getCreditosMaximos() && $type == 'store') {
                    this.notify('danger', 'No se puede matricular a más de ' + this.getCreditosMaximos() + ' creditos.' +
                            '<br> Directiva de implementaciòn 2016-0. Capitulo VII. Art 7.2');
                    return;
                }
                var self = this;
                this.$http.post('/alumno/' + this.alumno + '/matricula', {
                    'Tipo': $type,
                    'Curso': this.curso.curso,
                    'Escuela': this.curso.escuela,
                    'Curricula': this.curso.curricula,
                    'gruposeccion': this.curso.gruposeccion,
                    'Alumno': this.alumno,
                    'Semestre': this.semestre,
                    'tipomatricula': this.tipomatricula,
                    'Vez': this.curso.vez
                }).then(function () {
                    self.curso.estoyMatriculado = self.curso.estoyMatriculado==1?'0':'1';
                }).catch(function (response) {
                    self.notify('warning', response.data.message);
                });
            },
            getMenorGrupo: function (grupos) {
                var min = grupos[0].matriculados;
                var index = 0;
                for (grupo  in grupos) {
                    if (grupos[grupo].matriculados < min) {
                        min = grupos[grupo].matriculados;
                        index = grupo;
                    }
                }
                return index;
            }
        },
        computed: {
            estados: function () {
                if (!this.curso.grupos[0]) {
                    return 1;
                }
                if (this.curso.estoyMatriculado == 1) {
                    return 2;
                }
                if (this.esCursoObligatorio() && this.curso.ciclo - this.curso.cicloreal > 8) {
                    return 3;
                }
                if (this.tipomatricula == 'T') {
                    return 4;
                }
                if (this.vezmaxima > 1) {
                    if (this.curso.vez > 1) {
                        return 4;
                    }
                    else {
                        return 5;
                    }
                }
                if (this.esCursoObligatorio() && this.ciclominimo != this.curso.ciclo) {
                    return 5;
                }
                else {
                    return 4;
                }
            },
            estadoCurso: function () {
                switch (this.estados) {
                    case 1:
                        return {
                            clase: 'info',
                            etiqueta: 'No aperturado',
                            textoboton: 'No disponible'
                        };
                        break;
                    case 2:
                        return {
                            clase: 'success',
                            etiqueta: 'Matriculado',
                            claseboton: 'danger',
                            textoboton: 'Quitar',
                            accion: 'destroy'
                        };
                        break;
                    case 3:
                        return {
                            clase: 'danger',
                            etiqueta: 'No disponible',
                            accion: 'consecutivo',
                            textoboton: 'No disponible'
                        };
                        break;
                    case 4:
                        return {
                            clase: 'warning',
                            etiqueta: 'Disponible',
                            accion: 'store',
                            claseboton: 'success',
                            textoboton: 'Matricular'
                        };
                        break;
                    case 5:
                        return {
                            clase: 'warning',
                            etiqueta: 'Disponible',
                            accion: 'prevent',
                            claseboton: 'danger',
                            textoboton: 'Matricular'
                        };
                        break;
                    default:
                        return {
                            clase: 'info',
                            etiqueta: 'No aperturado',
                            textoboton: 'No disponible'
                        };
                        break;
                }
            }
        }
    };
</script>

<style>
    #secciongrupo {
        padding-bottom: 0px;
        padding-top: 0px;
    }
</style>