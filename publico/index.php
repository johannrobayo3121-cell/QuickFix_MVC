<?php
declare(strict_types=1);

use Aplicacion\Nucleo\BaseDatos;
use Aplicacion\Nucleo\Sesion;
use Aplicacion\Controladores\AdministradorControlador;
use Aplicacion\Controladores\ApiControlador;
use Aplicacion\Controladores\AccesoControlador;
use Aplicacion\Controladores\ClienteControlador;
use Aplicacion\Controladores\PanelControlador;
use Aplicacion\Controladores\RegistroControlador;
use Aplicacion\Controladores\ReporteControlador;
use Aplicacion\Controladores\InicioControlador;
use Aplicacion\Controladores\TecnicoControlador;
use Aplicacion\Modelos\AdministradorModelo;
use Aplicacion\Modelos\AccesoModelo;
use Aplicacion\Modelos\ClienteModelo;
use Aplicacion\Modelos\PanelModelo;
use Aplicacion\Modelos\RegistroModelo;
use Aplicacion\Modelos\ReporteModelo;

require dirname(__DIR__) . '/arranque.php';
Sesion::iniciar();

// La primera pagina que se ve es el inicio; desde ahi el boton "Iniciar sesión" lleva al login
$rutaPedida = (string) ($_GET['r'] ?? 'inicio');
// Inicio de pagina de inicio (no usa base de datos, por eso va antes de conectar)
if ($rutaPedida === 'inicio') {
    (new InicioControlador())->principal();
    exit;
}
// Fin de pagina de inicio

try {
    $bd = BaseDatos::conexion();
    $accesoModelo = new AccesoModelo($bd);
    $panelModelo = new PanelModelo($bd);
    $accesoControlador = new AccesoControlador($accesoModelo);
    $panelControlador = new PanelControlador($accesoModelo, $panelModelo);
    $tecnicoControlador = new TecnicoControlador($accesoModelo, $panelModelo);
    $clienteModelo = new ClienteModelo($bd);
    $clienteControlador = new ClienteControlador($accesoModelo, $clienteModelo);
    $apiControlador = new ApiControlador($accesoModelo, $clienteModelo, $panelModelo);
    $registroModelo = new RegistroModelo($bd);
    $registroControlador = new RegistroControlador($registroModelo);
    $administradorControlador = new AdministradorControlador($accesoModelo, new AdministradorModelo($bd), $registroModelo);
    $reporteControlador = new ReporteControlador($accesoModelo, new ReporteModelo($bd));
    // Inicio de rutas del cliente
    // Todas las paginas del cliente usan la forma cliente.nombre (ej: cliente.pagos)
    if (str_starts_with($rutaPedida, 'cliente.')) {
        $clienteControlador->pagina(substr($rutaPedida, 8));
        exit;
    }
    // Fin de rutas del cliente

    switch ($rutaPedida) {
        case 'ingreso':
            $accesoControlador->mostrarIngreso();
            break;
        case 'acceso.ingresar':
            $accesoControlador->ingresar();
            break;
        case 'acceso.salir':
            $accesoControlador->salir();
            break;
        case 'panel':
            $panelControlador->principal();
            break;
        // Inicio de rutas del tecnico
        case 'tecnico.mapa':
            $tecnicoControlador->mapa();
            break;
        case 'tecnico.servicio':
            $tecnicoControlador->irServicio();
            break;
        case 'tecnico.terminado':
            $tecnicoControlador->terminado();
            break;
        // Fin de rutas del tecnico
        // Inicio de rutas del administrador
        case 'administrador.usuarios':
            $administradorControlador->usuarios();
            break;
        case 'administrador.usuario.estado':
            $administradorControlador->cambiarEstado();
            break;
        case 'administrador.usuario.verificar':
            $administradorControlador->verificar();
            break;
        case 'administrador.usuario.crear':
            $administradorControlador->crear();
            break;
        case 'administrador.usuario.eliminar':
            $administradorControlador->eliminar();
            break;
        // Inicio de rutas de reportes
        case 'administrador.reportes':
            $reporteControlador->principal();
            break;
        case 'administrador.reportes.excel':
            $reporteControlador->excel();
            break;
        case 'administrador.reportes.pdf':
            $reporteControlador->pdf();
            break;
        // Fin de rutas de reportes
        // Fin de rutas del administrador
        // Inicio de rutas del registro (publicas: no necesitan sesion)
        case 'registro':
            $registroControlador->formulario();
            break;
        case 'api.localidades':
            $registroControlador->localidades();
            break;
        case 'api.barrios':
            $registroControlador->barrios();
            break;
        case 'api.registro':
            $registroControlador->registrar();
            break;
        case 'registro.tecnico':
            $registroControlador->formularioTecnico();
            break;
        case 'api.registro.tecnico':
            $registroControlador->registrarTecnico();
            break;
        // Fin de rutas del registro
        // Inicio de rutas de la API (responden JSON a los fetch de los JS)
        case 'api.sesion':
            $apiControlador->sesion();
            break;
        case 'api.tecnicos':
            $apiControlador->tecnicos();
            break;
        case 'api.solicitud':
            $apiControlador->guardarSolicitud();
            break;
        // Fin de rutas de la API
        default:
            http_response_code(404);
            echo 'Ruta no encontrada.';
    }
} catch (Throwable $excepcion) {
    error_log('QuickFix application error: ' . $excepcion->getMessage());
    http_response_code(500);
    echo '<!doctype html><html lang="es"><meta charset="utf-8"><title>Error</title><body><h1>No fue posible completar la solicitud</h1><p>Revisa la conexión con la base de datos y los registros de PHP.</p></body></html>';
}
