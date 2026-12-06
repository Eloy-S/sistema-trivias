<?php
namespace App\Core;

/**
 * Manejo de la sesión: usuario administrativo, jugador, mensajes flash y datos antiguos de formularios.
 */
final class Sesion
{
    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name('TRIVIASESSID');
            session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
            session_start();
        }
    }

    public static function get(string $clave, mixed $defecto = null): mixed
    {
        return $_SESSION[$clave] ?? $defecto;
    }

    public static function set(string $clave, mixed $valor): void
    {
        $_SESSION[$clave] = $valor;
    }

    public static function quitar(string $clave): void
    {
        unset($_SESSION[$clave]);
    }

    public static function regenerar(): void
    {
        session_regenerate_id(true);
    }

    /* ---------- Mensajes flash (se muestran una sola vez) ---------- */
    public static function flash(string $tipo, string $mensaje): void
    {
        $_SESSION['_flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
    }

    public static function obtenerFlash(): array
    {
        $f = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $f;
    }

    /* ---------- Datos y errores de formularios ---------- */
    public static function guardarFormulario(array $viejos, array $errores): void
    {
        unset($viejos['password'], $viejos['password_confirmacion'], $viejos['_csrf']);
        $_SESSION['_old'] = $viejos;
        $_SESSION['_errores'] = $errores;
    }

    public static function viejo(string $campo, mixed $defecto = ''): mixed
    {
        return $_SESSION['_old'][$campo] ?? $defecto;
    }

    public static function errores(): array
    {
        return $_SESSION['_errores'] ?? [];
    }

    public static function limpiarFormulario(): void
    {
        unset($_SESSION['_old'], $_SESSION['_errores']);
    }

    /* ---------- Usuario administrativo / Jugador ---------- */
    public static function usuario(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    public static function jugador(): ?array
    {
        return $_SESSION['jugador'] ?? null;
    }
}
