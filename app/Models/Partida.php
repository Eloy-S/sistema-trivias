<?php
namespace App\Models;

use App\Core\HttpException;

/**
 * Partidas y respuestas. Contiene las reglas del juego:
 *  - Un nivel solo se desbloquea si el jugador aprobó el nivel anterior del mismo tema.
 *  - Se aprueba si el % de aciertos >= puntaje_minimo del nivel.
 *  - Al aprobar un nivel por primera vez se otorga el premio y sus puntos de bonificación.
 */
class Partida extends Modelo
{
    protected string $tabla = 'partidas';
    protected array $campos = ['jugador_id', 'tema_id', 'nivel_id', 'qr_set_id', 'total_preguntas', 'correctas',
                               'puntaje', 'porcentaje', 'aprobada', 'estado', 'fin', 'duracion_seg'];

    /* ===================== Progreso y desbloqueo ===================== */

    public function nivelesAprobados(int $jugadorId, int $temaId): array
    {
        return array_map('intval', array_column($this->consultar(
            'SELECT DISTINCT nivel_id FROM partidas WHERE jugador_id = ? AND tema_id = ? AND aprobada = 1', [$jugadorId, $temaId]), 'nivel_id'));
    }

    public function estaDesbloqueado(int $jugadorId, int $temaId, array $nivel): bool
    {
        $anterior = (new Nivel())->anterior((int) $nivel['orden']);
        return $anterior === null || in_array((int) $anterior['id'], $this->nivelesAprobados($jugadorId, $temaId), true);
    }

