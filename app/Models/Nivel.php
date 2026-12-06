<?php
namespace App\Models;

/** Niveles de conocimiento: Principiante (1) → Novato (2) → Experto (3). */
class Nivel extends Modelo
{
    protected string $tabla = 'niveles';
    protected array $campos = ['nombre', 'orden', 'puntaje_minimo', 'descripcion'];
    protected string $orden = 'orden ASC';

    public function anterior(int $orden): ?array
    {
        return $this->uno('SELECT * FROM niveles WHERE orden < ? ORDER BY orden DESC LIMIT 1', [$orden]);
    }

    public function siguiente(int $orden): ?array
    {
        return $this->uno('SELECT * FROM niveles WHERE orden > ? ORDER BY orden ASC LIMIT 1', [$orden]);
    }

    public function enUso(int $id): bool
    {
        return (int) $this->valor('SELECT (SELECT COUNT(*) FROM preguntas WHERE nivel_id = ?) + (SELECT COUNT(*) FROM partidas WHERE nivel_id = ?)', [$id, $id]) > 0;
    }
}
