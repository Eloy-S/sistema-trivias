<?php
namespace App\Core;

/**
 * Clase para SANITIZAR y VALIDAR datos de entrada.
 *
 * Uso:
 *   $v = new Validador($_POST);
 *   $datos = $v->sanitizar(['nombre' => 'texto', 'correo' => 'correo', 'edad' => 'entero']);
 *   if (!$v->validar($datos, ['nombre' => 'requerido|min:3|max:100', 'correo' => 'requerido|correo'])) {
 *       $errores = $v->errores();
 *   }
 */
final class Validador
{
    private array $errores = [];

    private const MENSAJES = [
        'requerido' => 'El campo :campo es obligatorio.',
        'correo'    => 'El campo :campo debe ser un correo válido.',
        'min'       => 'El campo :campo debe tener al menos :p caracteres.',
        'max'       => 'El campo :campo no puede tener más de :p caracteres.',
        'entero'    => 'El campo :campo debe ser un número entero.',
        'entre'     => 'El campo :campo debe estar entre :p.',
        'en'        => 'El valor de :campo no es válido.',
        'cedula'    => 'La cédula debe tener el formato panameño (ej. 8-888-1234, PE-12-345, E-8-12345).',
        'alias'     => 'El alias solo puede tener letras, números, guion y guion bajo (3 a 40).',
        'password'  => 'La contraseña debe tener mínimo 8 caracteres, una mayúscula, una minúscula y un número.',
        'coincide'  => 'Las contraseñas no coinciden.',
        'unico'     => 'Este :campo ya está registrado.',
        'existe'    => 'El :campo seleccionado no existe.',
        'color'     => 'El color debe tener formato hexadecimal (#RRGGBB).',
        'url'       => 'El campo :campo debe ser una URL válida.',
    ];

    public function __construct(private array $entrada = []) {}

    /* =================== SANITIZACIÓN =================== */

