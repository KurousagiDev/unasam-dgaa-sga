IF OBJECT_ID('sga.resoluciones', 'U') IS NOT NULL
    DROP TABLE sga.resoluciones;
GO;


CREATE TABLE sga.resoluciones (
    id INT IDENTITY(1,1) NOT NULL,
    motivo NVARCHAR(255) NOT NULL,
    fecha_resolucion DATE NOT NULL,
    fecha_ejecucion DATE NULL,
    numero_resolucion NVARCHAR(255) NOT NULL,
    descripcion NVARCHAR(MAX) NOT NULL,
    ejecutado BIT NOT NULL,
    user_id INT NOT NULL,
    semestre NVARCHAR(255) NOT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    CONSTRAINT PK_sga_resoluciones PRIMARY KEY CLUSTERED (id)
);

-- Crear la tabla sga.alumno_resolucion

CREATE TABLE sga.alumno_resolucion (
    id INT IDENTITY(1,1) NOT NULL,
    alumno_id VARCHAR(255) NOT NULL,
    resolucion_id INT NOT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    CONSTRAINT PK_sga_alumno_resolucion PRIMARY KEY CLUSTERED (id),
    CONSTRAINT FK_sga_resolucion FOREIGN KEY (resolucion_id) REFERENCES sga.resoluciones(id)
);

    DROP TABLE sga.alumno_resolucion;
    DROP TABLE sga.resoluciones;

SET IDENTITY_INSERT sga.resoluciones ON;
-- Insertar los datos de sga.resoluciones_temp a sga.resoluciones, omitiendo la columna 'alumnos'
INSERT INTO sga.resoluciones (id, created_at, updated_at, motivo, fecha_resolucion, fecha_ejecucion, numero_resolucion, descripcion, ejecutado, user_id, semestre)
SELECT id, created_at, updated_at, motivo, fecha_resolucion, fecha_ejecucion, numero_resolucion, descripcion, ejecutado, user_id, semestre
FROM sga.resoluciones_temp;

SET IDENTITY_INSERT sga.resoluciones OFF;

-- Insertar los alumnos en la tabla alumno_resolucion, descomponiendo el campo alumnos
-- Descomponer los alumnos y vincularlos a la tabla sga.alumno_resolucion
INSERT INTO sga.alumno_resolucion (alumno_id, resolucion_id)
SELECT 
    JSON_VALUE(alumno.value, '$') AS alumno_id,
    resolucion_id
FROM (
    SELECT id AS resolucion_id, alumnos 
    FROM sga.resoluciones_temp
) AS resoluciones
CROSS APPLY OPENJSON(resoluciones.alumnos) AS alumno;

SELECT @@version;

SELECT compatibility_level 
FROM sys.databases 
WHERE name = 'Itunasam1404';
ALTER DATABASE Itunasam1404
SET COMPATIBILITY_LEVEL = 130;



-- Crear una tabla temporal con el campo 'alumnos' formateado para ser separado.
SELECT 
    id AS resolucion_id,
    REPLACE(REPLACE(REPLACE(alumnos, '[', ''), ']', ''), '"', '') AS alumnos  -- Quitar corchetes y comillas
INTO #temp_alumno_resolucion_clean
FROM sga.resoluciones_temp;

-- Verificar el contenido de la tabla temporal
SELECT * FROM #temp_alumno_resolucion_clean;

-- Descomponer los valores del campo 'alumnos' usando STRING_SPLIT y relacionarlo con cada resolución
INSERT INTO sga.alumno_resolucion (alumno_id, resolucion_id)
SELECT 
    LTRIM(RTRIM(value)) AS alumno_id,  -- Limpiar espacios en blanco antes y después del valor
    resolucion_id
FROM #temp_alumno_resolucion_clean
CROSS APPLY STRING_SPLIT(alumnos, ',');  -- Descomponer el campo 'alumnos' en múltiples filas

-- Eliminar la tabla temporal después de completar la inserción
DROP TABLE #temp_alumno_resolucion_clean;










-- Encontrar el Semestre anterior
DECLARE @semestreAnterior VARCHAR(10);           -- Variable para almacenar el semestre anterior

-- Obtener el semestre anterior y almacenarlo en la variable @semestreAnterior
SELECT @semestreAnterior = Semestre
FROM Semestre
WHERE Orden = (SELECT Orden - 1 FROM Semestre WHERE Semestre = @semestreActual);

-- Crear una tabla temporal para almacenar los alumnos del semestre anterior
SELECT Alumno INTO #TablaAlumnosSemestreAnterior FROM Rendimiento WHERE Semestre = @semestreAnterior AND Escuela = @escuela;


-- Encuentra los alumnos que tienen resolucion con motivo = reserva en el semestreAnterior
SELECT ar.alumno_id INTO #TablaAlumnosQueReservaron FROM sga.resoluciones r
INNER JOIN sga.alumno_resolucion ar ON r.id = ar.resolucion_id
WHERE r.semestre = @semestreAnterior AND r.motivo = 'reserva';


-- Seleccione los alumnos estan en Rendimiento pero que no están en la tabla temporal #TablaAlumnosSemestreAnterior ni en la tabla temporal #TablaAlumnosQueReservaron
SELECT Alumno INTO #TablaAlumnosEnRiesgo FROM Rendimiento WHERE Semestre = @semestreActual
EXCEPT
SELECT Alumno FROM #TablaAlumnosSemestreAnterior
EXCEPT
SELECT Alumno FROM #TablaAlumnosQueReservaron;

SELECT
    TAER.Alumno,
    SUM(R.Promedio * C.NumeroCreditos)/SUM(C.NumeroCreditos) AS 'ponderado_acumulado',
    COUNT(DISTINCT R.Semestre) AS 'semestres_cursados'
INTO #TablaPromedios
FROM #TablaAlumnosEnRiesgo TAER
INNER JOIN Alumno A ON A.Alumno = TAER.Alumno
INNER JOIN Rendimiento R ON A.Alumno = R.Alumno AND A.Escuela = R.Escuela AND A.Curricula = R.Curricula
INNER JOIN Curso C ON C.Curso = R.Curso AND C.Escuela = R.Escuela AND C.Curricula = R.Curricula
GROUP BY TAER.Alumno;

-- Unir las tablas #TablaAlumnosEnRiesgo y #TablaPromedios
SELECT
    F.Descripcion AS 'facultad',
    E.Descripcion AS 'escuela',
    TAER.Alumno AS 'codigo',
    A.NombreCompleto AS 'nombre_completo',
    A.Curricula AS 'curricula',
    TP.ponderado_acumulado,
    TP.semestres_cursados
FROM #TablaAlumnosEnRiesgo TAER
INNER JOIN #TablaPromedios TP ON TAER.Alumno = TP.Alumno
INNER JOIN Alumno A ON A.Alumno = TAER.Alumno
INNER JOIN Escuela E ON E.Escuela = A.Escuela
INNER JOIN Facultad F ON F.Facultad = E.Facultad;


-- Eliminar las tablas temporales después de completar la consulta
DROP TABLE #TablaAlumnosSemestreAnterior;
DROP TABLE #TablaAlumnosQueReservaron;
DROP TABLE #TablaAlumnosEnRiesgo;










