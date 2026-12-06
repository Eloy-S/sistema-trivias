-- =====================================================================
--  SISTEMA DE TRIVIAS - Script de Base de Datos (MySQL / MariaDB)
--  Universidad Tecnológica de Panamá - Desarrollo Web - 1S3122
-- =====================================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS trivias_db;
CREATE DATABASE trivias_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE trivias_db;

-- ---------------------------------------------------------------------
-- Usuarios administrativos y operativos (NO son jugadores)
-- ---------------------------------------------------------------------
CREATE TABLE usuarios (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cedula          VARCHAR(20)  NOT NULL UNIQUE,
  nombre          VARCHAR(100) NOT NULL,
  correo          VARCHAR(120) NOT NULL UNIQUE,
  password_hash   VARCHAR(255) NOT NULL,
  rol             ENUM('admin','operativo') NOT NULL DEFAULT 'operativo',
  activo          TINYINT(1)   NOT NULL DEFAULT 1,
  ultimo_acceso   DATETIME     NULL,
  creado_en       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en  DATETIME     NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Avatares (catálogo + avatares subidos por el jugador)
-- ---------------------------------------------------------------------
CREATE TABLE avatares (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(80)  NOT NULL,
  imagen      VARCHAR(255) NOT NULL,
  activo      TINYINT(1)   NOT NULL DEFAULT 1,
  jugador_id  INT UNSIGNED NULL,           -- NULL = avatar del catálogo
  creado_en   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en DATETIME  NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Jugadores (se registran en la página pública)
-- ---------------------------------------------------------------------
CREATE TABLE jugadores (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre          VARCHAR(100) NOT NULL,
  alias           VARCHAR(40)  NOT NULL UNIQUE,
  correo          VARCHAR(120) NOT NULL UNIQUE,
  password_hash   VARCHAR(255) NOT NULL,
  avatar_id       INT UNSIGNED NULL,
  puntos_totales  INT UNSIGNED NOT NULL DEFAULT 0,
  activo          TINYINT(1)   NOT NULL DEFAULT 1,
  ultimo_acceso   DATETIME     NULL,
  creado_en       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_jugador_avatar FOREIGN KEY (avatar_id) REFERENCES avatares(id) ON DELETE SET NULL
) ENGINE=InnoDB;

ALTER TABLE avatares
  ADD CONSTRAINT fk_avatar_jugador FOREIGN KEY (jugador_id) REFERENCES jugadores(id) ON DELETE CASCADE;

-- ---------------------------------------------------------------------
-- Temas y niveles de conocimiento
-- ---------------------------------------------------------------------
CREATE TABLE temas (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(80)  NOT NULL UNIQUE,
  descripcion VARCHAR(255) NULL,
  icono       VARCHAR(40)  NOT NULL DEFAULT 'bi-lightbulb',
  color       VARCHAR(7)   NOT NULL DEFAULT '#6C5CE7',
  activo      TINYINT(1)   NOT NULL DEFAULT 1,
  creado_en   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE niveles (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre          VARCHAR(40)  NOT NULL UNIQUE,
  orden           TINYINT UNSIGNED NOT NULL UNIQUE,   -- 1 = básico
  puntaje_minimo  TINYINT UNSIGNED NOT NULL DEFAULT 60, -- % para aprobar
  descripcion     VARCHAR(255) NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Preguntas y opciones (alineadas a tema + nivel)
-- ---------------------------------------------------------------------
CREATE TABLE preguntas (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tema_id         INT UNSIGNED NOT NULL,
  nivel_id        INT UNSIGNED NOT NULL,
  tipo            ENUM('opcion_multiple','verdadero_falso') NOT NULL DEFAULT 'opcion_multiple',
  enunciado       VARCHAR(500) NOT NULL,
  explicacion     VARCHAR(500) NULL,
  puntos          SMALLINT UNSIGNED NOT NULL DEFAULT 10,
  tiempo_limite   SMALLINT UNSIGNED NOT NULL DEFAULT 30, -- segundos
  activo          TINYINT(1)   NOT NULL DEFAULT 1,
  creado_por      INT UNSIGNED NULL,
  creado_en       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_preg_tema  FOREIGN KEY (tema_id)  REFERENCES temas(id)    ON DELETE CASCADE,
  CONSTRAINT fk_preg_nivel FOREIGN KEY (nivel_id) REFERENCES niveles(id)  ON DELETE RESTRICT,
  CONSTRAINT fk_preg_user  FOREIGN KEY (creado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_preg_tema_nivel (tema_id, nivel_id)
) ENGINE=InnoDB;

CREATE TABLE opciones (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pregunta_id  INT UNSIGNED NOT NULL,
  texto        VARCHAR(255) NOT NULL,
  es_correcta  TINYINT(1)   NOT NULL DEFAULT 0,
  CONSTRAINT fk_opc_preg FOREIGN KEY (pregunta_id) REFERENCES preguntas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Premios (uno por éxito de nivel) y premios obtenidos
-- ---------------------------------------------------------------------
CREATE TABLE premios (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tema_id       INT UNSIGNED NOT NULL,
  nivel_id      INT UNSIGNED NOT NULL,
  nombre        VARCHAR(80)  NOT NULL,
  descripcion   VARCHAR(255) NULL,
  imagen        VARCHAR(255) NOT NULL,
  puntos_bonus  SMALLINT UNSIGNED NOT NULL DEFAULT 50,
  activo        TINYINT(1)   NOT NULL DEFAULT 1,
  creado_en     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_prem_tema  FOREIGN KEY (tema_id)  REFERENCES temas(id)   ON DELETE CASCADE,
  CONSTRAINT fk_prem_nivel FOREIGN KEY (nivel_id) REFERENCES niveles(id) ON DELETE RESTRICT,
  UNIQUE KEY uq_premio_tema_nivel (tema_id, nivel_id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Sets de preguntas accesibles por QR
-- ---------------------------------------------------------------------
CREATE TABLE qr_sets (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  codigo      CHAR(10)     NOT NULL UNIQUE,
  nombre      VARCHAR(100) NOT NULL,
  tema_id     INT UNSIGNED NOT NULL,
  nivel_id    INT UNSIGNED NOT NULL,
  activo      TINYINT(1)   NOT NULL DEFAULT 1,
  creado_por  INT UNSIGNED NULL,
  creado_en   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_qr_tema  FOREIGN KEY (tema_id)  REFERENCES temas(id)   ON DELETE CASCADE,
  CONSTRAINT fk_qr_nivel FOREIGN KEY (nivel_id) REFERENCES niveles(id) ON DELETE RESTRICT,
  CONSTRAINT fk_qr_user  FOREIGN KEY (creado_por) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE qr_set_preguntas (
  qr_set_id    INT UNSIGNED NOT NULL,
  pregunta_id  INT UNSIGNED NOT NULL,
  PRIMARY KEY (qr_set_id, pregunta_id),
  CONSTRAINT fk_qsp_set  FOREIGN KEY (qr_set_id)   REFERENCES qr_sets(id)   ON DELETE CASCADE,
  CONSTRAINT fk_qsp_preg FOREIGN KEY (pregunta_id) REFERENCES preguntas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Partidas y respuestas (con tiempos)
-- ---------------------------------------------------------------------
CREATE TABLE partidas (
  id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  jugador_id       INT UNSIGNED NOT NULL,
  tema_id          INT UNSIGNED NOT NULL,
  nivel_id         INT UNSIGNED NOT NULL,
  qr_set_id        INT UNSIGNED NULL,
  total_preguntas  TINYINT UNSIGNED NOT NULL DEFAULT 0,
  correctas        TINYINT UNSIGNED NOT NULL DEFAULT 0,
  puntaje          INT UNSIGNED NOT NULL DEFAULT 0,
  porcentaje       DECIMAL(5,2) NOT NULL DEFAULT 0,
  aprobada         TINYINT(1)   NOT NULL DEFAULT 0,
  estado           ENUM('en_curso','finalizada','abandonada') NOT NULL DEFAULT 'en_curso',
  inicio           DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fin              DATETIME     NULL,
  duracion_seg     INT UNSIGNED NULL,
  CONSTRAINT fk_part_jug   FOREIGN KEY (jugador_id) REFERENCES jugadores(id) ON DELETE CASCADE,
  CONSTRAINT fk_part_tema  FOREIGN KEY (tema_id)    REFERENCES temas(id)     ON DELETE CASCADE,
  CONSTRAINT fk_part_nivel FOREIGN KEY (nivel_id)   REFERENCES niveles(id)   ON DELETE RESTRICT,
  CONSTRAINT fk_part_qr    FOREIGN KEY (qr_set_id)  REFERENCES qr_sets(id)   ON DELETE SET NULL,
  INDEX idx_part_jug_tema (jugador_id, tema_id, nivel_id)
) ENGINE=InnoDB;

CREATE TABLE respuestas (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  partida_id    INT UNSIGNED NOT NULL,
  pregunta_id   INT UNSIGNED NOT NULL,
  opcion_id     INT UNSIGNED NULL,          -- NULL = se agotó el tiempo
  es_correcta   TINYINT(1)   NOT NULL DEFAULT 0,
  puntos        SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  tiempo_ms     INT UNSIGNED NOT NULL DEFAULT 0,
  respondida_en DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_resp_part FOREIGN KEY (partida_id)  REFERENCES partidas(id)  ON DELETE CASCADE,
  CONSTRAINT fk_resp_preg FOREIGN KEY (pregunta_id) REFERENCES preguntas(id) ON DELETE CASCADE,
  CONSTRAINT fk_resp_opc  FOREIGN KEY (opcion_id)   REFERENCES opciones(id)  ON DELETE SET NULL,
  UNIQUE KEY uq_resp (partida_id, pregunta_id)
) ENGINE=InnoDB;

CREATE TABLE jugador_premios (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  jugador_id  INT UNSIGNED NOT NULL,
  premio_id   INT UNSIGNED NOT NULL,
  partida_id  INT UNSIGNED NULL,
  obtenido_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_jp_jug   FOREIGN KEY (jugador_id) REFERENCES jugadores(id) ON DELETE CASCADE,
  CONSTRAINT fk_jp_prem  FOREIGN KEY (premio_id)  REFERENCES premios(id)   ON DELETE CASCADE,
  CONSTRAINT fk_jp_part  FOREIGN KEY (partida_id) REFERENCES partidas(id)  ON DELETE SET NULL,
  UNIQUE KEY uq_jug_premio (jugador_id, premio_id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Calificaciones (del tema o de la app) + sugerencias de temas
-- ---------------------------------------------------------------------
CREATE TABLE calificaciones (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  jugador_id      INT UNSIGNED NOT NULL,
  tema_id         INT UNSIGNED NULL,   -- NULL = calificación de la aplicación
  valoracion      ENUM('medio','regular','mucho','bastante') NOT NULL,
  comentario      VARCHAR(500) NULL,
  sugerencia_tema VARCHAR(120) NULL,
  creado_en       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cal_jug  FOREIGN KEY (jugador_id) REFERENCES jugadores(id) ON DELETE CASCADE,
  CONSTRAINT fk_cal_tema FOREIGN KEY (tema_id)    REFERENCES temas(id)     ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Página pública: noticias y mensajes de contacto
-- ---------------------------------------------------------------------
CREATE TABLE noticias (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titulo      VARCHAR(150) NOT NULL,
  resumen     VARCHAR(300) NOT NULL,
  contenido   TEXT         NOT NULL,
  fuente_url  VARCHAR(255) NULL,
  publicada   TINYINT(1)   NOT NULL DEFAULT 1,
  creado_en   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE contactos (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre     VARCHAR(100) NOT NULL,
  correo     VARCHAR(120) NOT NULL,
  asunto     VARCHAR(150) NOT NULL,
  mensaje    TEXT         NOT NULL,
  leido      TINYINT(1)   NOT NULL DEFAULT 0,
  creado_en  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;


-- =====================================================================
--  DATOS DE EJEMPLO
-- =====================================================================

INSERT INTO usuarios (id,cedula,nombre,correo,password_hash,rol) VALUES
(1,'8-888-1234','Administrador General','admin@trivias.com','$2y$10$gMlB.dWzaj1hK1ADpi.kDeUalDHJyLAQ0Cb25EF/o42W3lK5sylxu','admin'),
(2,'8-777-4321','Operador de Contenido','operador@trivias.com','$2y$10$0CDhiQnO/WfZ3QcccDm8..GXSk5yKgb.ULxS7Uax4F5wOPUdVQCam','operativo');

INSERT INTO avatares (id,nombre,imagen,activo,jugador_id) VALUES
(1,'Pixel','uploads/avatares/avatar_01.svg',1,NULL),
(2,'Nova','uploads/avatares/avatar_02.svg',1,NULL),
(3,'Byte','uploads/avatares/avatar_03.svg',1,NULL),
(4,'Lumen','uploads/avatares/avatar_04.svg',1,NULL),
(5,'Kiwi','uploads/avatares/avatar_05.svg',1,NULL),
(6,'Cometa','uploads/avatares/avatar_06.svg',1,NULL),
(7,'Turbo','uploads/avatares/avatar_07.svg',1,NULL),
(8,'Eco','uploads/avatares/avatar_08.svg',1,NULL),
(9,'Zeta','uploads/avatares/avatar_09.svg',1,NULL),
(10,'Mango','uploads/avatares/avatar_10.svg',1,NULL),
(11,'Orbit','uploads/avatares/avatar_11.svg',1,NULL),
(12,'Neón','uploads/avatares/avatar_12.svg',1,NULL);

INSERT INTO temas (id,nombre,descripcion,icono,color) VALUES
(1,'PHP','Lenguaje de servidor más usado en la web.','bi-filetype-php','#777BB4'),
(2,'JavaScript','El lenguaje del navegador y mucho más.','bi-filetype-js','#F0B429'),
(3,'Laravel','Framework PHP elegante basado en MVC.','bi-box-seam','#F05340');

INSERT INTO niveles (id,nombre,orden,puntaje_minimo,descripcion) VALUES
(1,'Principiante',1,60,'Conceptos básicos para comenzar.'),
(2,'Novato',2,70,'Conocimientos intermedios y buenas prácticas.'),
(3,'Experto',3,80,'Temas avanzados para dominar la tecnología.');

INSERT INTO premios (id,tema_id,nivel_id,nombre,descripcion,imagen,puntos_bonus,activo) VALUES
(1,1,1,'Insignia Bronce PHP','Otorgada al aprobar el nivel Principiante de PHP.','uploads/premios/premio_php_principiante.svg',50,1),
(2,1,2,'Insignia Plata PHP','Otorgada al aprobar el nivel Novato de PHP.','uploads/premios/premio_php_novato.svg',100,1),
(3,1,3,'Insignia Oro PHP','Otorgada al aprobar el nivel Experto de PHP.','uploads/premios/premio_php_experto.svg',150,1),
(4,2,1,'Insignia Bronce JavaScript','Otorgada al aprobar el nivel Principiante de JavaScript.','uploads/premios/premio_javascript_principiante.svg',50,1),
(5,2,2,'Insignia Plata JavaScript','Otorgada al aprobar el nivel Novato de JavaScript.','uploads/premios/premio_javascript_novato.svg',100,1),
(6,2,3,'Insignia Oro JavaScript','Otorgada al aprobar el nivel Experto de JavaScript.','uploads/premios/premio_javascript_experto.svg',150,1),
(7,3,1,'Insignia Bronce Laravel','Otorgada al aprobar el nivel Principiante de Laravel.','uploads/premios/premio_laravel_principiante.svg',50,1),
(8,3,2,'Insignia Plata Laravel','Otorgada al aprobar el nivel Novato de Laravel.','uploads/premios/premio_laravel_novato.svg',100,1),
(9,3,3,'Insignia Oro Laravel','Otorgada al aprobar el nivel Experto de Laravel.','uploads/premios/premio_laravel_experto.svg',150,1);

INSERT INTO preguntas (id,tema_id,nivel_id,tipo,enunciado,explicacion,puntos,tiempo_limite,activo,creado_por) VALUES
(1,1,1,'opcion_multiple','¿Con qué símbolo empiezan las variables en PHP?','Toda variable en PHP inicia con el signo de dólar, por ejemplo $nombre.',10,30,1,2),
(2,1,1,'opcion_multiple','¿Qué instrucción se usa para imprimir texto en pantalla?','echo (o print) envía texto a la salida.',10,30,1,2),
(3,1,1,'verdadero_falso','PHP se ejecuta del lado del servidor.','El código PHP se procesa en el servidor y el navegador recibe HTML.',10,30,1,2),
(4,1,1,'opcion_multiple','¿Cómo se concatenan dos cadenas en PHP?','El operador de concatenación en PHP es el punto.',10,30,1,2),
(5,1,1,'verdadero_falso','Los archivos PHP normalmente tienen la extensión .php','La extensión estándar es .php.',10,30,1,2),
(6,1,1,'opcion_multiple','¿Qué función devuelve la cantidad de elementos de un arreglo?','count($arreglo) devuelve el número de elementos.',10,30,1,2),
(7,1,1,'opcion_multiple','¿Qué superglobal contiene los datos enviados por un formulario con method="post"?','$_POST guarda los datos enviados por POST.',10,30,1,2),
(8,1,2,'opcion_multiple','¿Qué extensión de PHP permite usar sentencias preparadas con varios motores de BD?','PDO es una capa de abstracción que soporta varios motores.',20,25,1,2),
(9,1,2,'verdadero_falso','password_hash() genera un hash seguro que se verifica con password_verify().','Es la forma recomendada de guardar contraseñas.',20,25,1,2),
(10,1,2,'opcion_multiple','¿Qué palabra clave permite que una clase herede de otra?','class Hijo extends Padre.',20,25,1,2),
(11,1,2,'opcion_multiple','¿Qué hace session_start()?','Debe llamarse antes de usar $_SESSION.',20,25,1,2),
(12,1,2,'verdadero_falso','Una interfaz en PHP puede contener la implementación completa de sus métodos.','Las interfaces solo declaran firmas; las clases las implementan.',20,25,1,2),
(13,1,2,'opcion_multiple','¿Qué función evita XSS al mostrar texto del usuario en HTML?','Convierte caracteres especiales en entidades HTML.',20,25,1,2),
(14,1,2,'opcion_multiple','¿Cuál es el operador de comparación estricta (valor y tipo)?','=== compara valor y tipo.',20,25,1,2),
(15,1,3,'opcion_multiple','En el patrón Singleton, ¿cómo debe declararse el constructor?','Un constructor privado impide crear instancias con new desde afuera.',30,20,1,2),
(16,1,3,'opcion_multiple','¿Qué hace el operador null coalescing ?? en PHP 7+?','$a ?? $b devuelve $a si está definido y no es null; si no, $b.',30,20,1,2),
(17,1,3,'verdadero_falso','Los traits permiten reutilizar métodos en clases que no comparten herencia.','Los traits son un mecanismo de reutilización horizontal.',30,20,1,2),
(18,1,3,'opcion_multiple','¿Qué estándar PSR define la carga automática de clases?','PSR-4 define cómo mapear namespaces a rutas de archivo.',30,20,1,2),
(19,1,3,'opcion_multiple','¿Qué función registra un manejador personalizado de errores?','set_error_handler() recibe una función que atenderá los errores.',30,20,1,2),
(20,1,3,'verdadero_falso','Con PDO::ERRMODE_EXCEPTION, los errores de SQL lanzan PDOException.','Es el modo recomendado para controlar errores.',30,20,1,2),
(21,1,3,'opcion_multiple','¿Qué palabra clave de PHP 8.1 declara una propiedad que solo puede asignarse una vez?','readonly impide modificar la propiedad tras su inicialización.',30,20,1,2),
(22,2,1,'opcion_multiple','¿Qué palabra clave declara una variable que no puede reasignarse?','const crea una referencia que no se puede reasignar.',10,30,1,2),
(23,2,1,'opcion_multiple','¿Qué método muestra un mensaje en la consola del navegador?','console.log() escribe en la consola de desarrollador.',10,30,1,2),
(24,2,1,'verdadero_falso','JavaScript y Java son el mismo lenguaje.','Son lenguajes distintos; solo comparten parte del nombre.',10,30,1,2),
(25,2,1,'opcion_multiple','¿Qué resultado da typeof []?','Los arreglos son objetos; usa Array.isArray() para distinguirlos.',10,30,1,2),
(26,2,1,'verdadero_falso','El operador === compara valor y tipo.','Por eso 1 === "1" es false.',10,30,1,2),
(27,2,1,'opcion_multiple','¿Qué método agrega un elemento al final de un arreglo?','push() añade al final; pop() elimina el último.',10,30,1,2),
(28,2,1,'opcion_multiple','¿Cuál es la forma correcta de escribir un comentario de una línea?','// inicia un comentario de una línea.',10,30,1,2),
(29,2,2,'opcion_multiple','¿Qué método convierte un objeto JS en texto JSON?','stringify serializa; parse hace lo contrario.',20,25,1,2),
(30,2,2,'opcion_multiple','¿Qué método de arreglos crea uno nuevo aplicando una función a cada elemento?','map() transforma y devuelve un arreglo nuevo.',20,25,1,2),
(31,2,2,'verdadero_falso','Las funciones flecha (=>) tienen su propio this.','Las arrow functions heredan this del contexto donde se definen.',20,25,1,2),
(32,2,2,'opcion_multiple','¿Qué hace addEventListener("click", fn)?','Registra un manejador para el evento.',20,25,1,2),
(33,2,2,'opcion_multiple','¿Qué valor devuelve [1,2,3].includes(2)?','includes() indica si el elemento existe.',20,25,1,2),
(34,2,2,'verdadero_falso','fetch() devuelve una Promesa.','Se maneja con .then() o con async/await.',20,25,1,2),
(35,2,2,'opcion_multiple','¿Qué hace el operador de propagación (...) en [...a, ...b]?','El spread expande los elementos.',20,25,1,2),
(36,2,3,'opcion_multiple','¿Qué es una closure (clausura)?','La función conserva acceso a las variables de su ámbito léxico.',30,20,1,2),
(37,2,3,'opcion_multiple','¿En qué orden se ejecuta: console.log(1); setTimeout(()=>console.log(2),0); Promise.resolve().then(()=>console.log(3));','Las microtareas (promesas) se ejecutan antes que las macrotareas (setTimeout).',30,20,1,2),
(38,2,3,'verdadero_falso','Las declaraciones con let tienen alcance de bloque.','let y const respetan el bloque { }.',30,20,1,2),
(39,2,3,'opcion_multiple','¿Qué hace Object.freeze(obj)?','freeze vuelve inmutable (superficialmente) al objeto.',30,20,1,2),
(40,2,3,'opcion_multiple','¿Qué es el "event bubbling"?','Por eso existe stopPropagation().',30,20,1,2),
(41,2,3,'verdadero_falso','async/await es azúcar sintáctica sobre Promesas.','Una función async siempre devuelve una Promesa.',30,20,1,2),
(42,2,3,'opcion_multiple','¿Qué devuelve 0.1 + 0.2 === 0.3?','Por la precisión del punto flotante el resultado es 0.30000000000000004.',30,20,1,2),
(43,3,1,'opcion_multiple','¿Qué es Laravel?','Laravel es un framework PHP basado en MVC.',10,30,1,2),
(44,3,1,'opcion_multiple','¿Qué herramienta de consola trae Laravel?','php artisan ofrece comandos para generar código, migrar, etc.',10,30,1,2),
(45,3,1,'verdadero_falso','Laravel sigue el patrón MVC (Modelo-Vista-Controlador).','Separa datos, presentación y lógica de control.',10,30,1,2),
(46,3,1,'opcion_multiple','¿Cómo se llama el motor de plantillas de Laravel?','Las vistas Blade terminan en .blade.php.',10,30,1,2),
(47,3,1,'opcion_multiple','¿En qué archivo se definen normalmente las rutas web?','routes/web.php contiene las rutas con sesión y CSRF.',10,30,1,2),
(48,3,1,'verdadero_falso','Composer es el gestor de dependencias que usa Laravel.','Laravel se instala y actualiza con Composer.',10,30,1,2),
(49,3,1,'opcion_multiple','¿Qué archivo guarda las variables de entorno (BD, claves)?','.env no debe subirse al repositorio.',10,30,1,2),
(50,3,2,'opcion_multiple','¿Cómo se llama el ORM de Laravel?','Eloquent mapea tablas a modelos.',20,25,1,2),
(51,3,2,'opcion_multiple','¿Qué comando ejecuta las migraciones?','migrate aplica las migraciones pendientes.',20,25,1,2),
(52,3,2,'verdadero_falso','La directiva @csrf genera un token para proteger formularios.','Previene ataques Cross-Site Request Forgery.',20,25,1,2),
(53,3,2,'opcion_multiple','¿Qué método de Eloquent define una relación uno a muchos?','hasMany() se usa en el modelo "padre".',20,25,1,2),
(54,3,2,'opcion_multiple','¿Qué comando crea un controlador?','make:controller genera la clase en app/Http/Controllers.',20,25,1,2),
(55,3,2,'verdadero_falso','Los middleware filtran las peticiones HTTP antes de llegar al controlador.','Ejemplo: el middleware auth.',20,25,1,2),
(56,3,2,'opcion_multiple','¿Qué hace $request->validate([...])?','Si la validación falla lanza ValidationException.',20,25,1,2),
(57,3,3,'opcion_multiple','¿Qué es el Service Container de Laravel?','Resuelve dependencias automáticamente.',30,20,1,2),
(58,3,3,'opcion_multiple','¿Qué problema resuelve el "eager loading" con with()?','Carga relaciones en pocas consultas.',30,20,1,2),
(59,3,3,'verdadero_falso','Las colas (queues) permiten procesar tareas pesadas en segundo plano.','Por ejemplo, enviar correos sin bloquear la respuesta.',30,20,1,2),
(60,3,3,'opcion_multiple','¿Qué método de Eloquent evita la asignación masiva de campos no permitidos?','Protege contra mass assignment.',30,20,1,2),
(61,3,3,'opcion_multiple','¿Qué paquete oficial ofrece autenticación de APIs con tokens simples?','Sanctum maneja tokens de API y SPA.',30,20,1,2),
(62,3,3,'verdadero_falso','Los Policies sirven para organizar la lógica de autorización sobre un modelo.','Ej.: PostPolicy@update.',30,20,1,2),
(63,3,3,'opcion_multiple','¿Qué hace php artisan route:cache?','Útil en producción.',30,20,1,2);

INSERT INTO opciones (id,pregunta_id,texto,es_correcta) VALUES
(1,1,'&',0),
(2,1,'@',0),
(3,1,'$',1),
(4,1,'#',0),
(5,2,'print_screen',0),
(6,2,'write',0),
(7,2,'console.log',0),
(8,2,'echo',1),
(9,3,'Verdadero',1),
(10,3,'Falso',0),
(11,4,'Con el signo +',0),
(12,4,'Con el punto (.)',1),
(13,4,'Con la coma (,) únicamente',0),
(14,4,'Con &&',0),
(15,5,'Verdadero',1),
(16,5,'Falso',0),
(17,6,'total()',0),
(18,6,'size()',0),
(19,6,'count()',1),
(20,6,'length()',0),
(21,7,'$_FORM',0),
(22,7,'$_POST',1),
(23,7,'$_GET',0),
(24,7,'$_SEND',0),
(25,8,'cURL',0),
(26,8,'mbstring',0),
(27,8,'PDO',1),
(28,8,'GD',0),
(29,9,'Verdadero',1),
(30,9,'Falso',0),
(31,10,'implements',0),
(32,10,'uses',0),
(33,10,'inherits',0),
(34,10,'extends',1),
(35,11,'Reinicia el servidor',0),
(36,11,'Inicia o reanuda una sesión',1),
(37,11,'Cierra la conexión a la BD',0),
(38,11,'Borra las cookies',0),
(39,12,'Verdadero',0),
(40,12,'Falso',1),
(41,13,'strtoupper()',0),
(42,13,'md5()',0),
(43,13,'htmlspecialchars()',1),
(44,13,'trim()',0),
(45,14,'==',0),
(46,14,'<>',0),
(47,14,'=',0),
(48,14,'===',1),
(49,15,'abstract',0),
(50,15,'private',1),
(51,15,'public',0),
(52,15,'static',0),
(53,16,'Lanza una excepción',0),
(54,16,'Compara dos valores nulos',0),
(55,16,'Convierte a null',0),
(56,16,'Devuelve el primer operando si existe y no es null',1),
(57,17,'Verdadero',1),
(58,17,'Falso',0),
(59,18,'PSR-12',0),
(60,18,'PSR-7',0),
(61,18,'PSR-4',1),
(62,18,'PSR-1',0),
(63,19,'error_reporting()',0),
(64,19,'ini_get()',0),
(65,19,'set_error_handler()',1),
(66,19,'trigger_error()',0),
(67,20,'Verdadero',1),
(68,20,'Falso',0),
(69,21,'final',0),
(70,21,'static',0),
(71,21,'const',0),
(72,21,'readonly',1),
(73,22,'const',1),
(74,22,'let',0),
(75,22,'var',0),
(76,22,'static',0),
(77,23,'console.log()',1),
(78,23,'alert.log()',0),
(79,23,'print()',0),
(80,23,'echo()',0),
(81,24,'Verdadero',0),
(82,24,'Falso',1),
(83,25,'"undefined"',0),
(84,25,'"object"',1),
(85,25,'"array"',0),
(86,25,'"list"',0),
(87,26,'Verdadero',1),
(88,26,'Falso',0),
(89,27,'slice()',0),
(90,27,'push()',1),
(91,27,'shift()',0),
(92,27,'pop()',0),
(93,28,'** comentario',0),
(94,28,'<!-- comentario -->',0),
(95,28,'# comentario',0),
(96,28,'// comentario',1),
(97,29,'JSON.stringify()',1),
(98,29,'JSON.toText()',0),
(99,29,'JSON.parse()',0),
(100,29,'Object.json()',0),
(101,30,'forEach()',0),
(102,30,'map()',1),
(103,30,'find()',0),
(104,30,'filter()',0),
(105,31,'Verdadero',0),
(106,31,'Falso',1),
(107,32,'Crea un botón',0),
(108,32,'Hace clic automáticamente',0),
(109,32,'Elimina el evento click',0),
(110,32,'Ejecuta fn cada vez que se hace clic',1),
(111,33,'1',0),
(112,33,'true',1),
(113,33,'2',0),
(114,33,'false',0),
(115,34,'Verdadero',1),
(116,34,'Falso',0),
(117,35,'Compara a y b',0),
(118,35,'Une los elementos de a y b en un nuevo arreglo',1),
(119,35,'Multiplica a por b',0),
(120,35,'Elimina duplicados',0),
(121,36,'Un error de sintaxis',0),
(122,36,'Un método para cerrar ventanas',0),
(123,36,'Un tipo de bucle',0),
(124,36,'Una función que recuerda el ámbito donde fue creada',1),
(125,37,'1, 3, 2',1),
(126,37,'1, 2, 3',0),
(127,37,'2, 1, 3',0),
(128,37,'3, 1, 2',0),
(129,38,'Verdadero',1),
(130,38,'Falso',0),
(131,39,'Impide agregar, eliminar o modificar propiedades',1),
(132,39,'Copia el objeto',0),
(133,39,'Convierte el objeto en JSON',0),
(134,39,'Elimina el objeto',0),
(135,40,'Un evento que se repite infinitamente',0),
(136,40,'El evento se cancela solo',0),
(137,40,'Un error de memoria',0),
(138,40,'El evento se propaga del elemento hijo hacia sus ancestros',1),
(139,41,'Verdadero',1),
(140,41,'Falso',0),
(141,42,'true',0),
(142,42,'false',1),
(143,42,'NaN',0),
(144,42,'undefined',0),
(145,43,'Un navegador',0),
(146,43,'Una base de datos',0),
(147,43,'Un lenguaje de programación',0),
(148,43,'Un framework de PHP',1),
(149,44,'Artisan',1),
(150,44,'Gulp',0),
(151,44,'Composer',0),
(152,44,'Bash',0),
(153,45,'Verdadero',1),
(154,45,'Falso',0),
(155,46,'Razor',0),
(156,46,'Twig',0),
(157,46,'Blade',1),
(158,46,'Smarty',0),
(159,47,'app/routes.php',0),
(160,47,'public/index.php',0),
(161,47,'routes/web.php',1),
(162,47,'config/web.php',0),
(163,48,'Verdadero',1),
(164,48,'Falso',0),
(165,49,'config.ini',0),
(166,49,'settings.php',0),
(167,49,'.env',1),
(168,49,'env.json',0),
(169,50,'Doctrine',0),
(170,50,'Sequelize',0),
(171,50,'Eloquent',1),
(172,50,'Hibernate',0),
(173,51,'php artisan migrate',1),
(174,51,'composer migrate',0),
(175,51,'php artisan db:run',0),
(176,51,'php artisan make:db',0),
(177,52,'Verdadero',1),
(178,52,'Falso',0),
(179,53,'hasOne()',0),
(180,53,'belongsToMany()',0),
(181,53,'morphTo()',0),
(182,53,'hasMany()',1),
(183,54,'php artisan make:controller',1),
(184,54,'php artisan new:controller',0),
(185,54,'php artisan controller',0),
(186,54,'composer make:controller',0),
(187,55,'Verdadero',1),
(188,55,'Falso',0),
(189,56,'Valida los datos y redirige con errores si fallan',1),
(190,56,'Encripta la petición',0),
(191,56,'Borra la sesión',0),
(192,56,'Guarda en la BD',0),
(193,57,'Una herramienta para gestionar dependencias e inyección',1),
(194,57,'Un contenedor Docker',0),
(195,57,'Un servidor web',0),
(196,57,'Una tabla de la BD',0),
(197,58,'Los errores 404',0),
(198,58,'El caché del navegador',0),
(199,58,'El problema N+1 de consultas',1),
(200,58,'La carga de imágenes',0),
(201,59,'Verdadero',1),
(202,59,'Falso',0),
(203,60,'Usar ->first()',0),
(204,60,'Usar ->toArray()',0),
(205,60,'Definir $fillable o $guarded',1),
(206,60,'Usar DB::raw()',0),
(207,61,'Telescope',0),
(208,61,'Dusk',0),
(209,61,'Sanctum',1),
(210,61,'Horizon',0),
(211,62,'Verdadero',1),
(212,62,'Falso',0),
(213,63,'Compila las rutas para mejorar el rendimiento',1),
(214,63,'Lista las rutas',0),
(215,63,'Crea una ruta nueva',0),
(216,63,'Borra todas las rutas',0);

INSERT INTO qr_sets (id,codigo,nombre,tema_id,nivel_id,activo,creado_por) VALUES
(1,'PHPINICIO1','Reto rápido PHP para principiantes',1,1,1,1),
(2,'JSFERIA001','Desafío JavaScript - Feria tecnológica',2,1,1,1);

INSERT INTO qr_set_preguntas (qr_set_id,pregunta_id) VALUES (1,1),(1,2),(1,3),(1,4),(1,5),(2,22),(2,23),(2,24),(2,25),(2,26);

INSERT INTO jugadores (id,nombre,alias,correo,password_hash,avatar_id,puntos_totales,ultimo_acceso,creado_en) VALUES
(1,'Ana Rodríguez','ana','ana@correo.com','$2y$10$9LcrglYhqXnMrgYmcrBntenZSRBqcdbQx6NMgFHKQ49KMglO1T2vq',1,520,'2026-11-28 10:00:00','2026-11-01 08:00:00'),
(2,'Luis Castillo','luis','luis@correo.com','$2y$10$9LcrglYhqXnMrgYmcrBntenZSRBqcdbQx6NMgFHKQ49KMglO1T2vq',3,190,'2026-11-28 10:00:00','2026-11-02 08:00:00'),
(3,'María Pérez','maria','maria@correo.com','$2y$10$9LcrglYhqXnMrgYmcrBntenZSRBqcdbQx6NMgFHKQ49KMglO1T2vq',2,50,'2026-11-28 10:00:00','2026-11-03 08:00:00'),
(4,'Carlos Gómez','carlos','carlos@correo.com','$2y$10$9LcrglYhqXnMrgYmcrBntenZSRBqcdbQx6NMgFHKQ49KMglO1T2vq',4,30,'2026-11-28 10:00:00','2026-11-04 08:00:00'),
(5,'Sofía Herrera','sofia','sofia@correo.com','$2y$10$9LcrglYhqXnMrgYmcrBntenZSRBqcdbQx6NMgFHKQ49KMglO1T2vq',6,50,'2026-11-28 10:00:00','2026-11-05 08:00:00');

INSERT INTO partidas (id,jugador_id,tema_id,nivel_id,qr_set_id,total_preguntas,correctas,puntaje,porcentaje,aprobada,estado,inicio,fin,duracion_seg) VALUES
(1,1,1,1,NULL,5,4,40,80,1,'finalizada','2026-11-03 09:00:00','2026-11-03 09:01:21',81),
(2,1,1,2,NULL,5,3,60,60,0,'finalizada','2026-11-05 10:43:00','2026-11-05 10:43:40',40),
(3,1,1,2,NULL,5,4,80,80,1,'finalizada','2026-11-06 11:10:00','2026-11-06 11:10:56',56),
(4,1,2,1,NULL,5,5,50,100,1,'finalizada','2026-11-08 15:13:00','2026-11-08 15:13:56',56),
(5,1,1,3,NULL,5,3,90,60,0,'finalizada','2026-11-10 16:30:00','2026-11-10 16:30:59',59),
(6,2,2,1,NULL,5,2,20,40,0,'finalizada','2026-11-04 14:09:00','2026-11-04 14:09:57',57),
(7,2,2,1,NULL,5,4,40,80,1,'finalizada','2026-11-07 14:34:00','2026-11-07 14:34:55',55),
(8,2,2,2,NULL,5,3,60,60,0,'finalizada','2026-11-12 18:01:00','2026-11-12 18:01:41',41),
(9,2,3,1,NULL,5,2,20,40,0,'finalizada','2026-11-13 19:30:00','2026-11-13 19:31:07',67),
(10,3,3,1,NULL,5,2,20,40,0,'finalizada','2026-11-09 08:07:00','2026-11-09 08:07:57',57),
(11,3,3,1,NULL,5,1,10,20,0,'finalizada','2026-11-11 08:10:00','2026-11-11 08:11:00',60),
(12,3,1,1,NULL,5,2,20,40,0,'finalizada','2026-11-14 09:35:00','2026-11-14 09:35:38',38),
(13,4,1,1,NULL,5,2,20,40,0,'finalizada','2026-11-15 20:15:00','2026-11-15 20:16:13',73),
(14,4,2,1,NULL,5,1,10,20,0,'finalizada','2026-11-16 21:33:00','2026-11-16 21:33:55',55),
(15,5,2,1,NULL,5,2,20,40,0,'finalizada','2026-11-17 10:11:00','2026-11-17 10:12:08',68),
(16,5,1,1,NULL,5,1,10,20,0,'finalizada','2026-11-18 11:03:00','2026-11-18 11:04:07',67),
(17,5,3,1,NULL,5,2,20,40,0,'finalizada','2026-11-19 12:20:00','2026-11-19 12:21:05',65);

INSERT INTO respuestas (id,partida_id,pregunta_id,opcion_id,es_correcta,puntos,tiempo_ms,respondida_en) VALUES
(1,1,2,8,1,10,10981,'2026-11-03 09:00:10'),
(2,1,4,12,1,10,18237,'2026-11-03 09:00:29'),
(3,1,5,15,1,10,17770,'2026-11-03 09:00:46'),
(4,1,3,9,1,10,16279,'2026-11-03 09:01:03'),
(5,1,6,17,0,0,17828,'2026-11-03 09:01:21'),
(6,2,14,45,0,0,6019,'2026-11-05 10:43:06'),
(7,2,12,40,1,20,8122,'2026-11-05 10:43:14'),
(8,2,11,36,1,20,6103,'2026-11-05 10:43:20'),
(9,2,13,43,1,20,8420,'2026-11-05 10:43:28'),
(10,2,9,30,0,0,12219,'2026-11-05 10:43:40'),
(11,3,8,27,1,20,10957,'2026-11-06 11:10:10'),
(12,3,10,31,0,0,15055,'2026-11-06 11:10:26'),
(13,3,12,40,1,20,5417,'2026-11-06 11:10:31'),
(14,3,14,48,1,20,6152,'2026-11-06 11:10:37'),
(15,3,11,36,1,20,19325,'2026-11-06 11:10:56'),
(16,4,26,87,1,10,5389,'2026-11-08 15:13:05'),
(17,4,25,84,1,10,17408,'2026-11-08 15:13:22'),
(18,4,23,77,1,10,11496,'2026-11-08 15:13:34'),
(19,4,24,82,1,10,11134,'2026-11-08 15:13:45'),
(20,4,28,96,1,10,11370,'2026-11-08 15:13:56'),
(21,5,17,58,0,0,14959,'2026-11-10 16:30:14'),
(22,5,15,50,1,30,6878,'2026-11-10 16:30:21'),
(23,5,16,56,1,30,9862,'2026-11-10 16:30:31'),
(24,5,20,68,0,0,15154,'2026-11-10 16:30:46'),
(25,5,21,72,1,30,12426,'2026-11-10 16:30:59'),
(26,6,27,89,0,0,18380,'2026-11-04 14:09:18'),
(27,6,26,87,1,10,6236,'2026-11-04 14:09:24'),
(28,6,22,74,0,0,9327,'2026-11-04 14:09:33'),
(29,6,24,81,0,0,16147,'2026-11-04 14:09:50'),
(30,6,25,84,1,10,7150,'2026-11-04 14:09:57'),
(31,7,26,87,1,10,6775,'2026-11-07 14:34:06'),
(32,7,28,96,1,10,11980,'2026-11-07 14:34:18'),
(33,7,24,82,1,10,11573,'2026-11-07 14:34:30'),
(34,7,23,78,0,0,9325,'2026-11-07 14:34:39'),
(35,7,27,90,1,10,15476,'2026-11-07 14:34:55'),
(36,8,29,97,1,20,10974,'2026-11-12 18:01:10'),
(37,8,31,105,0,0,6319,'2026-11-12 18:01:17'),
(38,8,32,110,1,20,8612,'2026-11-12 18:01:25'),
(39,8,34,115,1,20,6673,'2026-11-12 18:01:32'),
(40,8,35,117,0,0,8716,'2026-11-12 18:01:41'),
(41,9,44,150,0,0,16601,'2026-11-13 19:30:16'),
(42,9,45,154,0,0,14037,'2026-11-13 19:30:30'),
(43,9,49,167,1,10,4889,'2026-11-13 19:30:35'),
(44,9,46,157,1,10,17174,'2026-11-13 19:30:52'),
(45,9,48,164,0,0,14323,'2026-11-13 19:31:07'),
(46,10,46,155,0,0,11088,'2026-11-09 08:07:11'),
(47,10,48,163,1,10,10076,'2026-11-09 08:07:21'),
(48,10,44,149,1,10,15679,'2026-11-09 08:07:36'),
(49,10,49,165,0,0,4891,'2026-11-09 08:07:41'),
(50,10,43,145,0,0,15375,'2026-11-09 08:07:57'),
(51,11,44,149,1,10,14268,'2026-11-11 08:10:14'),
(52,11,49,165,0,0,18859,'2026-11-11 08:10:33'),
(53,11,43,145,0,0,9241,'2026-11-11 08:10:42'),
(54,11,48,164,0,0,6054,'2026-11-11 08:10:48'),
(55,11,45,154,0,0,12489,'2026-11-11 08:11:00'),
(56,12,2,5,0,0,3958,'2026-11-14 09:35:03'),
(57,12,1,1,0,0,7626,'2026-11-14 09:35:11'),
(58,12,6,19,1,10,6986,'2026-11-14 09:35:18'),
(59,12,5,16,0,0,8299,'2026-11-14 09:35:26'),
(60,12,3,9,1,10,11711,'2026-11-14 09:35:38'),
(61,13,7,21,0,0,18207,'2026-11-15 20:15:18'),
(62,13,5,16,0,0,11006,'2026-11-15 20:15:29'),
(63,13,3,9,1,10,14353,'2026-11-15 20:15:43'),
(64,13,6,19,1,10,13057,'2026-11-15 20:15:56'),
(65,13,4,11,0,0,16853,'2026-11-15 20:16:13'),
(66,14,25,83,0,0,13470,'2026-11-16 21:33:13'),
(67,14,26,88,0,0,3564,'2026-11-16 21:33:17'),
(68,14,23,78,0,0,16214,'2026-11-16 21:33:33'),
(69,14,27,90,1,10,16593,'2026-11-16 21:33:49'),
(70,14,24,81,0,0,5954,'2026-11-16 21:33:55'),
(71,15,23,78,0,0,16349,'2026-11-17 10:11:16'),
(72,15,25,84,1,10,16222,'2026-11-17 10:11:32'),
(73,15,26,88,0,0,5238,'2026-11-17 10:11:37'),
(74,15,22,74,0,0,17970,'2026-11-17 10:11:55'),
(75,15,24,82,1,10,12679,'2026-11-17 10:12:08'),
(76,16,2,5,0,0,15951,'2026-11-18 11:03:15'),
(77,16,7,22,1,10,18147,'2026-11-18 11:03:34'),
(78,16,3,10,0,0,18450,'2026-11-18 11:03:52'),
(79,16,1,1,0,0,4538,'2026-11-18 11:03:57'),
(80,16,4,11,0,0,10762,'2026-11-18 11:04:07'),
(81,17,47,161,1,10,11819,'2026-11-19 12:20:11'),
(82,17,49,167,1,10,18925,'2026-11-19 12:20:30'),
(83,17,48,164,0,0,7557,'2026-11-19 12:20:38'),
(84,17,44,150,0,0,14955,'2026-11-19 12:20:53'),
(85,17,45,154,0,0,12072,'2026-11-19 12:21:05');

INSERT INTO jugador_premios (jugador_id,premio_id,partida_id,obtenido_en) VALUES
(1,1,1,'2026-11-03 09:01:21'),
(1,2,3,'2026-11-06 11:10:56'),
(1,4,4,'2026-11-08 15:13:56'),
(2,4,7,'2026-11-07 14:34:55');

INSERT INTO calificaciones (jugador_id,tema_id,valoracion,comentario,sugerencia_tema) VALUES
(1,1,'bastante','Las preguntas de PHP avanzado están muy buenas.','Python'),
(1,NULL,'mucho','Me encantan las insignias y el sonido.',NULL),
(2,2,'mucho','Buen nivel de dificultad.','TypeScript'),
(3,3,'regular','Me costó el nivel principiante.','Bases de datos SQL'),
(5,NULL,'bastante','Muy útil para estudiar.','Git y GitHub');

INSERT INTO noticias (titulo,resumen,contenido,publicada) VALUES
('La gamificación gana terreno en la capacitación corporativa','Cada vez más empresas usan juegos y trivias para entrenar a su personal.','Las organizaciones están incorporando dinámicas de juego —puntos, niveles e insignias— en sus programas de formación. Las trivias permiten repasar contenidos en sesiones cortas, medir el avance de cada colaborador y detectar a tiempo los temas que necesitan refuerzo.',1),
('Aprender en sesiones cortas: el microaprendizaje','Bloques de 5 minutos ayudan a retener mejor la información.','El microaprendizaje propone dividir el contenido en piezas pequeñas. Una ronda de cinco preguntas encaja perfectamente con este enfoque: el jugador practica, recibe retroalimentación inmediata y vuelve a intentarlo cuando quiera.',1),
('Códigos QR en el aula','Los docentes comparten retos con solo escanear un código.','Con un código QR los estudiantes acceden a un set de preguntas desde su teléfono, sin escribir direcciones largas. Es ideal para ferias, talleres y clases presenciales.',1),
('Nueva versión del Sistema de Trivias','Ya disponibles los temas PHP, JavaScript y Laravel con tres niveles.','Esta versión incluye niveles Principiante, Novato y Experto, premios por nivel, ranking entre jugadores y reportes descargables en Excel para los administradores.',1);

INSERT INTO contactos (nombre,correo,asunto,mensaje) VALUES ('Profesor Demo','profe@utp.ac.pa','Solicitud de demostración','Me gustaría usar el sistema en mi curso de Desarrollo Web.');
