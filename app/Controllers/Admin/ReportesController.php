<?php
namespace App\Controllers\Admin;

use App\Core\Controlador;
use App\Core\ExportadorXlsx;
use App\Interfaces\ExportadorInterface;
use App\Models\Calificacion;
use App\Models\Jugador;
use App\Models\Reporte;

/**
 * Reportes: jugadores que entraron, sus temas y % de avance por tema-nivel,
 * tiempos de respuesta y entre niveles, indicadores y exportación a Excel.
 */
class ReportesController extends Controlador
{
    public function index(): void
    {
        $this->requiereUsuario();
        $r = new Reporte();
        $this->vista('admin/reportes/index', [
            'kpi' => $r->indicadores(),
            'distribucion' => $r->distribucionPorNivel(),
            'avance' => $r->avanceJugadores(),
            'porTema' => $r->partidasPorTema(),
            'titulo' => 'Reportes',
        ], 'admin');
    }

    public function jugadores(): void
    {
        $this->requiereUsuario();
        $this->vista('admin/reportes/jugadores', [
            'jugadores' => (new Jugador())->listarConResumen(),
            'accesos' => (new Reporte())->jugadoresQueEntraron(),
            'titulo' => 'Jugadores',
        ], 'admin');
    }

    public function calificaciones(): void
    {
        $this->requiereUsuario();
        $c = new Calificacion();
        $this->vista('admin/reportes/calificaciones', [
            'calificaciones' => $c->listarDetallado(), 'resumen' => $c->resumen(), 'sugerencias' => $c->sugerencias(),
            'titulo' => 'Calificaciones',
        ], 'admin');
    }

    /** Descarga el reporte en Excel (.xlsx) usando un exportador que cumple ExportadorInterface. */
    public function excel(): void
    {
        $this->requiereUsuario();
        $this->exportar(new ExportadorXlsx());
    }

    private function exportar(ExportadorInterface $exportador): void
    {
        $r = new Reporte();
        $k = $r->indicadores();

        $avance = [];
        $tiempos = [];
        foreach ($r->avanceJugadores() as $f) {
            $avance[] = [$f['alias'], $f['nombre'], $f['correo'], $f['tema'], $f['nivel_actual'], $f['niveles_aprobados'],
                         $f['avance'], (int) $f['partidas'], (float) $f['mejor_porcentaje'], (float) $f['promedio_porcentaje'],
                         (int) $f['puntos_tema'], $f['prom_respuesta_seg'] ?? '', duracion((float) $f['tiempo_total_seg']),
                         fecha($f['ultima_partida'])];
            foreach ($f['transiciones'] as $t) {
                $tiempos[] = [$f['alias'], $f['tema'], $t['de'] . ' → ' . $t['a'], (int) $t['segundos'], round($t['segundos'] / 60, 1), duracion($t['segundos'])];
            }
        }

        $exportador->exportar('reporte_trivias_' . date('Ymd_His'), [
            'Resumen' => [
                'encabezados' => ['Indicador', 'Valor'],
                'filas' => array_merge([
                    ['Total de jugadores', (int) $k['jugadores']],
                    ['Total de partidas', (int) $k['partidas']],
                    ['Promedio de puntuación por partida', (float) $k['promedio_puntaje']],
                    ['Promedio de aciertos (%)', (float) $k['promedio_porcentaje']],
                    ['Tiempo promedio de respuesta (s)', (float) $k['prom_respuesta_seg']],
                    ['Categoría popular', $k['categoria_popular'] . ' (' . $k['categoria_popular_partidas'] . ' partidas)'],
                    ['Premios otorgados', (int) $k['premios_otorgados']],
                    ['', ''], ['Distribución de jugadores por nivel', ''],
                ], array_map(fn ($d) => ['   ' . $d['nivel'], (int) $d['total']], $r->distribucionPorNivel())),
            ],
            'Avance por jugador' => [
                'encabezados' => ['Alias', 'Nombre', 'Correo', 'Tema', 'Nivel actual', 'Niveles aprobados', '% Avance tema',
                                  'Partidas', 'Mejor %', 'Promedio %', 'Puntos en tema', 'Prom. respuesta (s)', 'Tiempo jugado', 'Última partida'],
                'filas' => $avance,
            ],
            'Tiempos entre niveles' => [
                'encabezados' => ['Alias', 'Tema', 'Transición', 'Segundos', 'Minutos', 'Tiempo'],
                'filas' => $tiempos,
            ],
            'Jugadores' => [
                'encabezados' => ['Alias', 'Nombre', 'Correo', 'Puntos', 'Partidas', 'Temas jugados', 'Registro', 'Último acceso'],
                'filas' => array_map(fn ($j) => [$j['alias'], $j['nombre'], $j['correo'], (int) $j['puntos_totales'], (int) $j['partidas'],
                                                 $j['temas'] ?? '', fecha($j['creado_en']), fecha($j['ultimo_acceso'])], $r->jugadoresQueEntraron()),
            ],
        ]);
    }
}
