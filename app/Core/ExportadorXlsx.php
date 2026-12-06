<?php
namespace App\Core;

use App\Interfaces\ExportadorInterface;
use ZipArchive;

/**
 * Genera un archivo Excel (.xlsx) real sin librerías externas (usa ZipArchive).
 * Si la extensión zip no está habilitada, descarga un CSV compatible con Excel.
 */
final class ExportadorXlsx implements ExportadorInterface
{
    public function exportar(string $nombreArchivo, array $hojas): void
    {
        if (!class_exists(ZipArchive::class)) {
            (new ExportadorCsv())->exportar($nombreArchivo, $hojas);
            return;
        }

        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive();
        $zip->open($tmp, ZipArchive::OVERWRITE);

        $nombres = array_keys($hojas);
        $zip->addFromString('[Content_Types].xml', $this->contentTypes(count($nombres)));
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', $this->workbook($nombres));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRels(count($nombres)));
        $zip->addFromString('xl/styles.xml', $this->estilos());

        foreach (array_values($hojas) as $i => $hoja) {
            $zip->addFromString('xl/worksheets/sheet' . ($i + 1) . '.xml', $this->hoja($hoja['encabezados'], $hoja['filas']));
        }
        $zip->close();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '.xlsx"');
        header('Content-Length: ' . filesize($tmp));
        readfile($tmp);
        @unlink($tmp);
        exit;
    }

    private function hoja(array $encabezados, array $filas): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols>';
        foreach ($encabezados as $i => $enc) {
            // ancho según el texto más largo de la columna (encabezado o datos)
            $largo = mb_strlen((string) $enc);
            foreach ($filas as $fila) {
                $largo = max($largo, mb_strlen((string) (array_values($fila)[$i] ?? '')));
            }
            $ancho = max(10, min(50, $largo + 3));
            $xml .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $ancho . '" customWidth="1"/>';
        }
        $xml .= '</cols><sheetData>';
        $xml .= $this->fila(1, $encabezados, 1);
        foreach (array_values($filas) as $n => $fila) {
            $xml .= $this->fila($n + 2, array_values($fila), 0);
        }
        $ultima = $this->columna(count($encabezados) - 1) . (count($filas) + 1);
        return $xml . '</sheetData><autoFilter ref="A1:' . $ultima . '"/></worksheet>';
    }

    private function fila(int $num, array $celdas, int $estilo): string
    {
        $x = '<row r="' . $num . '">';
        foreach ($celdas as $i => $v) {
            $ref = $this->columna($i) . $num;
            if (is_int($v) || is_float($v) || (is_string($v) && is_numeric($v) && !preg_match('/^0\d/', $v))) {
                $x .= '<c r="' . $ref . '" s="' . $estilo . '"><v>' . $v . '</v></c>';
            } else {
                $x .= '<c r="' . $ref . '" t="inlineStr" s="' . $estilo . '"><is><t>' . htmlspecialchars((string) $v, ENT_XML1) . '</t></is></c>';
            }
        }
        return $x . '</row>';
    }

    private function columna(int $i): string
    {
        $s = '';
        for ($i++; $i > 0; $i = intdiv($i - 1, 26)) {
            $s = chr(65 + ($i - 1) % 26) . $s;
        }
        return $s;
    }

    private function contentTypes(int $n): string
    {
        $s = '';
        for ($i = 1; $i <= $n; $i++) {
            $s .= '<Override PartName="/xl/worksheets/sheet' . $i . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' . $s . '</Types>';
    }

    private function workbook(array $nombres): string
    {
        $s = '';
        foreach ($nombres as $i => $n) {
            $s .= '<sheet name="' . htmlspecialchars(mb_substr($n, 0, 31), ENT_XML1) . '" sheetId="' . ($i + 1) . '" r:id="rId' . ($i + 1) . '"/>';
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>' . $s . '</sheets></workbook>';
    }

    private function workbookRels(int $n): string
    {
        $s = '';
        for ($i = 1; $i <= $n; $i++) {
            $s .= '<Relationship Id="rId' . $i . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $i . '.xml"/>';
        }
        $s .= '<Relationship Id="rId' . ($n + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $s . '</Relationships>';
    }

    private function estilos(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF5B3CC4"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="1"><border/></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    }
}
