<?php
declare(strict_types=1);

namespace Aplicacion\Controladores;

use Aplicacion\Nucleo\ControlAcceso;
use Aplicacion\Nucleo\Controlador;
use Aplicacion\Nucleo\Seguridad;
use Aplicacion\Modelos\AccesoModelo;
use Aplicacion\Modelos\PanelModelo;

final class PanelControlador extends Controlador
{
    public function __construct(private AccesoModelo $acceso, private PanelModelo $panel) {}

    public function principal(): void
    {
        $usuarioActual = ControlAcceso::exigirUsuario($this->acceso);
        $rolUsuario = (int) $usuarioActual['ROL_id_rol'];
        $comunes = [
            'nombre' => trim($_SESSION['nombres'] . ' ' . $_SESSION['apellidos']),
            'nombres' => $_SESSION['nombres'],
            'apellidos' => $_SESSION['apellidos'],
            'correo' => $_SESSION['correo'],
            'csrf' => Seguridad::generarToken(),
        ];

        if ($rolUsuario === 1) {
            $direccionCliente = $this->panel->direccionCliente((int) $_SESSION['id_perfil']);
            $this->mostrarVista('Panel/cliente', $comunes + ['direccion' => $direccionCliente]);
            return;
        }
        if ($rolUsuario === 2) {
            $especialidadTexto = $this->panel->especialidadTecnico((int) $_SESSION['id_perfil']);
            $proximos = $this->panel->proximosServicios((int) $_SESSION['id_perfil']);
            $this->mostrarVista('Panel/tecnico', $comunes + ['especialidad' => $especialidadTexto, 'proximos' => $proximos]);
            return;
        }
        if ($rolUsuario === 3) {
            $titulo = $this->panel->cargoAdministrador((int) $_SESSION['id_persona']);
            $resumenPanel = $this->panel->resumenAdministrador();
            $this->mostrarVista('Panel/administrador', $comunes + ['cargo' => $titulo, 'resumenPanel' => $resumenPanel]);
            return;
        }

        http_response_code(403);
        exit('Rol no autorizado.');
    }
}
