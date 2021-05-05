new Vue({
    el: "#app",
    data: {
        tutor_id: 0,
        semestre: '',
        loading: false,
        semestres: [],
        tutorados: [],
        filtro: '',
        columnas: [
            {name: 'codigo', align: 'left', label: 'Código', field: row => row.alumno.codigo, sortable: true},
            {
                name: 'nombre_completo',
                align: 'left',
                label: 'Apellidos y nombres',
                field: row => row.alumno.nombre_completo,
                sortable: true
            },
            {name: 'celular', align: 'center', label: 'Celular', field: 'celular', sortable: true},
            {name: 'sexo', align: 'center', label: 'Sexo', field: 'sexo', sortable: true},
            {name: 'ficha', align: 'center', label: 'Tiene ficha', field: 'ficha', sortable: true},
            {
                name: 'seguimientos',
                align: 'center',
                label: 'Seguimientos',
                field: 'seguimientos',
                sortable: true
            },
            {name: 'informes', align: 'center', label: 'Informes', field: 'informes', sortable: true},
        ]
    },
    created: function () {
        this.semestre = $("#semestre").val();
        this.obtenerAlumnos();
    },
    methods: {
        obtenerAlumnos: function () {
            this.loading = true;
            this.$http.get($("#ruta_index").val(), {
                params: {
                    semestre: this.semestre
                }
            }).then(function (response) {
                this.semestres = response.data.semestres;
                this.semestre = response.data.semestre;
                this.tutorados = response.data.tutorados;
                this.loading = false;
            }).catch(function (response) {
                this.loading = false;
            });
        }
    }
});