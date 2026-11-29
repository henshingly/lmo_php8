# Calendario en PDF

1. [Requisitos del sistema](#1-requisitos-del-sistema)
2. [Instalación](#2-instalacion)
3. [Las salidas PDF](#3-las-salidas-pdf)
4. [Ajustes](#4-ajustes)
5. [Descarga](#5-descarga)

![Vista del calendario](./assets/media/spielplan.png)

Con este addon creas la clasificación, una jornada, el calendario de la liga y el calendario de un equipo como documento PDF. El archivo PDF se crea directamente en el navegador y se muestra en una ventana sobre la página.

---

## 1. Requisitos del sistema

- LMO 4.2.0 o superior. El LMO incluye la conexión para el addon, no hace falta modificar ningún archivo del LMO.
- PHP 8.2 o superior con las extensiones `mbstring` e `iconv`. La clase PDF (R&OS) se incluye en el addon.

---

## 2. Instalación

Descarga el paquete, descomprímelo y copia las carpetas `addon`, `config`, `img` y `lang` en el directorio principal del LMO. Los archivos existentes del LMO no se sobrescriben. Después aparecen los botones de la salida PDF en las vistas de la liga y el punto «PDF design» en el menú de administración. Para quitarlo, elimina la carpeta `addon/pdf`.

---

## 3. Las salidas PDF

- **Clasificación y jornada:** botón «Matchday as pdf-document» junto a «Imprimir jornada actual»
- **Calendario de la liga:** botón «Schedule as pdf-document» junto a «Imprimir calendario de la liga»
- **Calendario de un equipo:** botón «Match Schedule as pdf-document» debajo de la selección «Calendarios»

Las ligas en formato de eliminatorias no se pueden emitir como PDF. Si el archivo de la liga no es válido o falta, aparece una página de error.

---

## 4. Ajustes

En el menú de administración encuentras todos los ajustes en una sola página, en «PDF design» (solo administrador completo). Los datos se comprueban antes de guardar.

- **Diseño:** «Moderno» (predeterminado) con encabezado y pie de página en cada hoja, número de página y tablas sobrias en el color de acento, o «Clásico» con barras laterales de colores como hasta ahora.
- Fuente, iconos de los equipos, colores y líneas de las tablas.
- «Valores predeterminados» restablece todo. Con los enlaces a la salida de prueba ves el resultado de inmediato con una liga (guarda antes).

---

## 5. Descarga

- [Addon PDF en GitHub](https://github.com/henshingly/lmo-pdf-addon/releases/latest)

> El archivo `readme.pdf` del paquete contiene instrucciones detalladas (en alemán).
