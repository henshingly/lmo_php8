# TopTipper

1. [Requisitos del sistema](#1-requisitos-del-sistema)
2. [Instalación y archivos](#2-instalacion-y-archivos)
3. [Descarga](#3-descarga)

![TopTipper](./assets/media/toptipper.png)

El addon TopTipper muestra una minitabla con los mejores pronosticadores del juego de pronósticos de tu LMO. Puedes incluirla en cualquier página, por ejemplo en la página de inicio de tu club.

---

## 1. Requisitos del sistema

- LMO 4.2.0 o superior con el juego de pronósticos activo y al menos una evaluación
- PHP 8.2 o superior

---

## 2. Instalación y archivos

Copia el contenido de la carpeta `lmo/` del paquete en el directorio principal del LMO (los archivos con el mismo nombre se sobrescriben, haz antes una copia de seguridad). Ajusta `kal.tipp` e incluye `tipp.php`, o copia su contenido en una página de tu sitio web.

| Archivo | Carpeta | Finalidad |
|---|---|---|
| `toptipper.php` | `addon/tipp/` | El addon en sí |
| `kal.tipp` | `config/tipp/` | Configuración, se puede renombrar |
| `round.tpl.php`, `standard.tpl.php` | `template/tipp/` | Plantillas de ejemplo |
| `tipp.php` | Directorio principal del LMO | Página de ejemplo que incluye el addon |

**Configuración** (`config/tipp/kal.tipp`)

El archivo se puede renombrar. La extensión `.tipp` debe mantenerse y el nuevo nombre debe indicarse en `tipp.php` en `$multi` (sin extensión).

| Entrada | Significado |
|---|---|
| `modus=1` | Dejar en 1, reservado para ampliaciones futuras |
| `anzahl_tipper=5` | Número de pronosticadores mostrados |
| `all=0` | `0` muestra la clasificación de una liga (`file`), `1` la clasificación general de todas las ligas |
| `file=1l_2023-24.l98` | Tu liga |
| `template=round` | Nombre de la plantilla sin la extensión `.tpl.php` |

**Inclusión** (`tipp.php`)

```php
<?php
$multi = 'kal'; // config/tipp/kal.tipp
require __DIR__ . '/init.php';
include PATH_TO_ADDONDIR . '/tipp/toptipper.php';
```

**Plantillas**

Las plantillas están en `template/tipp/`. Las filas de los pronosticadores están entre `<!-- BEGIN Inhalt -->` y `<!-- END Inhalt -->`. `round.tpl.php` es una tabla moderna y redondeada con marcas de color para los puestos 1 a 3, `standard.tpl.php` una tabla sencilla.

| Marcador | Descripción |
|---|---|
| `<!--URLTipp-->`, `<!--gotoTipp-->` | Enlace y nombre del enlace al juego de pronósticos |
| `<!--URLLMO-->`, `<!--gotoLMO-->` | Enlace y nombre del enlace al LMO |
| `<!--LetzteAuswertung-->` | Fecha de la última actualización de la liga |
| `<!--Platz-->`, `<!--Name-->`, `<!--Punkte-->` | Puesto, nombre y puntos de los pronosticadores (en el bloque `Inhalt`) |
| `<!--Trend-->` | Flecha ▲ o ▼ si el puesto ha cambiado desde la última jornada evaluada |

---

## 3. Descarga

- [TopTipper en GitHub](https://github.com/henshingly/toptipper/releases/latest)
