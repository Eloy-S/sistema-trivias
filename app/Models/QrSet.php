<?php
namespace App\Models;

/** Sets de preguntas a los que se accede escaneando un código QR. */
class QrSet extends Modelo
{
    protected string $tabla = 'qr_sets';
    protected array $campos = ['codigo', 'nombre', 'tema_id', 'nivel_id', 'activo', 'creado_por'];

    public function listarDetallado(): array
    {
        return $this->consultar(
            'SELECT q.*, t.nombre AS tema, t.color, n.nombre AS nivel,
                    (SELECT COUNT(*) FROM qr_set_preguntas x WHERE x.qr_set_id = q.id) AS num_preguntas,
                    (SELECT COUNT(*) FROM partidas p WHERE p.qr_set_id = q.id) AS partidas
             FROM qr_sets q JOIN temas t ON t.id = q.tema_id JOIN niveles n ON n.id = q.nivel_id ORDER BY q.id DESC');
    }

    public function porCodigo(string $codigo): ?array
    {
        return $this->uno(
            'SELECT q.*, t.nombre AS tema, t.color, t.icono, n.nombre AS nivel, n.orden
             FROM qr_sets q JOIN temas t ON t.id = q.tema_id JOIN niveles n ON n.id = q.nivel_id
             WHERE q.codigo = ? AND q.activo = 1 AND t.activo = 1', [$codigo]);
    }

    public function idsPreguntas(int $setId): array
    {
        return array_map('intval', array_column(
            $this->consultar('SELECT pregunta_id FROM qr_set_preguntas WHERE qr_set_id = ?', [$setId]), 'pregunta_id'));
    }

    public function sincronizarPreguntas(int $setId, array $ids): void
    {
        $this->transaccion(function () use ($setId, $ids) {
            $this->ejecutar('DELETE FROM qr_set_preguntas WHERE qr_set_id = ?', [$setId]);
            $st = $this->db->prepare('INSERT INTO qr_set_preguntas (qr_set_id, pregunta_id) VALUES (?, ?)');
            foreach (array_unique($ids) as $pid) {
                $st->execute([$setId, (int) $pid]);
            }
        });
    }

    public static function generarCodigo(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $c = '';
        for ($i = 0; $i < 10; $i++) {
            $c .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $c;
    }
}