    /**
     * Progreso del jugador en cada tema: niveles con estado (aprobado/disponible/bloqueado),
     * mejor porcentaje, intentos y % de avance del tema.
     */
    public function progreso(int $jugadorId, ?int $soloTema = null): array
    {
        $temas = (new Tema())->activos();
        $niveles = (new Nivel())->listar();
        $stats = $this->consultar(
            'SELECT tema_id, nivel_id, MAX(porcentaje) mejor, COUNT(*) intentos, MAX(aprobada) aprobado, SUM(puntaje) puntos
             FROM partidas WHERE jugador_id = ? AND estado = "finalizada" GROUP BY tema_id, nivel_id', [$jugadorId]);
        $idx = [];
        foreach ($stats as $s) {
            $idx[$s['tema_id']][$s['nivel_id']] = $s;
        }

        $resultado = [];
        foreach ($temas as $t) {
            if ($soloTema && (int) $t['id'] !== $soloTema) {
                continue;
            }
            $conteo = (new Tema())->preguntasPorNivel((int) $t['id']);
            $lista = [];
            $aprobados = 0;
            $anteriorAprobado = true;
            $puntosTema = 0;
            foreach ($niveles as $n) {
                $s = $idx[$t['id']][$n['id']] ?? null;
                $aprobado = $s && (int) $s['aprobado'] === 1;
                $estado = $aprobado ? 'aprobado' : ($anteriorAprobado ? 'disponible' : 'bloqueado');
                $lista[] = $n + [
                    'estado'     => $estado,
                    'mejor'      => $s ? (float) $s['mejor'] : null,
                    'intentos'   => $s ? (int) $s['intentos'] : 0,
                    'preguntas'  => (int) ($conteo[$n['id']] ?? 0),
                ];
                $aprobados += $aprobado ? 1 : 0;
                $puntosTema += $s ? (int) $s['puntos'] : 0;
                $anteriorAprobado = $aprobado;
            }
            $resultado[] = $t + [
                'niveles'  => $lista,
                'avance'   => $niveles ? round($aprobados / count($niveles) * 100) : 0,
                'aprobados' => $aprobados,
                'puntos'   => $puntosTema,
            ];
        }
        return $resultado;
    }

    /* ===================== Flujo de una partida ===================== */

    /** Crea la partida y devuelve [id, ids de preguntas]. */
    public function iniciar(int $jugadorId, array $tema, array $nivel, int $cantidad, ?array $qrSet = null): array
    {
        if (!$this->estaDesbloqueado($jugadorId, (int) $tema['id'], $nivel)) {
            $anterior = (new Nivel())->anterior((int) $nivel['orden']);
            throw new HttpException(403, "El nivel {$nivel['nombre']} está bloqueado. Primero debes aprobar el nivel {$anterior['nombre']} de {$tema['nombre']}.");
        }
        $preguntas = new Pregunta();
        if ($qrSet) {
            $ids = (new QrSet())->idsPreguntas((int) $qrSet['id']);
            $ids = array_column(array_filter($preguntas->porIds($ids), fn ($p) => (int) $p['activo'] === 1), 'id');
            shuffle($ids);
        } else {
            $ids = array_column($preguntas->aleatorias((int) $tema['id'], (int) $nivel['id'], $cantidad), 'id');
        }
        if (!$ids) {
            throw new HttpException(409, "Aún no hay preguntas para {$tema['nombre']} - {$nivel['nombre']}. Vuelve pronto.");
        }

        // Abandona partidas que hayan quedado a medias
        $this->ejecutar('UPDATE partidas SET estado = "abandonada", fin = NOW() WHERE jugador_id = ? AND estado = "en_curso"', [$jugadorId]);

        $id = $this->crear([
            'jugador_id' => $jugadorId, 'tema_id' => $tema['id'], 'nivel_id' => $nivel['id'],
            'qr_set_id' => $qrSet['id'] ?? null, 'total_preguntas' => count($ids),
        ]);
        return [$id, array_map('intval', $ids)];
    }

    public function enCurso(int $partidaId, int $jugadorId): ?array
    {
        return $this->uno(
            'SELECT p.*, t.nombre AS tema, t.color, t.icono, n.nombre AS nivel, n.orden, n.puntaje_minimo
             FROM partidas p JOIN temas t ON t.id = p.tema_id JOIN niveles n ON n.id = p.nivel_id
             WHERE p.id = ? AND p.jugador_id = ?', [$partidaId, $jugadorId]);
    }

    public function respondidas(int $partidaId): array
    {
        return array_map('intval', array_column(
            $this->consultar('SELECT pregunta_id FROM respuestas WHERE partida_id = ?', [$partidaId]), 'pregunta_id'));
    }

    /**
     * Registra la respuesta y devuelve la corrección.
     * Puntos = puntos de la pregunta + bono por rapidez (hasta 50% si responde de inmediato).
     */
    public function responder(int $partidaId, array $pregunta, ?int $opcionId, int $tiempoMs): array
    {
        $opciones = (new Pregunta())->opciones((int) $pregunta['id']);
        $correcta = null;
        $valida = $opcionId === null;
        foreach ($opciones as $o) {
            if ((int) $o['es_correcta'] === 1) {
                $correcta = (int) $o['id'];
            }
            if ($opcionId !== null && (int) $o['id'] === $opcionId) {
                $valida = true;
            }
        }
        if (!$valida) {
            throw new HttpException(422, 'La opción enviada no pertenece a la pregunta.');
        }

        $limiteMs = (int) $pregunta['tiempo_limite'] * 1000;
        $tiempoMs = max(0, min($tiempoMs, $limiteMs + 2000));
        $acierto = $opcionId !== null && $opcionId === $correcta && $tiempoMs <= $limiteMs + 1000;
        $puntos = 0;
        if ($acierto) {
            $base = (int) $pregunta['puntos'];
            $bono = (int) floor($base * 0.5 * max(0, 1 - $tiempoMs / max(1, $limiteMs)));
            $puntos = $base + $bono;
        }

        $this->ejecutar(
            'INSERT INTO respuestas (partida_id, pregunta_id, opcion_id, es_correcta, puntos, tiempo_ms) VALUES (?, ?, ?, ?, ?, ?)',
            [$partidaId, $pregunta['id'], $opcionId, $acierto ? 1 : 0, $puntos, $tiempoMs]);

        return ['correcta' => $acierto, 'opcion_correcta' => $correcta, 'puntos' => $puntos,
                'explicacion' => $pregunta['explicacion']];
    }

    /** Cierra la partida, calcula el resultado, otorga premio y suma puntos. */
    public function finalizar(array $partida): array
    {
        return $this->transaccion(function () use ($partida) {
            $id = (int) $partida['id'];
            $r = $this->uno('SELECT COUNT(*) respondidas, COALESCE(SUM(es_correcta),0) correctas, COALESCE(SUM(puntos),0) puntaje,
                                    COALESCE(AVG(tiempo_ms),0) prom_ms FROM respuestas WHERE partida_id = ?', [$id]);
            $total = max(1, (int) $partida['total_preguntas']);
            $correctas = (int) $r['correctas'];
            $porcentaje = round($correctas / $total * 100, 2);
            $aprobada = $porcentaje >= (int) $partida['puntaje_minimo'];
            $yaAprobadoAntes = in_array((int) $partida['nivel_id'], $this->nivelesAprobados((int) $partida['jugador_id'], (int) $partida['tema_id']), true);

            $this->ejecutar(
                'UPDATE partidas SET correctas = ?, puntaje = ?, porcentaje = ?, aprobada = ?, estado = "finalizada",
                        fin = NOW(), duracion_seg = TIMESTAMPDIFF(SECOND, inicio, NOW()) WHERE id = ?',
                [$correctas, (int) $r['puntaje'], $porcentaje, $aprobada ? 1 : 0, $id]);

            $jugadores = new Jugador();
            $jugadores->sumarPuntos((int) $partida['jugador_id'], (int) $r['puntaje']);

            $premio = null;
            $siguiente = null;
            if ($aprobada && !$yaAprobadoAntes) {
                $premio = (new Premio())->porTemaNivel((int) $partida['tema_id'], (int) $partida['nivel_id']);
                if ($premio && (new Premio())->otorgar((int) $partida['jugador_id'], (int) $premio['id'], $id)) {
                    $jugadores->sumarPuntos((int) $partida['jugador_id'], (int) $premio['puntos_bonus']);
                } else {
                    $premio = null;
                }
                $siguiente = (new Nivel())->siguiente((int) $partida['orden']);
            }

            return [
                'total' => $total, 'correctas' => $correctas, 'porcentaje' => $porcentaje,
                'puntaje' => (int) $r['puntaje'], 'aprobada' => $aprobada, 'minimo' => (int) $partida['puntaje_minimo'],
                'prom_segundos' => round($r['prom_ms'] / 1000, 1), 'premio' => $premio, 'siguiente_nivel' => $siguiente,
                'ya_aprobado' => $yaAprobadoAntes,
            ];
        });
    }

    public function historial(int $jugadorId, int $limite = 10): array
    {
        return $this->consultar(
            'SELECT p.*, t.nombre AS tema, t.color, n.nombre AS nivel FROM partidas p
             JOIN temas t ON t.id = p.tema_id JOIN niveles n ON n.id = p.nivel_id
             WHERE p.jugador_id = ? AND p.estado = "finalizada" ORDER BY p.fin DESC LIMIT ' . (int) $limite, [$jugadorId]);
    }

    public function recientes(int $limite = 8): array
    {
        return $this->consultar(
            'SELECT p.*, j.alias, t.nombre AS tema, t.color, n.nombre AS nivel FROM partidas p
             JOIN jugadores j ON j.id = p.jugador_id JOIN temas t ON t.id = p.tema_id JOIN niveles n ON n.id = p.nivel_id
             WHERE p.estado = "finalizada" ORDER BY p.fin DESC LIMIT ' . (int) $limite);
    }

    /** Respuestas de la partida para el resumen final. */
    public function detalleRespuestas(int $partidaId): array
    {
        return $this->consultar(
            'SELECT r.*, pr.enunciado, o.texto AS elegida,
                    (SELECT texto FROM opciones oc WHERE oc.pregunta_id = pr.id AND oc.es_correcta = 1 LIMIT 1) AS correcta
             FROM respuestas r JOIN preguntas pr ON pr.id = r.pregunta_id LEFT JOIN opciones o ON o.id = r.opcion_id
             WHERE r.partida_id = ? ORDER BY r.id', [$partidaId]);
    }
}
