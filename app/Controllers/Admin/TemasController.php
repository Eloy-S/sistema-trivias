<?php
namespace App\Controllers\Admin;

use App\Core\Controlador;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Tema;

/** CRUD de temas de trivia (PHP, JavaScript, Laravel, ...). */
class TemasController extends Controlador
{
    public function index(): void
    {
        $this->requiereUsuario();
        $this->vista('admin/temas/index', ['temas' => (new Tema())->listarConConteos(), 'titulo' => 'Temas'], 'admin');
    }

    public function crear(): void
    {
        $this->requiereUsuario();
        $this->vista('admin/temas/form', ['t' => null, 'titulo' => 'Nuevo tema'], 'admin');
    }

    public function editar(): void
    {
        $this->requiereUsuario();
        $t = $this->noEncontrado((new Tema())->obtener($this->idDesdeGet()), 'El tema');
        $this->vista('admin/temas/form', ['t' => $t, 'titulo' => 'Editar tema'], 'admin');
    }

    public function guardar(): void
    {
        $this->requiereUsuario();
        $d = $this->validar(null);
        (new Tema())->crear($d);
        Sesion::flash('success', "Tema «{$d['nombre']}» creado. Ahora agrega sus preguntas por nivel.");
        $this->redirigir('admin/temas');
    }

    public function actualizar(): void
    {
        $this->requiereUsuario();
        $id = $this->idDesdePost();
        $this->noEncontrado((new Tema())->obtener($id), 'El tema');
        (new Tema())->actualizar($id, $this->validar($id));
        Sesion::flash('success', 'Tema actualizado.');
        $this->redirigir('admin/temas');
    }

    public function eliminar(): void
    {
        $this->requiereUsuario(['admin']);
        $id = $this->idDesdePost();
        $m = new Tema();
        if ($m->tieneDependencias($id)) {
            $m->actualizar($id, ['activo' => 0]);
            Sesion::flash('warning', 'El tema tiene partidas registradas: se desactivó en lugar de eliminarse.');
        } else {
            $m->eliminar($id);
            Sesion::flash('success', 'Tema eliminado.');
        }
        $this->redirigir('admin/temas');
    }

    private function validar(?int $id): array
    {
        $v = new Validador($_POST);
        $d = $v->sanitizar(['nombre' => 'texto', 'descripcion' => 'texto', 'icono' => 'texto', 'color' => 'texto', 'activo' => 'booleano']);
        $d['icono'] = preg_replace('/[^a-z0-9-]/', '', $d['icono']) ?: 'bi-lightbulb';
        if (!$v->validar($d, [
            'nombre' => 'requerido|min:2|max:80|unico:temas,nombre' . ($id ? ",$id" : ''),
            'descripcion' => 'max:255',
            'color' => 'requerido|color',
        ])) {
            $this->volverConErrores($id ? 'admin/temas/editar' : 'admin/temas/crear', $v->errores(), $id ? ['id' => $id] : []);
        }
        return $d;
    }
}
