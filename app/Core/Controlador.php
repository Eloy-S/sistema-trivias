<?php
namespace App\Core;

/**
 * Controlador base: renderiza vistas, redirige, responde JSON y controla accesos.
 */
abstract class Controlador
{
    protected function vista(string $vista, array $datos = [], string $layout = 'publico'): void
    {
        $datos['flash'] = Sesion::obtenerFlash();
        extract($datos, EXTR_SKIP);

        $archivo = BASE_PATH . '/app/Views/' . $vista . '.php';
        if (!is_file($archivo)) {
            throw new \RuntimeException("La vista «{$vista}» no existe.");
        }
        ob_start();
        require $archivo;
        $contenido = ob_get_clean();

        Sesion::limpiarFormulario();
        require BASE_PATH . '/app/Views/layouts/' . $layout . '.php';
    }

    protected function redirigir(string $ruta, array $params = []): never
    {
        header('Location: ' . url($ruta, $params));
        exit;
    }

    protected function volverConErrores(string $ruta, array $errores, array $params = []): never
    {
        Sesion::guardarFormulario($_POST, $errores);
        Sesion::flash('danger', 'Revisa los campos marcados en rojo.');
        $this->redirigir($ruta, $params);
    }

    protected function json(array $datos, int $codigo = 200): never
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /** Solo usuarios administrativos (admin u operativo). Si se pasan roles, se restringe más. */
    protected function requiereUsuario(array $roles = []): array
    {
        $u = Sesion::usuario();
        if (!$u) {
            Sesion::flash('warning', 'Inicia sesión para acceder al panel administrativo.');
            $this->redirigir('admin/login');
        }
        if ($roles && !in_array($u['rol'], $roles, true)) {
            throw new HttpException(403, 'No tienes permisos para acceder a esta sección.');
        }
        return $u;
    }

    protected function requiereJugador(): array
    {
        $j = Sesion::jugador();
        if (!$j) {
            Sesion::set('_volver_a', $_SERVER['REQUEST_URI'] ?? null);
            Sesion::flash('info', 'Inicia sesión o regístrate para jugar.');
            $this->redirigir('jugador/login');
        }
        return $j;
    }

    protected function idDesdeGet(): int
    {
        $id = Validador::entero($_GET['id'] ?? null);
        if (!$id) {
            throw new HttpException(404, 'Registro no especificado.');
        }
        return $id;
    }

    protected function idDesdePost(): int
    {
        $id = Validador::entero($_POST['id'] ?? null);
        if (!$id) {
            throw new HttpException(400, 'Identificador inválido.');
        }
        return $id;
    }

    protected function noEncontrado(?array $registro, string $que = 'El registro'): array
    {
        if (!$registro) {
            throw new HttpException(404, "$que no existe o fue eliminado.");
        }
        return $registro;
    }
}
