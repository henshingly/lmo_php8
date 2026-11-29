# Calendario del equipo

1. [Requisitos del sistema](#1-requisitos-del-sistema)
2. [Configuración](#2-configuracion)
3. [Integración](#3-integracion)
4. [Descarga](#4-descarga)
5. [Historial de versiones](#5-historial-de-versiones)

![Vista del calendario del equipo](./assets/media/teampl01.png)

El addon permite generar el calendario de un equipo seleccionado como documento PDF, directamente mediante el enlace «Calendarios» del LMO.

---

## 1. Requisitos del sistema

- LMO 4.2.0 o superior
- El calendario de equipo forma parte del [addon PDF](#addon-pdf-schedule) y se instala con él. No hace falta modificar archivos del LMO.

---

## 2. Configuración

Todos los ajustes están en una sola página del menú de administración, en «PDF design» (solo administrador completo). Para el calendario de equipo valen:

| Ajuste | Descripción |
|---|---|
| Nombre del equipo | largo / medio / corto |
| Resaltar el equipo seleccionado | no / sí |
| Orden | por jornada o por fecha |
| Formato | A4 horizontal o vertical |
| Primera y segunda vuelta | en 1 página o en 2 páginas |
| Página web | Texto al margen, p. ej. la dirección de tu página web |

El diseño («Moderno» o «Clásico»), la fuente, los colores y los iconos valen para todas las salidas PDF, véase [Calendario en PDF](#addon-pdf-schedule).

---

## 3. Integración

Tras instalar el addon PDF aparece el botón **Match Schedule as pdf-document** debajo de la selección «Calendarios». Muestra todos los partidos de toda la temporada del equipo seleccionado.

> **Nota:** ¡El aviso de copyright con la información de versión **no** debe modificarse ni eliminarse!

---

## 4. Descarga

- [Addon PDF en GitHub](https://github.com/henshingly/lmo-pdf-addon/releases/latest)

---

## 5. Historial de versiones

**1.0**

- Salida del calendario en formato PDF

**2.0**

- Ordenación de la salida
- Resaltado del equipo seleccionado
- Nombre del equipo y formato seleccionables
- Salida separada para ida y vuelta
