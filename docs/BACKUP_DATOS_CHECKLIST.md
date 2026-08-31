# Backup de datos — Checklist por partes

**Fecha:** 2026-07-01  
**Disco disponible:** ~4.0 GB libres (de 98 GB)  
**Espacio total a respaldar:** ~54 GB

> Cada parte debe descargarse y **eliminarse del servidor** antes de generar la siguiente, para no quedarse sin espacio.

---

## Resumen general

| Sección | Carpetas | Peso total | Zip generado | Descargado |
|---------|----------|------------|--------------|------------|
| `public/res/` | 19 | **34 GB** | 16 / 19 | 14 / 19 |
| `storage/app/` | 6 | **20 GB** | 0 / 6 | 0 / 6 |
| **Total** | **25** | **~54 GB** | **16 / 25** | **14 / 25** |

---

## `public/res/` — 34 GB

Orden sugerido: de menor a mayor peso (libera espacio de forma gradual).

| ✓ | Carpeta | Peso | Archivos | Zip | Tamaño zip |
|---|---------|------|----------|-----|------------|
| [x] | `public/res/observaciones_plan/` | 568 KB | 3 | `public-res-observaciones_plan-20260701.zip` | 559 KB |
| [x] | `public/res/miembros_de_mesa/` | 1.2 MB | 4 | `public-res-miembros_de_mesa-20260701.zip` | 1.2 MB |
| [x] | `public/res/reglamentos/` | 3.7 MB | 1 | `public-res-reglamentos-20260701.zip` | 3.7 MB |
| [x] | `public/res/constancias_no_presenciales/` | 7.7 MB | 18 | `public-res-constancias_no_presenciales-20260701.zip` | 7.6 MB |
| [x] | `public/res/mallas_firmadas/` | 12 MB | 25 | `public-res-mallas_firmadas-20260701.zip` | 12 MB |
| [x] | `public/res/protocolos/` | 15 MB | 4 | `public-res-protocolos-20260701.zip` | 15 MB |
| [x] | `public/res/mallas/` | 20 MB | 47 | `public-res-mallas-20260701.zip` | 19 MB |
| [x] | `public/res/resoluciones/` | 26 MB | 12 | `public-res-resoluciones-20260701.zip` | 26 MB |
| [x] | `public/res/cronogramas/` | 51 MB | 21 | `public-res-cronogramas-20260701.zip` | 51 MB |
| [x] | `public/res/manuales/` | 173 MB | 14 | `public-res-manuales-20260701.zip` | 173 MB |
| [x] | `public/res/res/` | 182 MB | 664 | `public-res-res-20260701.zip` | 181 MB |
| [x] | `public/res/certificados/` | 436 MB | 10 188 | `public-res-certificados-20260701.zip` | 418 MB |
| [x] | `public/res/silabos_competencias/` | 562 MB | 2 028 | `public-res-silabos_competencias-20260701.zip` | 558 MB |
| [x] | `public/res/fotos/` | 1.6 GB | 9 428 | `public-res-fotos-20260701.zip` | 1.6 GB |
| [x] | `public/res/silabos/` | 2.8 GB | 9 147 | `public-res-silabos-20260701.zip` | 2.8 GB |
| [x] | `public/res/dnis_actualizados/` | 3.4 GB | 8 243 | `public-res-dnis_actualizados-20260701.zip` | 3.3 GB |
| [ ] | `public/res/actas/` | 4.8 GB | 30 422 | `public-res-actas-20260701.zip` |
| [ ] | `public/res/dnis/` | 6.5 GB | 20 585 | `public-res-dnis-20260701.zip` |
| [ ] | `public/res/vouchers/` | 14 GB | 58 481 | `public-res-vouchers-20260701.zip` |

**Subtotal `public/res/`:** 34 GB · 149 345 archivos

---

## `storage/app/` — 20 GB

| ✓ | Carpeta / archivo | Peso | Archivos | Zip sugerido |
|---|-------------------|------|----------|--------------|
| [ ] | `storage/app/.gitignore` | 4 KB | 1 | _(incluir en zip de raíz)_ |
| [ ] | `storage/app/temp/planes_curriculares_1749148096/` | 1.1 MB | 53 | `storage-app-temp-planes_curriculares-20260701.zip` |
| [ ] | `storage/app/public/certificados/` | 564 KB | 8 | `storage-app-public-certificados-20260701.zip` |
| [ ] | `storage/app/public/planes/` | 2.1 MB | 14 | `storage-app-public-planes-20260701.zip` |
| [ ] | `storage/app/alumnos.csv` | 3.6 MB | — | `storage-app-alumnos.csv-20260701.zip` |
| [ ] | `storage/app/public/constancias/` | 20 GB | 94 400 | `storage-app-public-constancias-20260701.zip` |

**Subtotal `storage/app/`:** 20 GB · 94 478 archivos

---

## Comando para generar cada parte

Ejecutar desde `/var/www/html/sga`. Usar `-0` (sin compresión) para mayor velocidad en PDFs/imágenes:

```bash
cd /var/www/html/sga

# Ejemplo — public/res
zip -r -0 public-res-CARPETA-20260701.zip public/res/CARPETA/

# Ejemplo — storage/app
zip -r -0 storage-app-public-constancias-20260701.zip storage/app/public/constancias/

# Ejemplo — archivo suelto
zip -0 storage-app-alumnos.csv-20260701.zip storage/app/alumnos.csv
```

---

## Flujo recomendado

1. Generar el zip de la parte marcada.
2. Descargar el zip al equipo local o almacenamiento externo.
3. Verificar que el zip se abre correctamente.
4. Eliminar el zip del servidor.
5. Marcar la casilla `[x]` en este archivo.
6. Continuar con la siguiente parte.

---

## Zips listos para descargar (paso actual)

**Ubicación:** `/var/www/html/sga/`  
**Total este paso:** 6.1 GB en 2 archivos

| Archivo | Tamaño |
|---------|--------|
| `public-res-silabos-20260701.zip` | 2.8 GB |
| `public-res-dnis_actualizados-20260701.zip` | 3.3 GB |

Descargar, verificar, eliminar del servidor y marcar `[x]` antes del siguiente paso.

---

## Ya completado (código de aplicación)

| ✓ | Archivo | Peso | Notas |
|---|---------|------|-------|
| [x] | `sga-app-20260701.zip` | 236 MB | Código + assets (sin `public/res` ni `storage/app`) |

---

## Notas

- Varias carpetas de `public/res/` están en `.gitignore` (vouchers, dnis, actas, fotos, silabos, etc.).
- `storage/app/public/constancias/` concentra casi todo el peso de `storage/app/`.
- La carpeta más grande individual es `public/res/vouchers/` (14 GB); requiere espacio libre suficiente al momento de zipearla.
