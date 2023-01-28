new Vue({
    el: "#app",
    data: {
        escuela_id: '',
        tutor_id: 0,
        semestre: '',
        semestre_seleccionado: '',
        loading: false,
        escuelas: [],
        semestres: [],
        alumnos: [],
        tutores: [],
        columnas: [
            { name: 'codigo', align: 'left', label: 'Código', field: 'codigo', sortable: true, exportable: true },
            {
                name: 'nombre_completo',
                align: 'left',
                label: 'Apellidos y nombres',
                field: 'nombre_completo',
                sortable: true,
                exportable: true
            },
            {
                name: 'curricula',
                align: 'center',
                label: 'Currícula',
                field: 'curricula',
                sortable: true,
                exportable: true
            },
            { name: 'sexo', align: 'center', label: 'Sexo', field: 'sexo', sortable: true, exportable: true },
            {
                name: 'vez_maxima',
                align: 'right',
                label: 'Vez máxima',
                field: 'vez_maxima',
                sortable: true,
                exportable: true
            },
            {
                name: 'cursos_matriculados',
                align: 'right',
                label: 'Cursos',
                field: 'cursos_matriculados',
                sortable: true,
                exportable: true
            },
            {
                name: 'creditos_matriculados',
                align: 'right',
                label: 'Créditos',
                field: 'creditos_matriculados',
                sortable: true,
                exportable: true
            },
            { name: 'tutor_id', align: 'center', label: 'Tutor', field: 'nombre_tutor', sortable: true, exportable: true }
        ],
        exportar: false,
        ver_tabla_exportar: false,
        filtro: '',
        pagination: { rowsPerPage: 25 }
    },
    created: function() {
        this.escuela_id = $("#escuela_id").val();
        this.semestre = $("#semestre").val();
        this.semestre_seleccionado = $("#semestre").val();
        this.obtenerAlumnos();
    },
    mounted: function() {},
    methods: {
        obtenerAlumnos: function() {
            this.loading = true;
            this.$http.get($("#ruta_index").val(), {
                params: {
                    semestre: this.semestre_seleccionado
                }
            }).then(function(response) {
                this.escuelas = response.data.escuelas;
                this.semestres = response.data.semestres;
                this.semestre = response.data.semestre;
                this.alumnos = response.data.alumnos;
                this.tutores = response.data.tutores;
                this.loading = false;
                this.escuela_id = isset(response.data.escuelas[0]) ? response.data.escuelas[0].id : 0;

            }).catch(function(response) {
                this.loading = false;
            });
        },
        asignarTutor: function(docente) {
            this.loading = true;
            this.$http.patch($("#ruta_index").val() + '/' + docente.id, {
                semestre: this.semestre_seleccionado,
                tutor_id: docente.tutor_id
            }).then(function(response) {
                docente.nombre_tutor = response.data.tutor;
                this.loading = false;
            }).catch(function(response) {
                this.loading = false;
            });
        },
        cancelarDesignacion: function(docente, docente_inicial) {
            docente.tutor_id = 0;
        }
    },
    computed: {
        visibleColumns: function() {
            let columns = ['codigo', 'nombre_completo', 'curricula', 'sexo', 'vez_maxima', 'cursos_matriculados', 'creditos_matriculados', 'tutor_id'];
            if (!this.$q.screen.gt.xs) {
                columns = ['nombre_completo', 'tutor_id'];
            }
            return columns;
        }
    }
});