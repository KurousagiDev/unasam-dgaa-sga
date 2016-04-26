SELECT f.curso_programado_id, n.alumno, SUM(f.peso * n.valor) AS 'Suma', SUM(f.peso) AS 'Pesos',
SUM(f.peso * n.valor)/SUM(f.peso) AS 'Promedio'
FROM formulas f
INNER JOIN notas n ON n.formula_id = f.id
WHERE n.alumno = '141.1503.343'
GROUP BY f.curso_programado_id, n.alumno;

SELECT f.curso_programado_id, n.alumno, f.peso, n.valor FROM formulas f
INNER JOIN notas n ON n.formula_id = f.id
WHERE n.alumno = '141.1503.343';

SELECT * FROM Rendimiento WHERE Alumno IN (
'061.1129.484',
'122.2901.552',
'122.2901.554',
'122.2901.558',
'122.2901.566',
'122.2901.569',
'131.2901.652',
'131.2901.655',
'131.2901.658',
'131.2901.659',
'131.2901.667',
'131.2901.669',
'132.2901.455',
'132.2901.458',
'132.2901.460',
'132.2901.462',
'132.2901.463',
'141.2903.582',
'141.2903.583',
'141.2903.588',
'141.2903.589',
'141.2903.592'
);