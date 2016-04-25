SELECT f.curso_programado_id, n.alumno, SUM(f.peso * n.valor) AS 'Suma', SUM(f.peso) AS 'Pesos',
SUM(f.peso * n.valor)/SUM(f.peso) AS 'Promedio'
FROM formulas f
INNER JOIN notas n ON n.formula_id = f.id
WHERE n.alumno = '141.1503.343'
GROUP BY f.curso_programado_id, n.alumno;

SELECT f.curso_programado_id, n.alumno, f.peso, n.valor FROM formulas f
INNER JOIN notas n ON n.formula_id = f.id
WHERE n.alumno = '141.1503.343';