<?php
declare(strict_types=1);

namespace Aplicacion\Controladores;

use Aplicacion\Nucleo\Controlador;
use Aplicacion\Nucleo\Seguridad;
use Aplicacion\Nucleo\Sesion;
use Aplicacion\Modelos\AccesoModelo;

final class AccesoControlador extends Controlador
{
    public function __construct(private AccesoModelo $acceso) {}

    public function mostrarIngreso(): void
    {
        if (!empty($_SESSION['id_usuario'])) {
            $this->redirigir('panel');
        }
        $rolElegido = (int) ($_GET['rol'] ?? 1);
        if (!in_array($rolElegido, [1, 2, 3], true)) {
            $rolElegido = 1;
        }
        $error = (string) ($_SESSION['_flash_error'] ?? '');
        // mensaje verde y correo que vienen del registro
        $exito = (string) ($_SESSION['_flash_exito'] ?? '');
        $correoRegistrado = (string) ($_SESSION['_correo_registrado'] ?? '');
        unset($_SESSION['_flash_error'], $_SESSION['_flash_exito'], $_SESSION['_correo_registrado']);
        $this->mostrarVista('Acceso/ingreso', [
            'rolElegido' => $rolElegido,
            'error' => $error,
            'exito' => $exito,
            'correoRegistrado' => $correoRegistrado,
            'csrf' => Seguridad::generarToken(),
        ]);
    }

    public function ingresar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('ingreso');
        }
        $idRol = (int) ($_POST['rol'] ?? 0);
        if (!Seguridad::verificarToken($_POST['_csrf'] ?? null)) {
            $this->fallar('La sesión del formulario venció. Intenta nuevamente.', $idRol);
        }
        $correoUsuario = filter_var(trim((string) ($_POST['correo'] ?? '')), FILTER_VALIDATE_EMAIL);
        $contrasena = (string) ($_POST['clave'] ?? '');
        if (!$correoUsuario || $contrasena === '' || !in_array($idRol, [1, 2, 3], true)) {
            $this->fallar('Ingresa un correo, una contraseña y un tipo de cuenta válido.', $idRol);
        }

        $usuarioActual = $this->acceso->buscarPorCorreo((string) $correoUsuario);
        if (!$usuarioActual) {
            $this->fallar('Correo o contraseña incorrectos.', $idRol);
        }
        if ((int) $usuarioActual['estado'] !== 1) {
            $this->fallar('La cuenta está inactiva o bloqueada. Solicita la reactivación al administrador.', $idRol);
        }
        if ((int) $usuarioActual['estado_rol'] !== 1) {
            $this->fallar('El rol asignado a esta cuenta está inactivo.', $idRol);
        }
        if (!password_verify($contrasena, (string) $usuarioActual['contrasena_hash'])) {
            $intentos = $this->acceso->registrarIntentoFallido((int) $usuarioActual['id_usuario'], 5);
            $textoMensaje = $intentos >= 5
                ? 'Se alcanzaron cinco intentos fallidos. La cuenta quedó bloqueada; solicita su reactivación.'
                : 'Correo o contraseña incorrectos. Intento ' . $intentos . ' de 5.';
            $this->fallar($textoMensaje, $idRol);
        }
        if ((int) $usuarioActual['ROL_id_rol'] !== $idRol) {
            $this->fallar('El tipo de cuenta seleccionado no corresponde con este usuario.', $idRol);
        }

        $perfilActivo = $this->acceso->buscarPerfilActivo((int) $usuarioActual['id_persona'], $idRol);
        if (!$perfilActivo) {
            $this->fallar('No se encontró un perfil activo asociado a esta cuenta.', $idRol);
        }

        session_regenerate_id(true);
        $_SESSION['id_usuario'] = (int) $usuarioActual['id_usuario'];
        $_SESSION['id_persona'] = (int) $usuarioActual['id_persona'];
        $_SESSION['id_perfil'] = (int) $perfilActivo['id_perfil'];
        $_SESSION['rol'] = $idRol;
        $_SESSION['rol_nombre'] = $usuarioActual['nombre_rol'];
        $_SESSION['nombres'] = $usuarioActual['nombres'];
        $_SESSION['apellidos'] = $usuarioActual['apellidos'];
        $_SESSION['correo'] = $usuarioActual['correo'];
        $this->acceso->registrarIngresoExitoso((int) $usuarioActual['id_usuario']);
        $this->redirigir('panel');
    }

    public function salir(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Seguridad::verificarToken($_POST['_csrf'] ?? null)) {
            http_response_code(400);
            exit('Solicitud de cierre de sesión no válida.');
        }
        Sesion::destruir();
        header('Location: ' . url('ingreso'));
        exit;
    }

    private function fallar(string $textoMensaje, int $idRol): never
    {
        $_SESSION['_flash_error'] = $textoMensaje;
        $rolUsuario = in_array($idRol, [1, 2, 3], true) ? $idRol : 1;
        $this->redirigir('ingreso&rol=' . $rolUsuario);
    }
}
