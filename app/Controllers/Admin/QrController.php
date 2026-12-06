<?php
namespace App\Controllers\Admin;

use App\Core\Controlador;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Nivel;
use App\Models\Pregunta;
use App\Models\QrSet;
use App\Models\Tema;

/** Sets de preguntas con código QR. */
class QrController extends Controlador
{
    public function index(): void
    {
        $this->requiereUsuario();
        $this->vista('admin/qr/index', ['sets' => (new QrSet())->listarDetallado(), 'titulo' => 'Retos QR'], 'admin');
    }

    public function crear(): void
    {
        $this->requiereUsuario();
        $this->form(null, []);
    }

    public function editar(): void
    {
        $this->requiereUsuario();
        $m = new QrSet();
        $s = $this->noEncontrado($m->obtener($this->idDesdeGet()), 'El reto QR');
        $this->form($s, $m->idsPreguntas((int) $s['id']));
    }

    public function ver(): void
    {
        $this->requiereUsuario();
        $m = new QrSet();
        $s = $this->noEncontrado($m->obtener($this->idDesdeGet()), 'El reto QR');
        $set = $m->porCodigo($s['codigo']) ?? $s;
        $this->vista('admin/qr/ver', [
            's' => $set + ['tema' => '', 'nivel' => ''],
            'enlace' => url_absoluta('qr', ['c' => $s['codigo']]),
            'preguntas' => (new Pregunta())->porIds($m->idsPreguntas((int) $s['id'])),
            'titulo' => 'Código QR',
        ], 'admin');
    }

    public function guardar(): void
    {
        $u = $this->requiereUsuario();
        [$d, $ids] = $this->validar(null);
        $m = new QrSet();
        do {
            $codigo = QrSet::generarCodigo();
        } while ($m->porCodigo($codigo));
        $id = $m->crear($d + ['codigo' => $codigo, 'creado_por' => $u['id']]);
        $m->sincronizarPreguntas($id, $ids);
        Sesion::flash('success', 'Reto QR creado. ¡Imprime o proyecta el código!');
        $this->redirigir('admin/qr/ver', ['id' => $id]);
    }

    public function actualizar(): void
    {
        $this->requiereUsuario();
        $id = $this->idDesdePost();
        $m = new QrSet();
        $this->noEncontrado($m->obtener($id), 'El reto QR');
        [$d, $ids] = $this->validar($id);
        $m->actualizar($id, $d);
        $m->sincronizarPreguntas($id, $ids);
        Sesion::flash('success', 'Reto QR actualizado.');
        $this->redirigir('admin/qr');
    }

    public function eliminar(): void
    {
        $this->requiereUsuario();
        (new QrSet())->eliminar($this->idDesdePost());
        Sesion::flash('success', 'Reto QR eliminado.');
        $this->redirigir('admin/qr');
    }

    private function form(?array $s, array $seleccionadas): void
    {
        $this->vista('admin/qr/form', [
            's' => $s, 'seleccionadas' => $seleccionadas,
            'temas' => (new Tema())->listar(), 'niveles' => (new Nivel())->listar(),
            'preguntas' => (new Pregunta())->listarDetallado(),
            'titulo' => $s ? 'Editar reto QR' : 'Nuevo reto QR',
        ], 'admin');
    }

    private function validar(?int $id): array
    {
        $v = new Validador($_POST);
        $d = $v->sanitizar(['nombre' => 'texto', 'tema_id' => 'entero', 'nivel_id' => 'entero', 'activo' => 'booleano']);
        $v->validar($d, ['nombre' => 'requerido|min:3|max:100', 'tema_id' => 'requerido|existe:temas', 'nivel_id' => 'requerido|existe:niveles'],
            ['tema_id' => 'tema', 'nivel_id' => 'nivel']);
        $errores = $v->errores();

        $ids = array_filter(array_map([Validador::class, 'entero'], (array) ($_POST['preguntas'] ?? [])));
        // Solo se aceptan preguntas del tema y nivel elegidos (alineación)
        $validas = array_column((new Pregunta())->listarDetallado($d['tema_id'] ?: -1, $d['nivel_id'] ?: -1), 'id');
        $ids = array_values(array_intersect($ids, array_map('intval', $validas)));
        if (!$errores && count($ids) < 1) {
            $errores['preguntas'] = 'Selecciona al menos una pregunta del tema y nivel elegidos.';
        }
        if ($errores) {
            $this->volverConErrores($id ? 'admin/qr/editar' : 'admin/qr/crear', $errores, $id ? ['id' => $id] : []);
        }
        return [$d, $ids];
    }
}
