<?php
namespace App\Controllers\Admin;

use App\Core\Archivo;
use App\Core\Controlador;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Avatar;

/**
 * CRUD de avatares: agregar imagen, modificarla y activar/desactivar (campo "activo")
 * sin borrarla de la base de datos.
 */
class AvataresController extends Controlador
{
    public function index(): void
    {
        $this->requiereUsuario();
        $this->vista('admin/avatares/index', ['avatares' => (new Avatar())->listarConDueno(), 'titulo' => 'Avatares'], 'admin');
    }

    public function crear(): void
    {
        $this->requiereUsuario();
        $this->vista('admin/avatares/form', ['a' => null, 'titulo' => 'Nuevo avatar'], 'admin');
    }

    public function editar(): void
    {
        $this->requiereUsuario();
        $a = $this->noEncontrado((new Avatar())->obtener($this->idDesdeGet()), 'El avatar');
        $this->vista('admin/avatares/form', ['a' => $a, 'titulo' => 'Modificar avatar'], 'admin');
    }

    public function guardar(): void
    {
        $this->requiereUsuario();
        $d = $this->validar(null);
        $d['imagen'] = Archivo::guardarImagen($_FILES['imagen'], 'avatares');
        (new Avatar())->crear($d);
        Sesion::flash('success', 'Avatar agregado al catálogo.');
        $this->redirigir('admin/avatares');
    }

    public function actualizar(): void
    {
        $this->requiereUsuario();
        $id = $this->idDesdePost();
        $a = $this->noEncontrado((new Avatar())->obtener($id), 'El avatar');
        $d = $this->validar($a);
        if (($_FILES['imagen']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $d['imagen'] = Archivo::guardarImagen($_FILES['imagen'], 'avatares');
            Archivo::eliminar($a['imagen']);
        }
        (new Avatar())->actualizar($id, $d);
        Sesion::flash('success', 'Avatar actualizado.');
        $this->redirigir('admin/avatares');
    }

    public function estado(): void
    {
        $this->requiereUsuario();
        $m = new Avatar();
        $a = $this->noEncontrado($m->obtener($this->idDesdePost()), 'El avatar');
        $m->cambiarEstado((int) $a['id'], (int) !$a['activo']);
        Sesion::flash('info', $a['activo'] ? 'Avatar desactivado (no se borró).' : 'Avatar activado.');
        $this->redirigir('admin/avatares');
    }

    private function validar(?array $a): array
    {
        $v = new Validador($_POST);
        $d = $v->sanitizar(['nombre' => 'texto', 'activo' => 'booleano']);
        $v->validar($d, ['nombre' => 'requerido|min:2|max:80']);
        $errores = $v->errores();
        if ($err = $v->validarImagen($_FILES['imagen'] ?? null, $a === null, 1024)) {
            $errores['imagen'] = $err;
        }
        if ($errores) {
            $this->volverConErrores($a ? 'admin/avatares/editar' : 'admin/avatares/crear', $errores, $a ? ['id' => $a['id']] : []);
        }
        return $d;
    }
}
