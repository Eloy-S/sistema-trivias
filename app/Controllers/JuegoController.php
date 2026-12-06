<?php
namespace App\Controllers;

use App\Core\App;
use App\Core\Controlador;
use App\Core\HttpException;
use App\Core\Sesion;
use App\Core\Validador;
use App\Models\Jugador;
use App\Models\Nivel;
use App\Models\Partida;
use App\Models\Pregunta;
use App\Models\Premio;
use App\Models\QrSet;
use App\Models\Tema;

/** Zona de juego del jugador. */
class JuegoController extends Controlador
{
    /** Panel principal: puntos, avance por tema (barras %), últimas partidas. */
    public function panel(): void
    {
        $j = $this->requiereJugador();
        $jugador = (new Jugador())->conAvatar($j['id']);
        $partidas = new Partida();
        $ranking = (new Jugador())->ranking(1000);
        $posicion = array_search($j['id'], array_map('intval', array_column($ranking, 'id')), true);

        $this->vista('jugador/panel', [
            'jugador'   => $jugador,
            'progreso'  => $partidas->progreso($j['id']),
            'historial' => $partidas->historial($j['id'], 6),
            'posicion'  => $posicion === false ? null : $posicion + 1,
            'totalJugadores' => count($ranking),
            'premios'   => array_filter((new Premio())->vitrina($j['id']), fn ($p) => $p['obtenido_en']),
            'titulo'    => 'Mi panel',
        ], 'jugador');
    }

    /** Detalle de un tema: niveles (se muestran conforme avanza) y ranking del tema. */
    public function tema(): void
    {
        $j = $this->requiereJugador();
        $temaId = $this->idDesdeGet();
        $progreso = (new Partida())->progreso($j['id'], $temaId);
        if (!$progreso) {
            throw new HttpException(404, 'El tema no existe o no está activo.');
        }
        $this->vista('jugador/tema', [
            'tema'    => $progreso[0],
            'ranking' => (new Jugador())->rankingPorTema($temaId),
            'yo'      => $j['id'],
            'titulo'  => $progreso[0]['nombre'],
        ], 'jugador');
    }

    public function iniciar(): void
    {
        $j = $this->requiereJugador();
        $temaId = Validador::entero($_POST['tema_id'] ?? null);
        $nivelId = Validador::entero($_POST['nivel_id'] ?? null);
        $tema = $temaId ? (new Tema())->obtener($temaId) : null;
        $nivel = $nivelId ? (new Nivel())->obtener($nivelId) : null;
        if (!$tema || !$nivel || !(int) $tema['activo']) {
            throw new HttpException(404, 'Tema o nivel inválido.');
        }
        try {
            [$id, $ids] = (new Partida())->iniciar($j['id'], $tema, $nivel, (int) App::config('app.preguntas_por_partida', 5));
        } catch (HttpException $e) {
            Sesion::flash('warning', $e->getMessage());
            $this->redirigir('jugar/tema', ['id' => $temaId]);
        }
        $_SESSION['partidas'][$id] = $ids;
        $this->redirigir('jugar/partida', ['id' => $id]);
    }

    /** Pantalla del juego (la lógica corre en assets/js/juego.js). */
    public function partida(): void
    {
        $j = $this->requiereJugador();
        $p = $this->partidaValida($this->idDesdeGet(), $j['id']);
        if ($p['estado'] !== 'en_curso') {
            $this->redirigir('jugar/resultado', ['id' => $p['id']]);
        }
        $this->vista('jugador/partida', ['partida' => $p, 'titulo' => 'Jugando: ' . $p['tema']], 'jugador');
    }

