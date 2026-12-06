<?php
namespace App\Models;

class Noticia extends Modelo
{
    protected string $tabla = 'noticias';
    protected array $campos = ['titulo', 'resumen', 'contenido', 'fuente_url', 'publicada'];

    public function publicadas(int $limite = 6): array
    {
        return $this->consultar('SELECT * FROM noticias WHERE publicada = 1 ORDER BY creado_en DESC, id DESC LIMIT ' . (int) $limite);
    }
}
