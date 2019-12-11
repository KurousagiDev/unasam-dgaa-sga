CREATE PROCEDURE [sga].[kw_docente_carga]
  @docente  VARCHAR(12),
  @semestre  VARCHAR(6)

AS
BEGIN
  SET NOCOUNT ON

  SELECT
    P.CursoProgramado AS 'id',
    CAST(E.Escuela AS INT) AS 'escuela.id',
    E.Descripcion AS 'escuela.nombre',
    C.Curso AS 'codigo_original',
    C.codigo AS 'codigo',
    C.Curricula AS 'curricula',
    C.Nombre AS 'nombre',
    C.TipoCurso AS 'tipo_curso',
    P.Matriculado AS 'matriculados',
    P.tipo AS 'tipo_carga',
    P.Seccion AS 'seccion',
    0 AS 'seleccionado_boolean'
  FROM
    CursoProgramado P
    INNER JOIN
    Curso C ON P.Escuela = C.Escuela AND P.Curricula = C.Curricula AND P.Curso = C.Curso
    INNER JOIN
    Escuela E ON P.Escuela = E.Escuela
  WHERE
    P.Semestre = @semestre AND P.TrabajadorTeoria = @docente AND P.tipo != 'H';

END