<?php
namespace App\Controllers;

use App\Core\Controlador;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Contacto;
use App\Models\Noticia;
use App\Models\Reporte;
use App\Models\Tema;

/** Página pública: información del software, importancia, noticias y contacto. */
class InicioController extends Controlador
{
    public function index(): void
    {
        $this->vista('publico/inicio', [
            'temas'    => (new Tema())->activos(),
            'noticias' => (new Noticia())->publicadas(4),
            'stats'    => (new Reporte())->indicadores(),
            'titulo'   => 'Aprende jugando',
        ]);
    }

    public function noticia(): void
    {
        $n = $this->noEncontrado((new Noticia())->obtener($this->idDesdeGet()), 'La noticia');
        if (!(int) $n['publicada']) {
            $this->noEncontrado(null, 'La noticia');
        }
        $this->vista('publico/noticia', ['noticia' => $n, 'titulo' => $n['titulo']]);
    }

    public function contacto(): void
    {
        $v = new Validador($_POST);
        $d = $v->sanitizar(['nombre' => 'texto', 'correo' => 'correo', 'asunto' => 'texto', 'mensaje' => 'texto_largo']);
        if (!$v->validar($d, [
            'nombre'  => 'requerido|min:3|max:100',
            'correo'  => 'requerido|correo|max:120',
            'asunto'  => 'requerido|min:3|max:150',
            'mensaje' => 'requerido|min:10|max:2000',
        ])) {
            Sesion::guardarFormulario($_POST, $v->errores());
            Sesion::flash('danger', 'No pudimos enviar tu mensaje. Revisa el formulario.');
            header('Location: ' . url('inicio') . '#contacto');
            exit;
        }
        (new Contacto())->crear($d);
        Sesion::flash('success', '¡Gracias por escribirnos! Te responderemos pronto.');
        header('Location: ' . url('inicio') . '#contacto');
        exit;
    }
}
