<?php
namespace App\Controllers;

use App\Core\Archivo;
use App\Core\Controlador;
use App\Core\HttpException;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Avatar;
use App\Models\Calificacion;
use App\Models\Jugador;
use App\Models\Premio;
use App\Models\Tema;

/** Perfil del jugador: avatar (elegir / crear / modificar / activar), vitrina de premios y calificaciones. */
class PerfilController extends Controlador
{
    public function index(): void
    {
        $j = $this->requiereJugador();
        $avatares = new Avatar();
        $this->vista('jugador/perfil', [
            'jugador'   => (new Jugador())->conAvatar($j['id']),
            'catalogo'  => $avatares->disponiblesPara($j['id']),
            'propios'   => $avatares->delJugador($j['id']),
            'editar'    => isset($_GET['editar']) ? $this->avatarPropio((int) $_GET['editar'], $j['id']) : null,
            'titulo'    => 'Mi perfil',
        ], 'jugador');
    }

    public function elegirAvatar(): void
    {
        $j = $this->requiereJugador();
        $id = $this->idDesdePost();
        $a = (new Avatar())->obtener($id);
        if (!$a || !(int) $a['activo'] || ($a['jugador_id'] && (int) $a['jugador_id'] !== $j['id'])) {
            throw new HttpException(403, 'Ese avatar no está disponible.');
        }
        (new Jugador())->actualizar($j['id'], ['avatar_id' => $id]);
        $this->refrescarSesion($j['id']);
        Sesion::flash('success', '¡Avatar actualizado!');
        $this->redirigir('perfil');
    }

    /** Crear o modificar un avatar propio (imagen + nombre). */
    public function subirAvatar(): void
    {
        $j = $this->requiereJugador();
        $v = new Validador($_POST);
        $d = $v->sanitizar(['nombre' => 'texto', 'avatar_id' => 'entero']);
        $existente = $d['avatar_id'] ? $this->avatarPropio($d['avatar_id'], $j['id']) : null;
        $v->validar($d, ['nombre' => 'requerido|min:2|max:80']);
        $errores = $v->errores();
        if ($err = $v->validarImagen($_FILES['imagen'] ?? null, $existente === null, 1024)) {
            $errores['imagen'] = $err;
        }
        if ($errores) {
            $this->volverConErrores('perfil', $errores, $existente ? ['editar' => $existente['id']] : []);
        }

        $modelo = new Avatar();
        $datos = ['nombre' => $d['nombre']];
        if (($_FILES['imagen']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $datos['imagen'] = Archivo::guardarImagen($_FILES['imagen'], 'avatares');
        }
        if ($existente) {
            $modelo->actualizar($existente['id'], $datos);
            if (isset($datos['imagen'])) {
                Archivo::eliminar($existente['imagen']);
            }
            Sesion::flash('success', 'Avatar modificado.');
        } else {
            $id = $modelo->crear($datos + ['jugador_id' => $j['id'], 'activo' => 1]);
            (new Jugador())->actualizar($j['id'], ['avatar_id' => $id]);
            Sesion::flash('success', '¡Tu avatar personalizado ya está activo!');
        }
        $this->refrescarSesion($j['id']);
        $this->redirigir('perfil');
    }

    /** Activar / desactivar un avatar propio sin borrarlo de la base de datos. */
    public function estadoAvatar(): void
    {
        $j = $this->requiereJugador();
        $a = $this->avatarPropio($this->idDesdePost(), $j['id']);
        $nuevo = (int) !$a['activo'];
        (new Avatar())->cambiarEstado((int) $a['id'], $nuevo);
        $this->refrescarSesion($j['id']);
        Sesion::flash('info', $nuevo ? 'Avatar activado.' : 'Avatar desactivado (sigue guardado, puedes reactivarlo).');
        $this->redirigir('perfil');
    }

    public function premios(): void
    {
        $j = $this->requiereJugador();
        $this->vista('jugador/premios', ['premios' => (new Premio())->vitrina($j['id']), 'titulo' => 'Mis premios'], 'jugador');
    }

    public function calificar(): void
    {
        $j = $this->requiereJugador();
        $this->vista('jugador/calificar', [
            'temas' => (new Tema())->activos(),
            'temaSeleccionado' => Validador::entero($_GET['tema'] ?? null),
            'titulo' => 'Califica',
        ], 'jugador');
    }

    public function guardarCalificacion(): void
    {
        $j = $this->requiereJugador();
        $v = new Validador($_POST);
        $d = $v->sanitizar(['tema_id' => 'entero', 'valoracion' => 'texto', 'comentario' => 'texto_largo', 'sugerencia_tema' => 'texto']);
        if (!$v->validar($d, [
            'tema_id'    => 'existe:temas',
            'valoracion' => 'requerido|en:' . implode(',', array_keys(VALORACIONES)),
            'comentario' => 'max:500',
            'sugerencia_tema' => 'max:120',
        ], ['valoracion' => 'qué tanto te gustó', 'sugerencia_tema' => 'tema sugerido'])) {
            $this->volverConErrores('perfil/calificar', $v->errores());
        }
        (new Calificacion())->crear([
            'jugador_id' => $j['id'], 'tema_id' => $d['tema_id'] ?: null, 'valoracion' => $d['valoracion'],
            'comentario' => $d['comentario'] ?: null, 'sugerencia_tema' => $d['sugerencia_tema'] ?: null,
        ]);
        Sesion::flash('success', '¡Gracias por tu opinión! Nos ayuda a mejorar.');
        $this->redirigir('jugar');
    }

    private function avatarPropio(int $id, int $jugadorId): array
    {
        $a = (new Avatar())->obtener($id);
        if (!$a || (int) $a['jugador_id'] !== $jugadorId) {
            throw new HttpException(403, 'Solo puedes modificar tus propios avatares.');
        }
        return $a;
    }

    private function refrescarSesion(int $id): void
    {
        $j = (new Jugador())->conAvatar($id);
        Sesion::set('jugador', ['id' => (int) $j['id'], 'alias' => $j['alias'], 'nombre' => $j['nombre'], 'avatar' => $j['avatar']]);
    }
}
