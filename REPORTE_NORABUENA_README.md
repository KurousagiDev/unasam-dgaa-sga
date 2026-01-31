# Reporte de Carga y Horario Semanal - Dr. Norabuena

## Descripción
Este reporte muestra la carga académica y horario semanal del **Dr. NORABUENA PENADILLO RAFAEL MARCOS** del departamento de **MEDICINA HUMANA**.

## Archivos Creados

### 1. Datos de Carga Académica
**Ubicación:** `resources/views/pages/trabajador/carga_horario_semanal/datos_carga_norabuena.json`

Contiene la información de los cursos asignados al Dr. Norabuena:
- **Anatomía Humana** (8 créditos, Ciclo I)
  - Grupo I: 2 HT + 4 HP = 6 horas
  - Grupo II: 2 HT + 3 HP = 5 horas
  - Grupo III: 2 HT + 3 HP = 5 horas
- **Histología Humana** (6 créditos, Ciclo I)
  - Grupo I: 2 HT = 2 horas
  - Grupo II: 2 HT = 2 horas
  - Grupo III: 2 HT = 2 horas

**Total de horas asignadas:** 22 horas

### 2. Datos de Horarios Semanales
**Ubicación:** `resources/views/pages/trabajador/carga_horario_semanal/datos_horarios_norabuena.csv`

Contiene el horario distribuido en 4 semanas con las siguientes actividades del Dr. Norabuena:

#### Semana 1
- **Lunes:** 8am-10am Anatomía (T), 2pm-6pm Anatomía (P)
- **Martes:** 10am-12am Histología (T)
- **Miércoles:** 8am-10am Anatomía (T), 2pm-5pm Anatomía (P)
- **Jueves:** 10am-12am Histología (T)
- **Viernes:** 8am-10am Anatomía (T)

#### Semana 2
- **Lunes:** 2pm-5pm Anatomía (P)
- **Martes:** 10am-12m Histología (T)
- **Miércoles:** 8am-10am Anatomía (T), 2pm-5pm Anatomía (P)
- **Jueves:** 10am-12m Histología (T)

#### Semana 3
- **Lunes:** 2pm-6pm Anatomía (P)
- **Martes:** 10am-12am Histología (T)
- **Miércoles:** 2pm-6pm Anatomía (P)
- **Jueves:** 10am-12am Histología (T)
- **Viernes:** 8am-10am Anatomía (T)

#### Semana 4
- **Lunes:** 2pm-6pm Anatomía (P)
- **Martes:** 10am-12m Histología (T)
- **Miércoles:** 2pm-6pm Anatomía (P)
- **Jueves:** 10am-12m Histología (T)

### 3. Método en el Controlador
**Ubicación:** `app/Http/Controllers/ReporteDocenteController.php`

Se agregó el método `cargaHorarioSemanalNorabuena()` que:
- Carga los datos desde los archivos JSON y CSV específicos del Dr. Norabuena
- Genera un PDF con la carga académica y horarios semanales
- Utiliza la misma vista que los otros reportes similares

### 4. Ruta
**Ubicación:** `routes/web/docentes.php`

Se agregó la ruta:
```php
Route::get('reporte-prueba/carga-horario-semanal-norabuena/{semestre}', 'ReporteDocenteController@cargaHorarioSemanalNorabuena')
    ->name('reporte.prueba.carga.horario.semanal.norabuena');
```

## Cómo Acceder al Reporte

### URL
```
/reporte-prueba/carga-horario-semanal-norabuena/{semestre}
```

### Ejemplo
```
/reporte-prueba/carga-horario-semanal-norabuena/2024-1
```

### Resultado
El sistema generará un PDF con:
1. **Encabezado** con logo de la universidad y datos del docente
2. **Tabla de Carga Académica** mostrando todos los cursos, grupos y horas
3. **4 Tablas de Horarios Semanales** (una por cada semana) con:
   - Horarios de 7am a 9pm
   - Días de la semana (Lunes a Domingo)
   - Celdas coloreadas según el curso
   - Información de curso y aula en cada celda

## Colores de los Cursos
- **Anatomía Humana:** #CC99FF (Morado claro)
- **Histología Humana:** #FF99FF (Rosa)

## Notas Técnicas
- El reporte **NO consulta la base de datos**, utiliza únicamente datos de prueba
- Los datos están basados en el archivo `datos_semanales.txt` filtrados para el Dr. Norabuena
- El formato es idéntico al reporte del Dr. Menacho y otros docentes
- Compatible con el sistema de generación de PDFs existente

