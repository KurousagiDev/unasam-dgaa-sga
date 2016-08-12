import notas from '../components/nota/notas.vue';

new Vue({
    el: '#app',
    data: {
        notas: [],
        variables: []
    },
    ready: function () {
        this.notas = JSON.parse($('#notas').val());
        this.variables = JSON.parse($('#variables').val());
    },
    components: {notas},
    methods: {
        countAprobados: function () {
            var cont = 0;
            for (var i in this.notas) {
                for (var j in this.notas[i]) {
                    if (this.notas[i][j].p_final >= 11) {
                        cont++;
                    }
                }
            }
            return cont;
        }
    }
});