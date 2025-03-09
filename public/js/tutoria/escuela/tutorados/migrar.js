new Vue({
	el: "#app",
	data: {
		escuela_id: "",
		tutor_id: 0,
		semestre: "",
		semestre_seleccionado: "",
		loading: false,
		semestre_nuevo: "",
		incluir_egresados: false,
		incluir_nombrados: true,
		incluir_contratados: false,
		escuelas: [],
		semestres: [],
		alumnos: [],
		tutores: [],
		columnas: [
			{ name: "codigo", align: "left", label: "Código", field: "codigo", sortable: true, exportable: true },
			{
				name: "nombre_completo",
				align: "left",
				label: "Apellidos y nombres",
				field: "nombre_completo",
				sortable: true,
				exportable: true,
			},
			{
				name: "curricula",
				align: "center",
				label: "Currícula",
				field: "curricula",
				sortable: true,
				exportable: true,
			},
			{ name: "sexo", align: "center", label: "Sexo", field: "sexo", sortable: true, exportable: true },
			{
				name: "vez_maxima",
				align: "right",
				label: "Vez máxima",
				field: "vez_maxima",
				sortable: true,
				exportable: true,
			},
			{
				name: "cursos_matriculados",
				align: "right",
				label: "Cursos",
				field: "cursos_matriculados",
				sortable: true,
				exportable: true,
			},
			{
				name: "creditos_matriculados",
				align: "right",
				label: "Créditos",
				field: "creditos_matriculados",
				sortable: true,
				exportable: true,
			},
			{ name: "tutor_id", align: "center", label: "Tutor", field: "nombre_tutor", sortable: true, exportable: true },
		],
		exportar: false,
		ver_tabla_exportar: false,
		filtro: "",
		pagination: { rowsPerPage: 25 },
	},
	created: function () {
		this.escuela_id = $("#escuela_id").val();
		this.semestre = $("#semestre").val();
		this.semestre_seleccionado = $("#semestre").val();
		this.obtenerAlumnos();
	},
	mounted: function () {},
	methods: {
		obtenerAlumnos: function () {
			this.loading = true;
			this.$http
				.get($("#ruta_index").val(), {
					params: {
						semestre: this.semestre_seleccionado,
					},
				})
				.then(function (response) {
					this.escuelas = response.data.escuelas;
					this.semestres = response.data.semestres;
					this.semestre = response.data.semestre;
					// this.alumnos = response.data.alumnos;
					this.tutores = response.data.tutores;
					this.loading = false;
					this.escuela_id = isset(response.data.escuelas[0]) ? response.data.escuelas[0].id : 0;
				})
				.catch(function (response) {
					this.loading = false;
				});
		},
		obtenerAlumnos2: function () {
			this.loading = true;
			this.$http
				.get($("#ruta_index").val(), {
					params: {
						semestre: this.semestre_nuevo,
					},
				})
				.then(function (response) {
					this.escuelas = response.data.escuelas;
					this.semestres = response.data.semestres;
					//   this.semestre = response.data.semestre;
					this.alumnos = response.data.alumnos;
					this.tutores = response.data.tutores;
					this.loading = false;
					//   this.escuela_id = isset(response.data.escuelas[0]) ? response.data.escuelas[0].id : 0;
				})
				.catch(function (response) {
					this.loading = false;
				});
		},
		asignarTutor: function (docente) {
			/*  this.loading = true;
            this.$http.patch($("#ruta_index").val() + '/' + docente.id, {
                semestre: this.semestre_seleccionado,
                tutor_id: docente.tutor_id
            }).then(function(response) {
                docente.nombre_tutor = response.data.tutor;
                this.loading = false;
            }).catch(function(response) {
                this.loading = false;
            });*/
		},
		cancelarDesignacion: function (docente, docente_inicial) {
			docente.tutor_id = 0;
		},
		migrarTutorados: function () {
			this.$q
				.dialog({
					title: "Migrar tutorados",
					message: "¿Está seguro de migrar los tutorados seleccionados?",
					ok: "Sí",
					cancel: "No",
				})
				.onOk(() => {
					this.loading = true;
					setTimeout(() => {
						this.loading = false;
						this.$q.notify({
                            type: "positive",
							message: "Tutorados migrados correctamente",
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
		visibleColumns: function () {
			let columns = ["codigo", "nombre_completo", "curricula", "sexo", "vez_maxima", "cursos_matriculados", "creditos_matriculados", "tutor_id"];
			if (!this.$q.screen.gt.xs) {
				columns = ["nombre_completo", "tutor_id"];
			}
			return columns;
		},
	},
	watch: {
		semestre_nuevo: function () {
			this.obtenerAlumnos2();
		},
	},
});
