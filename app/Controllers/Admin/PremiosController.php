<?php
namespace App\Controllers\Admin;

use App\Core\Archivo;
use App\Core\Controlador;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Nivel;
use App\Models\Premio;
use App\Models\Tema;

/** Módulo de premios: imagen + nivel superado + puntos de bonificación. */
class PremiosController extends Controlador
{
    public function index(): void
    {
        $this->requiereUsuario();
        $this->vista('admin/premios/index', ['premios' => (new Premio())->listarDetallado(), 'titulo' => 'Premios'], 'admin');
    }

    public function crear(): void
    {
        $this->requiereUsuario();
        $this->form(null);
    }

    public function editar(): void
    {
        $this->requiereUsuario();
        $this->form($this->noEncontrado((new Premio())->obtener($this->idDesdeGet()), 'El premio'));
    }

    public function guardar(): void
    {
        $this->requiereUsuario();
        $d = $this->validar(null);
        $d['imagen'] = Archivo::guardarImagen($_FILES['imagen'], 'premios');
        (new Premio())->crear($d);
        Sesion::flash('success', 'Premio creado.');
        $this->redirigir('admin/premios');
    }

    public function actualizar(): void
    {
        $this->requiereUsuario();
        $id = $this->idDesdePost();
        $p = $this->noEncontrado((new Premio())->obtener($id), 'El premio');
        $d = $this->validar($p);
        if (($_FILES['imagen']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $d['imagen'] = Archivo::guardarImagen($_FILES['imagen'], 'premios');
            Archivo::eliminar($p['imagen']);
        }
        (new Premio())->actualizar($id, $d);
        Sesion::flash('success', 'Premio actualizado.');
        $this->redirigir('admin/premios');
    }

    public function eliminar(): void
    {
        $this->requiereUsuario(['admin']);
        $m = new Premio();
        $p = $this->noEncontrado($m->obtener($this->idDesdePost()), 'El premio');
        $m->eliminar((int) $p['id']);
        Archivo::eliminar($p['imagen']);
        Sesion::flash('success', 'Premio eliminado.');
        $this->redirigir('admin/premios');
    }

    private function form(?array $p): void
    {
        $this->vista('admin/premios/form', [
            'p' => $p, 'temas' => (new Tema())->listar(), 'niveles' => (new Nivel())->listar(),
            'titulo' => $p ? 'Editar premio' : 'Nuevo premio',
        ], 'admin');
    }

    private function validar(?array $existente): array
    {
        $v = new Validador($_POST);
        $d = $v->sanitizar(['tema_id' => 'entero', 'nivel_id' => 'entero', 'nombre' => 'texto', 'descripcion' => 'texto',
                            'puntos_bonus' => 'entero', 'activo' => 'booleano']);
        $v->validar($d, [
            'tema_id' => 'requerido|existe:temas', 'nivel_id' => 'requerido|existe:niveles',
            'nombre' => 'requerido|min:3|max:80', 'descripcion' => 'max:255',
            'puntos_bonus' => 'requerido|entero|entre:0,10000',
        ], ['tema_id' => 'tema', 'nivel_id' => 'nivel', 'puntos_bonus' => 'puntos de bonificación']);
        $errores = $v->errores();
        if ($err = $v->validarImagen($_FILES['imagen'] ?? null, $existente === null)) {
            $errores['imagen'] = $err;
        }
        $otro = (new Premio())->porTemaNivel((int) $d['tema_id'], (int) $d['nivel_id']);
        if (!$errores && $otro && (!$existente || (int) $otro['id'] !== (int) $existente['id'])) {
            $errores['nivel_id'] = 'Ya existe un premio activo para ese tema y nivel.';
        }
        if ($errores) {
            $this->volverConErrores($existente ? 'admin/premios/editar' : 'admin/premios/crear', $errores,
                $existente ? ['id' => $existente['id']] : []);
        }
        return $d;
    }
}
