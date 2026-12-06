<?php
/**
 * Funciones de ayuda para las vistas.
 */
use App\Core\Csrf;
use App\Core\Sesion;

/** Escapa texto para HTML (previene XSS). */
function e(mixed $valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL base del sitio (carpeta /public), detectada automáticamente. */
function base_url(): string
{
    $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    return rtrim($script, '/');
}

/** Genera una URL a una ruta: url('admin/temas', ['id' => 3]) */
function url(string $ruta = 'inicio', array $params = []): string
{
    $ruta = preg_replace('#[^a-z0-9/_-]#i', '', $ruta);
    $extra = $params ? '&' . http_build_query($params) : '';
    return base_url() . '/index.php?r=' . $ruta . $extra;
}

/** URL absoluta (para el QR). */
function url_absoluta(string $ruta, array $params = []): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $https . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url($ruta, $params);
}

/** URL de un archivo estático dentro de /public */
function asset(string $ruta): string
{
    return base_url() . '/' . ltrim($ruta, '/');
}

function csrf_campo(): string
{
    return Csrf::campo();
}

function viejo(string $campo, mixed $defecto = ''): string
{
    return e(Sesion::viejo($campo, $defecto));
}

/** Muestra el error de validación de un campo. */
function error_campo(string $campo): string
{
    $errores = Sesion::errores();
    return isset($errores[$campo]) ? '<div class="invalid-feedback d-block">' . e($errores[$campo]) . '</div>' : '';
}

function clase_error(string $campo): string
{
    return isset(Sesion::errores()[$campo]) ? ' is-invalid' : '';
}

function fecha(?string $f, string $formato = 'd/m/Y H:i'): string
{
    return $f ? date($formato, strtotime($f)) : '—';
}

/** Convierte milisegundos o segundos a texto legible. */
function duracion(?float $segundos): string
{
    if ($segundos === null) {
        return '—';
    }
    $segundos = (int) round($segundos);
    if ($segundos < 60) {
        return $segundos . ' s';
    }
    if ($segundos < 3600) {
        return intdiv($segundos, 60) . ' min ' . ($segundos % 60) . ' s';
    }
    if ($segundos < 86400) {
        return intdiv($segundos, 3600) . ' h ' . intdiv($segundos % 3600, 60) . ' min';
    }
    return intdiv($segundos, 86400) . ' d ' . intdiv($segundos % 86400, 3600) . ' h';
}

function ruta_activa(string $prefijo): string
{
    return str_starts_with($_GET['r'] ?? 'inicio', $prefijo) ? ' active' : '';
}

const VALORACIONES = ['medio' => 'Medio', 'regular' => 'Regular', 'mucho' => 'Mucho', 'bastante' => 'Bastante'];
