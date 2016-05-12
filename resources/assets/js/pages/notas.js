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
    }
});