<?php
namespace App\Core;

/** Excepción con código HTTP (404, 403, 419...). */
class HttpException extends \RuntimeException
{
    public function __construct(int $codigo, string $mensaje)
    {
        parent::__construct($mensaje, $codigo);
    }
}
