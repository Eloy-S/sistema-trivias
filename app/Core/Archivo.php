<?php
namespace App\Core;

/** Guarda imágenes subidas dentro de public/uploads/<carpeta>. */
final class Archivo
{
    public static function guardarImagen(array $archivo, string $carpeta): string
    {
        $carpeta = preg_replace('/[^a-z0-9_]/i', '', $carpeta);
        $dir = PUBLIC_PATH . '/uploads/' . $carpeta;
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $nombre = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($archivo['tmp_name'], $dir . '/' . $nombre)) {
            throw new \RuntimeException('No se pudo guardar la imagen en ' . $dir . '. Revisa los permisos de la carpeta.');
        }
        return 'uploads/' . $carpeta . '/' . $nombre;
    }

    public static function eliminar(?string $ruta): void
    {
        if ($ruta && str_starts_with($ruta, 'uploads/')) {
            $f = PUBLIC_PATH . '/' . $ruta;
            if (is_file($f)) {
                @unlink($f);
            }
        }
    }
}
