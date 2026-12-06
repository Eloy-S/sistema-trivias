<?php
namespace App\Models;

/** Calificación del jugador a un tema (tema_id) o a la aplicación (tema_id NULL) + sugerencia de nuevo tema. */
class Calificacion extends Modelo
{
    protected string $tabla = 'calificaciones';
    protected array $campos = ['jugador_id', 'tema_id', 'valoracion', 'comentario', 'sugerencia_tema'];

    public function listarDetallado(): array
    {
        return $this->consultar(
            'SELECT c.*, j.alias, COALESCE(t.nombre, "Aplicación") AS objetivo
             FROM calificaciones c JOIN jugadores j ON j.id = c.jugador_id LEFT JOIN temas t ON t.id = c.tema_id
             ORDER BY c.creado_en DESC');
    }

    /** Conteo de valoraciones por objetivo (tema o app). */
    public function resumen(): array
    {
        return $this->consultar(
            'SELECT COALESCE(t.nombre, "Aplicación") AS objetivo, c.valoracion, COUNT(*) AS total
             FROM calificaciones c LEFT JOIN temas t ON t.id = c.tema_id
             GROUP BY objetivo, c.valoracion ORDER BY objetivo');
    }

    public function sugerencias(): array
    {
        return $this->consultar(
            'SELECT sugerencia_tema AS tema, COUNT(*) AS votos FROM calificaciones
             WHERE sugerencia_tema IS NOT NULL AND sugerencia_tema <> "" GROUP BY sugerencia_tema ORDER BY votos DESC');
    }
}
