ALTER PROCEDURE [tutoria].[kw_bienestar_derivaciones_index]
@semestre VARCHAR(255)
AS
BEGIN
SET NOCOUNT ON

SELECT
	A.id AS ''alumno_id'',
	tutorado.id AS ''tutorado_id'',
	A.Alumno AS ''alumno.codigo'',
	A.NombreCompleto AS ''alumno.nombre_completo'',
	T.id AS ''tutor.docente.id'',
	tutor.id AS ''tutor.id'',
	T.Trabajador AS ''tutor.docente.codigo'',
	T.NombreCompleto AS ''tutor.docente.nombre_completo'',
	seguimiento.numero_sesion,
	seguimiento.id
FROM
	tutoria.seguimientos seguimiento
INNER JOIN
	tutoria.tutorados tutorado ON seguimiento.tutorado_id = tutorado.id
INNER JOIN
	Alumno A ON A.id = tutorado.alumno_id
INNER JOIN
	tutoria.tutores tutor ON tutorado.tutor_id = tutor.id
INNER JOIN
	Trabajador T ON T.id = tutor.trabajador_id
WHERE
	derivado_bienestar = 1 AND tutor.semestre = @semestre;

END