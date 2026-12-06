# 🎮 Sistema de Trivias – TriviaLab

**Universidad Tecnológica de Panamá** – Facultad de Ingeniería de Sistemas Computacionales
**Curso:** Desarrollo Web – Grupo 1S3122 – II Semestre 2026
**Autores:** Dereck Moreno, Marcos Navarro, Alcibiades Chanis y Eloy Samaniego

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
| 🎬 Video explicativo | [https://www.youtube.com/watch?v=qHpwnr4CFY0](https://www.youtube.com/watch?v=qHpwnr4CFY0) |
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

Cada captura muestra una parte del sistema funcionando, explica qué se ve y qué requisito de la rúbrica cumple.

### 6.1 Página pública y registro

#### Figura 1. Página pública con la información del software y los temas disponibles.

Es la primera pantalla que ve cualquier visitante, sin iniciar sesión. Presenta qué es TriviaLab, una pregunta de ejemplo y cifras reales tomadas de la base de datos (jugadores, partidas, preguntas e insignias ganadas). Más abajo se describen las funciones del software y los temas disponibles.

> ✅ **Requisito 17: página pública con información del software.**

[![Página pública con la información del software y los temas disponibles.](capturas/01-inicio.png)](capturas/01-inicio.png)

#### Figura 2. Importancia de las trivias en las capacitaciones.

Sección que explica por qué un sistema de trivias sirve para capacitar: aprendizaje activo, retroalimentación inmediata, motivación, medición del avance, sesiones cortas y sana competencia. Debajo aparecen las noticias, que el administrador publica desde el panel.

> ✅ **Requisito 17: importancia de tener un sistema de trivias para capacitaciones y noticias sobre este tipo de aplicación.**

[![Importancia de las trivias en las capacitaciones.](capturas/02-importancia-noticias.png)](capturas/02-importancia-noticias.png)

#### Figura 3. Formulario de contacto.

Muestra los datos de contacto y un formulario. El mensaje se valida (nombre, correo válido, asunto y mensaje con largo mínimo), se guarda en la tabla `contactos` y el administrador lo lee en *Panel → Mensajes*.

> ✅ **Requisito 17: contactos en la página pública.**

[![Formulario de contacto.](capturas/03-contacto.png)](capturas/03-contacto.png)

#### Figura 4. Registro público del jugador con elección de avatar.

Cualquier persona crea su cuenta de jugador con nombre, alias, correo y contraseña segura, y elige un avatar del catálogo. Si un dato no es válido o el alias o el correo ya existen, el formulario muestra el error bajo el campo. Al registrarse entra directo a su panel.

> ✅ **Requisito 19: página pública donde los usuarios se registran para jugar.**

[![Registro público del jugador con elección de avatar.](capturas/04-registro-jugador.png)](capturas/04-registro-jugador.png)

### 6.2 Experiencia del jugador

#### Figura 5. Panel del jugador con puntos y barras de avance en % por tema y nivel.

Arriba se ven el avatar, los puntos acumulados, la posición en el ranking y las insignias. Cada tema tiene una barra con el % de avance (niveles aprobados de 3) y etiquetas del estado de cada nivel: aprobado ✔, disponible ▶ o bloqueado 🔒. Abajo están las últimas partidas con aciertos y resultado.

> ✅ **Requisito 8: el jugador ve sus puntos y una barra de alcance en % con respecto al tema y al nivel.**

[![Panel del jugador con puntos y barras de avance en % por tema y nivel.](capturas/05-panel-jugador.png)](capturas/05-panel-jugador.png)

#### Figura 6. Los niveles Novato y Experto permanecen bloqueados hasta aprobar el anterior.

Al entrar a un tema se muestran sus niveles. Solo el primero está disponible; los demás tienen candado y el botón Jugar no aparece. Los niveles se van mostrando conforme avanza: el que está más adelante aparece como «???». El bloqueo también se verifica en el servidor, por lo que no se puede saltar ni escribiendo la dirección a mano.

> ✅ **Requisito 4: el jugador no pasa a un nivel avanzado sin pasar el básico. Requisito 19: los niveles se muestran conforme avanza.**

[![Los niveles Novato y Experto permanecen bloqueados hasta aprobar el anterior.](capturas/06-niveles-bloqueados.png)](capturas/06-niveles-bloqueados.png)

#### Figura 7. Pregunta de opción múltiple con temporizador.

Cada partida tiene 5 preguntas al azar del tema y nivel elegidos. Arriba están el tema, el nivel, el contador de preguntas, los puntos y un reloj circular con la cuenta regresiva. Las opciones aparecen en orden aleatorio y el navegador nunca recibe cuál es la correcta.

> ✅ **Requisito 6: pregunta de escoger la mejor respuesta. Requisito 9: preguntas alineadas al tema y al nivel.**

[![Pregunta de opción múltiple con temporizador.](capturas/07-pregunta-opcion-multiple.png)](capturas/07-pregunta-opcion-multiple.png)

#### Figura 8. Pregunta de verdadero o falso con su corrección y explicación.

Las preguntas de verdadero o falso se muestran con dos botones grandes. Al responder, el servidor corrige: la opción correcta se pinta en verde (o la elegida en rojo si falló), suena un efecto y se muestra la explicación. Responder rápido da puntos extra.

> ✅ **Requisito 6: el tipo de pregunta puede variar (opción múltiple o verdadero/falso).**

[![Pregunta de verdadero o falso con su corrección y explicación.](capturas/08-pregunta-verdadero-falso.png)](capturas/08-pregunta-verdadero-falso.png)

#### Figura 9. Resultado 5/5: trofeo animado, insignia ganada y siguiente nivel desbloqueado.

Al terminar se muestra una imagen animada según los aciertos; con 5/5 es un trofeo con confeti y sonido de victoria. Como el jugador aprobó, gana la insignia del nivel con sus puntos de bonificación y se desbloquea el siguiente. A la derecha está el repaso de cada respuesta con su tiempo.

> ✅ **Requisito 16: imagen con movimiento distinta según las preguntas contestadas. Requisito 5: el premio corresponde al éxito del nivel y suma puntos.**

[![Resultado 5/5: trofeo animado, insignia ganada y siguiente nivel desbloqueado.](capturas/09-resultado-5de5.png)](capturas/09-resultado-5de5.png)

#### Figura 10. Con pocos aciertos se muestra una imagen animada diferente.

Con 0/5 aparece una nube con lluvia y un arcoíris animado y el mensaje «¡No te rindas!». Hay una imagen distinta para cada resultado: 5/5 trofeo, 4/5 medalla, 3/5 cohete, 2/5 bombilla, 1/5 tortuga y 0/5 nube. Como no alcanzó el % mínimo, se le indica cuánto necesita para aprobar.

> ✅ **Requisito 16: si es 5/5 una imagen, si es 4/5 otra, y así sucesivamente.**

[![Con pocos aciertos se muestra una imagen animada diferente.](capturas/10-resultado-bajo.png)](capturas/10-resultado-bajo.png)

#### Figura 11. Ranking global, avance de otros jugadores y posición en los temas en común.

A la izquierda, el ranking global por puntos con podio. A la derecha, una tabla por tema con el avance de cada jugador; el jugador resaltado es quien inició sesión, con su posición («#1 de 4»). Los temas que también jugó aparecen marcados como «Tema en común».

> ✅ **Requisito 8: el jugador puede ver el avance de otros jugadores y su posición frente a temas comunes.**

[![Ranking global, avance de otros jugadores y posición en los temas en común.](capturas/11-ranking.png)](capturas/11-ranking.png)

#### Figura 12. Vitrina de premios del jugador.

Muestra todas las insignias del sistema, una por tema y nivel. Las ganadas aparecen a color con la fecha en que se obtuvieron; las pendientes, en gris como bloqueadas. Sirve como motivación para completar la colección.

> ✅ **Requisito 5: los premios incluyen una imagen y sirven como motor de motivación.**

[![Vitrina de premios del jugador.](capturas/12-vitrina-premios.png)](capturas/12-vitrina-premios.png)

#### Figura 13. Avatares propios: crear, modificar y activar o desactivar sin borrarlos.

El jugador elige un avatar del catálogo o sube su propia imagen. En «Mis avatares personalizados» puede modificarlos (lápiz) y desactivarlos o activarlos (ojo). Un avatar inactivo deja de usarse pero no se borra de la base de datos.

> ✅ **Requisito 7: módulo para agregar una imagen, modificarla y un campo «Activo» que desactiva su uso sin borrarla.**

[![Avatares propios: crear, modificar y activar o desactivar sin borrarlos.](capturas/13-perfil-avatar.png)](capturas/13-perfil-avatar.png)

#### Figura 14. Calificación del tema o la aplicación y sugerencia de un tema nuevo.

El jugador elige qué calificar (la aplicación o un tema) y qué tanto le gustó jugar: medio, regular, mucho o bastante. Puede escribir su opinión del tema y sugerir un tema nuevo en el cuadro de texto. Las respuestas llegan al panel en *Calificaciones*.

> ✅ **Requisito 18: evaluar el tema y la aplicación, y proponer otro tema en un cuadro de texto.**

[![Calificación del tema o la aplicación y sugerencia de un tema nuevo.](capturas/14-calificar.png)](capturas/14-calificar.png)

### 6.3 Acceso por código QR

#### Figura 15. Reto QR generado desde el panel administrativo.

El administrador crea un reto eligiendo tema, nivel y las preguntas del set. El sistema genera un código único y su QR, que se puede descargar en PNG o imprimir. Al lado se ven el enlace del reto y la lista de preguntas incluidas.

> ✅ **Requisito 10: con el QR se accede a un set de preguntas.**

[![Reto QR generado desde el panel administrativo.](capturas/25-qr-generado.png)](capturas/25-qr-generado.png)

#### Figura 16. Reto abierto desde el celular después de escanear el código.

Al escanear el QR con el celular se abre el reto. Si no hay sesión, el sistema pide iniciar sesión y luego vuelve solo al reto. Se muestran el tema, el nivel y la cantidad de preguntas; si el nivel del reto está bloqueado para ese jugador, se le avisa.

> ✅ **Requisito 10: acceso por QR. Requisito 19: el jugador puede entrar a jugar por QR.**

[![Reto abierto desde el celular después de escanear el código.](capturas/15-qr-celular.png)](capturas/15-qr-celular.png)

### 6.4 Panel administrativo

#### Figura 17. Control de errores del login: credenciales incorrectas e intentos restantes.

El login del panel valida los campos y muestra mensajes claros bajo cada uno. Con una contraseña incorrecta indica cuántos intentos quedan; a los 5 intentos fallidos bloquea el acceso por 5 minutos. También avisa si el usuario está desactivado. El registro de usuarios no aparece en esta pantalla.

> ✅ **Requisito 1: login con control de errores.**

[![Control de errores del login: credenciales incorrectas e intentos restantes.](capturas/16-login-errores.png)](capturas/16-login-errores.png)

#### Figura 18. Dashboard con indicadores y gráficas.

Al entrar al panel se ven los indicadores principales (total de jugadores, total de partidas, promedio de puntuación y categoría popular), una gráfica de en qué nivel está cada jugador, las partidas por tema y las últimas partidas jugadas. El menú lateral da acceso a todos los módulos.

> ✅ **Requisito 15: resumen de totales y de la categoría popular.**

[![Dashboard con indicadores y gráficas.](capturas/17-dashboard.png)](capturas/17-dashboard.png)

#### Figura 19. Módulo de Registro de Usuarios con jQuery DataTables.

Listado de los usuarios administrativos y operativos con cédula, nombre, correo, rol, estado y último acceso. La tabla usa jQuery DataTables: buscador, orden por columna y paginación. Desde aquí se registran usuarios nuevos y se consultan, modifican o desactivan.

> ✅ **Requisitos 1 y 2: módulo de usuarios con agregar, modificar y consultar, ubicado en la sección de Usuarios y no en el login, con jQuery DataTable.**

[![Módulo de Registro de Usuarios con jQuery DataTables.](capturas/18-usuarios-datatable.png)](capturas/18-usuarios-datatable.png)

#### Figura 20. Al modificar un usuario la cédula no se puede editar.

En el formulario de modificar, la cédula aparece bloqueada con el aviso «La cédula no se puede editar». Además, si alguien altera el formulario para enviar otra cédula, el servidor rechaza el cambio y el modelo descarta ese campo.

> ✅ **Requisito 1: no se puede editar la cédula.**

[![Al modificar un usuario la cédula no se puede editar.](capturas/19-usuario-cedula-bloqueada.png)](capturas/19-usuario-cedula-bloqueada.png)

#### Figura 21. CRUD de temas.

Lista de temas (PHP, JavaScript, Laravel) con su descripción, la cantidad de preguntas y partidas y su estado. Se pueden crear temas nuevos, editarlos, desactivarlos o eliminarlos, y agregarles preguntas directamente. Los temas ya no se cargan solo desde la base de datos: tienen su propio módulo.

> ✅ **Requisito 3: módulo para crear temas y las preguntas relacionadas.**

[![CRUD de temas.](capturas/20-temas.png)](capturas/20-temas.png)

#### Figura 22. Preguntas alineadas y filtradas por tema y nivel.

El listado de preguntas se filtra por tema y por nivel; aquí se ven las de PHP nivel Novato. Cada pregunta indica su tipo, puntos, tiempo límite y estado, y se puede editar, activar o desactivar y eliminar.

> ✅ **Requisito 3: preguntas relacionadas a los temas. Requisito 9: preguntas alineadas al nivel de conocimiento y al tema.**

[![Preguntas alineadas y filtradas por tema y nivel.](capturas/21-preguntas-filtradas.png)](capturas/21-preguntas-filtradas.png)

#### Figura 23. Formulario de pregunta con tipo y opción correcta.

Al crear o editar una pregunta se eligen el tema, el nivel y el tipo. En opción múltiple se escriben de 2 a 6 opciones y se marca la correcta; en verdadero o falso solo se indica si la afirmación es verdadera o falsa. También se define la explicación, los puntos y el tiempo límite.

> ✅ **Requisito 6: tipos de pregunta variables.**

[![Formulario de pregunta con tipo y opción correcta.](capturas/22-formulario-pregunta.png)](capturas/22-formulario-pregunta.png)

#### Figura 24. Premios con imagen, nivel y puntos de bonificación.

Cada premio pertenece a un tema y a un nivel, tiene su imagen y los puntos extra que suma al obtenerlo. Se otorga automáticamente la primera vez que el jugador aprueba ese nivel; la tarjeta indica cuántas veces se ha otorgado.

> ✅ **Requisito 5: módulo de premios con imagen, correspondiente al éxito de un nivel y con puntos.**

[![Premios con imagen, nivel y puntos de bonificación.](capturas/23-premios.png)](capturas/23-premios.png)

#### Figura 25. CRUD de avatares con el campo Activo.

Catálogo de avatares con su imagen, origen (catálogo o subido por un jugador), cuántos jugadores lo usan y su estado. El botón del ojo activa o desactiva cada avatar; uno inactivo no se puede elegir, pero sigue guardado en la base de datos.

> ✅ **Requisito 7: CRUD de avatar con campo «Activo» para desactivarlo sin borrarlo.**

[![CRUD de avatares con el campo Activo.](capturas/24-avatares-activo.png)](capturas/24-avatares-activo.png)

### 6.5 Reportes y control de errores

#### Figura 26. Reportes: totales, promedio, categoría popular, distribución por nivel y tiempos entre niveles.

Arriba: total de jugadores, total de partidas, promedio de puntuación, categoría popular y tiempo promedio de respuesta. Las gráficas muestran la distribución de jugadores por nivel (en los datos de ejemplo: 3 principiantes, 1 novato y 1 experto) y la popularidad de cada tema. La tabla detalla, por jugador y tema, el nivel actual, el % de avance, el tiempo promedio que tarda en responder y el tiempo entre un nivel y otro.

> ✅ **Requisito 15: reporte de jugadores con temas, % de avance, tiempos, totales, categoría popular y distribución por nivel.**

[![Reportes: totales, promedio, categoría popular, distribución por nivel y tiempos entre niveles.](capturas/26-reportes.png)](capturas/26-reportes.png)

#### Figura 27. Reporte descargado en Excel, hoja «Avance por jugador».

El botón «Descargar reporte en Excel» genera un archivo `.xlsx` con cuatro hojas: Resumen, Avance por jugador, Tiempos entre niveles y Jugadores. Aquí se ve la hoja de avance con el nivel actual, el % por tema, los puntos y los tiempos de cada jugador.

> ✅ **Requisito 15: un reporte en Excel de los jugadores y su avance.**

[![Reporte descargado en Excel, hoja «Avance por jugador».](capturas/27-excel.png)](capturas/27-excel.png)

#### Figura 28. Calificaciones de los jugadores y temas sugeridos.

Resume cuántas veces se calificó cada tema y la aplicación con cada valoración, y lista los temas nuevos que sugieren los jugadores. Abajo está el detalle de cada calificación con su comentario.

> ✅ **Requisito 18: resultados de la evaluación de temas y de la aplicación.**

[![Calificaciones de los jugadores y temas sugeridos.](capturas/28-calificaciones.png)](capturas/28-calificaciones.png)

#### Figura 29. En modo desarrollo se muestra el error con su archivo, línea, código y traza.

Como el sistema está en fase de desarrollo, cualquier error se muestra completo: tipo, mensaje, archivo, línea, el fragmento de código resaltado y la traza. Aquí se provocó a propósito un error de SQL desde *Bitácora de errores*. Todos los errores además quedan registrados en `storage/logs/errores.log`.

> ✅ **Requisito 12: control de errores que permite ver todos los errores en la fase de desarrollo.**

[![En modo desarrollo se muestra el error con su archivo, línea, código y traza.](capturas/29-error-desarrollo.png)](capturas/29-error-desarrollo.png)

### 6.6 Código

#### Figura 30. Conexión a la base de datos con el patrón Singleton.

La clase `Conexion` tiene el constructor privado, guarda su única instancia en la propiedad estática `$instancia` y la entrega con `obtenerInstancia()`, que la crea solo la primera vez. También bloquea la clonación y la deserialización. Todos los modelos usan esta misma conexión PDO.

> ✅ **Requisito 11: la conexión se realiza mediante una clase con patrón Singleton.**

[![Conexión a la base de datos con el patrón Singleton.](capturas/30-codigo-singleton.png)](capturas/30-codigo-singleton.png)

#### Figura 31. Interfaz CrudInterface y su implementación en la clase Modelo.

`CrudInterface` define los métodos listar, obtener, crear, actualizar y eliminar. La clase abstracta `Modelo` la implementa con sentencias preparadas y todos los modelos heredan de ella. El proyecto tiene una segunda interfaz, `ExportadorInterface`, que implementan los exportadores a Excel y CSV.

> ✅ **Requisito 14: uso de una interfaz en el proyecto.**

[![Interfaz CrudInterface y su implementación en la clase Modelo.](capturas/31-codigo-interfaz.png)](capturas/31-codigo-interfaz.png)

#### Figura 32. Clase Validador para sanitizar y validar datos.

`Validador` limpia los datos de entrada según su tipo (quita etiquetas HTML y caracteres de control, normaliza correos y cédulas) y los valida con reglas como `requerido`, `correo`, `cedula`, `password`, `unico` o `existe`, devolviendo un mensaje por cada campo con error. También valida las imágenes subidas.

> ✅ **Requisito 13: clase para sanitizar y validar datos.**

[![Clase Validador para sanitizar y validar datos.](capturas/32-codigo-validador.png)](capturas/32-codigo-validador.png)

#### Figura 33. Estructura de carpetas del proyecto con arquitectura MVC.

El código se organiza en Modelos (`app/Models`, clases que integran las operaciones sobre las tablas), Vistas (`app/Views`) y Controladores (`app/Controllers`). El núcleo (`app/Core`) contiene la conexión, el enrutador, el validador y el manejador de errores, y `public/` es la única carpeta accesible desde el navegador.

> ✅ **Rúbrica: MVC con una estructura ordenada de modelos, conexiones y clases que integran las operaciones en las tablas.**

[![Estructura de carpetas del proyecto con arquitectura MVC.](capturas/33-estructura-mvc.png)](capturas/33-estructura-mvc.png)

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

- **Dereck Moreno**
- **Marcos Navarro**
- **Alcibiades Chanis**
- **Eloy Samaniego**

Universidad Tecnológica de Panamá – Desarrollo Web – II Semestre 2026
