new Vue({
    el: "#app",
    data: {
        departamento_id: '',
        semestre: '',
        semestre_seleccionado: '',
        loading: false,
		semestre_nuevo: "",
		incluir_nombrados: true,
		incluir_contratados: false,
        departamentos: [],
        semestres: [],
        docentes: [],
        columnas: [
            {name: 'codigo', align: 'left', label: 'Código', field: 'codigo', sortable: true, exportable: true},
            {
                name: 'nombre_completo',
                align: 'left',
                label: 'Apellidos y Nombres',
                field: 'nombre_completo',
                sortable: true, exportable: true
            },
            {
                name: 'condicion',
                align: 'left',
                label: 'Condición',
                field: row => row.condicion.nombre,
                sortable: true, exportable: true
            },
            {name: 'tiene_carga', align: 'center', label: 'Tiene carga', field: 'tiene_carga', sortable: true, exportable: true},
            {name: 'es_tutor', align: 'center', label: 'Se va a migrar', field: 'es_tutor', sortable: true, exportable: true},
            {name: 'tutorados', align: 'right', label: 'Tutorados', field: 'tutorados', sortable: true, exportable: true},
        ],
        filtro: '',
        pagination: {rowsPerPage: 20},
        exportar: false,
        ver_tabla_exportar: false
    },
    created: function () {
        this.departamento_id = $("#departamento_id").val();
        this.semestre = $("#semestre").val();
        this.semestre_seleccionado = $("#semestre").val();
    },
    mounted: function () {
        this.obtenerDocentes();
    },
    methods: {
        obtenerDocentes: function () {
            this.loading = true;
            this.$http.get($("#ruta_index").val(), {
                params: {
                    semestre: this.semestre
                }
            }).then(function (response) {
              //  this.docentes = response.data.docentes;
                this.departamentos = response.data.departamentos;
                this.departamento_id = response.data.departamento;
                this.semestres = response.data.semestres;
                this.semestre = response.data.semestre;
                this.semestre_seleccionado = response.data.semestre;
                this.loading = false;
            }).catch(function (response) {
                this.loading = false;
            });
        },
        obtenerDocentes2: function () {
            this.loading = true;
            this.$http.get($("#ruta_index").val(), {
                params: {
                    semestre: this.semestre
                }
            }).then(function (response) {
                this.docentes = response.data.docentes;
                this.departamentos = response.data.departamentos;
           //     this.departamento_id = response.data.departamento;
            //   this.semestres = response.data.semestres;
            //    this.semestre = response.data.semestre;
          //      this.semestre_seleccionado = response.data.semestre;
                this.loading = false;
            }).catch(function (response) {
                this.loading = false;
            });
        },
        designarDocente: function (docente) {
            docente.loading = true;
            this.$http.post($("#ruta_index").val(), {
                docente: docente.id,
                semestre: this.semestre_seleccionado
            }).then(function (response) {
                docente.loading = false;
                docente.es_tutor = response.data.es_tutor;
                docente.tutor_id = response.data.tutor_id;
            }).catch(function (response) {
                docente.loading = false;
            });
        },
        quitarDesignacion: function (docente) {
            docente.loading = true;
            this.$http.delete($("#ruta_index").val() + '/' + docente.tutor_id).then(function (response) {
                docente.loading = false;
                docente.es_tutor = response.data.es_tutor;
                docente.tutor_id = response.data.tutor_id;
            }).catch(function (response) {
                docente.loading = false;
            });
        },
        migrarTutores: function () {
			this.$q
				.dialog({
					title: "Migrar tutores",
					message: "¿Está seguro de migrar los tutores?",
					ok: "Sí",
					cancel: "No",
				})
				.onOk(() => {
					this.loading = true;
					setTimeout(() => {
						this.loading = false;
						this.$q.notify({
                            type: "positive",
							message: "Tutores migrados correctamente",
						});
					}, 1000);
					/* this.$http.post($("#ruta_migrar").val(), {
                    semestre: this.semestre_seleccionado,
                    semestre_nuevo: this.semestre_nuevo,
                    tutor_id: this.tutor_id,
                    incluir_egresados: this.incluir_egresados,
                    incluir_nombrados: this.incluir_nombrados,
                    incluir_contratados: this.incluir_contratados,
                    alumnos: this.alumnos.filter(alumno => alumno.seleccionado).map(alumno => alumno.id)
                }).then(function(response) {
                    this.loading = false;
                    this.obtenerAlumnos();
                    this.$q.notify({
                        color: 'green-4',
                        textColor: 'white',
                        icon: 'check',
                        message: 'Tutorados migrados correctamente'
                    });
                }).catch(function(response) {
                    this.loading = false;
                    this.$q.notify({
                        color: 'red-4',
                        textColor: 'white',
                        icon: 'warning',
                        message: 'Error al migrar tutorados'
                    });
                });*/
				});
		},
    },
    computed: {
        visibleColumns: function(){
            let columns = ['codigo','nombre_completo','condicion','tiene_carga','es_tutor','tutorados','designar'];
            if(!this.$q.screen.gt.xs){
                columns = ['nombre_completo','designar'];
            }
            return columns;
        }
    },
    watch: {
        semestre_nuevo: function () {
            this.obtenerDocentes2();
        }
    }
});