<?php
namespace App\Models;

use App\Core\Conexion;
use PDO;

/**
 * Consultas de estadísticas para el dashboard y los reportes (solo lectura).
 */
class Reporte
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Conexion::obtenerInstancia()->pdo();
    }

    private function q(string $sql, array $p = []): array
    {
        $st = $this->db->prepare($sql);
        $st->execute($p);
        return $st->fetchAll();
    }

    /** Total de jugadores, total de partidas, promedio de puntuación y categoría popular. */
    public function indicadores(): array
    {
        $r = $this->q('SELECT
            (SELECT COUNT(*) FROM jugadores) AS jugadores,
            (SELECT COUNT(DISTINCT jugador_id) FROM partidas) AS jugadores_activos,
            (SELECT COUNT(*) FROM partidas WHERE estado = "finalizada") AS partidas,
            (SELECT ROUND(AVG(puntaje),1) FROM partidas WHERE estado = "finalizada") AS promedio_puntaje,
            (SELECT ROUND(AVG(porcentaje),1) FROM partidas WHERE estado = "finalizada") AS promedio_porcentaje,
            (SELECT ROUND(AVG(tiempo_ms)/1000,1) FROM respuestas) AS prom_respuesta_seg,
            (SELECT COUNT(*) FROM preguntas WHERE activo = 1) AS preguntas,
            (SELECT COUNT(*) FROM jugador_premios) AS premios_otorgados')[0];
        $pop = $this->q('SELECT t.nombre, COUNT(*) c FROM partidas p JOIN temas t ON t.id = p.tema_id
                         WHERE p.estado = "finalizada" GROUP BY t.id, t.nombre ORDER BY c DESC LIMIT 1');
        $r['categoria_popular'] = $pop[0]['nombre'] ?? '—';
        $r['categoria_popular_partidas'] = $pop[0]['c'] ?? 0;
        return $r;
    }

    /**
     * Nivel en el que está cada jugador = el nivel más alto que tiene desbloqueado en cualquier tema.
     * Devuelve [['nivel' => 'Principiante', 'total' => 3], ...]
     */
    public function distribucionPorNivel(): array
    {
        $niveles = $this->q('SELECT * FROM niveles ORDER BY orden');
        $maxOrden = (int) end($niveles)['orden'];
        $porJugador = $this->q(
            'SELECT j.id, COALESCE(MAX(n.orden), 0) AS max_aprobado
             FROM jugadores j
             LEFT JOIN partidas p ON p.jugador_id = j.id AND p.aprobada = 1
             LEFT JOIN niveles n ON n.id = p.nivel_id
             GROUP BY j.id');
        $conteo = array_fill_keys(array_column($niveles, 'orden'), 0);
        foreach ($porJugador as $j) {
            $actual = min((int) $j['max_aprobado'] + 1, $maxOrden);
            $conteo[$actual] = ($conteo[$actual] ?? 0) + 1;
        }
        return array_map(fn ($n) => ['nivel' => $n['nombre'], 'total' => $conteo[$n['orden']] ?? 0], $niveles);
    }

    public function partidasPorTema(): array
    {
        return $this->q('SELECT t.nombre, t.color, COUNT(p.id) AS partidas, ROUND(AVG(p.porcentaje),1) AS promedio
                         FROM temas t LEFT JOIN partidas p ON p.tema_id = t.id AND p.estado = "finalizada"
                         GROUP BY t.id, t.nombre, t.color ORDER BY t.id');
    }

    public function partidasPorDia(int $dias = 30): array
    {
        return $this->q('SELECT DATE(fin) dia, COUNT(*) total FROM partidas WHERE estado = "finalizada"
                         AND fin >= DATE_SUB(CURDATE(), INTERVAL ' . (int) $dias . ' DAY) GROUP BY DATE(fin) ORDER BY dia');
    }

    /**
     * Avance de cada jugador en cada tema que ha jugado:
     * nivel actual, % de avance, partidas, mejor %, tiempo promedio de respuesta,
     * tiempo total jugado y tiempo entre un nivel y otro.
     */
    public function avanceJugadores(): array
    {
        $niveles = $this->q('SELECT * FROM niveles ORDER BY orden');
        $totalNiveles = count($niveles);
        $filas = $this->q(
            'SELECT j.id jugador_id, j.alias, j.nombre, j.correo, j.puntos_totales, j.ultimo_acceso,
                    t.id tema_id, t.nombre tema,
                    COUNT(p.id) partidas, SUM(p.puntaje) puntos_tema, MAX(p.porcentaje) mejor_porcentaje,
                    ROUND(AVG(p.porcentaje),1) promedio_porcentaje, SUM(p.duracion_seg) tiempo_total_seg,
                    MIN(p.inicio) primera_partida, MAX(p.fin) ultima_partida
             FROM partidas p JOIN jugadores j ON j.id = p.jugador_id JOIN temas t ON t.id = p.tema_id
             WHERE p.estado = "finalizada"
             GROUP BY j.id, j.alias, j.nombre, j.correo, j.puntos_totales, j.ultimo_acceso, t.id, t.nombre
             ORDER BY j.alias, t.id');

        // tiempo promedio de respuesta por jugador+tema
        $tiempos = [];
        foreach ($this->q('SELECT p.jugador_id, p.tema_id, AVG(r.tiempo_ms) ms FROM respuestas r JOIN partidas p ON p.id = r.partida_id GROUP BY p.jugador_id, p.tema_id') as $t) {
            $tiempos[$t['jugador_id']][$t['tema_id']] = $t['ms'] / 1000;
        }
        // primera aprobación de cada nivel por jugador+tema
        $aprob = [];
        foreach ($this->q('SELECT p.jugador_id, p.tema_id, n.orden, MIN(p.fin) fin FROM partidas p JOIN niveles n ON n.id = p.nivel_id
                           WHERE p.aprobada = 1 GROUP BY p.jugador_id, p.tema_id, n.orden') as $a) {
            $aprob[$a['jugador_id']][$a['tema_id']][(int) $a['orden']] = $a['fin'];
        }

        foreach ($filas as &$f) {
            $ap = $aprob[$f['jugador_id']][$f['tema_id']] ?? [];
            $numAprob = count($ap);
            $f['niveles_aprobados'] = $numAprob;
            $f['avance'] = $totalNiveles ? round($numAprob / $totalNiveles * 100) : 0;
            $actual = null;
            foreach ($niveles as $n) {
                if (!isset($ap[(int) $n['orden']])) { $actual = $n['nombre']; break; }
            }
            $f['nivel_actual'] = $actual ?? 'Completado';
            $f['prom_respuesta_seg'] = isset($tiempos[$f['jugador_id']][$f['tema_id']]) ? round($tiempos[$f['jugador_id']][$f['tema_id']], 1) : null;

            // Tiempo entre niveles: desde la primera partida del tema hasta aprobar el nivel 1, y de aprobar N a aprobar N+1
            $transiciones = [];
            $prevFecha = $f['primera_partida'];
            $prevNombre = 'Inicio';
            foreach ($niveles as $n) {
                $o = (int) $n['orden'];
                if (!isset($ap[$o])) { break; }
                $transiciones[] = [
                    'de' => $prevNombre, 'a' => $n['nombre'],
                    'segundos' => max(0, strtotime($ap[$o]) - strtotime($prevFecha)),
                ];
                $prevFecha = $ap[$o];
                $prevNombre = $n['nombre'];
            }
            $f['transiciones'] = $transiciones;
        }
        return $filas;
    }

    public function jugadoresQueEntraron(): array
    {
        return $this->q('SELECT j.id, j.alias, j.nombre, j.correo, j.puntos_totales, j.creado_en, j.ultimo_acceso,
                         (SELECT COUNT(*) FROM partidas p WHERE p.jugador_id = j.id AND p.estado = "finalizada") partidas,
                         (SELECT GROUP_CONCAT(DISTINCT t.nombre ORDER BY t.nombre SEPARATOR ", ") FROM partidas p JOIN temas t ON t.id = p.tema_id WHERE p.jugador_id = j.id) temas
                         FROM jugadores j WHERE j.ultimo_acceso IS NOT NULL ORDER BY j.ultimo_acceso DESC');
    }
}
