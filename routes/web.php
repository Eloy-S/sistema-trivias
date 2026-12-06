<?php
/**
 * Tabla de rutas:  'MÉTODO ruta' => [Controlador, 'acción']
 * Se accede con index.php?r=ruta
 */
use App\Controllers\InicioController;
use App\Controllers\JugadorAuthController;
use App\Controllers\JuegoController;
use App\Controllers\PerfilController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\UsuariosController;
use App\Controllers\Admin\TemasController;
use App\Controllers\Admin\NivelesController;
use App\Controllers\Admin\PreguntasController;
use App\Controllers\Admin\PremiosController;
use App\Controllers\Admin\AvataresController;
use App\Controllers\Admin\QrController;
use App\Controllers\Admin\NoticiasController;
use App\Controllers\Admin\ReportesController;
use App\Controllers\Admin\SistemaController;

return [
    /* ---------------- Página pública ---------------- */
    'GET inicio'              => [InicioController::class, 'index'],
    'GET noticia'             => [InicioController::class, 'noticia'],
    'POST contacto'           => [InicioController::class, 'contacto'],

    /* ---------------- Jugadores: registro / login ---------------- */
    'GET jugador/registro'    => [JugadorAuthController::class, 'registro'],
    'POST jugador/registro'   => [JugadorAuthController::class, 'registrar'],
    'GET jugador/login'       => [JugadorAuthController::class, 'login'],
    'POST jugador/login'      => [JugadorAuthController::class, 'autenticar'],
    'POST jugador/salir'      => [JugadorAuthController::class, 'salir'],

    /* ---------------- Juego ---------------- */
    'GET jugar'               => [JuegoController::class, 'panel'],
    'GET jugar/tema'          => [JuegoController::class, 'tema'],
    'POST jugar/iniciar'      => [JuegoController::class, 'iniciar'],
    'GET jugar/partida'       => [JuegoController::class, 'partida'],
    'GET jugar/api/preguntas' => [JuegoController::class, 'apiPreguntas'],
    'POST jugar/api/responder' => [JuegoController::class, 'apiResponder'],
    'POST jugar/api/finalizar' => [JuegoController::class, 'apiFinalizar'],
    'GET jugar/resultado'     => [JuegoController::class, 'resultado'],
    'GET jugar/ranking'       => [JuegoController::class, 'ranking'],
    'GET qr'                  => [JuegoController::class, 'qr'],
    'POST qr/iniciar'         => [JuegoController::class, 'qrIniciar'],

    /* ---------------- Perfil del jugador ---------------- */
    'GET perfil'              => [PerfilController::class, 'index'],
    'POST perfil/avatar'      => [PerfilController::class, 'elegirAvatar'],
    'POST perfil/avatar/subir' => [PerfilController::class, 'subirAvatar'],
    'POST perfil/avatar/estado' => [PerfilController::class, 'estadoAvatar'],
    'GET perfil/premios'      => [PerfilController::class, 'premios'],
    'GET perfil/calificar'    => [PerfilController::class, 'calificar'],
    'POST perfil/calificar'   => [PerfilController::class, 'guardarCalificacion'],

    /* ---------------- Panel administrativo ---------------- */
    'GET admin/login'         => [AuthController::class, 'login'],
    'POST admin/login'        => [AuthController::class, 'autenticar'],
    'POST admin/salir'        => [AuthController::class, 'salir'],
    'GET admin'               => [DashboardController::class, 'index'],

    'GET admin/usuarios'          => [UsuariosController::class, 'index'],
    'GET admin/usuarios/crear'    => [UsuariosController::class, 'crear'],
    'POST admin/usuarios/guardar' => [UsuariosController::class, 'guardar'],
    'GET admin/usuarios/ver'      => [UsuariosController::class, 'ver'],
    'GET admin/usuarios/editar'   => [UsuariosController::class, 'editar'],
    'POST admin/usuarios/actualizar' => [UsuariosController::class, 'actualizar'],
    'POST admin/usuarios/estado'  => [UsuariosController::class, 'estado'],

    'GET admin/temas'             => [TemasController::class, 'index'],
    'GET admin/temas/crear'       => [TemasController::class, 'crear'],
    'POST admin/temas/guardar'    => [TemasController::class, 'guardar'],
    'GET admin/temas/editar'      => [TemasController::class, 'editar'],
    'POST admin/temas/actualizar' => [TemasController::class, 'actualizar'],
    'POST admin/temas/eliminar'   => [TemasController::class, 'eliminar'],

    'GET admin/niveles'             => [NivelesController::class, 'index'],
    'GET admin/niveles/crear'       => [NivelesController::class, 'crear'],
    'POST admin/niveles/guardar'    => [NivelesController::class, 'guardar'],
    'GET admin/niveles/editar'      => [NivelesController::class, 'editar'],
    'POST admin/niveles/actualizar' => [NivelesController::class, 'actualizar'],
    'POST admin/niveles/eliminar'   => [NivelesController::class, 'eliminar'],

    'GET admin/preguntas'             => [PreguntasController::class, 'index'],
    'GET admin/preguntas/crear'       => [PreguntasController::class, 'crear'],
    'POST admin/preguntas/guardar'    => [PreguntasController::class, 'guardar'],
    'GET admin/preguntas/editar'      => [PreguntasController::class, 'editar'],
    'POST admin/preguntas/actualizar' => [PreguntasController::class, 'actualizar'],
    'POST admin/preguntas/estado'     => [PreguntasController::class, 'estado'],
    'POST admin/preguntas/eliminar'   => [PreguntasController::class, 'eliminar'],

    'GET admin/premios'             => [PremiosController::class, 'index'],
    'GET admin/premios/crear'       => [PremiosController::class, 'crear'],
    'POST admin/premios/guardar'    => [PremiosController::class, 'guardar'],
    'GET admin/premios/editar'      => [PremiosController::class, 'editar'],
    'POST admin/premios/actualizar' => [PremiosController::class, 'actualizar'],
    'POST admin/premios/eliminar'   => [PremiosController::class, 'eliminar'],

    'GET admin/avatares'             => [AvataresController::class, 'index'],
    'GET admin/avatares/crear'       => [AvataresController::class, 'crear'],
    'POST admin/avatares/guardar'    => [AvataresController::class, 'guardar'],
    'GET admin/avatares/editar'      => [AvataresController::class, 'editar'],
    'POST admin/avatares/actualizar' => [AvataresController::class, 'actualizar'],
    'POST admin/avatares/estado'     => [AvataresController::class, 'estado'],

    'GET admin/qr'               => [QrController::class, 'index'],
    'GET admin/qr/crear'         => [QrController::class, 'crear'],
    'POST admin/qr/guardar'      => [QrController::class, 'guardar'],
    'GET admin/qr/editar'        => [QrController::class, 'editar'],
    'POST admin/qr/actualizar'   => [QrController::class, 'actualizar'],
    'POST admin/qr/eliminar'     => [QrController::class, 'eliminar'],
    'GET admin/qr/ver'           => [QrController::class, 'ver'],

    'GET admin/noticias'             => [NoticiasController::class, 'index'],
    'GET admin/noticias/crear'       => [NoticiasController::class, 'crear'],
    'POST admin/noticias/guardar'    => [NoticiasController::class, 'guardar'],
    'GET admin/noticias/editar'      => [NoticiasController::class, 'editar'],
    'POST admin/noticias/actualizar' => [NoticiasController::class, 'actualizar'],
    'POST admin/noticias/eliminar'   => [NoticiasController::class, 'eliminar'],

    'GET admin/reportes'              => [ReportesController::class, 'index'],
    'GET admin/reportes/excel'        => [ReportesController::class, 'excel'],
    'GET admin/reportes/calificaciones' => [ReportesController::class, 'calificaciones'],
    'GET admin/jugadores'             => [ReportesController::class, 'jugadores'],

    'GET admin/contactos'        => [SistemaController::class, 'contactos'],
    'POST admin/contactos/leido' => [SistemaController::class, 'marcarLeido'],
    'GET admin/errores'          => [SistemaController::class, 'errores'],
    'POST admin/errores/limpiar' => [SistemaController::class, 'limpiarErrores'],
    'GET admin/errores/probar'   => [SistemaController::class, 'probarError'],
];