    /** JSON con las preguntas de la partida (sin indicar cuál es la correcta). */
    public function apiPreguntas(): void
    {
        $j = $this->requiereJugador();
        $p = $this->partidaValida($this->idDesdeGet(), $j['id']);
        $ids = $_SESSION['partidas'][$p['id']] ?? [];
        $respondidas = (new Partida())->respondidas($p['id']);
        $modelo = new Pregunta();
        $salida = [];
        foreach ($modelo->porIds($ids) as $preg) {
            $ops = array_map(fn ($o) => ['id' => (int) $o['id'], 'texto' => $o['texto']], $modelo->opciones((int) $preg['id']));
            if ($preg['tipo'] === 'opcion_multiple') {
                shuffle($ops);
            }
            $salida[] = [
                'id' => (int) $preg['id'], 'tipo' => $preg['tipo'], 'enunciado' => $preg['enunciado'],
                'puntos' => (int) $preg['puntos'], 'tiempo' => (int) $preg['tiempo_limite'],
                'opciones' => $ops, 'respondida' => in_array((int) $preg['id'], $respondidas, true),
            ];
        }
        $this->json(['ok' => true, 'partida' => ['id' => (int) $p['id'], 'tema' => $p['tema'], 'nivel' => $p['nivel']], 'preguntas' => $salida]);
    }

    public function apiResponder(): void
    {
        $j = $this->requiereJugador();
        $partidaId = Validador::entero($_POST['partida_id'] ?? null) ?? 0;
        $preguntaId = Validador::entero($_POST['pregunta_id'] ?? null) ?? 0;
        $opcionId = isset($_POST['opcion_id']) && $_POST['opcion_id'] !== '' ? Validador::entero($_POST['opcion_id']) : null;
        $tiempoMs = Validador::entero($_POST['tiempo_ms'] ?? 0) ?? 0;

        $p = $this->partidaValida($partidaId, $j['id']);
        if ($p['estado'] !== 'en_curso') {
            throw new HttpException(409, 'La partida ya terminó.');
        }
        if (!in_array($preguntaId, $_SESSION['partidas'][$partidaId] ?? [], true)) {
            throw new HttpException(422, 'La pregunta no pertenece a esta partida.');
        }
        $modelo = new Partida();
        if (in_array($preguntaId, $modelo->respondidas($partidaId), true)) {
            throw new HttpException(409, 'Esta pregunta ya fue respondida.');
        }
        $pregunta = (new Pregunta())->obtener($preguntaId);
        $this->json(['ok' => true] + $modelo->responder($partidaId, $pregunta, $opcionId, $tiempoMs));
    }

    public function apiFinalizar(): void
    {
        $j = $this->requiereJugador();
        $partidaId = Validador::entero($_POST['partida_id'] ?? null) ?? 0;
        $p = $this->partidaValida($partidaId, $j['id']);
        if ($p['estado'] === 'en_curso') {
            (new Partida())->finalizar($p);
            unset($_SESSION['partidas'][$partidaId]);
        }
        $this->json(['ok' => true, 'redirigir' => url('jugar/resultado', ['id' => $partidaId])]);
    }

    /** Resultado con imagen animada según aciertos (5/5, 4/5, ...), premio y sonido. */
    public function resultado(): void
    {
        $j = $this->requiereJugador();
        $p = $this->partidaValida($this->idDesdeGet(), $j['id']);
        if ($p['estado'] === 'en_curso') {
            $this->redirigir('jugar/partida', ['id' => $p['id']]);
        }
        $modelo = new Partida();
        $premio = (new Premio())->ganadoEnPartida((int) $p['id']);
        $siguiente = $p['aprobada'] ? (new Nivel())->siguiente((int) $p['orden']) : null;
        $this->vista('jugador/resultado', [
            'partida'    => $p,
            'respuestas' => $modelo->detalleRespuestas($p['id']),
            'premio'     => $premio,
            'siguiente'  => $siguiente,
            'escena'     => self::escena((int) $p['correctas'], (int) $p['total_preguntas']),
            'titulo'     => 'Resultado',
        ], 'jugador');
    }

