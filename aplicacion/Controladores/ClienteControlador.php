<?php
declare(strict_types=1);
namespace Aplicacion\Controladores;
use Aplicacion\Nucleo\ControlAcceso;
use Aplicacion\Nucleo\Controlador;
use Aplicacion\Nucleo\Seguridad;
use Aplicacion\Modelos\AccesoModelo;
use Aplicacion\Modelos\CatalogoProblemas;
use Aplicacion\Modelos\ClienteModelo;
// Inicio de controlador del cliente
// Muestra las paginas del cliente (rol 1) con los datos del usuario que inicio sesion.
// Para agregar una pagina nueva: crea aplicacion/Vistas/Cliente/nombre.php y agrega 'nombre' a PAGINAS.
final class ClienteControlador extends Controlador
{
    public const PAGINAS = [
        'seleccion', 'descripcion', 'encotec', 'confirmacion', 'seguimiento', 'finservicio',
        'calendario', 'historial', 'pagos', 'configuraciones',
    ];
    // Las personas con id_persona hasta este numero son las de ejemplo de la base de datos:
    // ven el historial de ejemplo (mas lo que pidan de verdad). Las nuevas solo ven sus datos reales.
    public const ULTIMA_PERSONA_DE_EJEMPLO = 11;
    public function __construct(private AccesoModelo $acceso, private ClienteModelo $cliente) {}
    public function pagina(string $nombre): void
    {
        ControlAcceso::exigirUsuario($this->acceso, [1]);
        if (!in_array($nombre, self::PAGINAS, true)) {
            http_response_code(404);
            exit('Página no encontrada.');
        }
        $persona = $this->cliente->persona((int) $_SESSION['id_persona']);
        $direccion = $this->cliente->direccionPrincipal((int) $_SESSION['id_perfil']);
        $datos = [
            'nombre' => trim($_SESSION['nombres'] . ' ' . $_SESSION['apellidos']),
            'nombres' => $_SESSION['nombres'],
            'apellidos' => $_SESSION['apellidos'],
            'nombreCorto' => explode(' ', trim($_SESSION['nombres']))[0] . ' ' . explode(' ', trim($_SESSION['apellidos']))[0],
            'correo' => $_SESSION['correo'],
            'telefono' => (string) $persona['telefono'],
            'direccion' => $direccion['direccion'] ?? 'Sin dirección registrada',
            'csrf' => Seguridad::generarToken(),
            'mostrarEjemplos' => (int) $_SESSION['id_persona'] <= self::ULTIMA_PERSONA_DE_EJEMPLO,
        ];
        // Inicio de problematicas elegidas en el inicio (index.php?r=cliente.seleccion&categorias=Plomería,Electricidad)
        if ($nombre === 'seleccion') {
            $elegidas = CatalogoProblemas::elegidas(explode(',', (string) ($_GET['categorias'] ?? '')));
            if ($elegidas === []) {
                $this->redirigir('panel');
            }
            $datos['categoriasElegidas'] = $elegidas;
        }
        // Fin de problematicas elegidas
        // Inicio de datos reales del cliente (un cliente nuevo los recibe vacios)
        if ($nombre === 'calendario') {
            $datos['solicitudesReales'] = $this->cliente->solicitudesCliente((int) $_SESSION['id_perfil']);
        }
        if ($nombre === 'historial' || $nombre === 'pagos') {
            $servicios = $this->cliente->serviciosContratados((int) $_SESSION['id_perfil']);
            $datos['historialReal'] = $servicios['historial'];
            $datos['gastosReales'] = $servicios['gastos'];
        }
        // Fin de datos reales del cliente
        $this->mostrarVista('Cliente/' . $nombre, $datos);
    }
}
// Fin de controlador del cliente
