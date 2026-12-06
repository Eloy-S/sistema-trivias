<?php
namespace App\Models;

class Tema extends Modelo
{
    protected string $tabla = 'temas';
    protected array $campos = ['nombre', 'descripcion', 'icono', 'color', 'activo'];
    protected string $orden = 'nombre ASC';

    public function activos(): array
    {
        return $this->consultar('SELECT * FROM temas WHERE activo = 1 ORDER BY id');
    }

    public function listarConConteos(): array
    {
        return $this->consultar(
            'SELECT t.*,
                    (SELECT COUNT(*) FROM preguntas p WHERE p.tema_id = t.id) AS preguntas,
                    (SELECT COUNT(*) FROM partidas pa WHERE pa.tema_id = t.id) AS partidas
             FROM temas t ORDER BY t.id');
    }

    /** Cantidad de preguntas activas por nivel para un tema. */
    public function preguntasPorNivel(int $temaId): array
    {
        $filas = $this->consultar(
            'SELECT nivel_id, COUNT(*) c FROM preguntas WHERE tema_id = ? AND activo = 1 GROUP BY nivel_id', [$temaId]);
        return array_column($filas, 'c', 'nivel_id');
    }

    public function tieneDependencias(int $id): bool
    {
        return (int) $this->valor('SELECT COUNT(*) FROM partidas WHERE tema_id = ?', [$id]) > 0;
    }
}
