# 🎮 TriviaLab — Sistema de Trivias

Proyecto semestral de **Desarrollo Web** · Universidad Tecnológica de Panamá · FISC · Grupo **1S3122** · II Semestre 2026

Aplicación web en **PHP 8 + MySQL** con arquitectura **MVC** para capacitar mediante trivias. Los jugadores eligen un tema (PHP, JavaScript, Laravel…), avanzan por los niveles **Principiante → Novato → Experto**, ganan insignias, compiten en un ranking y pueden entrar a retos escaneando un **código QR**. Los administradores gestionan todo el contenido y descargan **reportes en Excel**.

| | Enlace |
|---|---|
| 🎬 **Video explicativo** | `https://youtu.be/<id-del-video>` |
| 💾 **Backup de la base de datos** | [`database/trivias_db.sql`](database/trivias_db.sql) |
| 📘 **Documentación UML** | [`docs/DOCUMENTACION.md`](docs/DOCUMENTACION.md) · versión visual: [`docs/documentacion.html`](docs/documentacion.html) |
| 👥 **Integrantes** | _(nombre, cédula)_ · _(nombre, cédula)_ · _(nombre, cédula)_ |

## Resumen

- **Página pública**: información del software, por qué usar trivias en capacitaciones, noticias, contacto y registro de jugadores.
- **Jugador**: panel con puntos y barras de avance por tema/nivel, partidas de 5 preguntas (opción múltiple o verdadero/falso) contra reloj, sonido, imágenes animadas según los aciertos (5/5, 4/5…), premios, ranking contra otros jugadores, avatar propio y calificación de temas.
- **Panel administrativo**: login con control de errores, usuarios (cédula no editable), temas, niveles, preguntas, premios, avatares (activar/desactivar sin borrar), retos QR, noticias, mensajes, reportes con tiempos y exportación a Excel, bitácora de errores.
- **Técnica**: MVC, conexión **Singleton**, interfaces `CrudInterface` y `ExportadorInterface`, clase `Validador` (sanitiza y valida), `ManejadorErrores` (muestra todos los errores en desarrollo), CSRF, contraseñas con bcrypt, jQuery DataTables, Chart.js. **Todas las librerías están incluidas** en `public/assets/vendor`: funciona sin Internet.

## Instalación rápida (XAMPP)

1. Copia la carpeta `sistema-trivias` en `C:\xampp\htdocs\`.
2. Inicia **Apache** y **MySQL** en el panel de XAMPP.
3. En `http://localhost/phpmyadmin` → **Importar** → `database/trivias_db.sql`.
4. (Para exportar `.xlsx`) en `C:\xampp\php\php.ini` quita el `;` de `extension=zip` y reinicia Apache.
5. Abre **http://localhost/sistema-trivias/public/**

Si tu MySQL tiene contraseña, cámbiala en `config/config.php`.

### Con WampServer

Funciona igual. Diferencias:

- Carpeta: `C:\wamp64\www\sistema-trivias` → abre `http://localhost/sistema-trivias/public/`.
- Versión de PHP: icono de WAMP → **PHP → Versión** → elige **8.1 o superior**.
- Extensión zip: icono → **PHP → Extensiones PHP** → marca `zip`.
- Puerto: WAMP trae MySQL y MariaDB a la vez, cada uno en un puerto (3306, 3307 o 3308). Mira cuál usas en el icono → **MySQL** (o **MariaDB**) y, si no es 3306, cámbialo en `'puerto'` de `config/config.php`. Importa el `.sql` en ese mismo servidor desde phpMyAdmin.
- QR desde el celular: WAMP solo acepta visitas de la propia PC. En `C:\wamp64\bin\apache\apache2.x.x\conf\extra\httpd-vhosts.conf` cambia `Require local` por `Require all granted` y reinicia los servicios.

### Usuarios de prueba

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrativo | admin@trivias.com | `Admin123*` |
| Operativo | operador@trivias.com | `Operador123*` |
| Jugadores | ana · luis · maria · carlos · sofia | `Jugador123*` |

Panel administrativo: `http://localhost/sistema-trivias/public/index.php?r=admin/login`

## Estructura

```text
app/Core/         App, Router, Conexion (Singleton), Validador, ManejadorErrores, ExportadorXlsx/Csv, Sesion, Csrf
app/Interfaces/   CrudInterface, ExportadorInterface
app/Models/       Modelo (abstracto) + Usuario, Jugador, Tema, Nivel, Pregunta, Premio, Avatar, Partida, QrSet, ...
app/Controllers/  Públicos, jugador y Admin/
app/Views/        layouts, parciales y vistas por módulo
config/           config.php
database/         trivias_db.sql (script + datos de ejemplo)
docs/             Documentación UML
public/           index.php (Front Controller), assets (css, js, img, vendor), uploads
routes/web.php    Tabla de rutas
storage/logs/     Bitácora de errores
```
