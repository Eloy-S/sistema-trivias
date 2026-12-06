<?php
namespace App\Interfaces;

/**
 * Contrato para cualquier exportador de reportes (Excel, CSV, ...).
 */
interface ExportadorInterface
{
    /**
     * @param string $nombreArchivo  nombre sin extensión
     * @param array  $hojas          ['Nombre hoja' => ['encabezados' => [...], 'filas' => [[...], ...]]]
     */
    public function exportar(string $nombreArchivo, array $hojas): void;
}
