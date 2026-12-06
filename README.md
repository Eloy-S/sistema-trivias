# 🎮 Sistema de Trivias – TriviaLab

**Universidad Tecnológica de Panamá** – Facultad de Ingeniería de Sistemas Computacionales
**Curso:** Desarrollo Web – Grupo 1S3122 – II Semestre 2026
**Autores:** Dereck Moreno y Marcos Navarro

---

## 📑 Contenido

1. [Introducción y objetivo](#introduccion)
2. [Tecnologías y requisitos](#tecnologias)
3. [Funcionalidades implementadas](#funcionalidades)
4. [Instalación y configuración](#instalacion)
5. [Base de datos](#base-de-datos)
6. [Evidencias del funcionamiento](#evidencias)
7. [Organización del código](#organizacion)
8. [Autores](#autores)

---

<a id="introduccion"></a>

## 1. 📘 Introducción y objetivo

TriviaLab es un sistema web de trivias para **capacitación**, desarrollado en PHP con arquitectura **MVC**. Los jugadores se registran en una página pública, eligen un tema (PHP, JavaScript o Laravel) y avanzan por tres niveles de conocimiento: **Principiante → Novato → Experto**. Cada ronda tiene 5 preguntas de opción múltiple o verdadero/falso contra reloj; al aprobar un nivel se gana una insignia con puntos extra y se desbloquea el siguiente. También se puede entrar a un reto escaneando un **código QR**.

Los usuarios administrativos y operativos gestionan desde un panel los temas, preguntas, premios, avatares, retos QR y noticias, y consultan reportes del avance de cada jugador que se pueden descargar en **Excel**.

El objetivo es aplicar en un proyecto completo el patrón MVC, el patrón Singleton, las interfaces, la validación y sanitización de datos y el control de errores, haciendo que repasar contenidos sea motivador gracias a los puntos, niveles, premios y ranking.

| Recurso | Enlace |
|---|---|
| 🎬 Video explicativo | `https://youtu.be/ID_DEL_VIDEO` |
| 💾 Backup de la base de datos | [`database/trivias_db.sql`](database/trivias_db.sql) |
| 📘 Documentación UML | [`docs/DOCUMENTACION.md`](docs/DOCUMENTACION.md) |

---

<a id="tecnologias"></a>

## 2. 🧰 Tecnologías y requisitos

| Tecnología | Uso |
|---|---|
| PHP 8.1+ | Lógica del servidor con arquitectura MVC, sin framework |
| MySQL / MariaDB | Base de datos `trivias_db` (16 tablas) |
| WampServer / XAMPP | Servidor local Apache + PHP + MySQL |
| phpMyAdmin | Importar y administrar la base de datos |
| HTML5 / CSS3 / Bootstrap 5 | Interfaz responsiva con hoja de estilos propia (`app.css`) |
| JavaScript / jQuery | Lógica del juego (temporizador, respuestas por AJAX, sonidos) |
| jQuery DataTables | Tablas con búsqueda, orden y paginación en el panel |
| Chart.js | Gráficas del dashboard y de los reportes |
| qrcodejs | Generación de los códigos QR de los retos |
| Visual Studio Code | Editor de código |

**Requisitos para ejecutarlo:** WampServer o XAMPP con **PHP 8.1 o superior** y la extensión `zip` activada (para el reporte en Excel), un navegador actualizado y, para probar el QR, un celular conectado a la misma red Wi‑Fi. Todas las librerías vienen incluidas en `public/assets/vendor`, así que **no se necesita Internet**.

---

<a id="funcionalidades"></a>

## 3. 🛡️ Funcionalidades implementadas

- **Login administrativo con control de errores:** campos vacíos, formato de correo, credenciales incorrectas, usuario inactivo y bloqueo de 5 minutos tras 5 intentos fallidos.
- **Módulo de Registro de Usuarios** (administrativos y operativos): agregar, modificar y consultar, con **jQuery DataTables**. El registro está en el panel, no en el login, y **la cédula no se puede editar**.
- **CRUD de temas, niveles y preguntas**, con las preguntas alineadas a su tema y nivel de conocimiento.
- **Niveles progresivos:** no se puede jugar un nivel sin haber aprobado el anterior (60 %, 70 % y 80 % de aciertos).
- **Tipos de pregunta:** escoger la mejor respuesta o verdadero/falso, con tiempo límite y explicación al responder.
- **Módulo de premios:** insignia con imagen por cada nivel superado, que suma puntos de bonificación.
- **Avatares:** cada jugador elige uno del catálogo o sube el suyo; se pueden modificar y **desactivar sin borrarlos** (campo `activo`).
- **Puntos, avance y ranking:** barras de avance en % por tema y nivel, ranking global y posición frente a otros jugadores en los temas en común.
- **Acceso por QR** a un set de preguntas.
- **Imágenes animadas y sonido** según los aciertos: una imagen distinta para 5/5, 4/5, 3/5, 2/5, 1/5 y 0/5.
- **Reportes:** jugadores que entraron, temas, % de avance por tema‑nivel, tiempo de respuesta, tiempo entre niveles, total de jugadores, total de partidas, promedio de puntuación, categoría popular y distribución por nivel. **Exportación a Excel (.xlsx).**
- **Página pública** con información del software, importancia de las trivias en capacitaciones, noticias y formulario de contacto.
- **Calificaciones:** el jugador califica el tema o la aplicación (medio, regular, mucho, bastante) y puede sugerir un tema nuevo.
- **Conexión con patrón Singleton**, **interfaces** (`CrudInterface`, `ExportadorInterface`) y **clase para sanitizar y validar** datos (`Validador`).
- **Control de errores:** en modo desarrollo se muestran todos los errores con archivo, línea y traza; además se registran en una bitácora visible desde el panel.
- **Seguridad:** contraseñas con `password_hash` (bcrypt), sentencias preparadas con PDO, tokens CSRF en todos los formularios y escape de HTML para evitar XSS.

---

<a id="instalacion"></a>

## 4. ⚙️ Instalación y configuración

### 4.1 Colocar el proyecto en WampServer

1. Instalar WampServer y esperar a que su icono quede en **verde**.
2. Copiar la carpeta del proyecto en:

```
C:\wamp64\www\sistema-trivias
```

3. En el icono de WAMP → **PHP → Versión**, elegir **8.1 o superior**.
4. En el icono de WAMP → **PHP → Extensiones PHP**, activar `zip`.

> Con XAMPP la carpeta va en `C:\xampp\htdocs\sistema-trivias` y `zip` se activa quitando el `;` de `extension=zip` en `php.ini`.

### 4.2 Preparar la base de datos

En `http://localhost/phpmyadmin` → pestaña **Importar** → elegir [`database/trivias_db.sql`](database/trivias_db.sql) → **Importar**. El script crea la base `trivias_db` con datos de ejemplo:

- 3 temas (PHP, JavaScript, Laravel) y 3 niveles.
- 63 preguntas con sus opciones.
- 9 premios y 12 avatares.
- 2 usuarios administrativos, 5 jugadores con 17 partidas y 2 retos QR.

### 4.3 Configurar la conexión

Los datos de conexión están en `config/config.php`:

- `host`: `127.0.0.1`
- `puerto`: `3306`. WAMP trae MySQL y MariaDB en puertos distintos (3306, 3307 o 3308); usar el del servidor donde se importó la base.
- `usuario`: `root`
- `clave`: vacía (valor por defecto de WAMP y XAMPP)
- `entorno`: `desarrollo` muestra todos los errores; `produccion` los oculta y solo los registra.

> En un servidor real no se deben publicar credenciales reales en el repositorio.

### 4.4 Acceder al sistema

```
http://localhost/sistema-trivias/public/
```

El panel administrativo está en `index.php?r=admin/login`.

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrativo | admin@trivias.com | `Admin123*` |
| Operativo | operador@trivias.com | `Operador123*` |
| Jugador | ana, luis, maria, carlos o sofia | `Jugador123*` |

Para probar el QR desde el celular, abrir el sistema con la IP de la computadora (ej. `http://192.168.1.15/sistema-trivias/public/`) y, en WAMP, cambiar `Require local` por `Require all granted` en `httpd-vhosts.conf`.

---

<a id="base-de-datos"></a>

## 5. 🗄️ Base de datos

| Tabla | Propósito |
|---|---|
| `usuarios` | Usuarios administrativos y operativos (cédula única y no editable) |
| `jugadores` | Jugadores registrados en la página pública y sus puntos |
| `avatares` | Catálogo de avatares e imágenes subidas por jugadores, con campo `activo` |
| `temas` | Temas de trivia (PHP, JavaScript, Laravel…) |
| `niveles` | Principiante, Novato y Experto, con su orden y % para aprobar |
| `preguntas` | Preguntas alineadas a un tema y un nivel |
| `opciones` | Opciones de cada pregunta, una marcada como correcta |
| `premios` | Insignia con imagen y puntos por cada tema‑nivel |
| `jugador_premios` | Premios ganados por cada jugador |
| `partidas` | Cada ronda jugada: aciertos, puntaje, %, inicio, fin y duración |
| `respuestas` | Cada respuesta con su tiempo en milisegundos |
| `qr_sets` / `qr_set_preguntas` | Retos QR y sus preguntas |
| `calificaciones` | Valoración del tema o de la aplicación y temas sugeridos |
| `noticias` / `contactos` | Contenido y mensajes de la página pública |

Todas las tablas usan **InnoDB** con llaves foráneas para mantener la integridad referencial, y se usa **borrado lógico** (`activo`) en lugar de eliminar registros importantes. El diagrama entidad‑relación y el diccionario de datos completo están en la [documentación](docs/DOCUMENTACION.md#8-base-de-datos).

---

<a id="evidencias"></a>

## 6. 🖼️ Evidencias del funcionamiento

### 6.1 Página pública y registro

[![Página de inicio](docs/capturas/01-inicio.png)](docs/capturas/01-inicio.png)
*Figura 1. Página pública con la información del software y los temas disponibles.*

[![Importancia y noticias](docs/capturas/02-importancia-noticias.png)](docs/capturas/02-importancia-noticias.png)
*Figura 2. Importancia de las trivias en las capacitaciones.*

[![Contacto](docs/capturas/03-contacto.png)](docs/capturas/03-contacto.png)
*Figura 3. Formulario de contacto.*

[![Registro de jugador](docs/capturas/04-registro-jugador.png)](docs/capturas/04-registro-jugador.png)
*Figura 4. Registro público del jugador con elección de avatar.*

### 6.2 Experiencia del jugador

[![Panel del jugador](docs/capturas/05-panel-jugador.png)](docs/capturas/05-panel-jugador.png)
*Figura 5. Panel del jugador con puntos y barras de avance en % por tema y nivel.*

[![Niveles bloqueados](docs/capturas/06-niveles-bloqueados.png)](docs/capturas/06-niveles-bloqueados.png)
*Figura 6. Los niveles Novato y Experto permanecen bloqueados hasta aprobar el anterior.*

[![Pregunta de opción múltiple](docs/capturas/07-pregunta-opcion-multiple.png)](docs/capturas/07-pregunta-opcion-multiple.png)
*Figura 7. Pregunta de opción múltiple con temporizador.*

[![Pregunta verdadero o falso](docs/capturas/08-pregunta-verdadero-falso.png)](docs/capturas/08-pregunta-verdadero-falso.png)
*Figura 8. Pregunta de verdadero o falso con su corrección y explicación.*

[![Resultado 5 de 5](docs/capturas/09-resultado-5de5.png)](docs/capturas/09-resultado-5de5.png)
*Figura 9. Resultado 5/5: trofeo animado, insignia ganada y siguiente nivel desbloqueado.*

[![Resultado bajo](docs/capturas/10-resultado-bajo.png)](docs/capturas/10-resultado-bajo.png)
*Figura 10. Con pocos aciertos se muestra una imagen animada diferente.*

[![Ranking](docs/capturas/11-ranking.png)](docs/capturas/11-ranking.png)
*Figura 11. Ranking global, avance de otros jugadores y posición en los temas en común.*

[![Vitrina de premios](docs/capturas/12-vitrina-premios.png)](docs/capturas/12-vitrina-premios.png)
*Figura 12. Vitrina de premios del jugador.*

[![Perfil y avatar](docs/capturas/13-perfil-avatar.png)](docs/capturas/13-perfil-avatar.png)
*Figura 13. Avatares propios: crear, modificar y activar o desactivar sin borrarlos.*

[![Calificar](docs/capturas/14-calificar.png)](docs/capturas/14-calificar.png)
*Figura 14. Calificación del tema o la aplicación y sugerencia de un tema nuevo.*

### 6.3 Acceso por código QR

[![Reto QR generado](docs/capturas/25-qr-generado.png)](docs/capturas/25-qr-generado.png)
*Figura 15. Reto QR generado desde el panel administrativo.*

[![QR desde el celular](docs/capturas/15-qr-celular.png)](docs/capturas/15-qr-celular.png)
*Figura 16. Reto abierto desde el celular después de escanear el código.*

### 6.4 Panel administrativo

[![Login con errores](docs/capturas/16-login-errores.png)](docs/capturas/16-login-errores.png)
*Figura 17. Control de errores del login: credenciales incorrectas e intentos restantes.*

[![Dashboard](docs/capturas/17-dashboard.png)](docs/capturas/17-dashboard.png)
*Figura 18. Dashboard con indicadores y gráficas.*

[![Usuarios](docs/capturas/18-usuarios-datatable.png)](docs/capturas/18-usuarios-datatable.png)
*Figura 19. Módulo de Registro de Usuarios con jQuery DataTables.*

[![Cédula bloqueada](docs/capturas/19-usuario-cedula-bloqueada.png)](docs/capturas/19-usuario-cedula-bloqueada.png)
*Figura 20. Al modificar un usuario la cédula no se puede editar.*

[![Temas](docs/capturas/20-temas.png)](docs/capturas/20-temas.png)
*Figura 21. CRUD de temas.*

[![Preguntas filtradas](docs/capturas/21-preguntas-filtradas.png)](docs/capturas/21-preguntas-filtradas.png)
*Figura 22. Preguntas alineadas y filtradas por tema y nivel.*

[![Formulario de pregunta](docs/capturas/22-formulario-pregunta.png)](docs/capturas/22-formulario-pregunta.png)
*Figura 23. Formulario de pregunta con tipo y opción correcta.*

[![Premios](docs/capturas/23-premios.png)](docs/capturas/23-premios.png)
*Figura 24. Premios con imagen, nivel y puntos de bonificación.*

[![Avatares](docs/capturas/24-avatares-activo.png)](docs/capturas/24-avatares-activo.png)
*Figura 25. CRUD de avatares con el campo Activo.*

### 6.5 Reportes y control de errores

[![Reportes](docs/capturas/26-reportes.png)](docs/capturas/26-reportes.png)
*Figura 26. Reportes: totales, promedio, categoría popular, distribución por nivel y tiempos entre niveles.*

[![Excel](docs/capturas/27-excel.png)](docs/capturas/27-excel.png)
*Figura 27. Reporte descargado en Excel, hoja «Avance por jugador».*

[![Calificaciones](docs/capturas/28-calificaciones.png)](docs/capturas/28-calificaciones.png)
*Figura 28. Calificaciones de los jugadores y temas sugeridos.*

[![Error en desarrollo](docs/capturas/29-error-desarrollo.png)](docs/capturas/29-error-desarrollo.png)
*Figura 29. En modo desarrollo se muestra el error con su archivo, línea, código y traza.*

### 6.6 Código

[![Singleton](docs/capturas/30-codigo-singleton.png)](docs/capturas/30-codigo-singleton.png)
*Figura 30. Conexión a la base de datos con el patrón Singleton.*

[![Interfaz](docs/capturas/31-codigo-interfaz.png)](docs/capturas/31-codigo-interfaz.png)
*Figura 31. Interfaz CrudInterface y su implementación en la clase Modelo.*

[![Validador](docs/capturas/32-codigo-validador.png)](docs/capturas/32-codigo-validador.png)
*Figura 32. Clase Validador para sanitizar y validar datos.*

[![Estructura MVC](docs/capturas/33-estructura-mvc.png)](docs/capturas/33-estructura-mvc.png)
*Figura 33. Estructura de carpetas del proyecto con arquitectura MVC.*

---

<a id="organizacion"></a>

## 7. 🧩 Organización del código

El proyecto sigue el patrón **MVC** con un **Front Controller**: todas las peticiones entran por `public/index.php`, el enrutador busca la ruta en `routes/web.php`, el controlador valida los datos, usa los modelos y muestra una vista.

| Archivo o componente | Responsabilidad |
|---|---|
| `public/index.php` | Front Controller: punto de entrada único del sistema |
| `routes/web.php` | Tabla de rutas (`index.php?r=modulo/accion`) |
| `app/Core/Conexion.php` | Conexión PDO con patrón **Singleton** |
| `app/Core/Validador.php` | Sanitización y validación de datos e imágenes |
| `app/Core/ManejadorErrores.php` | Control de errores, página de detalle y bitácora |
| `app/Interfaces/` | `CrudInterface` (modelos) y `ExportadorInterface` (Excel/CSV) |
| `app/Models/` | Clase abstracta `Modelo` y modelos de cada tabla; `Partida` contiene las reglas del juego y `Reporte` las estadísticas |
| `app/Controllers/` | Controladores públicos, del jugador y del panel (`Admin/`) |
| `app/Views/` | Plantillas por módulo y layouts público, jugador y admin |
| `app/Core/ExportadorXlsx.php` | Genera el reporte `.xlsx` sin librerías externas |
| `public/assets/` | CSS propio, JavaScript del juego, imágenes animadas y librerías locales |
| `database/trivias_db.sql` | Script de creación y backup de la base de datos |
| `docs/` | Documentación UML y capturas |

---

<a id="autores"></a>

## 8. 🎓 Autores

**Dereck Moreno**
**Marcos Navarro**

Universidad Tecnológica de Panamá – Desarrollo Web – II Semestre 2026
