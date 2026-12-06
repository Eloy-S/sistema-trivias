<?php
namespace App\Controllers\Admin;

use App\Core\Controlador;
use App\Core\ManejadorErrores;
use App\Core\Sesion;
use App\Models\Contacto;

/** Mensajes de contacto y bitácora de errores. */
class SistemaController extends Controlador
{
    public function contactos(): void
    {
        $this->requiereUsuario();
        $this->vista('admin/sistema/contactos', ['mensajes' => (new Contacto())->listar(), 'titulo' => 'Mensajes de contacto'], 'admin');
    }

    public function marcarLeido(): void
    {
        $this->requiereUsuario();
        (new Contacto())->actualizar($this->idDesdePost(), ['leido' => 1]);
        $this->redirigir('admin/contactos');
    }

    /** Muestra el archivo de log de errores (últimas 200 líneas). */
    public function errores(): void
    {
        $this->requiereUsuario(['admin']);
        $lineas = is_file(ManejadorErrores::ARCHIVO_LOG) ? file(ManejadorErrores::ARCHIVO_LOG, FILE_IGNORE_NEW_LINES) : [];
        $this->vista('admin/sistema/errores', ['lineas' => array_reverse(array_slice($lineas, -200)), 'titulo' => 'Bitácora de errores'], 'admin');
    }

    public function limpiarErrores(): void
    {
        $this->requiereUsuario(['admin']);
        @file_put_contents(ManejadorErrores::ARCHIVO_LOG, '');
        Sesion::flash('success', 'Bitácora vaciada.');
        $this->redirigir('admin/errores');
    }

    /** Provoca un error a propósito para demostrar el control de errores en la presentación. */
    public function probarError(): void
    {
        $this->requiereUsuario(['admin']);
        $tipo = $_GET['tipo'] ?? 'warning';
        match ($tipo) {
            'excepcion' => throw new \RuntimeException('Excepción de prueba lanzada desde el panel.'),
            'sql'       => (new Contacto())->contar('columna_que_no_existe = 1'),
            'division'  => intdiv(10, 0),
            default     => (function () { $arr = []; return $arr['clave_inexistente']; })(),
        };
    }
}
