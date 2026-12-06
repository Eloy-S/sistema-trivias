<?php
namespace App\Core;

/** Protección contra Cross-Site Request Forgery en todos los formularios POST. */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function campo(): string
    {
        return '<input type="hidden" name="_csrf" value="' . self::token() . '">';
    }

    public static function validar(): void
    {
        $enviado = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (!is_string($enviado) || !hash_equals(self::token(), $enviado)) {
            throw new HttpException(419, 'La sesión del formulario expiró. Recarga la página e inténtalo de nuevo.');
        }
    }
}
