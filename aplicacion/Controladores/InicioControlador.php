<?php
declare(strict_types=1);

namespace Aplicacion\Controladores;

use Aplicacion\Nucleo\Controlador;

// Inicio de controlador de la pagina de inicio
// Pagina publica (no necesita sesion ni base de datos). Sus botones llevan al login real.
final class InicioControlador extends Controlador
{
    public function principal(): void
    {
        $this->mostrarVista('Inicio/principal');
    }
}
// Fin de controlador de la pagina de inicio
