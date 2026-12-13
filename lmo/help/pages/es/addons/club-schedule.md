# Calendario del club

El addon Calendario del club crea un calendario global de tu club a partir de todas las ligas del LMO, con ligas y equipos de libre elección. Los archivos de salida pueden integrarse en tu página web mediante un enlace.

![Vista del calendario del club](./assets/media/vereinsplan01.png)

**Características:**

- Amplias opciones de configuración en el área de administración
- Salida como vista dinámica (función de deslizamiento por meses) o como vista estática
- Creación de calendarios globales, de local y de visitante
- Lista compacta de resultados referida a la jornada actual
- Exportación a PDF de los calendarios del club
- Compatibilidad con muchas variables de salida del LMO en las plantillas incluidas

---

1. [Requisitos del sistema](#1-requisitos-del-sistema)
2. [Configuración](#2-configuracion)
3. [Integración](#3-integracion)
4. [Descarga](#4-descarga)
5. [Historial de versiones](#5-historial-de-versiones)

![Llamada de administración del calendario del club](./assets/media/vereinsplan02.png)

---

## 1. Requisitos del sistema

- Un LMO 4.2.0 o posterior funcionando (PHP 8). La integración en la interfaz de administración ya forma parte del LMO, por lo que ya no son necesarios cambios manuales en archivos del LMO.
- La exportación a PDF necesita la biblioteca de clases PDF (`addon/classlib/classes/pdf` con la clase PDF de [Wayne Munro, R&OS Ltd](http://www.ros.co.nz/pdf)). Se entrega con el LMO a partir de la versión 4.2.0; el complemento PDF no es necesario.

---

## 2. Configuración

El addon **Calendario del club** se gestiona mediante la interfaz de administración del LMO.

![Configuración del calendario del club](./assets/media/vereinsplan03.png)

---

## 3. Integración

> Con cada versión se incluyen instrucciones de instalación detalladas.

---

## 4. Descarga

- [Calendario del club versión 1.4](https://github.com/henshingly/lmo-vereinsplan)
- [Últimos ajustes (GitHub)](https://github.com/henshingly/lmo-vereinsplan/commits/main)

---

## 5. Historial de versiones

**1.0.0**

- Salida básica

**1.1.0**

- Ordenación de las ligas en la interfaz de configuración
- Directorio de ligas seleccionable en la interfaz de configuración
- Diversas funciones de deslizamiento en el archivo de salida
- Creación de PDF en combinación con el addon LMO PDF Printer 1.0 Alpha 1
- Y mucho más

**1.3.0**

- Admite enlaces: calendario del equipo, página web, clasificación o crónica del partido
- Incluye escudos de equipo
- Creación de PDF mediante la Classlib PDF integrada del LMO
- Amplias ampliaciones de la configuración en el área de administración
- Admite muchas variables de salida del LMO en la plantilla
- Corrección de errores del foro del LMO
- Y mucho más

**1.4.0**

- Adaptación a LMO 4.2.0 y PHP 8
- Integración en la interfaz de administración mediante hooks en el núcleo del LMO
- Exportación a PDF mediante la Classlib PDF propia del LMO (Cezpdf)
- Numerosas correcciones de errores
