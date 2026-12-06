# Sistema de Trivias «TriviaLab» — Documentación del Sistema

**Universidad Tecnológica de Panamá** · Facultad de Ingeniería en Sistemas Computacionales · Departamento de Ingeniería de Software
**Asignatura:** Desarrollo Web (código 1269) · **Grupo:** 1S3122 · **Período:** II Semestre 2026
**Autores:** Dereck Moreno · Marcos Navarro · Alcibiades Chanis · Eloy Samaniego

| Recurso | Enlace |
|---|---|
| Repositorio del proyecto | https://github.com/dereckm04/sistema-trivias |
| Backup de la base de datos | https://github.com/dereckm04/sistema-trivias/blob/main/database/trivias_db.sql |
| Video explicativo | `https://youtu.be/ID_DEL_VIDEO` _(pendiente)_ |

---

## 1. Introducción

TriviaLab es una aplicación web para **capacitar mediante trivias**. Los jugadores se registran en una página pública, eligen un tema (PHP, JavaScript, Laravel u otros que se agreguen) y avanzan por tres **niveles de conocimiento** — *Principiante → Novato → Experto* — respondiendo rondas de preguntas de opción múltiple o verdadero/falso contra reloj. Cada nivel aprobado otorga una **insignia** con puntos de bonificación. Los usuarios administrativos y operativos alimentan el contenido (temas, preguntas, premios, avatares, retos QR, noticias) y consultan **reportes de avance** exportables a Excel.

### 1.1 Alcance

| Incluye | No incluye |
|---|---|
| Página pública informativa, registro e inicio de sesión de jugadores | Pagos o suscripciones |
| Juego por tema y nivel con temporizador, sonido y animaciones | Aplicación móvil nativa (la web es responsiva) |
| Premios, ranking, avatares, calificaciones | Envío de correos electrónicos |
| Panel administrativo con CRUDs, retos QR y reportes Excel | Multi-idioma |

### 1.2 Tecnologías

| Capa | Tecnología |
|---|---|
| Servidor | PHP 8.1+ (sin framework), Apache (XAMPP) |
| Base de datos | MySQL 8 / MariaDB 10.4+ con PDO |
| Interfaz | HTML5, CSS3 propio (`public/assets/css/app.css`), Bootstrap 5.3, Bootstrap Icons |
| Scripts | JavaScript, jQuery 3.7, jQuery DataTables 2, Chart.js 4, qrcodejs, canvas-confetti, Web Audio API |
| Arquitectura | MVC + Front Controller, Singleton, Interfaces, Validador |

---

## 2. Requisitos de instalación del sistema

### 2.1 Requisitos de hardware

| Componente | Servidor (mínimo) | Servidor (recomendado) | Cliente (jugador) |
|---|---|---|---|
| Procesador | 2 núcleos 1.6 GHz | 4 núcleos 2.4 GHz | Cualquier equipo o teléfono de los últimos 5 años |
| Memoria RAM | 2 GB | 4 GB o más | 2 GB |
| Almacenamiento | 500 MB libres | 2 GB libres (imágenes subidas) | — |
| Red | LAN o Internet | Conexión estable de 10 Mbps | Wi-Fi o datos móviles |
| Otros | — | — | Cámara (opcional) para escanear el QR, bocinas para el sonido |

### 2.2 Requisitos de software

| Software | Versión | Uso |
|---|---|---|
| Sistema operativo | Windows 10/11, macOS 12+ o Linux | Servidor de desarrollo |
| XAMPP (Apache + MySQL/MariaDB + PHP) | 8.1 o superior | Servidor web y base de datos |
| Extensiones PHP | `pdo_mysql`, `mbstring`, `fileinfo`, `zip` | Conexión, textos, imágenes y exportación a Excel (sin `zip` se exporta CSV) |
| Navegador | Chrome, Edge, Firefox o Safari actualizados | Cliente |
| Git (opcional) | 2.x | Clonar el repositorio |

### 2.3 Pasos generales para la instalación

1. Instalar **XAMPP** y arrancar **Apache** y **MySQL** desde el panel de control.
2. Copiar la carpeta `sistema-trivias` dentro de `C:\xampp\htdocs\` (o clonar el repositorio ahí).
3. Abrir `http://localhost/phpmyadmin` → pestaña **Importar** → elegir `database/trivias_db.sql` → **Continuar**. Se crea la base `trivias_db` con datos de ejemplo.
4. Revisar `config/config.php`: por defecto usa `root` sin contraseña en `127.0.0.1:3306` (configuración estándar de XAMPP).
5. En `C:\xampp\php\php.ini` verificar que la línea `extension=zip` no tenga `;` al inicio (para exportar `.xlsx`) y reiniciar Apache.
6. Abrir `http://localhost/sistema-trivias/public/`.
7. Ingresar al panel en `http://localhost/sistema-trivias/public/index.php?r=admin/login` con **admin@trivias.com / Admin123\***.
8. Jugar con el jugador de prueba **ana / Jugador123\*** o crear una cuenta nueva.

| Usuario de prueba | Correo / alias | Contraseña | Rol |
|---|---|---|---|
| Administrador General | admin@trivias.com | Admin123* | Administrativo |
| Operador de Contenido | operador@trivias.com | Operador123* | Operativo |
| Ana, Luis, María, Carlos, Sofía | ana, luis, maria, carlos, sofia | Jugador123* | Jugadores |

---

## 3. Requisitos funcionales

| ID | Requisito | Módulo / archivo principal |
|---|---|---|
| RF-01 | Login administrativo con control de errores (campos vacíos, formato, credenciales, usuario inactivo, bloqueo tras 5 intentos). | `Admin/AuthController` |
| RF-02 | Módulo de Registro de Usuarios: agregar, modificar y consultar usuarios administrativos y operativos (correo, nombre, cédula, rol). El registro está en la sección Usuarios, no en el login. La cédula **no se puede editar**. Listado con **jQuery DataTables**. | `Admin/UsuariosController`, `Models/Usuario` |
| RF-03 | CRUD de temas (PHP, JavaScript, Laravel…) y CRUD de preguntas relacionadas a cada tema. | `TemasController`, `PreguntasController` |
| RF-04 | CRUD de niveles de conocimiento (Principiante, Novato, Experto) con orden y % mínimo. El jugador no puede jugar un nivel sin aprobar el anterior. | `NivelesController`, `Partida::estaDesbloqueado()` |
| RF-05 | Módulo de premios con imagen, asociado al éxito de un nivel, que suma puntos de bonificación. | `PremiosController`, `Partida::finalizar()` |
| RF-06 | Preguntas de tipo *escoger la mejor respuesta* o *verdadero/falso*. | `PreguntasController`, `juego.js` |
| RF-07 | Avatar por jugador: elegir del catálogo, crear uno propio, modificarlo y activarlo/desactivarlo sin borrarlo. CRUD de avatares en el panel. | `PerfilController`, `AvataresController` |
| RF-08 | El jugador ve sus puntos, barras de avance en % por tema y nivel, el avance de otros jugadores y su posición en temas comunes. | `JuegoController::panel/ranking` |
| RF-09 | Preguntas alineadas al tema y al nivel de conocimiento. | tabla `preguntas` (tema_id, nivel_id) |
| RF-10 | Acceso a un set de preguntas mediante código QR. | `Admin/QrController`, `JuegoController::qr` |
| RF-11 | Conexión mediante una clase con patrón Singleton. | `Core/Conexion` |
| RF-12 | Control de errores que en desarrollo muestra todos los errores. | `Core/ManejadorErrores` |
| RF-13 | Clase para sanitizar y validar datos. | `Core/Validador` |
| RF-14 | Uso de interfaces. | `Interfaces/CrudInterface`, `Interfaces/ExportadorInterface` |
| RF-15 | Reporte de jugadores: temas, % de avance por tema-nivel, tiempo de respuesta, tiempo entre niveles, total de jugadores, total de partidas, promedio de puntuación, categoría popular y distribución por nivel. Exportación a Excel. | `ReportesController`, `Models/Reporte`, `ExportadorXlsx` |
| RF-16 | Imagen animada distinta según los aciertos (5/5, 4/5, 3/5, 2/5, 1/5, 0/5) y sonido. | `JuegoController::escena()`, `assets/img/resultado_*.svg`, `sonidos.js` |
| RF-17 | Página pública con información del software, contactos, noticias e importancia de las trivias para capacitación. | `InicioController`, `NoticiasController` |
| RF-18 | Calificación del tema o la aplicación (medio, regular, mucho, bastante) con comentario y sugerencia de nuevo tema. | `PerfilController::calificar` |
| RF-19 | Página pública de registro; el jugador entra, elige tema y los niveles se muestran conforme avanza, o entra por QR. | `JugadorAuthController`, `jugador/tema.php` |

