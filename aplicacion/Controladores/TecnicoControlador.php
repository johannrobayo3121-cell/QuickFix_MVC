<?php
declare(strict_types=1);

namespace Aplicacion\Controladores;

use Aplicacion\Nucleo\ControlAcceso;
use Aplicacion\Nucleo\Controlador;
use Aplicacion\Nucleo\Seguridad;
use Aplicacion\Modelos\AccesoModelo;
use Aplicacion\Modelos\PanelModelo;

// Inicio de controlador del tecnico
// Paginas del flujo del tecnico: mapa -> ir al servicio -> servicio terminado.
// Solo entran usuarios con rol 2 (TECNICO); los demas reciben 403.
final class TecnicoControlador extends Controlador
{
    public function __construct(private AccesoModelo $acceso, private PanelModelo $panel) {}

    public function mapa(): void
    {
        $this->mostrarVista('Tecnico/mapa', $this->datosComunes());
    }

    public function irServicio(): void
    {
        $this->mostrarVista('Tecnico/ir-servicio', $this->datosComunes());
    }

    public function terminado(): void
    {
        $this->mostrarVista('Tecnico/terminado', $this->datosComunes());
    }

    private function datosComunes(): array
    {
        ControlAcceso::exigirUsuario($this->acceso, [2]);
        return [
            'nombre' => trim($_SESSION['nombres'] . ' ' . $_SESSION['apellidos']),
            'nombres' => $_SESSION['nombres'],
            'especialidad' => $this->panel->especialidadTecnico((int) $_SESSION['id_perfil']),
            'csrf' => Seguridad::generarToken(),
        ];
    }
}
// Fin de controlador del tecnico
