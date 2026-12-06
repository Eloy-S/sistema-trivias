<?php
namespace App\Models;

/** Avatares: catálogo (jugador_id NULL) y avatares propios de cada jugador. Campo "activo" = desactivar sin borrar. */
class Avatar extends Modelo
{
    protected string $tabla = 'avatares';
    protected array $campos = ['nombre', 'imagen', 'activo', 'jugador_id'];

    public function listarConDueno(): array
    {
        return $this->consultar(
            'SELECT a.*, j.alias AS dueno,
                    (SELECT COUNT(*) FROM jugadores x WHERE x.avatar_id = a.id) AS en_uso
             FROM avatares a LEFT JOIN jugadores j ON j.id = a.jugador_id ORDER BY a.jugador_id IS NOT NULL, a.id');
    }

    /** Avatares que un jugador puede elegir: los del catálogo activos + los suyos activos. */
    public function disponiblesPara(int $jugadorId): array
    {
        return $this->consultar(
            'SELECT * FROM avatares WHERE activo = 1 AND (jugador_id IS NULL OR jugador_id = ?) ORDER BY jugador_id IS NULL, id', [$jugadorId]);
    }

    public function delJugador(int $jugadorId): array
    {
        return $this->consultar('SELECT * FROM avatares WHERE jugador_id = ? ORDER BY id DESC', [$jugadorId]);
    }

    public function cambiarEstado(int $id, int $activo): void
    {
        $this->ejecutar('UPDATE avatares SET activo = ? WHERE id = ?', [$activo, $id]);
    }
}
