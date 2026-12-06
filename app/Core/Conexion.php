<?php
namespace App\Core;

use PDO;
use PDOException;

/**
 * Conexión a la base de datos - PATRÓN SINGLETON.
 *
 *  - El constructor es privado: nadie puede hacer "new Conexion()".
 *  - La única instancia se guarda en la propiedad estática $instancia.
 *  - Se obtiene SIEMPRE con Conexion::obtenerInstancia().
 *  - Se bloquea la clonación y la deserialización.
 */
final class Conexion
{
    private static ?Conexion $instancia = null;
    private PDO $pdo;

    private function __construct()
    {
        $db  = App::config('db');
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $db['host'], $db['puerto'], $db['nombre'], $db['charset']);

        try {
            $this->pdo = new PDO($dsn, $db['usuario'], $db['clave'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // errores SQL -> excepciones
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,                  // sentencias preparadas reales
            ]);
            $this->pdo->exec("SET time_zone = '" . date('P') . "'");
        } catch (PDOException $e) {
            throw new \RuntimeException(
                'No se pudo conectar a la base de datos "' . $db['nombre'] . '". ' .
                'Verifica que MySQL esté encendido y que config/config.php tenga los datos correctos. Detalle: ' . $e->getMessage(),
                (int) $e->getCode(), $e
            );
        }
    }

    public static function obtenerInstancia(): Conexion
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    private function __clone() {}

    public function __wakeup()
    {
        throw new \LogicException('No se puede deserializar un Singleton.');
    }
}