---

## 4. Requisitos no funcionales

| ID | Categoría | Requisito | Cómo se cumple |
|---|---|---|---|
| RNF-01 | **Disponibilidad** | El sistema debe estar disponible 99 % del horario de capacitación (lunes a sábado, 7:00–22:00). | Arquitectura sin dependencias externas: todas las librerías están en `public/assets/vendor`, por lo que funciona sin Internet en la red local. Backup diario del archivo SQL. |
| RNF-02 | **Disponibilidad** | Ante la caída de la base de datos, el sistema muestra un mensaje claro en lugar de una pantalla en blanco. | `Conexion` lanza una excepción descriptiva capturada por `ManejadorErrores`. |
| RNF-03 | **Rendimiento** | Cada página debe responder en menos de 2 s con 50 usuarios concurrentes en red local. | Consultas con índices (`idx_preg_tema_nivel`, `idx_part_jug_tema`), una sola conexión PDO por petición (Singleton). |
| RNF-04 | **Rendimiento** | La corrección de una respuesta debe mostrarse en menos de 500 ms. | Respuesta vía `fetch` (AJAX) con JSON pequeño; sin recargar la página. |
| RNF-05 | **Seguridad** | Contraseñas cifradas; protección contra inyección SQL, XSS y CSRF. | `password_hash`/`password_verify`, sentencias preparadas, `htmlspecialchars` en todas las vistas (`e()`), token CSRF en todo POST. |
| RNF-06 | **Seguridad** | Control de acceso por rol (administrativo / operativo / jugador). | `requiereUsuario(['admin'])`, `requiereJugador()`. |
| RNF-07 | **Seguridad** | La respuesta correcta nunca se envía al navegador antes de responder. | `apiPreguntas` no incluye `es_correcta`; se valida en el servidor. |
| RNF-08 | **Usabilidad** | Interfaz responsiva, en español, con retroalimentación inmediata. | Bootstrap 5 + CSS propio, alertas flotantes, validación con mensajes por campo. |
| RNF-09 | **Mantenibilidad** | Código organizado en MVC, con nombres en español y comentarios. | Carpetas `Core`, `Models`, `Controllers`, `Views`, `Interfaces`. |
| RNF-10 | **Portabilidad** | Funcionar en Windows, macOS y Linux con XAMPP, sin Composer ni `mod_rewrite`. | Autoload propio, rutas `index.php?r=...`, URL base detectada automáticamente. |
| RNF-11 | **Accesibilidad** | Botón para silenciar sonidos y respeto a «reducir movimiento» del sistema operativo. | `#btnSonido`, `@media (prefers-reduced-motion)`. |

### 4.1 Requisitos de rendimiento

| Métrica | Objetivo |
|---|---|
| Tiempo de carga de la página pública | < 2 s en red local |
| Tiempo de respuesta de la API de juego (`jugar/api/*`) | < 500 ms |
| Usuarios concurrentes soportados (equipo recomendado) | 50 |
| Preguntas por partida | 5 (configurable en `config.php`) |
| Tamaño máximo de imagen subida | 2 MB premios, 1 MB avatares |
| Generación del reporte Excel | < 3 s con 1 000 jugadores |

### 4.2 Requisitos lógicos de la base de datos

- Motor **InnoDB** con integridad referencial (llaves foráneas con `ON DELETE CASCADE / SET NULL / RESTRICT` según el caso) y juego de caracteres `utf8mb4`.
- `usuarios.cedula`, `usuarios.correo`, `jugadores.alias`, `jugadores.correo`, `temas.nombre`, `niveles.orden` y `qr_sets.codigo` son **únicos**.
- Un premio por cada combinación **tema + nivel** (`uq_premio_tema_nivel`); un jugador recibe cada premio una sola vez (`uq_jug_premio`).
- Una pregunta se responde una sola vez por partida (`uq_resp`).
- Las respuestas guardan el **tiempo en milisegundos**; las partidas guardan inicio, fin y duración para calcular tiempos entre niveles.
- Borrado lógico mediante campos `activo` en usuarios, jugadores, avatares, temas, preguntas, premios y retos QR.

### 4.3 Restricciones de diseño

- Lenguaje PHP **sin framework** y patrón **MVC** obligatorio.
- La conexión a la base de datos **solo** se obtiene con `Conexion::obtenerInstancia()` (Singleton).
- Toda entrada del usuario pasa por la clase `Validador` antes de llegar a un modelo.
- Los modelos implementan `CrudInterface`; los exportadores implementan `ExportadorInterface`.
- Debe usarse CSS propio (no solo el de Bootstrap) y jQuery DataTables en los listados.
- Las rutas se resuelven mediante un **Front Controller** (`public/index.php`), sin reescritura de URL.

### 4.4 Atributos del sistema

| Atributo | Descripción |
|---|---|
| Fiabilidad | Transacciones en operaciones compuestas (guardar pregunta con opciones, finalizar partida y otorgar premio). |
| Escalabilidad | Agregar un tema o un nivel no requiere cambiar código: se hace desde el panel. |
| Seguridad | Ver RNF-05 a RNF-07; carpetas internas protegidas con `.htaccess` (`Require all denied`). |
| Trazabilidad | Bitácora de errores en `storage/logs/errores.log`, visible en *Admin → Bitácora de errores*. |
| Motivación (gamificación) | Puntos con bono por rapidez, insignias, ranking, imágenes animadas, sonidos y confeti. |

---

## 5. Modelado funcional

### 5.1 Diagrama de casos de uso

```mermaid
flowchart LR
  V(["👤 Visitante"])
  J(["🎮 Jugador"])
  O(["🛠 Usuario operativo"])
  A(["🔑 Usuario administrativo"])

  subgraph Sistema["Sistema de Trivias TriviaLab"]
    CU01(["CU-01 Consultar página pública"])
    CU02(["CU-02 Enviar mensaje de contacto"])
    CU03(["CU-03 Registrarse como jugador"])
    CU04(["CU-04 Iniciar sesión (jugador)"])
    CU05(["CU-05 Jugar partida por tema y nivel"])
    CU06(["CU-06 Acceder a reto por QR"])
    CU07(["CU-07 Ver puntos, avance y ranking"])
    CU08(["CU-08 Gestionar mi avatar"])
    CU09(["CU-09 Calificar tema o aplicación"])
    CU10(["CU-10 Iniciar sesión (panel)"])
    CU11(["CU-11 Gestionar temas y niveles"])
    CU12(["CU-12 Gestionar preguntas"])
    CU13(["CU-13 Gestionar premios y avatares"])
    CU14(["CU-14 Gestionar retos QR y noticias"])
    CU15(["CU-15 Consultar y exportar reportes"])
    CU16(["CU-16 Registrar / modificar / consultar usuarios"])
    CU17(["CU-17 Consultar bitácora de errores"])
  end

  V --- CU01 & CU02 & CU03
  J --- CU04 & CU05 & CU06 & CU07 & CU08 & CU09
  O --- CU10 & CU11 & CU12 & CU13 & CU14 & CU15
  A --- CU16 & CU17
  A -. "hereda de" .-> O
  J -. "hereda de" .-> V
  CU05 -. "«include» validar nivel desbloqueado" .-> CU05b(["Verificar desbloqueo"])
  CU06 -. "«include»" .-> CU05
  CU05 -. "«extend» al aprobar" .-> CU05c(["Otorgar premio"])
```

