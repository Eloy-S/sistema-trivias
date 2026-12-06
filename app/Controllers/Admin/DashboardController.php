<?php
namespace App\Controllers\Admin;

use App\Core\Controlador;
use App\Models\Partida;
use App\Models\Reporte;

class DashboardController extends Controlador
{
    public function index(): void
    {
        $this->requiereUsuario();
        $r = new Reporte();
        $this->vista('admin/dashboard', [
            'kpi'          => $r->indicadores(),
            'distribucion' => $r->distribucionPorNivel(),
            'porTema'      => $r->partidasPorTema(),
            'recientes'    => (new Partida())->recientes(8),
            'titulo'       => 'Dashboard',
        ], 'admin');
    }
}
