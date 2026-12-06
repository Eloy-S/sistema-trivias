<?php
namespace App\Models;

use App\Core\Conexion;
use App\Interfaces\CrudInterface;
use PDO;

/**
 * Modelo base: implementa la interfaz CrudInterface con sentencias preparadas.
 * Cada modelo hijo solo define su $tabla y sus $campos permitidos.
 */
abstract class Modelo implements CrudInterface
{
    protected string $tabla;
    /** Columnas que se pueden insertar/actualizar (evita asignación masiva) */
    protected array $campos = [];
    protected string $orden = 'id DESC';
    protected PDO $db;

    public function __construct()
    {
        $this->db = Conexion::obtenerInstancia()->pdo(); // misma conexión siempre (Singleton)
    }

    public function listar(): array
    {
        return $this->consultar("SELECT * FROM {$this->tabla} ORDER BY {$this->orden}");
    }

    public function obtener(int $id): ?array
    {
        return $this->uno("SELECT * FROM {$this->tabla} WHERE id = ?", [$id]);
    }

    public function crear(array $datos): int
    {
        $datos = $this->filtrar($datos);
        $cols = array_keys($datos);
        $sql = sprintf('INSERT INTO %s (%s) VALUES (%s)', $this->tabla,
            implode(', ', array_map(fn ($c) => "`$c`", $cols)),
            implode(', ', array_fill(0, count($cols), '?')));
        $this->ejecutar($sql, array_values($datos));
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $datos = $this->filtrar($datos);
        if (!$datos) {
            return false;
        }
        $set = implode(', ', array_map(fn ($c) => "`$c` = ?", array_keys($datos)));
        return $this->ejecutar("UPDATE {$this->tabla} SET $set WHERE id = ?", [...array_values($datos), $id]) > 0;
    }

    public function eliminar(int $id): bool
    {
        return $this->ejecutar("DELETE FROM {$this->tabla} WHERE id = ?", [$id]) > 0;
    }

    public function contar(string $where = '1', array $params = []): int
    {
        return (int) $this->valor("SELECT COUNT(*) FROM {$this->tabla} WHERE $where", $params);
    }

    /* ---------- Ayudantes de consulta ---------- */

    protected function consultar(string $sql, array $params = []): array
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    protected function uno(string $sql, array $params = []): ?array
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetch() ?: null;
    }

    protected function valor(string $sql, array $params = []): mixed
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchColumn();
    }

    protected function ejecutar(string $sql, array $params = []): int
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->rowCount();
    }

    public function transaccion(callable $fn): mixed
    {
        $this->db->beginTransaction();
        try {
            $r = $fn();
            $this->db->commit();
            return $r;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    private function filtrar(array $datos): array
    {
        return array_intersect_key($datos, array_flip($this->campos));
    }
}
