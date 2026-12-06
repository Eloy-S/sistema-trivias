<?php
namespace App\Models;

/** Premios: uno por cada éxito de nivel (tema + nivel), con imagen y puntos de bonificación. */
class Premio extends Modelo
{
    protected string $tabla = 'premios';
    protected array $campos = ['tema_id', 'nivel_id', 'nombre', 'descripcion', 'imagen', 'puntos_bonus', 'activo'];

    public function listarDetallado(): array
    {
        return $this->consultar(
            'SELECT pr.*, t.nombre AS tema, t.color, n.nombre AS nivel, n.orden,
                    (SELECT COUNT(*) FROM jugador_premios jp WHERE jp.premio_id = pr.id) AS otorgados
             FROM premios pr JOIN temas t ON t.id = pr.tema_id JOIN niveles n ON n.id = pr.nivel_id
             ORDER BY t.id, n.orden');
    }

    public function porTemaNivel(int $temaId, int $nivelId): ?array
    {
        return $this->uno('SELECT * FROM premios WHERE tema_id = ? AND nivel_id = ? AND activo = 1', [$temaId, $nivelId]);
    }

    /** Todos los premios marcando cuáles ya obtuvo el jugador. */
    public function vitrina(int $jugadorId): array
    {
        return $this->consultar(
            'SELECT pr.*, t.nombre AS tema, t.color, n.nombre AS nivel, jp.obtenido_en
             FROM premios pr JOIN temas t ON t.id = pr.tema_id JOIN niveles n ON n.id = pr.nivel_id
             LEFT JOIN jugador_premios jp ON jp.premio_id = pr.id AND jp.jugador_id = ?
             WHERE pr.activo = 1 AND t.activo = 1 ORDER BY t.id, n.orden', [$jugadorId]);
    }

    public function ganadoEnPartida(int $partidaId): ?array
    {
        return $this->uno('SELECT pr.* FROM jugador_premios jp JOIN premios pr ON pr.id = jp.premio_id WHERE jp.partida_id = ?', [$partidaId]);
    }

    public function otorgar(int $jugadorId, int $premioId, int $partidaId): bool
    {
        return $this->ejecutar('INSERT IGNORE INTO jugador_premios (jugador_id, premio_id, partida_id) VALUES (?, ?, ?)',
            [$jugadorId, $premioId, $partidaId]) > 0;
    }
}
