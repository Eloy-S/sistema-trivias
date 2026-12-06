<?php
namespace App\Controllers\Admin;

use App\Core\App;
use App\Core\Controlador;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Usuario;

/**
 * Login del panel administrativo con control de errores:
 *  - campos vacíos o con formato inválido
 *  - correo no registrado / contraseña incorrecta (mensaje genérico por seguridad)
 *  - usuario desactivado
 *  - bloqueo temporal tras N intentos fallidos
 */
class AuthController extends Controlador
{
    public function login(): void
    {
        if (Sesion::usuario()) {
            $this->redirigir('admin');
        }
        $this->vista('admin/login', ['titulo' => 'Acceso administrativo'], 'vacio');
    }

    public function autenticar(): void
    {
        $intentos = Sesion::get('_intentos_admin', ['n' => 0, 'hasta' => 0]);
        if ($intentos['hasta'] > time()) {
            $min = (int) ceil(($intentos['hasta'] - time()) / 60);
            $this->volverConErrores('admin/login', ['correo' => "Acceso bloqueado por intentos fallidos. Intenta en $min minuto(s)."]);
        }

        $v = new Validador($_POST);
        $d = $v->sanitizar(['correo' => 'correo', 'password' => 'crudo']);
        if (!$v->validar($d, ['correo' => 'requerido|correo', 'password' => 'requerido|min:6'],
            ['password' => 'contraseña'])) {
            $this->volverConErrores('admin/login', $v->errores());
        }

        $modelo = new Usuario();
        $u = $modelo->porCorreo($d['correo']);
        if (!$u || !password_verify($d['password'], $u['password_hash'])) {
            $intentos['n']++;
            $max = (int) App::config('app.max_intentos_login', 5);
            if ($intentos['n'] >= $max) {
                $intentos = ['n' => 0, 'hasta' => time() + 60 * (int) App::config('app.bloqueo_minutos', 5)];
            }
            Sesion::set('_intentos_admin', $intentos);
            $restantes = $max - $intentos['n'];
            $this->volverConErrores('admin/login', ['password' => 'Correo o contraseña incorrectos.' .
                ($intentos['n'] > 0 ? " Te quedan $restantes intento(s)." : ' Cuenta bloqueada temporalmente.')]);
        }
        if (!(int) $u['activo']) {
            $this->volverConErrores('admin/login', ['correo' => 'Tu usuario está desactivado. Contacta al administrador.']);
        }

        Sesion::quitar('_intentos_admin');
        Sesion::regenerar();
        Sesion::set('usuario', ['id' => (int) $u['id'], 'nombre' => $u['nombre'], 'correo' => $u['correo'], 'rol' => $u['rol']]);
        $modelo->registrarAcceso((int) $u['id']);
        Sesion::flash('success', 'Bienvenido/a, ' . $u['nombre'] . '.');
        $this->redirigir('admin');
    }

    public function salir(): void
    {
        Sesion::quitar('usuario');
        Sesion::regenerar();
        Sesion::flash('info', 'Sesión cerrada correctamente.');
        $this->redirigir('admin/login');
    }
}
