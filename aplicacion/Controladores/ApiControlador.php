<?php
declare(strict_types=1);
namespace Aplicacion\Controladores;
use Aplicacion\Nucleo\Seguridad;
use Aplicacion\Modelos\AccesoModelo;
use Aplicacion\Modelos\ClienteModelo;
use Aplicacion\Modelos\PanelModelo;
// Inicio de controlador de la API
// Puntos de conexion que usan los JS (fetch) y responden en JSON.
//   index.php?r=api.sesion&rol=1           -> datos del usuario conectado
//   index.php?r=api.tecnicos&categoria=X   -> tecnicos reales de una categoria
//   index.php?r=api.solicitud  (POST)      -> guarda la solicitud del cliente
final class ApiControlador
{
    public function __construct(private AccesoModelo $acceso, private ClienteModelo $cliente, private PanelModelo $panel) {}
    public function sesion(): void
    {
        $rolPedido = (int) ($_GET['rol'] ?? 0);
        $usuario = $this->usuarioConectado();
        if ($usuario === null || ($rolPedido > 0 && (int) $usuario['ROL_id_rol'] !== $rolPedido)) {
            $this->responderJson(['ok' => false]);
        }
        $respuesta = [
            'ok' => true,
            'nombres' => $_SESSION['nombres'],
            'apellidos' => $_SESSION['apellidos'],
            'correo' => $_SESSION['correo'],
            'rol' => (int) $usuario['ROL_id_rol'],
        ];
        if ((int) $usuario['ROL_id_rol'] === 1) {
            $direccion = $this->cliente->direccionPrincipal((int) $_SESSION['id_perfil']);
            $respuesta['direccion'] = $direccion['direccion'] ?? '';
        }
        if ((int) $usuario['ROL_id_rol'] === 2) {
            $respuesta['especialidad'] = $this->panel->especialidadTecnico((int) $_SESSION['id_perfil']);
        }
        $this->responderJson($respuesta);
    }
    public function tecnicos(): void
    {
        if ($this->usuarioConectado() === null) {
            $this->responderJson(['ok' => false, 'mensaje' => 'Sesión vencida'], 401);
        }
        // Varias problematicas: index.php?r=api.tecnicos&categorias=Plomería,Electricidad
        if (isset($_GET['categorias'])) {
            $categorias = array_slice(explode(',', (string) $_GET['categorias']), 0, 10);
            $this->responderJson(['ok' => true, 'datos' => $this->cliente->tecnicosPorCategorias($categorias)]);
        }
        $categoria = trim((string) ($_GET['categoria'] ?? ''));
        $this->responderJson(['ok' => true, 'datos' => $categoria === '' ? [] : $this->cliente->tecnicosPorCategoria($categoria)]);
    }
    public function guardarSolicitud(): void
    {
        $usuario = $this->usuarioConectado();
        if ($usuario === null) {
            $this->responderJson(['ok' => false, 'mensaje' => 'Tu sesión venció. Inicia sesión otra vez como cliente.'], 401);
        }
        if ((int) $usuario['ROL_id_rol'] !== 1) {
            $this->responderJson(['ok' => false, 'mensaje' => 'Solo los clientes pueden pedir servicios.'], 403);
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !Seguridad::verificarToken($_POST['_csrf'] ?? null)) {
            $this->responderJson(['ok' => false, 'mensaje' => 'La página expiró. Recárgala e intenta otra vez.'], 419);
        }
        $texto = static fn (string $campo, int $maximo): string => mb_substr(trim((string) ($_POST[$campo] ?? '')), 0, $maximo);
        $problema = $texto('problema', 150);
        $descripcion = $texto('descripcion', 2000);
        if ($problema === '' || $descripcion === '') {
            $this->responderJson(['ok' => false, 'mensaje' => 'Faltan datos de la solicitud (problema o descripción).']);
        }
        $fecha = (string) ($_POST['fechaPreferida'] ?? '');
        $hora = (string) ($_POST['horaPreferida'] ?? '');
        $detalles = 'Urgencia: ' . ($texto('urgencia', 40) ?: 'normal') . '. Pago: ' . ($texto('pago', 40) ?: 'sin definir') . '.';
        if ($texto('indicaciones', 500) !== '') {
            $detalles .= ' Indicaciones: ' . $texto('indicaciones', 500);
        }
        // Inicio de problematicas del pedido
        // "seleccion" trae el pedido completo en JSON: [{categoria, problemas: [{nombre}]}]
        // Si no viene, se usa la categoria y el problema sueltos (una sola solicitud)
        $grupos = [];
        $seleccion = json_decode((string) ($_POST['seleccion'] ?? ''), true);
        if (is_array($seleccion)) {
            foreach (array_slice($seleccion, 0, 10) as $grupo) {
                $categoria = mb_substr(trim((string) ($grupo['categoria'] ?? '')), 0, 100);
                $problemas = array_filter(array_map(
                    static fn ($p) => mb_substr(trim((string) (is_array($p) ? ($p['nombre'] ?? '') : $p)), 0, 80),
                    array_slice(is_array($grupo['problemas'] ?? null) ? $grupo['problemas'] : [], 0, 20)
                ));
                if ($categoria !== '' && $problemas !== []) {
                    $grupos[] = ['categoria' => $categoria, 'titulo' => implode(', ', $problemas)];
                }
            }
        }
        if ($grupos === []) {
            $grupos[] = ['categoria' => $texto('categoria', 100), 'titulo' => $problema];
        }
        // Fin de problematicas del pedido
        $resultado = $this->cliente->guardarPedido((int) $_SESSION['id_perfil'], $grupos, [
            'descripcion' => $descripcion,
            'detalles' => $detalles,
            'precio' => max(0, (float) ($_POST['precio'] ?? 0)),
            'fecha' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) ? $fecha : date('Y-m-d'),
            'hora' => preg_match('/^\d{2}:\d{2}$/', $hora) ? $hora . ':00' : date('H:i:s'),
            'idTecnico' => (int) ($_POST['idTecnico'] ?? 0),
        ]);
        $this->responderJson($resultado);
    }
    private function usuarioConectado(): ?array
    {
        $id = (int) ($_SESSION['id_usuario'] ?? 0);
        if ($id <= 0) {
            return null;
        }
        $usuario = $this->acceso->buscarPorId($id);
        return ($usuario && (int) $usuario['estado'] === 1) ? $usuario : null;
    }
    private function responderJson(array $datos, int $codigo = 200): never
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
// Fin de controlador de la API
