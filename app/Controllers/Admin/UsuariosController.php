<?php
namespace App\Controllers\Admin;

use App\Core\Controlador;
use App\Core\HttpException;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Usuario;

/**
 * Módulo de Registro de Usuarios (administrativos y operativos).
 * Agregar, Modificar, Consultar. La cédula NO se puede editar.
 * El registro de usuarios está aquí (panel), NO en el login.
 */
class UsuariosController extends Controlador
{
    private const NOMBRES = ['cedula' => 'cédula', 'password' => 'contraseña', 'password_confirmacion' => 'confirmación'];

    public function index(): void
    {
        $this->requiereUsuario(['admin']);
        $this->vista('admin/usuarios/index', ['usuarios' => (new Usuario())->listar(), 'titulo' => 'Usuarios'], 'admin');
    }

    public function crear(): void
    {
        $this->requiereUsuario(['admin']);
        $this->vista('admin/usuarios/form', ['u' => null, 'titulo' => 'Registrar usuario'], 'admin');
    }

    public function guardar(): void
    {
        $this->requiereUsuario(['admin']);
        $v = new Validador($_POST);
        $d = $v->sanitizar(['cedula' => 'cedula', 'nombre' => 'texto', 'correo' => 'correo', 'rol' => 'texto',
                            'password' => 'crudo', 'password_confirmacion' => 'crudo']);
        if (!$v->validar($d, [
            'cedula' => 'requerido|cedula|unico:usuarios,cedula',
            'nombre' => 'requerido|min:3|max:100',
            'correo' => 'requerido|correo|max:120|unico:usuarios,correo',
            'rol'    => 'requerido|en:admin,operativo',
            'password' => 'requerido|password',
            'password_confirmacion' => 'requerido|coincide:password',
        ], self::NOMBRES)) {
            $this->volverConErrores('admin/usuarios/crear', $v->errores());
        }
        (new Usuario())->crear([
            'cedula' => $d['cedula'], 'nombre' => $d['nombre'], 'correo' => $d['correo'], 'rol' => $d['rol'],
            'password_hash' => password_hash($d['password'], PASSWORD_DEFAULT), 'activo' => 1,
        ]);
        Sesion::flash('success', "Usuario «{$d['nombre']}» registrado.");
        $this->redirigir('admin/usuarios');
    }

    public function ver(): void
    {
        $this->requiereUsuario(['admin']);
        $u = $this->noEncontrado((new Usuario())->obtener($this->idDesdeGet()), 'El usuario');
        $this->vista('admin/usuarios/ver', ['u' => $u, 'titulo' => 'Consultar usuario'], 'admin');
    }

    public function editar(): void
    {
        $this->requiereUsuario(['admin']);
        $u = $this->noEncontrado((new Usuario())->obtener($this->idDesdeGet()), 'El usuario');
        $this->vista('admin/usuarios/form', ['u' => $u, 'titulo' => 'Modificar usuario'], 'admin');
    }

    public function actualizar(): void
    {
        $yo = $this->requiereUsuario(['admin']);
        $id = $this->idDesdePost();
        $modelo = new Usuario();
        $u = $this->noEncontrado($modelo->obtener($id), 'El usuario');

        // Si alguien manipula el formulario para cambiar la cédula, se rechaza.
        if (isset($_POST['cedula']) && Validador::cedula($_POST['cedula']) !== $u['cedula']) {
            throw new HttpException(422, 'La cédula no se puede modificar.');
        }
        $v = new Validador($_POST);
        $d = $v->sanitizar(['nombre' => 'texto', 'correo' => 'correo', 'rol' => 'texto', 'activo' => 'booleano',
                            'password' => 'crudo', 'password_confirmacion' => 'crudo']);
        $reglas = [
            'nombre' => 'requerido|min:3|max:100',
            'correo' => "requerido|correo|max:120|unico:usuarios,correo,$id",
            'rol'    => 'requerido|en:admin,operativo',
        ];
        if ($d['password'] !== '') {
            $reglas['password'] = 'password';
            $reglas['password_confirmacion'] = 'requerido|coincide:password';
        }
        if (!$v->validar($d, $reglas, self::NOMBRES)) {
            $this->volverConErrores('admin/usuarios/editar', $v->errores(), ['id' => $id]);
        }
        if ($id === $yo['id'] && ($d['rol'] !== 'admin' || !$d['activo'])) {
            Sesion::flash('warning', 'No puedes quitarte el rol de administrador ni desactivarte a ti mismo.');
            $this->redirigir('admin/usuarios/editar', ['id' => $id]);
        }
        $datos = ['nombre' => $d['nombre'], 'correo' => $d['correo'], 'rol' => $d['rol'], 'activo' => $d['activo']];
        if ($d['password'] !== '') {
            $datos['password_hash'] = password_hash($d['password'], PASSWORD_DEFAULT);
        }
        $modelo->actualizar($id, $datos);
        Sesion::flash('success', 'Usuario actualizado.');
        $this->redirigir('admin/usuarios');
    }

    public function estado(): void
    {
        $yo = $this->requiereUsuario(['admin']);
        $id = $this->idDesdePost();
        if ($id === $yo['id']) {
            Sesion::flash('warning', 'No puedes desactivar tu propio usuario.');
            $this->redirigir('admin/usuarios');
        }
        $m = new Usuario();
        $u = $this->noEncontrado($m->obtener($id), 'El usuario');
        $m->actualizar($id, ['activo' => (int) !$u['activo']]);
        Sesion::flash('info', $u['activo'] ? 'Usuario desactivado.' : 'Usuario activado.');
        $this->redirigir('admin/usuarios');
    }
}