    /** Ranking global + avance de otros jugadores y posición en temas comunes. */
    public function ranking(): void
    {
        $j = $this->requiereJugador();
        $temas = (new Tema())->activos();
        $misTemas = array_column(array_filter((new Partida())->progreso($j['id']), fn ($t) => $t['puntos'] > 0 || $t['aprobados'] > 0), 'id');
        $porTema = [];
        foreach ($temas as $t) {
            $porTema[] = ['tema' => $t, 'ranking' => (new Jugador())->rankingPorTema((int) $t['id']), 'comun' => in_array($t['id'], $misTemas)];
        }
        $this->vista('jugador/ranking', [
            'global'  => (new Jugador())->ranking(50),
            'porTema' => $porTema,
            'totalNiveles' => count((new Nivel())->listar()),
            'yo'      => $j['id'],
            'titulo'  => 'Ranking',
        ], 'jugador');
    }

    /* ======================= Acceso por QR ======================= */

    public function qr(): void
    {
        $codigo = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $_GET['c'] ?? ''));
        $set = $codigo ? (new QrSet())->porCodigo($codigo) : null;
        if (!$set) {
            throw new HttpException(404, 'El código QR no es válido o el reto ya no está disponible.');
        }
        $j = $this->requiereJugador(); // si no hay sesión, al iniciar sesión regresa aquí
        $nivel = (new Nivel())->obtener((int) $set['nivel_id']);
        $desbloqueado = (new Partida())->estaDesbloqueado($j['id'], (int) $set['tema_id'], $nivel);
        $this->vista('jugador/qr', [
            'set' => $set, 'desbloqueado' => $desbloqueado,
            'anterior' => (new Nivel())->anterior((int) $nivel['orden']),
            'numPreguntas' => count((new QrSet())->idsPreguntas((int) $set['id'])),
            'titulo' => $set['nombre'],
        ], 'jugador');
    }

    public function qrIniciar(): void
    {
        $j = $this->requiereJugador();
        $set = (new QrSet())->porCodigo(strtoupper(Validador::alias($_POST['codigo'] ?? '')));
        if (!$set) {
            throw new HttpException(404, 'El reto QR no está disponible.');
        }
        $tema = (new Tema())->obtener((int) $set['tema_id']);
        $nivel = (new Nivel())->obtener((int) $set['nivel_id']);
        try {
            [$id, $ids] = (new Partida())->iniciar($j['id'], $tema, $nivel, 0, $set);
        } catch (HttpException $e) {
            Sesion::flash('warning', $e->getMessage());
            $this->redirigir('qr', ['c' => $set['codigo']]);
        }
        $_SESSION['partidas'][$id] = $ids;
        $this->redirigir('jugar/partida', ['id' => $id]);
    }

    /* ======================= Ayudantes ======================= */

    private function partidaValida(int $id, int $jugadorId): array
    {
        $p = (new Partida())->enCurso($id, $jugadorId);
        if (!$p) {
            throw new HttpException(404, 'La partida no existe o no te pertenece.');
        }
        return $p;
    }

    /** Escena animada según la cantidad de aciertos. */
    public static function escena(int $correctas, int $total): array
    {
        $ratio = $total ? $correctas / $total : 0;
        $nivel = (int) round($ratio * 5);
        return [
            5 => ['img' => 'resultado_5.svg', 'titulo' => '¡Perfecto! Eres una leyenda', 'clase' => 'oro', 'sonido' => 'victoria'],
            4 => ['img' => 'resultado_4.svg', 'titulo' => '¡Excelente trabajo!', 'clase' => 'plata', 'sonido' => 'victoria'],
            3 => ['img' => 'resultado_3.svg', 'titulo' => '¡Bien hecho! Vas por buen camino', 'clase' => 'bronce', 'sonido' => 'bien'],
            2 => ['img' => 'resultado_2.svg', 'titulo' => 'Casi lo logras, ¡sigue practicando!', 'clase' => 'neutral', 'sonido' => 'regular'],
            1 => ['img' => 'resultado_1.svg', 'titulo' => 'Cada error es un aprendizaje', 'clase' => 'neutral', 'sonido' => 'regular'],
            0 => ['img' => 'resultado_0.svg', 'titulo' => '¡No te rindas! Inténtalo otra vez', 'clase' => 'triste', 'sonido' => 'derrota'],
        ][$nivel];
    }
}
