<?php
namespace App\Controllers\Admin;

use App\Core\Controlador;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Noticia;

/** Noticias que aparecen en la página pública. */
class NoticiasController extends Controlador
{
    public function index(): void
    {
        $this->requiereUsuario();
        $this->vista('admin/noticias/index', ['noticias' => (new Noticia())->listar(), 'titulo' => 'Noticias'], 'admin');
    }

    public function crear(): void
    {
        $this->requiereUsuario();
        $this->vista('admin/noticias/form', ['n' => null, 'titulo' => 'Nueva noticia'], 'admin');
    }

    public function editar(): void
    {
        $this->requiereUsuario();
        $n = $this->noEncontrado((new Noticia())->obtener($this->idDesdeGet()), 'La noticia');
        $this->vista('admin/noticias/form', ['n' => $n, 'titulo' => 'Editar noticia'], 'admin');
    }

    public function guardar(): void
    {
        $this->requiereUsuario();
        (new Noticia())->crear($this->validar(null));
        Sesion::flash('success', 'Noticia publicada.');
        $this->redirigir('admin/noticias');
    }

    public function actualizar(): void
    {
        $this->requiereUsuario();
        $id = $this->idDesdePost();
        $this->noEncontrado((new Noticia())->obtener($id), 'La noticia');
        (new Noticia())->actualizar($id, $this->validar($id));
        Sesion::flash('success', 'Noticia actualizada.');
        $this->redirigir('admin/noticias');
    }

    public function eliminar(): void
    {
        $this->requiereUsuario();
        (new Noticia())->eliminar($this->idDesdePost());
        Sesion::flash('success', 'Noticia eliminada.');
        $this->redirigir('admin/noticias');
    }

    private function validar(?int $id): array
    {
        $v = new Validador($_POST);
        $d = $v->sanitizar(['titulo' => 'texto', 'resumen' => 'texto', 'contenido' => 'texto_largo', 'fuente_url' => 'texto', 'publicada' => 'booleano']);
        if (!$v->validar($d, ['titulo' => 'requerido|min:5|max:150', 'resumen' => 'requerido|min:10|max:300',
                              'contenido' => 'requerido|min:20', 'fuente_url' => 'url|max:255'], ['fuente_url' => 'enlace de la fuente'])) {
            $this->volverConErrores($id ? 'admin/noticias/editar' : 'admin/noticias/crear', $v->errores(), $id ? ['id' => $id] : []);
        }
        $d['fuente_url'] = $d['fuente_url'] ?: null;
        return $d;
    }
}