### 5.2 Descripción textual de los casos de uso principales

#### CU-05 Jugar partida por tema y nivel

| Campo | Descripción |
|---|---|
| Actor principal | Jugador |
| Precondiciones | El jugador inició sesión. El nivel elegido está desbloqueado (es el primero o aprobó el anterior). Existen preguntas activas para el tema y nivel. |
| Postcondiciones | Se registran la partida y sus respuestas con tiempos; se suman puntos; si aprueba por primera vez se otorga el premio y se desbloquea el siguiente nivel. |
| Flujo básico | 1. El jugador elige un tema en su panel. 2. El sistema muestra los niveles con su estado (aprobado, disponible, bloqueado). 3. El jugador pulsa **Jugar** en un nivel disponible. 4. El sistema verifica el desbloqueo, selecciona 5 preguntas aleatorias y crea la partida. 5. El sistema muestra una pregunta con temporizador. 6. El jugador elige una opción. 7. El sistema corrige, guarda la respuesta con su tiempo, reproduce un sonido y muestra la explicación. 8. Se repiten los pasos 5–7 hasta terminar. 9. El sistema calcula aciertos, %, puntaje y aprobación. 10. Muestra la imagen animada según los aciertos, el premio (si lo hay) y el repaso de respuestas. |
| Flujos alternos | **4a.** Nivel bloqueado → mensaje «Primero debes aprobar el nivel X» y regresa al tema. **4b.** No hay preguntas → aviso. **6a.** Se agota el tiempo → la respuesta se registra como incorrecta. **9a.** No alcanza el % mínimo → se invita a reintentar. |
| Reglas de negocio | Puntos = puntos de la pregunta + bono por rapidez (hasta 50 %). Aprobado si % ≥ `niveles.puntaje_minimo`. Cada premio se otorga una sola vez. |

#### CU-06 Acceder a reto por QR

| Campo | Descripción |
|---|---|
| Actor principal | Jugador (o visitante que luego inicia sesión) |
| Precondiciones | Un usuario creó un reto QR activo. |
| Flujo básico | 1. El jugador escanea el código. 2. El navegador abre `index.php?r=qr&c=CODIGO`. 3. Si no tiene sesión, el sistema pide iniciar sesión o registrarse y luego regresa al reto. 4. El sistema muestra el nombre, tema, nivel y número de preguntas. 5. El jugador pulsa **Comenzar reto** y se ejecuta CU-05 con las preguntas del set. |
| Flujos alternos | **2a.** Código inexistente o inactivo → página 404. **4a.** Nivel del reto bloqueado → aviso con enlace al tema. |

#### CU-10 Iniciar sesión en el panel administrativo

| Campo | Descripción |
|---|---|
| Actor principal | Usuario administrativo u operativo |
| Flujo básico | 1. El usuario abre `admin/login`. 2. Escribe correo y contraseña. 3. El sistema sanitiza y valida. 4. Verifica la contraseña con `password_verify`. 5. Verifica que el usuario esté activo. 6. Regenera la sesión, registra el último acceso y muestra el dashboard. |
| Flujos alternos (control de errores) | **3a.** Campos vacíos o correo inválido → mensaje bajo el campo. **4a.** Credenciales incorrectas → «Correo o contraseña incorrectos. Te quedan N intento(s)». **4b.** 5 intentos fallidos → bloqueo de 5 minutos. **5a.** Usuario desactivado → aviso. **CSRF** inválido → página 419. |

#### CU-16 Registrar, modificar y consultar usuarios

| Campo | Descripción |
|---|---|
| Actor principal | Usuario administrativo |
| Precondiciones | Sesión iniciada con rol `admin`. |
| Flujo básico | 1. Abre *Usuarios* (tabla con DataTables: buscar, ordenar, paginar). 2. Pulsa **Registrar usuario**. 3. Llena cédula, nombre, correo, rol y contraseña. 4. El sistema valida formato de cédula panameña, correo único, contraseña segura. 5. Guarda y muestra el listado. |
| Modificar | El formulario muestra la cédula **bloqueada**. Si alguien manipula el HTML para enviar otra cédula, el servidor responde 422 y `Usuario::actualizar()` descarta el campo. |
| Consultar | Ficha con todos los datos, fechas de registro, actualización y último acceso. |
| Reglas | Un administrador no puede desactivarse ni quitarse el rol a sí mismo. |

#### CU-12 Gestionar preguntas

| Campo | Descripción |
|---|---|
| Actor principal | Usuario operativo o administrativo |
| Flujo básico | 1. Filtra por tema y nivel. 2. Pulsa **Nueva pregunta**. 3. Elige tema, nivel y tipo. 4. Si es opción múltiple escribe de 2 a 6 opciones y marca la correcta; si es V/F marca verdadera o falsa. 5. Define explicación, puntos y tiempo límite. 6. El sistema valida (una sola correcta, sin opciones repetidas) y guarda pregunta + opciones en una transacción. |
| Alternos | Activar/desactivar sin borrar; eliminar (solo administrativo). |

#### CU-15 Consultar y exportar reportes

| Campo | Descripción |
|---|---|
| Actor principal | Usuario operativo o administrativo |
| Flujo básico | 1. Abre *Reportes*. 2. El sistema muestra indicadores (total de jugadores, total de partidas, promedio de puntuación, categoría popular, tiempo promedio de respuesta), la distribución de jugadores por nivel y la tabla de avance por jugador–tema con tiempos entre niveles. 3. Pulsa **Descargar reporte en Excel**. 4. El sistema genera un `.xlsx` con las hojas *Resumen*, *Avance por jugador*, *Tiempos entre niveles* y *Jugadores*. |

---

## 6. Modelo estructural

### 6.1 Diagrama de clases del negocio (con relaciones y multiplicidades)

Cada clase corresponde a una entidad del dominio; las asociaciones reflejan exactamente las llaves foráneas del script SQL. Para que se lea con claridad se presenta en dos partes que comparten las clases `Jugador`, `Tema`, `Nivel` y `Pregunta`.

#### 6.1.a Núcleo del juego

```mermaid
classDiagram
  direction TB
  class Tema {
    +int id
    +string nombre
    +string descripcion
    +string icono
    +string color
    +bool activo
  }
  class Nivel {
    +int id
    +string nombre
    +int orden
    +int puntaje_minimo
  }
  class Pregunta {
    +int id
    +string tipo
    +string enunciado
    +string explicacion
    +int puntos
    +int tiempo_limite
    +bool activo
  }
  class Opcion {
    +int id
    +string texto
    +bool es_correcta
  }
  class Jugador {
    +int id
    +string nombre
    +string alias
    +string correo
    +int puntos_totales
    +bool activo
    +sumarPuntos(puntos)
  }
  class Partida {
    +int id
    +int total_preguntas
    +int correctas
    +int puntaje
    +decimal porcentaje
    +bool aprobada
    +string estado
    +datetime inicio
    +datetime fin
    +int duracion_seg
    +finalizar()
  }
  class Respuesta {
    +int id
    +bool es_correcta
    +int puntos
    +int tiempo_ms
  }
  class Premio {
    +int id
    +string nombre
    +string imagen
    +int puntos_bonus
    +bool activo
  }
  class JugadorPremio {
    +datetime obtenido_en
  }

  Tema "1" *-- "0..*" Pregunta : contiene
  Nivel "1" -- "0..*" Pregunta : clasifica
  Pregunta "1" *-- "2..6" Opcion : tiene
  Jugador "1" *-- "0..*" Partida : juega
  Tema "1" -- "0..*" Partida : de
  Nivel "1" -- "0..*" Partida : en
  Partida "1" *-- "1..*" Respuesta : registra
  Pregunta "1" -- "0..*" Respuesta : respondida en
  Opcion "0..1" -- "0..*" Respuesta : elegida
  Tema "1" -- "0..*" Premio : recompensa
  Nivel "1" -- "0..*" Premio : al aprobar
  Jugador "1" -- "0..*" JugadorPremio : obtiene
  Premio "1" -- "0..*" JugadorPremio : otorgado
  Partida "0..1" -- "0..1" JugadorPremio : origina
```

