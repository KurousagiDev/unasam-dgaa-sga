CREATE TABLE [indicadores].[ingresantes] (
  [id] int IDENTITY NOT NULL,
  [escuela_id] int NOT NULL,
  [semestre_ingreso] varchar(255) NOT NULL,
  [alumnos] int NOT NULL,
  [created_at] datetime NULL,
  [updated_at] datetime NULL,
  PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)
)

INSERT INTO indicadores.ingresantes (escuela_id, semestre_ingreso, alumnos)
SELECT CAST(Escuela AS INT) AS 'escuela_id', dbo.kw_alumno_periodo_ingreso(Alumno) AS 'ingreso', COUNT(DISTINCT Alumno) AS 'alumnos' FROM Alumno 
WHERE LEN(dbo.kw_alumno_periodo_ingreso(Alumno)) = 6
GROUP BY Escuela, dbo.kw_alumno_periodo_ingreso(Alumno)
ORDER BY dbo.kw_alumno_periodo_ingreso(Alumno), Escuela;

INSERT INTO indicadores.ingresantes (escuela_id, semestre_ingreso, alumnos)
SELECT Escuela, SemestreIngreso, COUNT(*) FROM Alumno WHERE SemestreIngreso LIKE '%-2' AND LEN(SemestreIngreso) = 6 GROUP BY Escuela, SemestreIngreso ORDER BY SemestreIngreso;
