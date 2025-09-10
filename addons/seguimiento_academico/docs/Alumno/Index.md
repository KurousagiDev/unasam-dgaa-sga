# 📄 Ficha Consolidada del Alumno

## 📄 Vista: Búsqueda de Alumnos

**Ubicación:** `/comunidades-campesinas/alumnos`  
**Controlador:** `AlumnoController@index`  
**Vista Blade:** `index.blade.php`

---

## 🎯 Funcionalidades

- Búsqueda por código o nombre
- Filtro por escuela profesional
- Tabla con: código, nombre, escuela, comunidad, cohorte
- Acceso directo a ficha individual
- Soporte DataTables: orden, búsqueda, exportación

---

## 🗃️ Tablas involucradas

- `Alumno`
- `sga.estudiante_comunidad`
- `Escuela`
- `Rendimiento`
- `Curso`
- `sga.comunidades_campesinas`
