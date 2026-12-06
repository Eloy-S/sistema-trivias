<?php
namespace App\Models;

/** Preguntas (opción múltiple o verdadero/falso) alineadas a un tema y a un nivel. */
class Pregunta extends Modelo
{
    protected string $tabla = 'preguntas';
    protected array $campos = ['tema_id', 'nivel_id', 'tipo', 'enunciado', 'explicacion', 'puntos', 'tiempo_limite', 'activo', 'creado_por'];

    public function listarDetallado(?int $temaId = null, ?int $nivelId = null): array
    {
        $sql = 'SELECT p.*, t.nombre AS tema, t.color, n.nombre AS nivel, n.orden,
                       (SELECT COUNT(*) FROM opciones o WHERE o.pregunta_id = p.id) AS num_opciones
                FROM preguntas p JOIN temas t ON t.id = p.tema_id JOIN niveles n ON n.id = p.nivel_id WHERE 1';
        $params = [];
        if ($temaId) { $sql .= ' AND p.tema_id = ?'; $params[] = $temaId; }
        if ($nivelId) { $sql .= ' AND p.nivel_id = ?'; $params[] = $nivelId; }
        return $this->consultar($sql . ' ORDER BY t.id, n.orden, p.id', $params);
    }

    public function opciones(int $preguntaId): array
    {
        return $this->consultar('SELECT * FROM opciones WHERE pregunta_id = ? ORDER BY id', [$preguntaId]);
    }

    /** Crea la pregunta y sus opciones dentro de una transacción. */
    public function guardarConOpciones(?int $id, array $datos, array $opciones): int
    {
        return $this->transaccion(function () use ($id, $datos, $opciones) {
            if ($id) {
                $this->actualizar($id, $datos);
                // Las respuestas históricas conservan es_correcta; su opcion_id queda NULL (ON DELETE SET NULL)
                $this->ejecutar('DELETE FROM opciones WHERE pregunta_id = ?', [$id]);
            } else {
                $id = $this->crear($datos);
            }
            $st = $this->db->prepare('INSERT INTO opciones (pregunta_id, texto, es_correcta) VALUES (?, ?, ?)');
            foreach ($opciones as $op) {
                $st->execute([$id, $op['texto'], $op['es_correcta']]);
            }
            return $id;
        });
    }

    /** N preguntas aleatorias activas de un tema+nivel. */
    public function aleatorias(int $temaId, int $nivelId, int $n): array
    {
        return $this->consultar('SELECT * FROM preguntas WHERE tema_id = ? AND nivel_id = ? AND activo = 1 ORDER BY RAND() LIMIT ' . (int) $n, [$temaId, $nivelId]);
    }

    public function porIds(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $in = implode(',', array_fill(0, count($ids), '?'));
        $filas = $this->consultar("SELECT * FROM preguntas WHERE id IN ($in)", array_values($ids));
        $porId = array_column($filas, null, 'id');
        return array_values(array_filter(array_map(fn ($i) => $porId[$i] ?? null, $ids)));
    }

    public function cambiarEstado(int $id, int $activo): void
    {
        $this->ejecutar('UPDATE preguntas SET activo = ? WHERE id = ?', [$activo, $id]);
    }
}