#### 6.1.b Usuarios, contenido y participación

```mermaid
classDiagram
  direction LR
  class Usuario {
    +int id
    +string cedula
    +string nombre
    +string correo
    +string rol
    +bool activo
    +datetime ultimo_acceso
  }
  class Jugador {
    +int id
    +string alias
  }
  class Avatar {
    +int id
    +string nombre
    +string imagen
    +bool activo
  }
  class QrSet {
    +int id
    +string codigo
    +string nombre
    +bool activo
  }
  class Pregunta {
    +int id
  }
  class Partida {
    +int id
  }
  class Tema {
    +int id
  }
  class Nivel {
    +int id
  }
  class Calificacion {
    +int id
    +string valoracion
    +string comentario
    +string sugerencia_tema
  }
  class Noticia {
    +int id
    +string titulo
    +string resumen
    +string contenido
    +bool publicada
  }
  class Contacto {
    +int id
    +string nombre
    +string correo
    +string asunto
    +string mensaje
    +bool leido
  }

  Usuario "0..1" -- "0..*" Pregunta : registra
  Usuario "0..1" -- "0..*" QrSet : crea
  QrSet "0..*" o-- "1..*" Pregunta : agrupa
  Tema "1" -- "0..*" QrSet : de
  Nivel "1" -- "0..*" QrSet : de
  QrSet "0..1" -- "0..*" Partida : inicia
  Jugador "0..*" --> "0..1" Avatar : usa
  Jugador "1" *-- "0..*" Avatar : sube propios
  Jugador "1" -- "0..*" Calificacion : califica
  Tema "0..1" -- "0..*" Calificacion : calificado
```

`Noticia` y `Contacto` son entidades independientes de la página pública (no tienen llaves foráneas).

**Lectura del diagrama:**

| Relación | Tipo | Multiplicidad | Significado |
|---|---|---|---|
| Tema – Pregunta | Composición | 1 a 0..* | Si se elimina el tema, se eliminan sus preguntas (`ON DELETE CASCADE`). |
| Pregunta – Opción | Composición | 1 a 2..6 | Una pregunta tiene entre 2 y 6 opciones (V/F siempre 2). |
| Partida – Respuesta | Composición | 1 a 1..* | Las respuestas no existen sin su partida. |
| QrSet – Pregunta | Agregación | 0..* a 1..* | Un set agrupa preguntas existentes; borrar el set no borra las preguntas. |
| Jugador – Premio | Muchos a muchos | vía `JugadorPremio` | Cada jugador gana cada premio una sola vez. |
| Jugador – Avatar | Asociación dirigida | 0..* a 0..1 | Muchos jugadores pueden usar el mismo avatar del catálogo. |

### 6.2 Diagrama de clases de la arquitectura (MVC, Singleton e Interfaces)

```mermaid
classDiagram
  direction TB
  class CrudInterface {
    <<interface>>
    +listar() array
    +obtener(int id) array
    +crear(array datos) int
    +actualizar(int id, array datos) bool
    +eliminar(int id) bool
  }
  class ExportadorInterface {
    <<interface>>
    +exportar(string nombre, array hojas) void
  }
  class Conexion {
    <<Singleton>>
    -Conexion instancia$
    -PDO pdo
    -__construct()
    -__clone()
    +obtenerInstancia()$ Conexion
    +pdo() PDO
  }
  class Modelo {
    <<abstract>>
    #string tabla
    #array campos
    #PDO db
    +listar() array
    +obtener(id) array
    +crear(datos) int
    +actualizar(id, datos) bool
    +eliminar(id) bool
    #consultar(sql, params) array
    +transaccion(callable) mixed
  }
  class Partida {
    +progreso(jugadorId) array
    +estaDesbloqueado(jugador, tema, nivel) bool
    +iniciar(...) array
    +responder(...) array
    +finalizar(partida) array
  }
  class Usuario {
    +actualizar(id, datos) bool «descarta cédula»
    +porCorreo(correo) array
  }
  class OtrosModelos {
    Tema, Nivel, Pregunta, Premio,
    Avatar, Jugador, QrSet,
    Calificacion, Noticia, Contacto
  }
  class Reporte {
    +indicadores() array
    +distribucionPorNivel() array
    +avanceJugadores() array
  }
  class ExportadorXlsx
  class ExportadorCsv
  class Validador {
    -array errores
    +texto(v)$ string
    +correo(v)$ string
    +entero(v)$ int
    +sanitizar(tipos) array
    +validar(datos, reglas) bool
    +validarImagen(archivo) string
    +errores() array
  }
  class ManejadorErrores {
    +registrar(bool desarrollo)$
    +manejarExcepcion(Throwable e)$
    +log(Throwable e)$
  }
  class Router {
    -array rutas
    +despachar(ruta, metodo)
  }
  class Controlador {
    <<abstract>>
    #vista(nombre, datos, layout)
    #redirigir(ruta)
    #json(datos)
    #requiereUsuario(roles) array
    #requiereJugador() array
  }
  class Controladores {
    InicioController, JugadorAuthController,
    JuegoController, PerfilController,
    Admin: Auth, Dashboard, Usuarios, Temas,
    Niveles, Preguntas, Premios, Avatares,
    Qr, Noticias, Reportes, Sistema
  }
  class App {
    +iniciar()$
    +config(clave)$ mixed
  }

  CrudInterface <|.. Modelo : implementa
  Modelo <|-- Partida
  Modelo <|-- Usuario
  Modelo <|-- OtrosModelos
  ExportadorInterface <|.. ExportadorXlsx : implementa
  ExportadorInterface <|.. ExportadorCsv : implementa
  ExportadorXlsx ..> ExportadorCsv : respaldo sin zip
  Modelo --> Conexion : obtenerInstancia()
  Reporte --> Conexion : obtenerInstancia()
  Validador ..> Conexion : reglas unico/existe
  Controlador <|-- Controladores
  Controladores ..> Validador : sanitiza y valida
  Controladores ..> Modelo : usa
  Controladores ..> ExportadorInterface : exporta
  App --> ManejadorErrores : registra
  App --> Router : despacha
  Router ..> Controladores : invoca acción
```

### 6.3 Diagrama de componentes

