import fichas from '../components/ficha/ficha_row.vue';

new Vue({
    el: '#ficha_index',
    ready: function () {
        $.niftyNav('collapse');
        var self = this;
        this.fetchSemestres(function () {
            self.fetchFichas(self.semestre_activo, function () {
                Vue.nextTick(function () {
                    $('#fichas_table').DataTable({
                        "responsive": true,
                        "pageLength": 25,
                        "lengthMenu": [10, 25, 50, 75, 100],
                        "language": {
                            "url": "//cdn.datatables.net/plug-ins/1.10.9/i18n/Spanish.json",
                        }
                    });
                });
            });
        });

    },
    data: {
        semestres: [],
        semestre_activo: '',
        fichas: ''
    },
    components: {
        fichas
    },
    methods: {
        fetchSemestres: function (callback) {
            this.$http.get('/semestre').then(function (response) {
                this.semestres = response.data.semestres;
                this.semestre_activo = response.data.semestre_activo;
                callback();
            });
        },
        fetchFichas: function (semestre, callback) {
            this.$http.get('/ficha', {
                semestre: semestre
            }).then(function (response) {
                this.fichas = response.data.fichas;
                if (callback) {
                    callback();
                }
                else {
                    $('#fichas_table').DataTable().destroy();
                    $('#fichas_table').DataTable({
                        "responsive": true,
                        "pageLength": 25,
                        "lengthMenu": [10, 25, 50, 75, 100],
                        "language": {
                            "url": "//cdn.datatables.net/plug-ins/1.10.9/i18n/Spanish.json",
                        }
                    });
                }
            });
        }
    }
});