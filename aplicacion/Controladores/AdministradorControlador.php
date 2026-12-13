<?php
declare(strict_types=1);

namespace Aplicacion\Controladores;

use Aplicacion\Nucleo\ControlAcceso;
use Aplicacion\Nucleo\Controlador;
use Aplicacion\Nucleo\Seguridad;
use Aplicacion\Nucleo\ValidarCuenta;
use Aplicacion\Modelos\AdministradorModelo;
use Aplicacion\Modelos\AccesoModelo;
use Aplicacion\Modelos\RegistroModelo;

// Inicio de controlador del administrador
//   index.php?r=administrador.usuarios                  -> lista de usuarios y formulario para crear cuentas
//   index.php?r=administrador.usuario.estado   (POST)   -> activar / desactivar una cuenta
//   index.php?r=administrador.usuario.verificar (POST)  -> verificar un tecnico
//   index.php?r=administrador.usuario.crear    (POST)   -> crear cuenta de cliente, tecnico o administrador
//   index.php?r=administrador.usuario.eliminar (POST)   -> eliminar la cuenta (queda inactiva y solo se recupera desde la base de datos)
// Solo entran usuarios con rol 3 (ADMINISTRADOR)
final class AdministradorControlador extends Controlador
{
    public function __construct(private AccesoModelo $acceso, private AdministradorModelo $administrador, private RegistroModelo $registro) {}

    public function usuarios(): void
    {
        ControlAcceso::exigirUsuario($this->acceso, [3]);
        $filtros = $this->filtros($_GET);
        $mensaje = $_SESSION['_admin_mensaje'] ?? null;
        $viejo = $_SESSION['_admin_viejo'] ?? [];
        unset($_SESSION['_admin_mensaje'], $_SESSION['_admin_viejo']);
        $this->mostrarVista('Panel/administrador-usuarios', [
            'nombre' => trim($_SESSION['nombres'] . ' ' . $_SESSION['apellidos']),
            'nombres' => $_SESSION['nombres'],
            'apellidos' => $_SESSION['apellidos'],
            'miUsuario' => (int) $_SESSION['id_usuario'],
            'usuarios' => $this->administrador->usuarios($filtros),
            'resumen' => $this->administrador->resumen(),
            'filtros' => $filtros,
            'mensaje' => $mensaje,
            'viejo' => $viejo,
            'localidades' => $this->registro->localidades(),
            'categorias' => $this->registro->categorias(),
            'csrf' => Seguridad::generarToken(),
        ]);
    }

    public function cambiarEstado(): void
    {
        $this->revisarPost();
        $usuario = $this->administrador->usuario((int) ($_POST['id_usuario'] ?? 0));
        $activar = ($_POST['accion'] ?? '') === 'activar';
        if ($usuario === null) {
            $this->volver('error', 'El usuario no existe.');
        }
        if (!$activar && (int) $usuario['id_usuario'] === (int) $_SESSION['id_usuario']) {
            $this->volver('error', 'No puedes desactivar tu propia cuenta.');
        }
        if (!$activar && (int) $usuario['ROL_id_rol'] === 3 && (int) $usuario['estado'] === 1 && $this->administrador->administradoresActivos() <= 1) {
            $this->volver('error', 'Debe quedar al menos un administrador activo.');
        }
        $nombre = trim($usuario['nombres'] . ' ' . $usuario['apellidos']);
        if ($this->administrador->cambiarEstado($usuario, $activar)) {
            $this->volver('exito', $activar ? "Cuenta de {$nombre} activada." : "Cuenta de {$nombre} desactivada. Ya no puede iniciar sesión.");
        }
        $this->volver('error', 'No se pudo cambiar el estado en la base de datos.');
    }

    // Inicio de eliminar usuario
    public function eliminar(): void
    {
        $this->revisarPost();
        $usuario = $this->administrador->usuario((int) ($_POST['id_usuario'] ?? 0));
        if ($usuario === null) {
            $this->volver('error', 'El usuario no existe.');
        }
        if ((int) $usuario['id_usuario'] === (int) $_SESSION['id_usuario']) {
            $this->volver('error', 'No puedes eliminar tu propia cuenta.');
        }
        if ((int) $usuario['ROL_id_rol'] === 3 && (int) $usuario['estado'] === 1 && $this->administrador->administradoresActivos() <= 1) {
            $this->volver('error', 'Debe quedar al menos un administrador activo.');
        }
        $nombre = trim($usuario['nombres'] . ' ' . $usuario['apellidos']);
        if ($this->administrador->eliminarUsuario($usuario)) {
            $this->volver('exito', "Cuenta de {$nombre} eliminada. Ya no puede iniciar sesión ni aparece en la lista.");
        }
        $this->volver('error', 'No se pudo eliminar el usuario.');
    }
    // Fin de eliminar usuario

