<?php
namespace App\Models;

/** Usuarios administrativos y operativos. */
class Usuario extends Modelo
{
    protected string $tabla = 'usuarios';
    // La cédula SOLO se usa al crear: en actualizar() se descarta para que no se pueda editar.
    protected array $campos = ['cedula', 'nombre', 'correo', 'password_hash', 'rol', 'activo', 'ultimo_acceso'];
    protected string $orden = 'nombre ASC';

    public function actualizar(int $id, array $datos): bool
    {
        unset($datos['cedula']); // regla de negocio: la cédula no se puede editar
        return parent::actualizar($id, $datos);
    }

    public function porCorreo(string $correo): ?array
    {
        return $this->uno('SELECT * FROM usuarios WHERE correo = ?', [$correo]);
    }

    public function registrarAcceso(int $id): void
    {
        $this->ejecutar('UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?', [$id]);
    }
}
