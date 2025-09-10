# 📘 Sistema de Información para el Seguimiento de Estudiantes Ingresantes por Convenio de Comunidades Campesinas

## 🎯 Propósito del sistema

Este sistema tiene como objetivo brindar a las autoridades académicas y responsables de acompañamiento estudiantil una plataforma unificada para el **monitoreo académico, visualización estadística y gestión de alertas** en alumnos ingresantes por convenio de comunidades campesinas.

---

## 📂 Módulos y reportes implementados

### 🔸 Módulo de Escuelas Profesionales
- **E01.** Ingresantes por cohorte y escuela  
- **E02.** Distribución geográfica por comunidad  
- **E03.** Rendimiento académico promedio por ciclo  
- **E06.** Alertas académicas por escuela  
- **E07.** Duración promedio hasta el egreso

### 🔸 Módulo de Seguimiento Individual
- Búsqueda de alumnos por nombre, código o escuela  
- Ficha consolidada del alumno:
  - Datos personales
  - Comunidad de origen
  - Historial académico
  - Alertas activas

### 🔸 Módulo de Alertas y Riesgos Académicos
- **R01.** Estudiantes con PPA crítico  
- **R02.** Estudiantes con ciclos sin matrícula  
- **R03.** Estudiantes con bajo avance de créditos  
- **R04.** Estudiantes con reprobación > 50% por ciclo

### 🔸 Dashboard General
- Indicadores globales (KPIs)  
- Gráficos por escuela y tipo de alerta  
- Enlaces rápidos a módulos

---

## 🧭 Estructura de navegación

```
/comunidades-campesinas/dashboard
/comunidades-campesinas/ingresantes
/comunidades-campesinas/distribucion-geografica
/comunidades-campesinas/rendimiento-promedio
/comunidades-campesinas/alertas/ppa-critico
/comunidades-campesinas/alertas/sin-matricula
/comunidades-campesinas/alertas/avance-bajo
/comunidades-campesinas/alertas/reprobacion-alta
/comunidades-campesinas/alumnos
/comunidades-campesinas/alumno/{id}
```