```mermaid
flowchart TB
  subgraph Cliente["🖥 Navegador del cliente"]
    UI["Vistas HTML + CSS propio<br/>Bootstrap 5"]
    JS["app.js · juego.js · sonidos.js<br/>jQuery DataTables · Chart.js · qrcodejs · confetti"]
  end

  subgraph Servidor["🗄 Servidor Apache + PHP 8 (XAMPP)"]
    FC["public/index.php<br/>Front Controller"]
    subgraph Core["app/Core"]
      APP["App"] --> ERR["ManejadorErrores"]
      APP --> RT["Router + Csrf + Sesion"]
      VAL["Validador"]
      CNX["Conexion «Singleton»"]
      EXP["ExportadorXlsx / Csv"]
    end
    subgraph C["app/Controllers"]
      CP["Públicos y Jugador"]
      CA["Admin"]
    end
    subgraph M["app/Models (CrudInterface)"]
      MOD["Modelos de dominio"]
      REP["Reporte"]
    end
    subgraph V["app/Views"]
      LAY["layouts: publico · jugador · admin"]
      VIS["vistas por módulo"]
    end
    LOG[("storage/logs/errores.log")]
    UP[("public/uploads<br/>avatares · premios")]
  end

  DB[("MySQL / MariaDB<br/>trivias_db")]

  UI -- "HTTP GET/POST" --> FC
  JS -- "fetch JSON (jugar/api/*)" --> FC
  FC --> APP
  RT --> CP & CA
  CP & CA --> VAL
  CP & CA --> MOD
  CA --> REP & EXP
  MOD & REP --> CNX
  CNX -- "PDO" --> DB
  CP & CA --> V
  ERR --> LOG
  CA & CP --> UP
```

### 6.4 Estructura de carpetas

```text
sistema-trivias/
├── app/
│   ├── Controllers/            # Controladores públicos, de jugador y Admin/
│   ├── Core/                   # App, Router, Conexion (Singleton), Validador, ManejadorErrores, Exportadores
│   ├── Interfaces/             # CrudInterface, ExportadorInterface
│   ├── Models/                 # Modelo (abstracto) + modelos de dominio + Reporte
│   └── Views/                  # layouts/, partials/, publico/, jugador/, admin/, errores/
├── config/config.php           # Datos de conexión y parámetros
├── database/trivias_db.sql     # Script completo + datos de ejemplo (backup)
├── docs/                       # Esta documentación
├── public/                     # Raíz web: index.php, assets/ (css, js, img, vendor), uploads/
├── routes/web.php              # Tabla de rutas
└── storage/logs/               # Bitácora de errores
```

---

## 7. Modelo dinámico

### 7.1 Diagrama de actividades — Jugar una partida

```mermaid
flowchart TD
  I((Inicio)) --> A[Jugador elige tema]
  A --> B{¿Nivel desbloqueado?}
  B -- No --> B1[Mostrar «aprueba el nivel anterior»] --> A
  B -- Sí --> C{¿Hay preguntas activas?}
  C -- No --> C1[Mostrar aviso] --> A
  C -- Sí --> D[Crear partida y elegir 5 preguntas al azar]
  D --> E[Mostrar pregunta e iniciar temporizador]
  E --> F{¿Respondió antes de 0 s?}
  F -- No --> G1[Registrar como incorrecta · tiempo agotado]
  F -- Sí --> G{¿Opción correcta?}
  G -- Sí --> H1[Sumar puntos + bono por rapidez · sonido de acierto]
  G -- No --> H2[Marcar correcta · sonido de error]
  G1 & H1 & H2 --> J[Guardar respuesta con tiempo_ms y mostrar explicación]
  J --> K{¿Quedan preguntas?}
  K -- Sí --> E
  K -- No --> L[Calcular aciertos, %, puntaje y duración]
  L --> M{¿% ≥ mínimo del nivel?}
  M -- No --> N1[Partida reprobada]
  M -- Sí --> N2{¿Primera vez que aprueba?}
  N2 -- Sí --> N3[Otorgar premio + puntos bonus · desbloquear siguiente nivel]
  N2 -- No --> N4[Partida aprobada]
  N1 & N3 & N4 --> O[Mostrar imagen animada según aciertos, sonido y repaso]
  O --> Z((Fin))
```

### 7.2 Diagrama de actividades — Registrar una pregunta

```mermaid
flowchart TD
  I((Inicio)) --> A[Operativo abre «Nueva pregunta»]
  A --> B[Elige tema, nivel y tipo]
  B --> C{Tipo}
  C -- Opción múltiple --> D1[Escribe 2 a 6 opciones y marca la correcta]
  C -- Verdadero/Falso --> D2[Marca verdadera o falsa]
  D1 & D2 --> E[Escribe explicación, puntos y tiempo]
  E --> F[Enviar formulario]
  F --> G[Validador: sanitiza y valida]
  G --> H{¿Datos válidos?}
  H -- No --> H1[Regresa con errores por campo y datos anteriores] --> B
  H -- Sí --> J[Transacción: guarda pregunta + opciones]
  J --> K[Mensaje de éxito y listado filtrado]
  K --> Z((Fin))
```

### 7.3 Diagramas de estados

**Partida**

```mermaid
stateDiagram-v2
  [*] --> EnCurso : iniciar() [nivel desbloqueado]
  EnCurso --> EnCurso : responder() [quedan preguntas]
  EnCurso --> Finalizada : finalizar()
  EnCurso --> Abandonada : inicia otra partida sin terminar
  state Finalizada {
    [*] --> Evaluando
    Evaluando --> Aprobada : % ≥ puntaje_minimo
    Evaluando --> Reprobada : % < puntaje_minimo
    Aprobada --> PremioOtorgado : primera aprobación
  }
  Finalizada --> [*]
  Abandonada --> [*]
```

**Nivel de un tema para un jugador**

```mermaid
stateDiagram-v2
  [*] --> Bloqueado : nivel con orden > 1
  [*] --> Disponible : nivel Principiante (orden 1)
  Bloqueado --> Disponible : aprueba el nivel anterior
  Disponible --> Disponible : partida reprobada
  Disponible --> Aprobado : partida con % ≥ mínimo
  Aprobado --> Aprobado : repetir para practicar
  Aprobado --> [*]
```

**Usuario administrativo / Avatar (borrado lógico)**

```mermaid
stateDiagram-v2
  [*] --> Activo : registrar
  Activo --> Activo : modificar datos (la cédula no cambia)
  Activo --> Inactivo : desactivar
  Inactivo --> Activo : activar
  Inactivo --> Inactivo : no puede iniciar sesión / no se puede elegir
  note right of Inactivo : El registro permanece en la base de datos
```

**Sesión de inicio (control de intentos)**

```mermaid
stateDiagram-v2
  [*] --> SinSesion
  SinSesion --> Autenticado : credenciales correctas y usuario activo
  SinSesion --> Advertido : credenciales incorrectas (intentos < 5)
  Advertido --> SinSesion : reintentar
  Advertido --> Bloqueado : 5 intentos fallidos
  Bloqueado --> SinSesion : pasan 5 minutos
  Autenticado --> SinSesion : cerrar sesión
```

### 7.4 Diagramas de secuencia

**Inicio de sesión administrativo**

```mermaid
sequenceDiagram
  autonumber
  actor U as Usuario
  participant N as Navegador
  participant F as index.php (Front Controller)
  participant R as Router / Csrf
  participant C as AuthController
  participant V as Validador
  participant M as Usuario (Modelo)
  participant S as Conexion «Singleton»
  participant DB as MySQL

  U->>N: Escribe correo y contraseña
  N->>F: POST ?r=admin/login
  F->>R: despachar("admin/login","POST")
  R->>R: Csrf::validar()
  R->>C: autenticar()
  C->>V: sanitizar() + validar()
  alt datos inválidos
    V-->>C: errores
    C-->>N: redirige con errores por campo
  else datos válidos
    C->>M: porCorreo(correo)
    M->>S: obtenerInstancia()->pdo()
    S->>DB: SELECT * FROM usuarios WHERE correo = ?
    DB-->>M: fila
    M-->>C: usuario
    C->>C: password_verify() y activo
    alt incorrecto
      C-->>N: «Te quedan N intentos» / bloqueo
    else correcto
      C->>M: registrarAcceso(id)
      C-->>N: 302 → admin (dashboard)
    end
  end
```

**Responder una pregunta (AJAX)**

