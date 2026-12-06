<?php
namespace App\Core;

/**
 * Arranque de la aplicación: configuración, errores, sesión y enrutamiento.
 */
final class App
{
    private static array $config = [];

    public static function iniciar(): void
    {
        self::$config = require BASE_PATH . '/config/config.php';
        date_default_timezone_set(self::config('app.zona_horaria', 'America/Panama'));

        ManejadorErrores::registrar(self::config('app.entorno') === 'desarrollo');
        Sesion::iniciar();

        $rutas = require BASE_PATH . '/routes/web.php';
        (new Router($rutas))->despachar($_GET['r'] ?? 'inicio', $_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    /** Lee un valor de configuración con notación de puntos: config('db.host') */
    public static function config(string $clave, mixed $defecto = null): mixed
    {
        $valor = self::$config;
        foreach (explode('.', $clave) as $parte) {
            if (!is_array($valor) || !array_key_exists($parte, $valor)) {
                return $defecto;
            }
            $valor = $valor[$parte];
        }
        return $valor;
    }

    public static function esDesarrollo(): bool
    {
        return self::config('app.entorno') === 'desarrollo';
    }
}
