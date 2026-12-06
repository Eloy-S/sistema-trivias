<?php
namespace App\Interfaces;

/**
 * Contrato que deben cumplir todos los modelos que administran una tabla.
 * Lo implementa la clase abstracta App\Models\Modelo y, por herencia, todos los modelos.
 */
interface CrudInterface
{
    /** Devuelve todos los registros. */
    public function listar(): array;

    /** Devuelve un registro por su id o null si no existe. */
    public function obtener(int $id): ?array;

    /** Inserta un registro y devuelve el id generado. */
    public function crear(array $datos): int;

    /** Actualiza un registro. */
    public function actualizar(int $id, array $datos): bool;

    /** Elimina un registro. */
    public function eliminar(int $id): bool;
}
