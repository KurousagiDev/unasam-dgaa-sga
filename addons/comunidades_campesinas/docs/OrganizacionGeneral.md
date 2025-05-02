**Sistema de Información para el Seguimiento de Estudiantes Ingresantes por Convenio de Comunidades Campesinas**

---

## 🔍 Propósito General

Monitorear, analizar y brindar información relevante sobre la trayectoria académica, el origen y el acceso a apoyos institucionales de los estudiantes ingresantes por convenio de comunidades campesinas, con el fin de mejorar la gestión, el acompañamiento y la toma de decisiones.

---

## 📂 Organización General del Sistema

### 1. Módulo de Escuelas Profesionales

Permite el análisis por unidad académica.

- **E01. Reporte de Ingresantes por Cohorte y Escuela**
- **E02. Distribución Geográfica por Comunidad**
- **E03. Rendimiento Académico Promedio por Ciclo**
- **E04. Continuidad y Deserciones por Cohorte**
- **E05. Acceso a Apoyos Institucionales**
- **E06. Alertas Académicas por Escuela**
- **E07. Duración Promedio hasta el Egreso**

Cada reporte deberá permitir filtros por año, comunidad y carrera.

---

### 2. Módulo de Seguimiento Individual del Estudiante

Accesible desde los reportes anteriores mediante selección.

- **F01. Ficha Consolidada del Estudiante**
  - Datos personales y académicos
  - Comunidad de origen
  - Historial de matrículas y notas por ciclo
  - Promedio por ciclo y evolución
  - Apoyos recibidos con fechas y tipos
  - Alertas activas
  - Estado actual (matriculado, retirado, egresado)

---

### 3. Módulo de Apoyos Institucionales

Registro y seguimiento de intervenciones ofrecidas.

- **A01. Registro de tutorías por estudiante y ciclo**
- **A02. Registro de becas y subvenciones asignadas**
- **A03. Participación en talleres, programas u orientación psicológica**
- **A04. Impacto del apoyo en indicadores académicos**

---

### 4. Módulo de Alertas y Riesgos Académicos

Sistema de detección temprana de situaciones que requieren intervención.

- **R01. Estudiantes con PPA crítico**
- **R02. Estudiantes con ciclos sin matrícula**
- **R03. Estudiantes con bajo avance de créditos**
- **R04. Estudiantes que han perdido más del 50% de cursos por ciclo**

---

### 5. Módulo de Visualización e Informes

Dashboards y reportes exportables.

- **V01. Panel General por Escuela / Cohorte**
- **V02. Tablero de Indicadores Globales**
- **V03. Gráficos de Comparación (con estudiantes no convenio)**
- **V04. Exportación PDF / Excel de reportes seleccionados**

---

### 6. Módulo de Configuración y Control

Parámetros institucionales (sin gestión de usuarios ni roles, ya que es un addon del SGA).

- **C01. Registro de comunidades campesinas y distritos asociados**
- **C02. Gestor de cohorte y relación con estudiantes**

---

## 🗃️ Tablas para Registro de Comunidades Campesinas y Asociación con Estudiantes

### Tabla: `comunidades_campesinas`
Contiene el catálogo de comunidades campesinas registradas.

- `id` (INT, PK)
- `nombre` (VARCHAR)
- `distrito` (VARCHAR)
- `provincia` (VARCHAR)
- `region` (VARCHAR)
- `codigo_inei` (VARCHAR, opcional)
- `activo` (BOOLEAN)
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)

### Tabla: `estudiante_comunidad`
Relaciona a cada estudiante con su comunidad campesina de origen.

- `id` (INT, PK)
- `estudiante_id` (INT, FK hacia sistema principal)
- `comunidad_id` (INT, FK hacia comunidades_campesinas)
- `cohorte` (YEAR o INT)
- `observaciones` (TEXT, opcional)
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)