```mermaid
sequenceDiagram
  autonumber
  actor J as Jugador
  participant JS as juego.js
  participant C as JuegoController
  participant P as Partida (Modelo)
  participant Q as Pregunta (Modelo)
  participant DB as MySQL

  JS->>C: GET jugar/api/preguntas&id=N
  C->>Q: porIds(ids) + opciones()
  C-->>JS: JSON preguntas SIN la respuesta correcta
  loop cada pregunta
    JS->>J: muestra pregunta y temporizador
    J->>JS: elige opción
    JS->>C: POST jugar/api/responder (opcion_id, tiempo_ms, _csrf)
    C->>C: valida partida, pertenencia y no repetida
    C->>P: responder(partida, pregunta, opcion, ms)
    P->>DB: INSERT INTO respuestas (...)
    P-->>C: {correcta, opcion_correcta, puntos, explicacion}
    C-->>JS: JSON
    JS->>J: color verde/rojo + sonido + explicación
  end
  JS->>C: POST jugar/api/finalizar
  C->>P: finalizar(partida) «transacción»
  P->>DB: UPDATE partidas · UPDATE jugadores (puntos) · INSERT jugador_premios
  C-->>JS: {redirigir: jugar/resultado}
  JS->>J: imagen animada + premio + confeti
```

**Acceso por QR**

```mermaid
sequenceDiagram
  autonumber
  actor J as Jugador
  participant Cam as Cámara del teléfono
  participant C as JuegoController
  participant Q as QrSet
  participant P as Partida

  J->>Cam: escanea el código
  Cam->>C: GET ?r=qr&c=PHPINICIO1
  C->>Q: porCodigo(código)
  alt no existe / inactivo
    C-->>J: 404
  else sin sesión
    C-->>J: guarda destino y redirige a login
    J->>C: inicia sesión → vuelve al reto
  end
  C->>P: estaDesbloqueado(jugador, tema, nivel)
  C-->>J: pantalla del reto
  J->>C: POST qr/iniciar
  C->>P: iniciar(..., qrSet)
  C-->>J: redirige a jugar/partida
```

---

## 8. Base de datos

### 8.1 Diagrama entidad–relación

```mermaid
erDiagram
  USUARIOS ||--o{ PREGUNTAS : "registra"
  USUARIOS ||--o{ QR_SETS : "crea"
  TEMAS ||--o{ PREGUNTAS : "contiene"
  NIVELES ||--o{ PREGUNTAS : "clasifica"
  PREGUNTAS ||--|{ OPCIONES : "tiene"
  TEMAS ||--o{ PREMIOS : "recompensa"
  NIVELES ||--o{ PREMIOS : "al aprobar"
  JUGADORES ||--o{ JUGADOR_PREMIOS : "obtiene"
  PREMIOS ||--o{ JUGADOR_PREMIOS : "otorgado"
  PARTIDAS |o--o| JUGADOR_PREMIOS : "origina"
  JUGADORES ||--o{ PARTIDAS : "juega"
  TEMAS ||--o{ PARTIDAS : "de"
  NIVELES ||--o{ PARTIDAS : "en"
  QR_SETS |o--o{ PARTIDAS : "inicia"
  PARTIDAS ||--|{ RESPUESTAS : "registra"
  PREGUNTAS ||--o{ RESPUESTAS : "respondida"
  OPCIONES |o--o{ RESPUESTAS : "elegida"
  TEMAS ||--o{ QR_SETS : "de"
  NIVELES ||--o{ QR_SETS : "de"
  QR_SETS ||--|{ QR_SET_PREGUNTAS : "agrupa"
  PREGUNTAS ||--o{ QR_SET_PREGUNTAS : "incluida"
  AVATARES |o--o{ JUGADORES : "usado por"
  JUGADORES |o--o{ AVATARES : "sube"
  JUGADORES ||--o{ CALIFICACIONES : "califica"
  TEMAS |o--o{ CALIFICACIONES : "calificado"

  USUARIOS { int id PK
    varchar cedula UK
    varchar nombre
    varchar correo UK
    varchar password_hash
    enum rol
    tinyint activo }
  JUGADORES { int id PK
    varchar alias UK
    varchar correo UK
    int avatar_id FK
    int puntos_totales }
  AVATARES { int id PK
    varchar imagen
    tinyint activo
    int jugador_id FK }
  TEMAS { int id PK
    varchar nombre UK
    varchar color }
  NIVELES { int id PK
    varchar nombre UK
    tinyint orden UK
    tinyint puntaje_minimo }
  PREGUNTAS { int id PK
    int tema_id FK
    int nivel_id FK
    enum tipo
    varchar enunciado
    smallint puntos
    smallint tiempo_limite }
  OPCIONES { int id PK
    int pregunta_id FK
    varchar texto
    tinyint es_correcta }
  PREMIOS { int id PK
    int tema_id FK
    int nivel_id FK
    varchar imagen
    smallint puntos_bonus }
  JUGADOR_PREMIOS { int id PK
    int jugador_id FK
    int premio_id FK
    int partida_id FK }
  PARTIDAS { int id PK
    int jugador_id FK
    int tema_id FK
    int nivel_id FK
    int qr_set_id FK
    tinyint correctas
    decimal porcentaje
    tinyint aprobada
    enum estado
    int duracion_seg }
  RESPUESTAS { int id PK
    int partida_id FK
    int pregunta_id FK
    int opcion_id FK
    tinyint es_correcta
    int tiempo_ms }
  QR_SETS { int id PK
    char codigo UK
    int tema_id FK
    int nivel_id FK }
  QR_SET_PREGUNTAS { int qr_set_id PK
    int pregunta_id PK }
  CALIFICACIONES { int id PK
    int jugador_id FK
    int tema_id FK
    enum valoracion
    varchar sugerencia_tema }
  NOTICIAS { int id PK
    varchar titulo
    tinyint publicada }
  CONTACTOS { int id PK
    varchar correo
    tinyint leido }
```

### 8.2 Diseño y persistencia

- **16 tablas** en tercera forma normal; las tablas asociativas `jugador_premios` y `qr_set_preguntas` resuelven las relaciones muchos a muchos.
- El progreso del jugador **no se duplica**: se calcula a partir de `partidas` (un nivel está aprobado si existe una partida con `aprobada = 1`).
- Los tiempos se guardan en dos granularidades: `respuestas.tiempo_ms` (cuánto tarda en responder) y `partidas.inicio/fin/duracion_seg` (de donde se calcula el **tiempo entre un nivel y otro**: diferencia entre la primera aprobación del nivel N y la del nivel N+1).
- El script `database/trivias_db.sql` es a la vez el **script de creación** y el **backup** con datos de ejemplo: 3 temas, 3 niveles, 63 preguntas, 216 opciones, 9 premios, 12 avatares, 5 jugadores con 17 partidas (distribución: 3 principiantes, 1 novato, 1 experto), 2 retos QR, noticias y calificaciones.

### 8.3 Diccionario de datos

#### Tabla `usuarios`

Usuarios administrativos y operativos del panel.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| cedula | varchar(20) | No | UQ |  | Cédula panameña (no editable) |
| nombre | varchar(100) | No |  |  | Nombre |
| correo | varchar(120) | No | UQ |  | Correo electrónico |
| password_hash | varchar(255) | No |  |  | Contraseña cifrada con password_hash (bcrypt) |
| rol | enum('admin','operativo') | No |  | 'operativo' | admin = administrativo, operativo = alimenta contenido |
| activo | tinyint(1) | No |  | 1 | 1 = activo, 0 = desactivado (no se borra) |
| ultimo_acceso | datetime | Sí |  |  | Fecha del último inicio de sesión |
| creado_en | datetime | No |  | CURRENT_TIMESTAMP | Fecha de creación |
| actualizado_en | datetime | Sí |  |  | Fecha de la última modificación |

#### Tabla `jugadores`

