<?php
namespace App\Models;

/** Jugadores que se registran desde la página pública. */
class Jugador extends Modelo
{
    protected string $tabla = 'jugadores';
    protected array $campos = ['nombre', 'alias', 'correo', 'password_hash', 'avatar_id', 'puntos_totales', 'activo', 'ultimo_acceso'];

    public function porCorreoOAlias(string $login): ?array
    {
        return $this->uno('SELECT * FROM jugadores WHERE correo = ? OR alias = ?', [$login, $login]);
    }

    public function conAvatar(int $id): ?array
    {
        return $this->uno('SELECT j.*, a.imagen AS avatar FROM jugadores j LEFT JOIN avatares a ON a.id = j.avatar_id AND a.activo = 1 WHERE j.id = ?', [$id]);
    }

    public function sumarPuntos(int $id, int $puntos): void
    {
        $this->ejecutar('UPDATE jugadores SET puntos_totales = puntos_totales + ? WHERE id = ?', [$puntos, $id]);
    }

    public function registrarAcceso(int $id): void
    {
        $this->ejecutar('UPDATE jugadores SET ultimo_acceso = NOW() WHERE id = ?', [$id]);
    }

    /** Ranking global por puntos. */
    public function ranking(int $limite = 50): array
    {
        return $this->consultar(
            'SELECT j.id, j.alias, j.nombre, j.puntos_totales, a.imagen AS avatar,
                    (SELECT COUNT(*) FROM partidas p WHERE p.jugador_id = j.id AND p.estado = "finalizada") AS partidas,
                    (SELECT COUNT(*) FROM jugador_premios jp WHERE jp.jugador_id = j.id) AS premios
             FROM jugadores j LEFT JOIN avatares a ON a.id = j.avatar_id AND a.activo = 1
             WHERE j.activo = 1 ORDER BY j.puntos_totales DESC, j.alias ASC LIMIT ' . (int) $limite);
    }

    /** Ranking de un tema: puntos ganados en ese tema por cada jugador que lo jugó. */
    public function rankingPorTema(int $temaId): array
    {
        return $this->consultar(
            'SELECT j.id, j.alias, a.imagen AS avatar, SUM(p.puntaje) AS puntos, COUNT(*) AS partidas,
                    MAX(p.porcentaje) AS mejor,
                    (SELECT COUNT(DISTINCT p2.nivel_id) FROM partidas p2 WHERE p2.jugador_id = j.id AND p2.tema_id = ? AND p2.aprobada = 1) AS niveles_aprobados
             FROM partidas p JOIN jugadores j ON j.id = p.jugador_id
             LEFT JOIN avatares a ON a.id = j.avatar_id AND a.activo = 1
             WHERE p.tema_id = ? AND p.estado = "finalizada"
             GROUP BY j.id, j.alias, a.imagen ORDER BY niveles_aprobados DESC, puntos DESC', [$temaId, $temaId]);
    }

    /** Listado para administración. */
    public function listarConResumen(): array
    {
        return $this->consultar(
            'SELECT j.*, a.imagen AS avatar,
                    (SELECT COUNT(*) FROM partidas p WHERE p.jugador_id = j.id AND p.estado = "finalizada") AS partidas
             FROM jugadores j LEFT JOIN avatares a ON a.id = j.avatar_id ORDER BY j.puntos_totales DESC');
    }
}