    public function verificar(): void
    {
        $this->revisarPost();
        $usuario = $this->administrador->usuario((int) ($_POST['id_usuario'] ?? 0));
        if ($usuario === null || (int) $usuario['ROL_id_rol'] !== 2) {
            $this->volver('error', 'Ese usuario no es un técnico.');
        }
        if ($this->administrador->verificarTecnico($usuario)) {
            $this->volver('exito', 'Técnico ' . trim($usuario['nombres'] . ' ' . $usuario['apellidos']) . ' verificado. Ya les aparece a los clientes.');
        }
        $this->volver('error', 'No se pudo verificar (revisa que la cuenta esté activa).');
    }

    public function crear(): void
    {
        $this->revisarPost();
        $rol = (int) ($_POST['rol'] ?? 0);
        [$datos, $errores] = ValidarCuenta::comunes($_POST, [
            'nombres' => 'nombres', 'apellidos' => 'apellidos', 'tipo_documento' => 'tipo_documento',
            'documento' => 'documento', 'correo' => 'correo', 'telefono' => 'telefono', 'clave' => 'clave',
        ]);
        if (!in_array($rol, [1, 2, 3], true)) {
            $errores['rol'] = 'Elige el tipo de cuenta';
        }
        if ($rol === 1) {
            if (mb_strlen(trim((string) ($_POST['direccion'] ?? ''))) < 5) $errores['direccion'] = 'Escribe la dirección del cliente';
            if ((int) ($_POST['barrio'] ?? 0) <= 0) $errores['barrio'] = 'Elige el barrio del cliente';
        }
        if ($rol === 2 && (int) ($_POST['categoria'] ?? 0) <= 0) {
            $errores['categoria'] = 'Elige la especialidad del técnico';
        }
        if ($errores) {
            $this->volver('error', reset($errores), true);
        }
        $resultado = match ($rol) {
            1 => $this->registro->registrarCliente($datos + [
                'direccion' => mb_substr(trim((string) $_POST['direccion']), 0, 200),
                'latitud' => null,
                'longitud' => null,
                'barrio' => (int) $_POST['barrio'],
            ]),
            2 => $this->registro->registrarTecnico($datos + [
                'categoria' => (string) (int) $_POST['categoria'],
                'experiencia' => max(0, min(60, (int) ($_POST['experiencia'] ?? 0))),
                'radio' => max(1, min(999, (float) ($_POST['radio'] ?? 5))),
                'descripcion' => '',
                'verificado' => !empty($_POST['verificado']),
            ]),
            3 => $this->registro->registrarAdministrador($datos + [
                'cargo' => mb_substr(trim((string) ($_POST['cargo'] ?? '')), 0, 80),
            ]),
        };
        if ($resultado['ok']) {
            $this->volver('exito', $resultado['mensaje'] . ' Correo: ' . $datos['correo']);
        }
        $this->volver('error', $resultado['mensaje'], true);
    }

    private function revisarPost(): void
    {
        ControlAcceso::exigirUsuario($this->acceso, [3]);
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !Seguridad::verificarToken($_POST['_csrf'] ?? null)) {
            $this->volver('error', 'El formulario expiró. Intenta de nuevo.');
        }
    }

    private function filtros(array $entrada): array
    {
        return [
            'rol' => in_array((int) ($entrada['rol'] ?? 0), [1, 2, 3], true) ? (int) $entrada['rol'] : 0,
            'estado' => in_array((string) ($entrada['estado'] ?? ''), ['1', '0'], true) ? (string) $entrada['estado'] : '',
            'buscar' => mb_substr(trim((string) ($entrada['buscar'] ?? '')), 0, 60),
        ];
    }

    // Vuelve a la lista con un mensaje (y con los filtros que tenia). Si $guardar, deja lo escrito en el formulario
    private function volver(string $tipo, string $texto, bool $guardar = false): never
    {
        $_SESSION['_admin_mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
        if ($guardar) {
            $viejo = $_POST;
            unset($viejo['clave'], $viejo['_csrf']);
            $_SESSION['_admin_viejo'] = $viejo;
        }
        $filtros = array_filter($this->filtros($_POST), static fn ($v) => $v !== '' && $v !== 0);
        $destino = url('administrador.usuarios') . ($filtros ? '&' . http_build_query($filtros) : '') . ($guardar ? '#crear' : '');
        header('Location: ' . $destino);
        exit;
    }
}
// Fin de controlador del administrador
