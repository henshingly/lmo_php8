# Comparación de equipos

![Vista de la comparación de equipos](./assets/media/teamv01.png)

1. [Requisitos del sistema](#1-requisitos-del-sistema)
2. [Plantillas](#2-plantillas)
3. [Descarga](#3-descarga)
4. [Historial de versiones](#4-historial-de-versiones)

La comparación de equipos es un addon para LMO 4. Compara los partidos de la temporada actual con las ligas que definas y los muestra, si existen. El aspecto se puede adaptar libremente mediante [plantillas](#2-plantillas). También puedes usar la comparación de equipos sin ligas de archivo, p. ej. como ayuda de orientación en el juego de pronósticos. Así ves de un vistazo la posición en la clasificación, la ida y la vuelta, los enfrentamientos pasados y más.

---

## 1. Requisitos del sistema

- LMO 4.2.0 o superior. El LMO incluye la conexión para el addon, no hace falta modificar archivos del LMO.
- PHP 8.2 o superior. Para la salida PDF, las extensiones PHP `mbstring` e `iconv`. La biblioteca PDF se incluye en el addon.

---

## 2. Plantillas

Igual que con el LMO, puedes adaptar libremente la estructura y el diseño de la comparación de equipos. Tras la instalación encontrarás ejemplos en el subdirectorio `stats` de la carpeta de plantillas `template`. Puedes crear tantas plantillas como quieras (extensión `.tpl.php`).

> Copia el contenido de la carpeta `lmo/` en el directorio principal del LMO. En el menú de administración configuras la comparación de equipos por liga en «Team Vergleich»; se activa en los ajustes básicos de la liga, en *Enlaces*. El ajuste «Visualización» (superposición, ventana emergente o pestaña nueva) está en *Ajustes generales*. El paquete incluye también un `README.md`.

---

## 3. Descarga

- [Comparación de equipos en GitHub](https://github.com/henshingly/lmo-teamvergleich/releases/latest)

---

## 4. Historial de versiones

**Versión 2.0**

- Funciona con PHP 8.2 y superior, el paquete ya no contiene archivos del núcleo (la conexión forma parte del LMO desde la 4.2.0)
- Nueva plantilla predeterminada `modern` con esquema de color claro y oscuro, barra de balance y el aviso «Todavía no hay enfrentamientos previos»
- Salida como superposición en la página (o ventana emergente o pestaña nueva), también en el móvil
- Se admiten ligas en formato de eliminatorias
- PDF con UTF-8 (diéresis y acentos)

**Versión 1.1**

![Vista de la comparación de equipos](./assets/media/teamv02.png)

- Salida como ventana emergente
- Salida de fecha, hora, nota y crónica del partido
- Posición en la clasificación de los equipos buscados
- Estadísticas por victorias, empates y derrotas
- Visualización de partidos pasados y próximos de los equipos
- Integración en el calendario del LMO
- Integración en el juego de pronósticos
- Adaptación a la rutina de idioma del LMO, salida PHP y PDF
- Corrección de errores

**Versión 1.0**

- Salida del enfrentamiento como PHP o PDF
- Integración en los resultados
