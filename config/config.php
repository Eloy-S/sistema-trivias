<?php
/**
 * Configuración general del Sistema de Trivias.
 * Cambia los datos de conexión según tu instalación (XAMPP usa root sin clave).
 * También se pueden sobrescribir con variables de entorno (DB_HOST, DB_USER, ...).
 */
return [
    'app' => [
        'nombre'                => 'TriviaLab',
        // 'desarrollo' muestra TODOS los errores en pantalla; 'produccion' los oculta y solo los registra.
        'entorno'               => getenv('APP_ENV') ?: 'desarrollo',
        'zona_horaria'          => 'America/Panama',
        'preguntas_por_partida' => 5,
        'max_intentos_login'    => 5,
        'bloqueo_minutos'       => 5,
    ],
    'db' => [
        'host'    => getenv('DB_HOST') ?: '127.0.0.1',
        'puerto'  => (int) (getenv('DB_PORT') ?: 3306),
        'nombre'  => getenv('DB_NAME') ?: 'trivias_db',
        'usuario' => getenv('DB_USER') ?: 'root',
        'clave'   => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
        'charset' => 'utf8mb4',
    ],
];