Personas que se registran en la página pública para jugar.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| nombre | varchar(100) | No |  |  | Nombre |
| alias | varchar(40) | No | UQ |  | Nombre de jugador único |
| correo | varchar(120) | No | UQ |  | Correo electrónico |
| password_hash | varchar(255) | No |  |  | Contraseña cifrada con password_hash (bcrypt) |
| avatar_id | int(10) unsigned | Sí | FK → avatares.id |  | Avatar elegido |
| puntos_totales | int(10) unsigned | No |  | 0 | Puntos acumulados (partidas + bonos) |
| activo | tinyint(1) | No |  | 1 | 1 = activo, 0 = desactivado (no se borra) |
| ultimo_acceso | datetime | Sí |  |  | Fecha del último inicio de sesión |
| creado_en | datetime | No |  | CURRENT_TIMESTAMP | Fecha de creación |

#### Tabla `avatares`

Imágenes de perfil: catálogo (jugador_id NULL) o subidas por un jugador. "activo" desactiva sin borrar.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| nombre | varchar(80) | No |  |  | Nombre |
| imagen | varchar(255) | No |  |  | Ruta de la imagen dentro de public/ |
| activo | tinyint(1) | No |  | 1 | 1 = activo, 0 = desactivado (no se borra) |
| jugador_id | int(10) unsigned | Sí | FK → jugadores.id |  | Jugador relacionado |
| creado_en | datetime | No |  | CURRENT_TIMESTAMP | Fecha de creación |
| actualizado_en | datetime | Sí |  |  | Fecha de la última modificación |

#### Tabla `temas`

Categorías de trivia (PHP, JavaScript, Laravel, ...).

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| nombre | varchar(80) | No | UQ |  | Nombre |
| descripcion | varchar(255) | Sí |  |  | Descripción |
| icono | varchar(40) | No |  | 'bi-lightbulb' | Clase de Bootstrap Icons |
| color | varchar(7) | No |  | '#6C5CE7' | Color hexadecimal del tema |
| activo | tinyint(1) | No |  | 1 | 1 = activo, 0 = desactivado (no se borra) |
| creado_en | datetime | No |  | CURRENT_TIMESTAMP | Fecha de creación |

#### Tabla `niveles`

Niveles de conocimiento con su orden y % mínimo para aprobar.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| nombre | varchar(40) | No | UQ |  | Nombre |
| orden | tinyint(3) unsigned | No | UQ |  | Orden de progresión (1 = básico) |
| puntaje_minimo | tinyint(3) unsigned | No |  | 60 | % de aciertos para aprobar |
| descripcion | varchar(255) | Sí |  |  | Descripción |

#### Tabla `preguntas`

Preguntas alineadas a un tema y un nivel.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| tema_id | int(10) unsigned | No | FK → temas.id |  | Tema relacionado |
| nivel_id | int(10) unsigned | No | FK → niveles.id |  | Nivel relacionado |
| tipo | enum('opcion_multiple','verdadero_falso') | No |  | 'opcion_multiple' | opcion_multiple o verdadero_falso |
| enunciado | varchar(500) | No |  |  | Texto de la pregunta |
| explicacion | varchar(500) | Sí |  |  | Explicación mostrada tras responder |
| puntos | smallint(5) unsigned | No |  | 10 | Puntos que otorga |
| tiempo_limite | smallint(5) unsigned | No |  | 30 | Segundos para responder |
| activo | tinyint(1) | No |  | 1 | 1 = activo, 0 = desactivado (no se borra) |
| creado_por | int(10) unsigned | Sí | FK → usuarios.id |  | Usuario que lo registró |
| creado_en | datetime | No |  | CURRENT_TIMESTAMP | Fecha de creación |

#### Tabla `opciones`

Opciones de respuesta de cada pregunta (una correcta).

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| pregunta_id | int(10) unsigned | No | FK → preguntas.id |  | Pregunta relacionada |
| texto | varchar(255) | No |  |  | Texto de la opción |
| es_correcta | tinyint(1) | No |  | 0 | 1 si es la respuesta correcta |

#### Tabla `premios`

Insignia con imagen que se otorga al aprobar un nivel de un tema.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| tema_id | int(10) unsigned | No | FK → temas.id |  | Tema relacionado |
| nivel_id | int(10) unsigned | No | FK → niveles.id |  | Nivel relacionado |
| nombre | varchar(80) | No |  |  | Nombre |
| descripcion | varchar(255) | Sí |  |  | Descripción |
| imagen | varchar(255) | No |  |  | Ruta de la imagen dentro de public/ |
| puntos_bonus | smallint(5) unsigned | No |  | 50 | Puntos extra al obtener el premio |
| activo | tinyint(1) | No |  | 1 | 1 = activo, 0 = desactivado (no se borra) |
| creado_en | datetime | No |  | CURRENT_TIMESTAMP | Fecha de creación |

#### Tabla `jugador_premios`

Premios obtenidos por cada jugador (tabla asociativa).

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| jugador_id | int(10) unsigned | No | FK → jugadores.id |  | Jugador relacionado |
| premio_id | int(10) unsigned | No | FK → premios.id |  | Premio relacionado |
| partida_id | int(10) unsigned | Sí | FK → partidas.id |  | Partida relacionada |
| obtenido_en | datetime | No |  | CURRENT_TIMESTAMP | Fecha en que se obtuvo |

#### Tabla `partidas`

Cada ronda jugada: tema, nivel, aciertos, puntaje, tiempos.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| jugador_id | int(10) unsigned | No | FK → jugadores.id |  | Jugador relacionado |
| tema_id | int(10) unsigned | No | FK → temas.id |  | Tema relacionado |
| nivel_id | int(10) unsigned | No | FK → niveles.id |  | Nivel relacionado |
| qr_set_id | int(10) unsigned | Sí | FK → qr_sets.id |  | Set QR (si la partida se inició por QR) |
| total_preguntas | tinyint(3) unsigned | No |  | 0 | Cantidad de preguntas de la partida |
| correctas | tinyint(3) unsigned | No |  | 0 | Respuestas correctas |
| puntaje | int(10) unsigned | No |  | 0 | Puntos obtenidos |
| porcentaje | decimal(5,2) | No |  | 0.00 | % de aciertos |
| aprobada | tinyint(1) | No |  | 0 | 1 si alcanzó el % mínimo |
| estado | enum('en_curso','finalizada','abandonada') | No |  | 'en_curso' | en_curso, finalizada o abandonada |
| inicio | datetime | No |  | CURRENT_TIMESTAMP | Fecha/hora de inicio |
| fin | datetime | Sí |  |  | Fecha/hora de fin |
| duracion_seg | int(10) unsigned | Sí |  |  | Duración total en segundos |

#### Tabla `respuestas`

Respuesta a cada pregunta dentro de una partida, con su tiempo en ms.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| partida_id | int(10) unsigned | No | FK → partidas.id |  | Partida relacionada |
| pregunta_id | int(10) unsigned | No | FK → preguntas.id |  | Pregunta relacionada |
| opcion_id | int(10) unsigned | Sí | FK → opciones.id |  | Opción elegida (NULL = tiempo agotado) |
| es_correcta | tinyint(1) | No |  | 0 | 1 si es la respuesta correcta |
| puntos | smallint(5) unsigned | No |  | 0 | Puntos que otorga |
| tiempo_ms | int(10) unsigned | No |  | 0 | Tiempo que tardó en responder (milisegundos) |
| respondida_en | datetime | No |  | CURRENT_TIMESTAMP | Momento de la respuesta |

#### Tabla `qr_sets`

Sets de preguntas accesibles mediante código QR.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| codigo | char(10) | No | UQ |  | Código único de 10 caracteres del QR |
| nombre | varchar(100) | No |  |  | Nombre |
| tema_id | int(10) unsigned | No | FK → temas.id |  | Tema relacionado |
| nivel_id | int(10) unsigned | No | FK → niveles.id |  | Nivel relacionado |
| activo | tinyint(1) | No |  | 1 | 1 = activo, 0 = desactivado (no se borra) |
| creado_por | int(10) unsigned | Sí | FK → usuarios.id |  | Usuario que lo registró |
| creado_en | datetime | No |  | CURRENT_TIMESTAMP | Fecha de creación |

