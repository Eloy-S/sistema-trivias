<?php
namespace App\Core;

use App\Interfaces\ExportadorInterface;

/** Exportador alterno a CSV (se usa si PHP no tiene la extensión zip). */
final class ExportadorCsv implements ExportadorInterface
{
    public function exportar(string $nombreArchivo, array $hojas): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM para que Excel lea los acentos
        foreach ($hojas as $titulo => $hoja) {
            fputcsv($out, ['== ' . $titulo . ' =='], ';');
            fputcsv($out, $hoja['encabezados'], ';');
            foreach ($hoja['filas'] as $f) {
                fputcsv($out, array_values($f), ';');
            }
            fputcsv($out, [], ';');
        }
        fclose($out);
        exit;
    }
}
