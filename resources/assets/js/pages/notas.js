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
                if (this.notas[i].p_final >= 11) {
                    cont++
                }
            }
            return cont;
        }
    }
});