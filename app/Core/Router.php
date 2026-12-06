<?php
namespace App\Core;

/**
 * Enrutador sencillo: index.php?r=modulo/accion
 * Las rutas se declaran en routes/web.php como 'GET ruta' => [Controlador::class, 'metodo'].
 */
final class Router
{
    public function __construct(private array $rutas) {}

    public function despachar(string $ruta, string $metodo): void
    {
        $ruta = trim(preg_replace('#[^a-z0-9/_-]#i', '', $ruta), '/') ?: 'inicio';
        $clave = strtoupper($metodo) . ' ' . $ruta;

        if (!isset($this->rutas[$clave])) {
            $existeOtroMetodo = isset($this->rutas['GET ' . $ruta]) || isset($this->rutas['POST ' . $ruta]);
            throw new HttpException($existeOtroMetodo ? 405 : 404,
                $existeOtroMetodo ? 'Método no permitido para esta ruta.' : "La página «{$ruta}» no existe.");
        }

        [$clase, $accion] = $this->rutas[$clave];
        if (strtoupper($metodo) === 'POST') {
            Csrf::validar();
        }
        (new $clase())->$accion();
    }
}
