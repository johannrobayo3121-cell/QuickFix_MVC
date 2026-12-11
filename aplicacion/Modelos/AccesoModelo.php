<?php
declare(strict_types=1);

namespace Aplicacion\Modelos;

use PDO;

final class AccesoModelo
{
    public function __construct(private PDO $bd) {}

    public function buscarPorCorreo(string $correoUsuario): ?array
    {
        $sql = "SELECT u.id_usuario, u.contrasena_hash, u.estado, u.intentos_fallidos,
                       u.ROL_id_rol, u.fecha_eliminacion,
                       p.id_persona, p.nombres, p.apellidos, p.correo,
                       r.nombre_rol, r.estado_rol
                FROM usuarios u
                INNER JOIN persona p ON p.id_persona = u.PERSONA_id_persona
                INNER JOIN rol r ON r.id_rol = u.ROL_id_rol
                WHERE p.correo = :correo AND u.fecha_eliminacion IS NULL
                LIMIT 1";
        $consulta = $this->bd->prepare($sql);
        $consulta->execute(['correo' => $correoUsuario]);
        $filaBd = $consulta->fetch();
        return $filaBd ?: null;
    }

    public function buscarPorId(int $idUsuarioActual): ?array
    {
        $consulta = $this->bd->prepare(
            "SELECT u.id_usuario, u.estado, u.ROL_id_rol, u.fecha_eliminacion,
                    p.id_persona, p.nombres, p.apellidos, p.correo,
                    r.nombre_rol, r.estado_rol
             FROM usuarios u
             INNER JOIN persona p ON p.id_persona = u.PERSONA_id_persona
             INNER JOIN rol r ON r.id_rol = u.ROL_id_rol
             WHERE u.id_usuario = :id AND u.fecha_eliminacion IS NULL
             LIMIT 1"
        );
        $consulta->execute(['id' => $idUsuarioActual]);
        $filaBd = $consulta->fetch();
        return $filaBd ?: null;
    }

    public function buscarPerfilActivo(int $idPersonaBuscada, int $idRol): ?array
    {
        $consultas = [
            1 => ["SELECT id_cliente AS id_perfil, estado AS estado_perfil
                  FROM clientes WHERE PERSONA_id_persona = :person AND estado = 'ACTIVO' LIMIT 1", 'id_perfil'],
            2 => ["SELECT id_tecnico AS id_perfil, estado AS estado_perfil, disponible, verificado
                  FROM tecnicos WHERE PERSONA_id_persona = :person AND estado = 'ACTIVO' LIMIT 1", 'id_perfil'],
            3 => ["SELECT id_administrador AS id_perfil, estado AS estado_perfil, cargo
                  FROM administrador WHERE PERSONA_id_persona = :person AND estado = 1 LIMIT 1", 'id_perfil'],
        ];
        if (!isset($consultas[$idRol])) {
            return null;
        }
        $consulta = $this->bd->prepare($consultas[$idRol][0]);
        $consulta->execute(['person' => $idPersonaBuscada]);
        $filaBd = $consulta->fetch();
        return $filaBd ?: null;
    }

    public function registrarIntentoFallido(int $idUsuarioActual, int $limite = 5): int
    {
        $consulta = $this->bd->prepare(
            "UPDATE usuarios
             SET estado = CASE WHEN intentos_fallidos + 1 >= :limite THEN 0 ELSE estado END,
                 intentos_fallidos = intentos_fallidos + 1,
                 fecha_actualizacion = NOW()
             WHERE id_usuario = :id AND fecha_eliminacion IS NULL"
        );
        $consulta->execute(['limite' => $limite, 'id' => $idUsuarioActual]);
        $comprobacion = $this->bd->prepare('SELECT intentos_fallidos FROM usuarios WHERE id_usuario = :id');
        $comprobacion->execute(['id' => $idUsuarioActual]);
        return (int) $comprobacion->fetchColumn();
    }

    public function registrarIngresoExitoso(int $idUsuarioActual): void
    {
        $consulta = $this->bd->prepare(
            'UPDATE usuarios SET ultimo_acceso = NOW(), intentos_fallidos = 0,
             fecha_actualizacion = NOW() WHERE id_usuario = :id'
        );
        $consulta->execute(['id' => $idUsuarioActual]);
    }
}
