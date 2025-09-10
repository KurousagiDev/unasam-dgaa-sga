# 📄 Dashboard General – Comunidades Campesinas

## 🧭 Ubicación
- **Ruta:** `/comunidades-campesinas/dashboard`  
- **Controlador:** `DashboardController@index`  
- **Vista:** `dashboard.blade.php`

---

## 🎯 Descripción

Este dashboard proporciona una visión global del estado académico de los alumnos ingresantes por convenio, mostrando:

- Indicadores clave (total, riesgo, top escuela y comunidad)
- Gráficos interactivos
- Enlaces directos a los reportes y módulos de búsqueda

---

## 🧩 Componentes

- 🟢 **KPI Cards**
- 📊 **Chart.js**: barras horizontales (alumnos por escuela), alertas (apilable)
- 🔗 **Botones rápidos** a módulos

---

## 🗃️ Datos utilizados

- `Alumno`, `Rendimiento`, `Curso`
- `sga.estudiante_comunidad`, `sga.comunidades_campesinas`
- `Escuela`, `Semestre`