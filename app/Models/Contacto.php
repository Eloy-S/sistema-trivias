<?php
namespace App\Models;

class Contacto extends Modelo
{
    protected string $tabla = 'contactos';
    protected array $campos = ['nombre', 'correo', 'asunto', 'mensaje', 'leido'];
    protected string $orden = 'creado_en DESC';
}
