-- Inicio de reactivar usuario eliminado
-- Las cuentas eliminadas desde el panel del administrador solo se recuperan desde aqui.
-- 1. Ver las cuentas eliminadas:
USE `quickfix_db2`;
SELECT u.id_usuario, p.correo, p.nombres, p.apellidos, u.ROL_id_rol, u.fecha_eliminacion
FROM usuarios u
INNER JOIN persona p ON p.id_persona = u.PERSONA_id_persona
WHERE u.fecha_eliminacion IS NOT NULL;
-- 2. Cambiar el correo de abajo por el de la cuenta a recuperar y ejecutar:
SET @correo = 'correo@ejemplo.com';
UPDATE usuarios u
INNER JOIN persona p ON p.id_persona = u.PERSONA_id_persona
SET u.estado = 1, u.intentos_fallidos = 0, u.fecha_eliminacion = NULL, u.fecha_actualizacion = NOW()
WHERE p.correo = @correo;
UPDATE clientes c INNER JOIN persona p ON p.id_persona = c.PERSONA_id_persona SET c.estado = 'ACTIVO' WHERE p.correo = @correo;
UPDATE tecnicos t INNER JOIN persona p ON p.id_persona = t.PERSONA_id_persona SET t.estado = 'ACTIVO', t.disponible = t.verificado WHERE p.correo = @correo;
UPDATE administrador a INNER JOIN persona p ON p.id_persona = a.PERSONA_id_persona SET a.estado = 1 WHERE p.correo = @correo;
-- Fin de reactivar usuario eliminado