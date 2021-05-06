new Vue({
    el: "#app",
    data: {
        tutor_id: 0,
        semestre: '',
        loading: false,
        semestres: [],
        tutorados: [],
        filtro: '',
        exportar: false,
        ver_tabla_exportar: false,
        columnas: [
            {name: 'foto', align: 'left', label: 'Foto', field: 'foto', sortable: false, exportable: false},
            {name: 'codigo', align: 'left', label: 'Código', field: row => row.alumno.codigo, sortable: true, exportable: true},
            { name: 'nombre_completo', align: 'left', label: 'Apellidos y nombres', field: row => row.alumno.nombre_completo, sortable: true, exportable: true},
            {name: 'celular', align: 'center', label: 'Celular', field: 'alumno.celular', sortable: true, exportable: true},
            {name: 'sexo', align: 'center', label: 'Sexo', field: 'alumno.sexo', sortable: true, exportable: true},
            {name: 'ficha', align: 'center', label: 'Tiene ficha', field: 'tiene_ficha', sortable: true, exportable: true},
            { name: 'seguimientos', align: 'center', label: 'Seguimientos', field: 'seguimientos', sortable: true, exportable: true},
            {name: 'informes', align: 'center', label: 'Informes', field: 'informes', sortable: true, exportable: true},
            {name: 'constancia', align: 'right', label: 'Constancia', field: 'constancia', sortable: true}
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