# 🎮 TriviaLab — Sistema Web de Trivias

Sistema web interactivo de aprendizaje y evaluación mediante trivias, niveles de dificultad, recompensas y seguimiento del progreso.

<p align="center">
  <strong>Universidad Tecnológica de Panamá</strong><br>
  Facultad de Ingeniería de Sistemas Computacionales<br>
  Desarrollo Web · Grupo 1S3122 · II Semestre 2026
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
  <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/jQuery-AJAX-0769AD?style=flat-square&logo=jquery&logoColor=white" alt="jQuery">
  <img src="https://img.shields.io/badge/Chart.js-Reports-FF6384?style=flat-square&logo=chartdotjs&logoColor=white" alt="Chart.js">
  <img src="https://img.shields.io/badge/Architecture-MVC-blue?style=flat-square" alt="MVC">
  <img src="https://img.shields.io/badge/Project-Academic-informational?style=flat-square" alt="Academic Project">
</p>

---

## 📑 Tabla de contenidos

1. [Descripción del proyecto](#-1-descripción-del-proyecto)
2. [Objetivos](#-2-objetivos)
3. [Tecnologías utilizadas](#-3-tecnologías-utilizadas)
4. [Funcionalidades](#-4-funcionalidades)
5. [Requisitos del sistema](#-5-requisitos-del-sistema)
6. [Instalación y configuración](#-6-instalación-y-configuración)
7. [Base de datos](#-7-base-de-datos)
8. [Arquitectura y organización](#-8-arquitectura-y-organización)
9. [Seguridad y validaciones](#-9-seguridad-y-validaciones)
10. [Evidencias del funcionamiento](#-10-evidencias-del-funcionamiento)
11. [Recursos adicionales](#-11-recursos-adicionales)
12. [Autores](#-12-autores)

---

## 📘 1. Descripción del proyecto

**TriviaLab** es una aplicación web desarrollada en PHP que permite evaluar y reforzar conocimientos mediante partidas de preguntas interactivas.

El sistema está orientado a la capacitación y al aprendizaje progresivo. Los jugadores pueden registrarse, seleccionar diferentes temas de conocimiento y avanzar mediante tres niveles de dificultad:

- **Principiante**
- **Novato**
- **Experto**

Cada partida contiene cinco preguntas de opción múltiple o verdadero/falso, con un tiempo límite para responder. Al completar satisfactoriamente un nivel, el jugador obtiene una insignia, recibe puntos adicionales y desbloquea el siguiente nivel.

También incorpora acceso a retos mediante códigos QR, rankings, avatares personalizados y un sistema de recompensas.

Por otra parte, dispone de un panel administrativo desde el cual se gestionan los usuarios, temas, preguntas, premios, avatares, retos QR y noticias. Asimismo, permite consultar estadísticas y generar reportes exportables a Excel.

## 🎯 2. Objetivos

El proyecto busca aplicar los conocimientos adquiridos durante el curso de Desarrollo Web mediante la construcción de un sistema funcional que integre:

- Desarrollo de aplicaciones web utilizando PHP.
- Implementación de arquitectura MVC (Model-View-Controller).
- Aplicación del patrón de diseño Singleton.
- Uso de interfaces para establecer contratos entre componentes.
- Conexión y manipulación de bases de datos relacionales.
- Validación y sanitización de datos.
- Gestión de sesiones y autenticación de usuarios.
- Implementación de mecanismos de seguridad en formularios.
- Generación de reportes y visualización de estadísticas.
- Desarrollo de interfaces dinámicas e interactivas.

El propósito es combinar la evaluación de conocimientos con elementos de gamificación que favorezcan la participación, la motivación y el seguimiento del aprendizaje.

---

## 🧰 3. Tecnologías utilizadas

| Tecnología | Aplicación dentro del proyecto |
|---|---|
| PHP 8.1+ | Lógica del servidor y arquitectura MVC. |
| MySQL / MariaDB | Almacenamiento y gestión de información. |
| Apache | Servidor web local mediante WAMP o XAMPP. |
| HTML5 | Estructura de las interfaces. |
| CSS3 | Diseño y estilos personalizados. |
| Bootstrap 5 | Diseño responsivo y componentes visuales. |
| JavaScript ES6+ | Interactividad y lógica del juego. |
| jQuery | Manipulación del DOM y solicitudes AJAX. |
| jQuery DataTables | Búsqueda, ordenamiento y paginación de tablas. |
| Chart.js | Gráficas estadísticas y reportes. |
| qrcodejs | Generación de códigos QR. |
| PDO | Conexión y consultas preparadas a la base de datos. |
| phpMyAdmin | Administración e importación de la base de datos. |
| Visual Studio Code | Entorno de edición del código fuente. |

Las dependencias JavaScript utilizadas están incluidas localmente en `public/assets/vendor`, por lo que no es necesario descargarlas durante la ejecución del sistema.

---

## 🚀 4. Funcionalidades

### 👤 4.1. Gestión de usuarios

- Autenticación para usuarios administrativos y operativos.
- Registro, consulta y modificación de usuarios desde el panel.
- Control de roles y estados de usuario.
- Validación de campos y formato de correo electrónico.
- Cédula protegida contra modificaciones.
- Bloqueo temporal de cinco minutos después de cinco intentos fallidos de autenticación.

### 🎮 4.2. Sistema de trivias

- Registro público de jugadores.
- Selección de temas de conocimiento.
- Tres niveles progresivos de dificultad.
- Preguntas de opción múltiple y verdadero/falso.
- Cinco preguntas aleatorias por partida.
- Temporizador y límite de respuesta.
- Retroalimentación inmediata con explicación de las respuestas.
- Puntuación adicional por responder rápidamente.
- Restricción de acceso a niveles avanzados hasta aprobar los anteriores.

Los porcentajes mínimos de aprobación son:

| Nivel | Porcentaje requerido |
|---|---:|
| Principiante | 60 % |
| Novato | 70 % |
| Experto | 80 % |

### 🏆 4.3. Sistema de recompensas y progreso

- Insignias asociadas a cada tema y nivel.
- Puntos de bonificación por completar satisfactoriamente un nivel.
- Vitrina de premios obtenidos y pendientes.
- Barras de progreso por tema.
- Ranking global de jugadores.
- Comparación del avance entre jugadores en temas compartidos.
- Indicadores visuales del estado de cada nivel.

### 🖼️ 4.4. Gestión de avatares

- Selección de avatares desde un catálogo.
- Carga de imágenes personalizadas.
- Modificación de avatares propios.
- Activación y desactivación mediante el campo `activo`.
- Conservación de registros sin necesidad de eliminarlos físicamente.

### 📱 4.5. Acceso mediante códigos QR

- Creación de retos QR desde el panel administrativo.
- Asociación de preguntas, temas y niveles.
- Generación de códigos QR únicos.
- Descarga e impresión de códigos.
- Acceso al reto desde dispositivos móviles.
- Validación de sesión y disponibilidad del nivel para cada jugador.

### 📊 4.6. Reportes y estadísticas

El sistema permite consultar:

- Total de jugadores registrados.
- Total de partidas realizadas.
- Promedio de puntuación.
- Categoría o tema más popular.
- Distribución de jugadores por nivel.
- Porcentaje de avance por jugador, tema y nivel.
- Tiempo promedio de respuesta.
- Tiempo transcurrido entre niveles.
- Historial de partidas.

Los reportes pueden exportarse a formato `.xlsx`, organizados en cuatro hojas:

1. Resumen.
2. Avance por jugador.
3. Tiempos entre niveles.
4. Jugadores.

### 🌐 4.7. Página pública

- Presentación e información general del sistema.
- Descripción de la importancia de las trivias en procesos de capacitación.
- Visualización de temas disponibles.
- Noticias administradas desde el panel.
- Registro público de jugadores.
- Formulario de contacto.

### ⭐ 4.8. Calificaciones y sugerencias

- Evaluación de temas y de la aplicación.
- Opciones de valoración: medio, regular, mucho y bastante.
- Comentarios de los jugadores.
- Sugerencias para incorporar nuevos temas.
- Consulta de resultados desde el panel administrativo.

### ⚙️ 4.9. Administración y control del sistema

- CRUD de usuarios, temas, niveles, preguntas, premios y avatares.
- Administración de noticias y mensajes de contacto.
- Gestión de retos QR.
- Panel principal con indicadores y gráficas.
- Bitácora de errores.
- Visualización detallada de excepciones en modo desarrollo.

---

## 💻 5. Requisitos del sistema

Para ejecutar TriviaLab se requiere:

| Requisito | Versión o configuración |
|---|---|
| Sistema operativo | Windows compatible con WAMP o XAMPP |
| PHP | 8.1 o superior |
| MySQL / MariaDB | Servidor compatible |
| Apache | Incluido en WAMP o XAMPP |
| Extensión PHP | `zip` habilitada |
| Navegador | Versión actualizada |
| phpMyAdmin | Para importar y administrar la base de datos |

**Nota:** Para probar los códigos QR desde un teléfono móvil, ambos dispositivos deben estar conectados a la misma red Wi-Fi y el servidor debe permitir el acceso desde la red local.

---

## ⚙️ 6. Instalación y configuración

### 6.1. Instalar el servidor local

Instalar WampServer o XAMPP y comprobar que los servicios Apache y MySQL/MariaDB estén funcionando correctamente.

### 6.2. Copiar el proyecto

Para WampServer, colocar la carpeta del proyecto en:

```text
C:\wamp64\www\sistema-trivias
```

Para XAMPP:

```text
C:\xampp\htdocs\sistema-trivias
```

### 6.3. Configurar PHP

Comprobar que la versión de PHP sea 8.1 o superior.

Habilitar la extensión `zip`, necesaria para la generación de reportes Excel.

En XAMPP, se puede habilitar desde `php.ini`, quitando el punto y coma de la directiva correspondiente:

```ini
extension=zip
```

### 6.4. Importar la base de datos

1. Iniciar Apache y MySQL/MariaDB.
2. Abrir phpMyAdmin:

   ```text
   http://localhost/phpmyadmin
   ```

3. Seleccionar la opción **Importar**.
4. Elegir el archivo:

   ```text
   database/trivias_db.sql
   ```

5. Ejecutar la importación.

El script contiene la estructura de la base de datos y registros de ejemplo.

### 6.5. Configurar la conexión

Editar el archivo:

```text
config/config.php
```

Verificar los parámetros de conexión:

| Parámetro | Valor predeterminado |
|---|---|
| Host | `127.0.0.1` |
| Puerto | `3306` |
| Base de datos | `trivias_db` |
| Usuario | `root` |
| Contraseña | Vacía |

**Importante:** El puerto debe coincidir con el utilizado por el servicio MySQL o MariaDB donde se importó la base de datos.

El parámetro de entorno permite seleccionar el comportamiento de los errores:

- `desarrollo`: muestra información detallada de los errores.
- `produccion`: oculta los detalles técnicos y conserva el registro de errores.

### 6.6. Ejecutar el sistema

Abrir en el navegador:

```text
http://localhost/sistema-trivias/public/
```

Para acceder al panel administrativo:

```text
http://localhost/sistema-trivias/public/index.php?r=admin/login
```

### 6.7. Credenciales de prueba

El proyecto incluye usuarios de ejemplo para comprobar los diferentes perfiles:

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrativo | `admin@trivias.com` | `Admin123*` |
| Operativo | `operador@trivias.com` | `Operador123*` |
| Jugador | `ana`, `luis`, `maria`, `carlos` o `sofia` | `Jugador123*` |

Estas credenciales corresponden a los registros de demostración incluidos en el respaldo de la base de datos.

**Advertencia:** Son credenciales de prueba. No deben utilizarse en un entorno de producción.

### 6.8. Acceso desde dispositivos móviles mediante QR

Para probar los retos QR desde un teléfono:

1. Identificar la dirección IP local de la computadora.
2. Utilizar esa dirección para acceder al sistema desde el teléfono.
3. Comprobar que ambos dispositivos estén conectados a la misma red.
4. Verificar la configuración de acceso de Apache.

Ejemplo de dirección:

```text
http://192.168.1.15/sistema-trivias/public/
```

En WampServer, puede ser necesario modificar la directiva `Require local` por `Require all granted` en la configuración correspondiente del servidor virtual.

Esta modificación debe limitarse a un entorno de pruebas controlado y acompañarse de las restricciones de red apropiadas.

---

## 🗄️ 7. Base de datos

TriviaLab utiliza una base de datos relacional denominada `trivias_db`, compuesta por 16 tablas relacionadas mediante llaves foráneas.

| Tabla | Descripción |
|---|---|
| `usuarios` | Usuarios administrativos y operativos. |
| `jugadores` | Información de los jugadores y puntos acumulados. |
| `avatares` | Catálogo y avatares personalizados. |
| `temas` | Categorías de conocimiento. |
| `niveles` | Niveles de dificultad y porcentajes de aprobación. |
| `preguntas` | Preguntas asociadas a temas y niveles. |
| `opciones` | Opciones de respuesta de cada pregunta. |
| `premios` | Insignias y puntos de bonificación. |
| `jugador_premios` | Premios obtenidos por los jugadores. |
| `partidas` | Historial y resultados de las partidas. |
| `respuestas` | Respuestas individuales y tiempos registrados. |
| `qr_sets` | Retos creados mediante códigos QR. |
| `qr_set_preguntas` | Relación entre retos QR y preguntas. |
| `calificaciones` | Valoraciones y sugerencias de los jugadores. |
| `noticias` | Noticias publicadas en la página pública. |
| `contactos` | Mensajes enviados mediante el formulario de contacto. |

### Características de la base de datos

- Motor de almacenamiento InnoDB.
- Integridad referencial mediante llaves foráneas.
- Relaciones entre usuarios, jugadores, partidas, preguntas y recompensas.
- Uso de estados mediante el campo `activo` para determinados registros.
- Registro del tiempo de respuesta y duración de las partidas.

El diagrama entidad-relación y el diccionario de datos se encuentran en:

```text
docs/DOCUMENTACION.md
```

---

## 🏗️ 8. Arquitectura y organización

El proyecto implementa el patrón arquitectónico **MVC (Model-View-Controller)** y utiliza un **Front Controller** como punto de entrada principal.

El flujo general de ejecución es:

1. El usuario realiza una solicitud desde el navegador.
2. La solicitud llega a `public/index.php`.
3. El enrutador identifica la ruta correspondiente.
4. El controlador procesa la solicitud y valida los datos.
5. El modelo ejecuta las operaciones necesarias sobre la base de datos.
6. El controlador devuelve la vista correspondiente.

### Estructura principal del proyecto

```text
sistema-trivias/
│
├── app/
│   ├── Controllers/
│   │   ├── Admin/
│   │   ├── Publico/
│   │   └── Jugador/
│   │
│   ├── Core/
│   │   ├── Conexion.php
│   │   ├── Validador.php
│   │   ├── ManejadorErrores.php
│   │   └── ExportadorXlsx.php
│   │
│   ├── Interfaces/
│   │   ├── CrudInterface.php
│   │   └── ExportadorInterface.php
│   │
│   ├── Models/
│   │
│   └── Views/
│
├── config/
│   └── config.php
│
├── database/
│   └── trivias_db.sql
│
├── docs/
│   ├── DOCUMENTACION.md
│   └── capturas/
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   ├── img/
│   │   └── vendor/
│   │
│   └── index.php
│
├── routes/
│   └── web.php
│
└── storage/
    └── logs/
        └── errores.log
```

### Componentes principales

| Componente | Responsabilidad |
|---|---|
| `public/index.php` | Punto de entrada único (Front Controller). |
| `routes/web.php` | Definición y administración de rutas. |
| `app/Core/Conexion.php` | Administración de la conexión PDO mediante Singleton. |
| `app/Core/Validador.php` | Sanitización y validación de entradas. |
| `app/Core/ManejadorErrores.php` | Gestión y registro de errores. |
| `app/Interfaces/` | Definición de contratos para modelos y exportadores. |
| `app/Models/` | Acceso a datos y lógica de los modelos. |
| `app/Controllers/` | Procesamiento de solicitudes y coordinación de operaciones. |
| `app/Views/` | Interfaces y plantillas del sistema. |
| `app/Core/ExportadorXlsx.php` | Generación de reportes en formato Excel. |
| `public/assets/` | Recursos visuales, scripts y dependencias locales. |
| `database/` | Respaldo y estructura de la base de datos. |
| `docs/` | Documentación técnica y evidencias. |

### Patrones y componentes de diseño

**Singleton:** la clase `Conexion` mantiene una única instancia de conexión PDO, evitando la creación innecesaria de múltiples conexiones desde los modelos.

**Interfaces:** se utilizan `CrudInterface` y `ExportadorInterface` para establecer contratos de implementación para las operaciones CRUD y la exportación de información.

**Clase abstracta Modelo:** centraliza operaciones comunes y permite que los modelos específicos reutilicen funcionalidades.

**Front Controller:** centraliza la recepción de solicitudes y facilita la administración de rutas.

---

## 🔐 9. Seguridad y validaciones

Se implementan diferentes mecanismos para proteger la información y controlar las operaciones del sistema.

| Mecanismo | Implementación |
|---|---|
| Hash de contraseñas | `password_hash()` con bcrypt. |
| Verificación de contraseñas | `password_verify()`. |
| Consultas SQL | Sentencias preparadas mediante PDO. |
| Protección CSRF | Tokens en los formularios. |
| Prevención de XSS | Escape de contenido HTML antes de mostrarlo. |
| Validación de entradas | Clase centralizada `Validador`. |
| Control de autenticación | Validación de credenciales y bloqueo temporal. |
| Gestión de errores | Registro de excepciones y errores en bitácora. |
| Estados de registros | Uso del campo `activo` en los módulos correspondientes. |
| Protección de cédula | Restricción de modificaciones desde el servidor y la interfaz. |

### Control de errores

El sistema dispone de dos comportamientos según el entorno configurado:

- **Desarrollo:** permite visualizar información detallada de los errores, incluyendo tipo, mensaje, archivo, línea y traza.
- **Producción:** evita mostrar detalles internos al usuario y conserva los registros para su revisión.

La bitácora se encuentra en:

```text
storage/logs/errores.log
```

---

## 🖼️ 10. Evidencias del funcionamiento

Las siguientes capturas documentan las principales interfaces, funcionalidades y componentes técnicos implementados en TriviaLab.

### 10.1. Página pública y registro

**Figura 1. Página principal del sistema.**

Presentación de TriviaLab, información general y temas disponibles.

![Página pública](capturas/01-inicio.png)

**Figura 2. Importancia de las trivias en las capacitaciones.**

Información sobre aprendizaje activo, motivación, retroalimentación y noticias.

![Importancia y noticias](capturas/02-importancia-noticias.png)

**Figura 3. Formulario de contacto.**

Formulario público para enviar mensajes al administrador.

![Contacto](capturas/03-contacto.png)

**Figura 4. Registro público de jugadores.**

Creación de cuentas y selección de avatar.

![Registro](capturas/04-registro-jugador.png)

### 10.2. Experiencia del jugador

**Figura 5. Panel principal del jugador.**

Visualización de puntos, insignias, ranking y progreso.

![Panel jugador](capturas/05-panel-jugador.png)

**Figura 6. Bloqueo progresivo de niveles.**

Restricción de acceso a niveles avanzados hasta aprobar el anterior.

![Niveles](capturas/06-niveles-bloqueados.png)

**Figura 7. Pregunta de opción múltiple con temporizador.**

Interfaz de partida y selección de respuestas.

![Opción múltiple](capturas/07-pregunta-opcion-multiple.png)

**Figura 8. Pregunta de verdadero o falso.**

Corrección automática y explicación de la respuesta.

![Verdadero o falso](capturas/08-pregunta-verdadero-falso.png)

**Figura 9. Resultado satisfactorio de una partida.**

Insignia obtenida, puntos de bonificación y desbloqueo del siguiente nivel.

![Resultado positivo](capturas/09-resultado-5de5.png)

**Figura 10. Resultado de una partida con pocos aciertos.**

Retroalimentación visual según el resultado obtenido.

![Resultado bajo](capturas/10-resultado-bajo.png)

**Figura 11. Ranking y comparación del progreso.**

Posición global y avance de otros jugadores.

![Ranking](capturas/11-ranking.png)

**Figura 12. Vitrina de premios.**

Insignias obtenidas y pendientes.

![Premios](capturas/12-vitrina-premios.png)

**Figura 13. Administración de avatares personalizados.**

Creación, modificación y activación o desactivación de imágenes.

![Avatares](capturas/13-perfil-avatar.png)

**Figura 14. Calificaciones y sugerencias.**

Valoración de temas y propuestas de nuevas categorías.

![Calificaciones](capturas/14-calificar.png)

### 10.3. Acceso mediante códigos QR

**Figura 15. Generación de retos QR.**

Configuración de retos y generación de códigos QR desde el panel.

![Generación QR](capturas/25-qr-generado.png)

**Figura 16. Acceso a un reto QR desde un dispositivo móvil.**

Apertura del reto mediante el escaneo del código.

![Acceso QR móvil](capturas/15-qr-celular.png)

### 10.4. Panel administrativo

**Figura 17. Validación de errores en el inicio de sesión.**

Mensajes de validación y control de intentos fallidos.

![Login administrativo](capturas/16-login-errores.png)

**Figura 18. Dashboard administrativo.**

Indicadores generales y estadísticas del sistema.

![Dashboard](capturas/17-dashboard.png)

**Figura 19. Gestión de usuarios con DataTables.**

Listado, búsqueda, ordenamiento y paginación.

![Usuarios](capturas/18-usuarios-datatable.png)

**Figura 20. Protección del campo cédula.**

Restricción de modificación del identificador del usuario.

![Cédula protegida](capturas/19-usuario-cedula-bloqueada.png)

**Figura 21. Administración de temas.**

Operaciones CRUD para las categorías de conocimiento.

![Temas](capturas/20-temas.png)

**Figura 22. Administración de preguntas.**

Listado y filtrado por tema y nivel.

![Preguntas](capturas/21-preguntas-filtradas.png)

**Figura 23. Configuración de preguntas.**

Definición del tipo, opciones, respuesta correcta y explicación.

![Formulario pregunta](capturas/22-formulario-pregunta.png)

**Figura 24. Administración de premios.**

Configuración de insignias y puntos de bonificación.

![Premios](capturas/23-premios.png)

**Figura 25. Administración de avatares.**

Gestión del catálogo y estados de disponibilidad.

![Avatares administrativos](capturas/24-avatares-activo.png)

### 10.5. Reportes y control de errores

**Figura 26. Reportes y estadísticas.**

Información de jugadores, partidas, puntuaciones y tiempos.

![Reportes](capturas/26-reportes.png)

**Figura 27. Exportación de reportes a Excel.**

Archivo `.xlsx` con información organizada en diferentes hojas.

![Excel](capturas/27-excel.png)

**Figura 28. Consulta de calificaciones.**

Resultados de las valoraciones y sugerencias de los jugadores.

![Calificaciones administrativas](capturas/28-calificaciones.png)

**Figura 29. Visualización de errores en desarrollo.**

Información técnica de excepciones y trazas.

![Errores](capturas/29-error-desarrollo.png)

### 10.6. Implementación técnica

**Figura 30. Patrón Singleton en la conexión a la base de datos.**

Administración centralizada de la instancia PDO.

![Singleton](capturas/30-codigo-singleton.png)

**Figura 31. Interfaces del proyecto.**

Implementación de contratos mediante `CrudInterface`.

![Interfaces](capturas/31-codigo-interfaz.png)

**Figura 32. Clase Validador.**

Centralización de reglas de validación y sanitización.

![Validador](capturas/32-codigo-validador.png)

**Figura 33. Organización MVC.**

Separación de modelos, vistas, controladores y componentes centrales.

![Arquitectura MVC](capturas/33-estructura-mvc.png)

---

## 📚 11. Recursos adicionales

| Recurso | Enlace |
|---|---|
| 🎬 Video explicativo | [Ver presentación del proyecto en YouTube](https://www.youtube.com/watch?v=qHpwnr4CFY0) |
| 💾 Base de datos | [database/trivias_db.sql](database/trivias_db.sql) |
| 📘 Documentación UML | [docs/DOCUMENTACION.md](docs/DOCUMENTACION.md) |
| 📸 Evidencias | [Carpeta de capturas](capturas/) |
| 💻 Código fuente | [Repositorio de GitHub](https://github.com/Eloy-S/Proyecto_ciberseguridadII) |

---

## 🎓 12. Autores

Proyecto académico desarrollado por estudiantes de la Facultad de Ingeniería de Sistemas Computacionales de la Universidad Tecnológica de Panamá.

| Integrante |
|---|
| Dereck Moreno |
| Marcos Navarro |
| Alcibiades Chanis |
| Eloy Samaniego |

**Universidad Tecnológica de Panamá**  
Facultad de Ingeniería de Sistemas Computacionales  
Curso: Desarrollo Web  
Grupo: 1S3122  
Período: II Semestre 2026

---

<p align="center">
  <strong>TriviaLab</strong><br>
  Aprender, competir y avanzar mediante trivias.
</p>