#### Tabla `qr_set_preguntas`

Preguntas que componen cada set QR (tabla asociativa).

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| qr_set_id | int(10) unsigned | No | PK, FK → qr_sets.id |  | Set QR (si la partida se inició por QR) |
| pregunta_id | int(10) unsigned | No | PK, FK → preguntas.id |  | Pregunta relacionada |

#### Tabla `calificaciones`

Valoración del jugador a un tema o a la aplicación + sugerencia de tema.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| jugador_id | int(10) unsigned | No | FK → jugadores.id |  | Jugador relacionado |
| tema_id | int(10) unsigned | Sí | FK → temas.id |  | Tema relacionado |
| valoracion | enum('medio','regular','mucho','bastante') | No |  |  | medio, regular, mucho o bastante |
| comentario | varchar(500) | Sí |  |  | Opinión del jugador |
| sugerencia_tema | varchar(120) | Sí |  |  | Tema nuevo sugerido |
| creado_en | datetime | No |  | CURRENT_TIMESTAMP | Fecha de creación |

#### Tabla `noticias`

Noticias publicadas en la página pública.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| titulo | varchar(150) | No |  |  | Título |
| resumen | varchar(300) | No |  |  | Resumen corto |
| contenido | text | No |  |  | Texto completo |
| fuente_url | varchar(255) | Sí |  |  | Enlace a la fuente |
| publicada | tinyint(1) | No |  | 1 | 1 = visible en el sitio |
| creado_en | datetime | No |  | CURRENT_TIMESTAMP | Fecha de creación |

#### Tabla `contactos`

Mensajes enviados desde el formulario de contacto.

| Campo | Tipo | Nulo | Llave | Por defecto | Descripción |
|---|---|---|---|---|---|
| id | int(10) unsigned | No | PK | AUTO_INCREMENT | Identificador único |
| nombre | varchar(100) | No |  |  | Nombre |
| correo | varchar(120) | No |  |  | Correo electrónico |
| asunto | varchar(150) | No |  |  | Asunto del mensaje |
| mensaje | text | No |  |  | Contenido del mensaje |
| leido | tinyint(1) | No |  | 0 | 1 = ya fue leído |
| creado_en | datetime | No |  | CURRENT_TIMESTAMP | Fecha de creación |

---

## 9. Patrones y técnicas aplicadas

### 9.1 MVC

| Capa | Responsabilidad | Ejemplo |
|---|---|---|
| Modelo | Clases que integran las operaciones sobre las tablas, todas sobre la misma conexión | `app/Models/Pregunta.php` → `listarDetallado()`, `guardarConOpciones()` |
| Vista | Plantillas PHP que solo muestran datos escapados con `e()` | `app/Views/admin/preguntas/index.php` |
| Controlador | Recibe la petición, valida con `Validador`, llama al modelo y elige la vista | `app/Controllers/Admin/PreguntasController.php` |

### 9.2 Singleton — `app/Core/Conexion.php`

```php
final class Conexion {
    private static ?Conexion $instancia = null;   // única instancia
    private PDO $pdo;
    private function __construct() { /* new PDO(...) con ERRMODE_EXCEPTION */ }
    public static function obtenerInstancia(): Conexion {
        if (self::$instancia === null) { self::$instancia = new self(); }
        return self::$instancia;
    }
    private function __clone() {}                  // no se puede clonar
    public function __wakeup() { throw new LogicException(); } // ni deserializar
}
```

### 9.3 Interfaces

- `CrudInterface` (listar, obtener, crear, actualizar, eliminar) → implementada por `Modelo`, y por herencia por todos los modelos.
- `ExportadorInterface` (exportar) → implementada por `ExportadorXlsx` y `ExportadorCsv`. `ReportesController::exportar(ExportadorInterface $e)` recibe cualquiera de los dos (polimorfismo).

### 9.4 Sanitizar y validar — `app/Core/Validador.php`

- **Sanitizar:** `texto` (quita etiquetas y caracteres de control), `texto_largo`, `correo`, `entero`, `booleano`, `cedula`, `alias`.
- **Validar** con reglas encadenadas: `requerido|min|max|correo|entero|entre|en|cedula|alias|password|coincide|unico|existe|color|url`.
- **Imágenes:** extensión, tamaño, `getimagesize()` y rechazo de SVG con scripts.

### 9.5 Control de errores — `app/Core/ManejadorErrores.php`

- `error_reporting(E_ALL)` y `display_errors = 1` en **modo desarrollo** (`config.php → entorno`).
- `set_error_handler` convierte *warnings* y *notices* en excepciones; `set_exception_handler` y `register_shutdown_function` capturan excepciones y errores fatales.
- En desarrollo se muestra una página con tipo, mensaje, archivo, línea, fragmento de código y traza; en producción, un mensaje amable.
- Todo error se guarda en `storage/logs/errores.log` y puede verse en **Admin → Bitácora de errores**, donde además hay botones para provocar errores de prueba durante la presentación.

### 9.6 Seguridad

Sentencias preparadas (PDO), `password_hash`, tokens CSRF, escape HTML, sesión con `httponly` y regeneración de ID, control de roles, bloqueo por intentos fallidos y `.htaccess` que impide abrir `app/`, `config/`, `database/`, `routes/` y `storage/` desde el navegador.

---

## 10. Correspondencia con la rúbrica

| # | Requisito de la rúbrica | Dónde verlo en el sistema |
|---|---|---|
| 1 | Login, panel de usuarios, control de errores del login, cédula no editable, jQuery DataTable | `admin/login` · *Usuarios* → Modificar (cédula bloqueada) |
| 2 | Módulo de Registro de Usuarios (agregar, modificar, consultar) fuera del login | *Admin → Usuarios* |
| 3 | CRUD de temas y de preguntas por tema | *Admin → Temas* y *Preguntas* |
| 4 | No pasar a nivel avanzado sin aprobar el básico | Panel del jugador: niveles con candado |
| 5 | Premios con imagen, por nivel, con puntos | *Admin → Premios* · *Jugador → Premios* |
| 6 | Opción múltiple y verdadero/falso | Al jugar y en *Admin → Preguntas* |
| 7 | CRUD de avatar con campo activo | *Jugador → Mi perfil* · *Admin → Avatares* |
| 8 | Puntos, barras de avance %, avance de otros y posición | *Jugador → Panel* y *Ranking* |
| 9 | Preguntas alineadas a nivel y tema | Filtros en *Admin → Preguntas* |
| 10 | Acceso por QR | *Admin → Retos QR → Ver QR* |
| 11 | Conexión con Singleton | `app/Core/Conexion.php` |
| 12 | Control de errores visible en desarrollo | *Admin → Bitácora de errores → Provocar error* |
| 13 | Clase para sanitizar y validar | `app/Core/Validador.php` |
| 14 | Uso de interfaz | `app/Interfaces/` |
| 15 | Reporte con tiempos, totales, categoría popular, distribución y Excel | *Admin → Reportes → Descargar Excel* |
| 16 | Imagen distinta y animada según aciertos (+ sonido) | Pantalla de resultado |
| 17 | Página pública: software, contactos, noticias, importancia | `index.php?r=inicio` |
| 18 | Calificar tema y aplicación + sugerir tema | *Jugador → Califica* |
| 19 | Página pública de registro, selección de tema, niveles progresivos o QR | *Regístrate gratis* |
| — | CSS propio | `public/assets/css/app.css` |
| — | Video y URLs del repositorio y del backup | Tabla al inicio de este documento y `README.md` |
