<?php
namespace App\Controllers;

use App\Core\App;
use App\Core\Controlador;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Avatar;
use App\Models\Jugador;

/** Registro e inicio de sesión de jugadores (página pública). */
class JugadorAuthController extends Controlador
{
    public function registro(): void
    {
        if (Sesion::jugador()) {
            $this->redirigir('jugar');
        }
        $this->vista('jugador/registro', [
            'avatares' => array_filter((new Avatar())->listar(), fn ($a) => $a['activo'] && !$a['jugador_id']),
            'titulo'   => 'Crear cuenta',
        ]);
    }

    public function registrar(): void
    {
        $v = new Validador($_POST);
        $d = $v->sanitizar(['nombre' => 'texto', 'alias' => 'alias', 'correo' => 'correo', 'avatar_id' => 'entero',
                            'password' => 'crudo', 'password_confirmacion' => 'crudo']);
        $d['alias'] = $_POST['alias'] ?? ''; // se valida el valor original para avisar si trae caracteres no permitidos
        if (!$v->validar($d, [
            'nombre'   => 'requerido|min:3|max:100',
            'alias'    => 'requerido|alias|unico:jugadores,alias',
            'correo'   => 'requerido|correo|max:120|unico:jugadores,correo',
            'avatar_id' => 'existe:avatares',
            'password' => 'requerido|password',
            'password_confirmacion' => 'requerido|coincide:password',
        ], ['password_confirmacion' => 'confirmación', 'avatar_id' => 'avatar'])) {
            $this->volverConErrores('jugador/registro', $v->errores());
        }

        $id = (new Jugador())->crear([
            'nombre' => $d['nombre'], 'alias' => $d['alias'], 'correo' => $d['correo'],
            'avatar_id' => $d['avatar_id'] ?: null,
            'password_hash' => password_hash($d['password'], PASSWORD_DEFAULT),
        ]);
        $this->iniciarSesionJugador($id);
        Sesion::flash('success', '¡Bienvenido/a, ' . $d['alias'] . '! Elige un tema y comienza por el nivel Principiante.');
        $this->irAlDestino();
    }

    public function login(): void
    {
        if (Sesion::jugador()) {
            $this->redirigir('jugar');
        }
        $this->vista('jugador/login', ['titulo' => 'Iniciar sesión']);
    }

    public function autenticar(): void
    {
        $v = new Validador($_POST);
        $d = $v->sanitizar(['login' => 'texto', 'password' => 'crudo']);
        if (!$v->validar($d, ['login' => 'requerido|max:120', 'password' => 'requerido'],
            ['login' => 'correo o alias', 'password' => 'contraseña'])) {
            $this->volverConErrores('jugador/login', $v->errores());
        }
        if ($espera = $this->bloqueado('jugador')) {
            $this->volverConErrores('jugador/login', ['login' => "Demasiados intentos fallidos. Espera $espera minuto(s)."]);
        }

        $j = (new Jugador())->porCorreoOAlias(strtolower($d['login'])) ?? (new Jugador())->porCorreoOAlias($d['login']);
        if (!$j || !password_verify($d['password'], $j['password_hash'])) {
            $this->registrarFallo('jugador');
            $this->volverConErrores('jugador/login', ['password' => 'Correo/alias o contraseña incorrectos.']);
        }
        if (!(int) $j['activo']) {
            $this->volverConErrores('jugador/login', ['login' => 'Tu cuenta está desactivada. Contacta al administrador.']);
        }
        Sesion::quitar('_intentos_jugador');
        $this->iniciarSesionJugador((int) $j['id']);
        Sesion::flash('success', '¡Hola de nuevo, ' . $j['alias'] . '!');
        $this->irAlDestino();
    }

    public function salir(): void
    {
        Sesion::quitar('jugador');
        Sesion::regenerar();
        Sesion::flash('info', 'Cerraste sesión. ¡Vuelve pronto!');
        $this->redirigir('inicio');
    }

    private function iniciarSesionJugador(int $id): void
    {
        $m = new Jugador();
        $m->registrarAcceso($id);
        $j = $m->conAvatar($id);
        Sesion::regenerar();
        Sesion::set('jugador', ['id' => (int) $j['id'], 'alias' => $j['alias'], 'nombre' => $j['nombre'], 'avatar' => $j['avatar']]);
    }

    private function irAlDestino(): never
    {
        $volver = Sesion::get('_volver_a');
        Sesion::quitar('_volver_a');
        if ($volver && str_starts_with($volver, base_url() . '/')) {
            header('Location: ' . $volver);
            exit;
        }
        $this->redirigir('jugar');
    }

    /* --------- Control de intentos fallidos (compartido con admin) --------- */
    private function bloqueado(string $tipo): int
    {
        $i = Sesion::get('_intentos_' . $tipo, ['n' => 0, 'hasta' => 0]);
        return $i['hasta'] > time() ? (int) ceil(($i['hasta'] - time()) / 60) : 0;
    }

    private function registrarFallo(string $tipo): void
    {
        $i = Sesion::get('_intentos_' . $tipo, ['n' => 0, 'hasta' => 0]);
        $i['n']++;
        if ($i['n'] >= App::config('app.max_intentos_login', 5)) {
            $i = ['n' => 0, 'hasta' => time() + 60 * App::config('app.bloqueo_minutos', 5)];
        }
        Sesion::set('_intentos_' . $tipo, $i);
    }
}
