<?php
namespace App\Controllers\Admin;

use App\Core\Controlador;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Nivel;
use App\Models\Pregunta;
use App\Models\Tema;

/** CRUD de preguntas alineadas a tema y nivel. Tipos: opción múltiple o verdadero/falso. */
class PreguntasController extends Controlador
{
    public function index(): void
    {
        $this->requiereUsuario();
        $tema = Validador::entero($_GET['tema'] ?? null);
        $nivel = Validador::entero($_GET['nivel'] ?? null);
        $this->vista('admin/preguntas/index', [
            'preguntas' => (new Pregunta())->listarDetallado($tema, $nivel),
            'temas' => (new Tema())->listar(), 'niveles' => (new Nivel())->listar(),
            'filtroTema' => $tema, 'filtroNivel' => $nivel, 'titulo' => 'Preguntas',
        ], 'admin');
    }

    public function crear(): void
    {
        $this->requiereUsuario();
        $this->formulario(null, []);
    }

    public function editar(): void
    {
        $this->requiereUsuario();
        $m = new Pregunta();
        $p = $this->noEncontrado($m->obtener($this->idDesdeGet()), 'La pregunta');
        $this->formulario($p, $m->opciones((int) $p['id']));
    }

    public function guardar(): void
    {
        $u = $this->requiereUsuario();
        [$datos, $opciones] = $this->validar(null);
        (new Pregunta())->guardarConOpciones(null, $datos + ['creado_por' => $u['id']], $opciones);
        Sesion::flash('success', 'Pregunta registrada.');
        $this->redirigir('admin/preguntas', ['tema' => $datos['tema_id'], 'nivel' => $datos['nivel_id']]);
    }

    public function actualizar(): void
    {
        $this->requiereUsuario();
        $id = $this->idDesdePost();
        $this->noEncontrado((new Pregunta())->obtener($id), 'La pregunta');
        [$datos, $opciones] = $this->validar($id);
        (new Pregunta())->guardarConOpciones($id, $datos, $opciones);
        Sesion::flash('success', 'Pregunta actualizada.');
        $this->redirigir('admin/preguntas', ['tema' => $datos['tema_id'], 'nivel' => $datos['nivel_id']]);
    }

    public function estado(): void
    {
        $this->requiereUsuario();
        $m = new Pregunta();
        $p = $this->noEncontrado($m->obtener($this->idDesdePost()), 'La pregunta');
        $m->cambiarEstado((int) $p['id'], (int) !$p['activo']);
        Sesion::flash('info', $p['activo'] ? 'Pregunta desactivada.' : 'Pregunta activada.');
        $this->redirigir('admin/preguntas');
    }

    public function eliminar(): void
    {
        $this->requiereUsuario(['admin']);
        (new Pregunta())->eliminar($this->idDesdePost());
        Sesion::flash('success', 'Pregunta eliminada.');
        $this->redirigir('admin/preguntas');
    }

    private function formulario(?array $p, array $opciones): void
    {
        $this->vista('admin/preguntas/form', [
            'p' => $p, 'opciones' => $opciones,
            'temas' => (new Tema())->listar(), 'niveles' => (new Nivel())->listar(),
            'titulo' => $p ? 'Editar pregunta' : 'Nueva pregunta',
        ], 'admin');
    }

    /** Valida la pregunta y sus opciones según el tipo. */
    private function validar(?int $id): array
    {
        $v = new Validador($_POST);
        $d = $v->sanitizar(['tema_id' => 'entero', 'nivel_id' => 'entero', 'tipo' => 'texto', 'enunciado' => 'texto_largo',
                            'explicacion' => 'texto_largo', 'puntos' => 'entero', 'tiempo_limite' => 'entero', 'activo' => 'booleano']);
        $v->validar($d, [
            'tema_id' => 'requerido|existe:temas', 'nivel_id' => 'requerido|existe:niveles',
            'tipo' => 'requerido|en:opcion_multiple,verdadero_falso',
            'enunciado' => 'requerido|min:5|max:500', 'explicacion' => 'max:500',
            'puntos' => 'requerido|entero|entre:1,1000', 'tiempo_limite' => 'requerido|entero|entre:5,300',
        ], ['tema_id' => 'tema', 'nivel_id' => 'nivel', 'tiempo_limite' => 'tiempo límite']);
        $errores = $v->errores();

        $opciones = [];
        if ($d['tipo'] === 'verdadero_falso') {
            $vf = $_POST['respuesta_vf'] ?? '';
            if (!in_array($vf, ['verdadero', 'falso'], true)) {
                $errores['respuesta_vf'] = 'Indica si la afirmación es verdadera o falsa.';
            }
            $opciones = [
                ['texto' => 'Verdadero', 'es_correcta' => $vf === 'verdadero' ? 1 : 0],
                ['texto' => 'Falso', 'es_correcta' => $vf === 'falso' ? 1 : 0],
            ];
        } else {
            $textos = array_map([Validador::class, 'texto'], (array) ($_POST['opciones'] ?? []));
            $correcta = Validador::entero($_POST['correcta'] ?? null);
            foreach ($textos as $i => $t) {
                if ($t !== '') {
                    $opciones[] = ['texto' => mb_substr($t, 0, 255), 'es_correcta' => $i === $correcta ? 1 : 0];
                }
            }
            if (count($opciones) < 2) {
                $errores['opciones'] = 'Escribe al menos 2 opciones.';
            } elseif (array_sum(array_column($opciones, 'es_correcta')) !== 1) {
                $errores['opciones'] = 'Marca cuál es la opción correcta (debe tener texto).';
            } elseif (count(array_unique(array_map('mb_strtolower', array_column($opciones, 'texto')))) !== count($opciones)) {
                $errores['opciones'] = 'Las opciones no pueden repetirse.';
            }
        }
        if ($errores) {
            $this->volverConErrores($id ? 'admin/preguntas/editar' : 'admin/preguntas/crear', $errores, $id ? ['id' => $id] : []);
        }
        return [$d, $opciones];
    }
}
