<?php
namespace App\Controllers\Admin;

use App\Core\Controlador;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Nivel;

/** CRUD de niveles de conocimiento (orden y % mínimo para aprobar). */
class NivelesController extends Controlador
{
    public function index(): void
    {
        $this->requiereUsuario();
        $this->vista('admin/niveles/index', ['niveles' => (new Nivel())->listar(), 'titulo' => 'Niveles'], 'admin');
    }

    public function crear(): void
    {
        $this->requiereUsuario(['admin']);
        $this->vista('admin/niveles/form', ['n' => null, 'titulo' => 'Nuevo nivel'], 'admin');
    }

    public function editar(): void
    {
        $this->requiereUsuario(['admin']);
        $n = $this->noEncontrado((new Nivel())->obtener($this->idDesdeGet()), 'El nivel');
        $this->vista('admin/niveles/form', ['n' => $n, 'titulo' => 'Editar nivel'], 'admin');
    }

    public function guardar(): void
    {
        $this->requiereUsuario(['admin']);
        (new Nivel())->crear($this->validar(null));
        Sesion::flash('success', 'Nivel creado.');
        $this->redirigir('admin/niveles');
    }

    public function actualizar(): void
    {
        $this->requiereUsuario(['admin']);
        $id = $this->idDesdePost();
        $this->noEncontrado((new Nivel())->obtener($id), 'El nivel');
        (new Nivel())->actualizar($id, $this->validar($id));
        Sesion::flash('success', 'Nivel actualizado.');
        $this->redirigir('admin/niveles');
    }

    public function eliminar(): void
    {
        $this->requiereUsuario(['admin']);
        $id = $this->idDesdePost();
        $m = new Nivel();
        if ($m->enUso($id)) {
            Sesion::flash('danger', 'No se puede eliminar: el nivel tiene preguntas o partidas asociadas.');
        } else {
            $m->eliminar($id);
            Sesion::flash('success', 'Nivel eliminado.');
        }
        $this->redirigir('admin/niveles');
    }

    private function validar(?int $id): array
    {
        $v = new Validador($_POST);
        $d = $v->sanitizar(['nombre' => 'texto', 'orden' => 'entero', 'puntaje_minimo' => 'entero', 'descripcion' => 'texto']);
        if (!$v->validar($d, [
            'nombre' => 'requerido|max:40|unico:niveles,nombre' . ($id ? ",$id" : ''),
            'orden'  => 'requerido|entero|entre:1,20|unico:niveles,orden' . ($id ? ",$id" : ''),
            'puntaje_minimo' => 'requerido|entero|entre:1,100',
            'descripcion' => 'max:255',
        ], ['puntaje_minimo' => '% mínimo'])) {
            $this->volverConErrores($id ? 'admin/niveles/editar' : 'admin/niveles/crear', $v->errores(), $id ? ['id' => $id] : []);
        }
        return $d;
    }
}
