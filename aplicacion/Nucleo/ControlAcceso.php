<?php
declare(strict_types=1);

namespace Aplicacion\Nucleo;

use Aplicacion\Modelos\AccesoModelo;

final class ControlAcceso
{
    public static function exigirUsuario(AccesoModelo $modelo, array $rolesPermitidos = []): array
    {
        $idUsuarioActual = (int) ($_SESSION['id_usuario'] ?? 0);
        if ($idUsuarioActual <= 0) {
            header('Location: ' . url('ingreso'));
            exit;
        }

        $usuarioActual = $modelo->buscarPorId($idUsuarioActual);
        if (!$usuarioActual || (int) $usuarioActual['estado'] !== 1 || (int) $usuarioActual['estado_rol'] !== 1) {
            Sesion::destruir();
            header('Location: ' . url('ingreso'));
            exit;
        }

        $idRol = (int) $usuarioActual['ROL_id_rol'];
        if ($rolesPermitidos && !in_array($idRol, $rolesPermitidos, true)) {
            http_response_code(403);
            exit('No tienes permisos para acceder a esta sección.');
        }

        $perfilActivo = $modelo->buscarPerfilActivo((int) $usuarioActual['id_persona'], $idRol);
        if (!$perfilActivo || (int) ($perfilActivo['id_perfil'] ?? 0) <= 0) {
            Sesion::destruir();
            header('Location: ' . url('ingreso'));
            exit;
        }

        $_SESSION['id_perfil'] = (int) $perfilActivo['id_perfil'];
        $_SESSION['nombres'] = $usuarioActual['nombres'];
        $_SESSION['apellidos'] = $usuarioActual['apellidos'];
        $_SESSION['correo'] = $usuarioActual['correo'];
        $_SESSION['rol_nombre'] = $usuarioActual['nombre_rol'];
        return $usuarioActual;
    }
}