    public static function texto(mixed $v): string
    {
        $v = is_scalar($v) ? (string) $v : '';
        $v = strip_tags($v);                               // quita etiquetas HTML/JS
        $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v); // caracteres de control
        return trim(preg_replace('/[ \t]+/u', ' ', $v));   // espacios repetidos
    }

    public static function textoLargo(mixed $v): string
    {
        $v = is_scalar($v) ? (string) $v : '';
        return trim(strip_tags(str_replace("\r\n", "\n", $v)));
    }

    public static function correo(mixed $v): string
    {
        return strtolower(filter_var(trim((string) $v), FILTER_SANITIZE_EMAIL));
    }

    public static function entero(mixed $v): ?int
    {
        $r = filter_var($v, FILTER_VALIDATE_INT);
        return $r === false ? null : $r;
    }

    public static function booleano(mixed $v): int
    {
        return filter_var($v, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
    }

    public static function cedula(mixed $v): string
    {
        return strtoupper(preg_replace('/[^0-9A-Za-z-]/', '', (string) $v));
    }

    public static function alias(mixed $v): string
    {
        return preg_replace('/[^A-Za-z0-9_-]/', '', (string) $v);
    }

    /**
     * Sanitiza varios campos a la vez.
     * Tipos: texto, texto_largo, correo, entero, booleano, cedula, alias, crudo (sin tocar: contraseñas)
     */
    public function sanitizar(array $tipos): array
    {
        $limpio = [];
        foreach ($tipos as $campo => $tipo) {
            $valor = $this->entrada[$campo] ?? null;
            $limpio[$campo] = match ($tipo) {
                'texto'       => self::texto($valor),
                'texto_largo' => self::textoLargo($valor),
                'correo'      => self::correo($valor),
                'entero'      => self::entero($valor),
                'booleano'    => self::booleano($valor),
                'cedula'      => self::cedula($valor),
                'alias'       => self::alias($valor),
                'crudo'       => is_string($valor) ? $valor : '',
                default       => throw new \InvalidArgumentException("Tipo de sanitización desconocido: $tipo"),
            };
        }
        return $limpio;
    }

    /* =================== VALIDACIÓN =================== */

    /**
     * Reglas separadas por "|": requerido|min:3|max:50|correo|entero|entre:1,100|en:a,b
     * |cedula|alias|password|coincide:campo|unico:tabla,columna[,idExcluir]|existe:tabla|color|url
     */
    public function validar(array $datos, array $reglas, array $nombres = []): bool
    {
        $this->errores = [];
        foreach ($reglas as $campo => $cadena) {
            $valor = $datos[$campo] ?? null;
            $etiqueta = $nombres[$campo] ?? str_replace('_', ' ', $campo);
            foreach (explode('|', $cadena) as $regla) {
                [$nombre, $param] = array_pad(explode(':', $regla, 2), 2, null);
                $vacio = $valor === null || $valor === '';
                if ($nombre !== 'requerido' && $vacio) {
                    continue; // las demás reglas solo aplican si hay valor
                }
                if (!$this->cumple($nombre, $valor, $param, $datos)) {
                    $this->errores[$campo] = str_replace([':campo', ':p'], [$etiqueta, (string) $param],
                        self::MENSAJES[$nombre] ?? "El campo $etiqueta no es válido.");
                    break; // un error por campo
                }
            }
        }
        return empty($this->errores);
    }

    private function cumple(string $regla, mixed $v, ?string $p, array $datos): bool
    {
        return match ($regla) {
            'requerido' => !($v === null || $v === '' || (is_array($v) && !$v)),
            'correo'    => filter_var($v, FILTER_VALIDATE_EMAIL) !== false,
            'min'       => mb_strlen((string) $v) >= (int) $p,
            'max'       => mb_strlen((string) $v) <= (int) $p,
            'entero'    => filter_var($v, FILTER_VALIDATE_INT) !== false,
            'entre'     => (function () use ($v, $p) { [$a, $b] = explode(',', $p); return is_numeric($v) && $v >= $a && $v <= $b; })(),
            'en'        => in_array((string) $v, explode(',', $p), true),
            'cedula'    => (bool) preg_match('/^(PE|E|N|[1-9]|1[0-3])(AV|PI)?-\d{1,4}-\d{1,6}$/', (string) $v),
            'alias'     => (bool) preg_match('/^[A-Za-z0-9_-]{3,40}$/', (string) $v),
            'password'  => (bool) preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', (string) $v),
            'coincide'  => $v === ($datos[$p] ?? null),
            'unico'     => $this->esUnico($v, $p),
            'existe'    => $this->existe($v, $p),
            'color'     => (bool) preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $v),
            'url'       => filter_var($v, FILTER_VALIDATE_URL) !== false,
            default     => throw new \InvalidArgumentException("Regla desconocida: $regla"),
        };
    }

    private function esUnico(mixed $v, string $p): bool
    {
        $partes = explode(',', $p);
        [$tabla, $columna] = [self::identificador($partes[0]), self::identificador($partes[1])];
        $sql = "SELECT COUNT(*) FROM `$tabla` WHERE `$columna` = ?";
        $params = [$v];
        if (!empty($partes[2])) {
            $sql .= ' AND id <> ?';
            $params[] = (int) $partes[2];
        }
        $st = Conexion::obtenerInstancia()->pdo()->prepare($sql);
        $st->execute($params);
        return (int) $st->fetchColumn() === 0;
    }

    private function existe(mixed $v, string $tabla): bool
    {
        $tabla = self::identificador($tabla);
        $st = Conexion::obtenerInstancia()->pdo()->prepare("SELECT COUNT(*) FROM `$tabla` WHERE id = ?");
        $st->execute([(int) $v]);
        return (int) $st->fetchColumn() > 0;
    }

    private static function identificador(string $s): string
    {
        return preg_replace('/[^a-z0-9_]/i', '', $s);
    }

    /* =================== ARCHIVOS (imágenes) =================== */

    /**
     * Valida una imagen subida. Devuelve null si está bien o el mensaje de error.
     */
    public function validarImagen(?array $archivo, bool $requerida = true, int $maxKb = 2048): ?string
    {
        if (!$archivo || ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $requerida ? 'Debes seleccionar una imagen.' : null;
        }
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            return 'Error al subir el archivo (código ' . $archivo['error'] . ').';
        }
        if ($archivo['size'] > $maxKb * 1024) {
            return "La imagen no puede pesar más de {$maxKb} KB.";
        }
        $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) {
            return 'Formato no permitido. Usa JPG, PNG, GIF, WEBP o SVG.';
        }
        if ($ext === 'svg') {
            $contenido = (string) file_get_contents($archivo['tmp_name']);
            if (!str_contains($contenido, '<svg') || preg_match('/<script|on\w+\s*=|javascript:/i', $contenido)) {
                return 'El SVG no es válido o contiene código no permitido.';
            }
            return null;
        }
        if (@getimagesize($archivo['tmp_name']) === false) {
            return 'El archivo no es una imagen válida.';
        }
        return null;
    }

    public function errores(): array
    {
        return $this->errores;
    }

    public function agregarError(string $campo, string $mensaje): void
    {
        $this->errores[$campo] = $mensaje;
    }
}
