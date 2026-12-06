<?php
namespace App\Core;

use ErrorException;
use Throwable;

/**
 * Control de errores centralizado.
 *
 *  - En DESARROLLO: error_reporting(E_ALL) y display_errors = 1. Cualquier error, aviso
 *    o excepción se muestra en una página detallada (mensaje, archivo, línea, traza, petición).
 *  - En PRODUCCIÓN: se muestra un mensaje amable y el detalle queda solo en el log.
 *  - SIEMPRE se registra en storage/logs/errores.log (visible desde Admin > Bitácora de errores).
 */
final class ManejadorErrores
{
    private static bool $mostrarDetalle = true;
    public const ARCHIVO_LOG = BASE_PATH . '/storage/logs/errores.log';

    public static function registrar(bool $desarrollo): void
    {
        self::$mostrarDetalle = $desarrollo;

        error_reporting(E_ALL);
        ini_set('display_errors', $desarrollo ? '1' : '0');
        ini_set('display_startup_errors', $desarrollo ? '1' : '0');
        ini_set('log_errors', '1');
        ini_set('error_log', self::ARCHIVO_LOG);

        // Los avisos/notices/warnings se convierten en excepciones para no pasar desapercibidos.
        set_error_handler(function (int $nivel, string $mensaje, string $archivo = '', int $linea = 0): bool {
            if (!(error_reporting() & $nivel)) {
                return false;
            }
            throw new ErrorException($mensaje, 0, $nivel, $archivo, $linea);
        });

        set_exception_handler([self::class, 'manejarExcepcion']);

        // Errores fatales (memoria, sintaxis en include, etc.)
        register_shutdown_function(function (): void {
            $e = error_get_last();
            if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
                self::manejarExcepcion(new ErrorException($e['message'], 0, $e['type'], $e['file'], $e['line']));
            }
        });
    }

    public static function manejarExcepcion(Throwable $e): void
    {
        self::log($e);
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        if (!headers_sent()) {
            http_response_code($e instanceof HttpException ? $e->getCode() : 500);
        }

        // Peticiones AJAX/JSON: responder en JSON
        $esJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
               || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
        if ($esJson) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok'    => false,
                'error' => self::$mostrarDetalle || $e instanceof HttpException ? $e->getMessage() : 'Ocurrió un error interno.',
                'detalle' => self::$mostrarDetalle ? ['archivo' => $e->getFile(), 'linea' => $e->getLine(), 'tipo' => get_class($e)] : null,
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $detalle = self::$mostrarDetalle;
        $codigo  = $e instanceof HttpException ? $e->getCode() : 500;
        require BASE_PATH . '/app/Views/errores/error.php';
    }

    public static function log(Throwable $e): void
    {
        $dir = dirname(self::ARCHIVO_LOG);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $linea = sprintf("[%s] %s: %s en %s:%d | %s %s\n",
            date('Y-m-d H:i:s'), get_class($e), $e->getMessage(), $e->getFile(), $e->getLine(),
            $_SERVER['REQUEST_METHOD'] ?? 'CLI', $_SERVER['REQUEST_URI'] ?? '');
        @file_put_contents(self::ARCHIVO_LOG, $linea, FILE_APPEND | LOCK_EX);
    }

    /** Nombre legible del nivel de error PHP. */
    public static function nombreNivel(Throwable $e): string
    {
        if (!$e instanceof ErrorException) {
            return get_class($e);
        }
        return match ($e->getSeverity()) {
            E_WARNING, E_USER_WARNING => 'Warning',
            E_NOTICE, E_USER_NOTICE   => 'Notice',
            E_DEPRECATED, E_USER_DEPRECATED => 'Deprecated',
            E_PARSE   => 'Parse error',
            E_ERROR, E_USER_ERROR => 'Fatal error',
            default   => 'Error',
        };
    }
}
