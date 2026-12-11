-- Quick Fix: credenciales temporales para los registros de demostración.
-- Ejecutar DESPUÉS de importar QUICKFIX.sql en quickfix_db2 (solo si las contraseñas no funcionan).
-- Contraseña de las 11 cuentas: QuickFix$111
-- El valor almacenado es un hash BCrypt, no la contraseña en texto plano.

USE `quickfix_db2`;

UPDATE `usuarios`
SET `contrasena_hash` = '$2y$10$f22QIHJVLgSzRL1hIt6nO.XlHSb9vYN/zY7jyE4END.wKVUuT79HG',
    `estado` = 1,
    `intentos_fallidos` = 0,
    `fecha_actualizacion` = NOW()
WHERE `fecha_eliminacion` IS NULL;

-- Comprobación de cuentas y roles después de ejecutar el script:
SELECT p.correo, r.nombre_rol, u.estado, u.intentos_fallidos
FROM usuarios u
INNER JOIN persona p ON p.id_persona = u.PERSONA_id_persona
INNER JOIN rol r ON r.id_rol = u.ROL_id_rol
WHERE u.fecha_eliminacion IS NULL
ORDER BY u.ROL_id_rol, u.id_usuario;
