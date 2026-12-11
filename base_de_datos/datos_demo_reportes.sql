-- Inicio de datos de demostracion para los reportes
-- Crea 13 servicios de ejemplo (finalizados, cancelados, en curso y programados) con sus calificaciones.
-- Ejecutar DESPUES de importar QUICKFIX.sql. Se puede ejecutar una sola vez.
USE `quickfix_db2`;
SET NAMES utf8mb4;
START TRANSACTION;
-- Fuga en el lavaplatos
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Fuga en el lavaplatos', 'Fuga en el lavaplatos. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 80000, '2026-10-05', '09:30:00', DATE_SUB('2026-10-05 09:30:00', INTERVAL 1 DAY), '2026-10-05 09:30:00', 1, 1, 1, 1);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (80000, 'Puedo atender este servicio', DATE_SUB('2026-10-05 09:30:00', INTERVAL 12 HOUR), @solicitud, 1, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (1, 1, 80000, 85000, '2026-10-05 09:30:00', '2026-10-05 09:30:00', DATE_ADD('2026-10-05 09:30:00', INTERVAL 2 HOUR), 3, @postulacion);
INSERT INTO calificaciones (estrellas, comentario, fecha_calificacion, servicios_contratados_id_servicio) VALUES (5, 'Muy puntual y dejó todo limpio', DATE_ADD('2026-10-05 09:30:00', INTERVAL 1 DAY), LAST_INSERT_ID());
-- Instalación de tomas en la sala
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Instalación de tomas en la sala', 'Instalación de tomas en la sala. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 120000, '2026-10-09', '14:00:00', DATE_SUB('2026-10-09 14:00:00', INTERVAL 1 DAY), '2026-10-09 14:00:00', 2, 4, 2, 2);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (120000, 'Puedo atender este servicio', DATE_SUB('2026-10-09 14:00:00', INTERVAL 12 HOUR), @solicitud, 2, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (2, 2, 120000, 120000, '2026-10-09 14:00:00', '2026-10-09 14:00:00', DATE_ADD('2026-10-09 14:00:00', INTERVAL 2 HOUR), 3, @postulacion);
INSERT INTO calificaciones (estrellas, comentario, fecha_calificacion, servicios_contratados_id_servicio) VALUES (4, 'Buen trabajo', DATE_ADD('2026-10-09 14:00:00', INTERVAL 1 DAY), LAST_INSERT_ID());
-- Puerta principal bloqueada
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Puerta principal bloqueada', 'Puerta principal bloqueada. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 90000, '2026-10-14', '19:15:00', DATE_SUB('2026-10-14 19:15:00', INTERVAL 1 DAY), '2026-10-14 19:15:00', 3, 6, 3, 3);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (90000, 'Puedo atender este servicio', DATE_SUB('2026-10-14 19:15:00', INTERVAL 12 HOUR), @solicitud, 3, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (3, 3, 90000, 90000, '2026-10-14 19:15:00', '2026-10-14 19:15:00', DATE_ADD('2026-10-14 19:15:00', INTERVAL 2 HOUR), 3, @postulacion);
INSERT INTO calificaciones (estrellas, comentario, fecha_calificacion, servicios_contratados_id_servicio) VALUES (5, 'Llegó en 20 minutos', DATE_ADD('2026-10-14 19:15:00', INTERVAL 1 DAY), LAST_INSERT_ID());
-- Lavadora no centrifuga
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Lavadora no centrifuga', 'Lavadora no centrifuga. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 150000, '2026-10-21', '10:00:00', DATE_SUB('2026-10-21 10:00:00', INTERVAL 1 DAY), '2026-10-21 10:00:00', 6, 12, 4, 4);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (150000, 'Puedo atender este servicio', DATE_SUB('2026-10-21 10:00:00', INTERVAL 12 HOUR), @solicitud, 5, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (4, 5, 150000, 170000, '2026-10-21 10:00:00', '2026-10-21 10:00:00', DATE_ADD('2026-10-21 10:00:00', INTERVAL 2 HOUR), 3, @postulacion);
INSERT INTO calificaciones (estrellas, comentario, fecha_calificacion, servicios_contratados_id_servicio) VALUES (4, 'Tuvo que cambiar una pieza', DATE_ADD('2026-10-21 10:00:00', INTERVAL 1 DAY), LAST_INSERT_ID());
-- Corto en el tablero
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Corto en el tablero', 'Corto en el tablero. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 110000, '2026-10-28', '08:00:00', DATE_SUB('2026-10-28 08:00:00', INTERVAL 1 DAY), '2026-10-28 08:00:00', 2, 5, 1, 1);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (110000, 'Puedo atender este servicio', DATE_SUB('2026-10-28 08:00:00', INTERVAL 12 HOUR), @solicitud, 2, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (1, 2, 110000, NULL, '2026-10-28 08:00:00', NULL, NULL, 4, @postulacion);
-- Destape de ducha
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Destape de ducha', 'Destape de ducha. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 60000, '2026-11-03', '11:00:00', DATE_SUB('2026-11-03 11:00:00', INTERVAL 1 DAY), '2026-11-03 11:00:00', 1, 2, 2, 2);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (60000, 'Puedo atender este servicio', DATE_SUB('2026-11-03 11:00:00', INTERVAL 12 HOUR), @solicitud, 1, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (2, 1, 60000, 60000, '2026-11-03 11:00:00', '2026-11-03 11:00:00', DATE_ADD('2026-11-03 11:00:00', INTERVAL 2 HOUR), 3, @postulacion);
INSERT INTO calificaciones (estrellas, comentario, fecha_calificacion, servicios_contratados_id_servicio) VALUES (3, 'Se demoró más de lo acordado', DATE_ADD('2026-11-03 11:00:00', INTERVAL 1 DAY), LAST_INSERT_ID());
-- Pintar habitación principal
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Pintar habitación principal', 'Pintar habitación principal. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 350000, '2026-11-08', '08:30:00', DATE_SUB('2026-11-08 08:30:00', INTERVAL 1 DAY), '2026-11-08 08:30:00', 4, 8, 3, 3);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (350000, 'Puedo atender este servicio', DATE_SUB('2026-11-08 08:30:00', INTERVAL 12 HOUR), @solicitud, 4, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (3, 4, 350000, 380000, '2026-11-08 08:30:00', '2026-11-08 08:30:00', DATE_ADD('2026-11-08 08:30:00', INTERVAL 2 HOUR), 3, @postulacion);
INSERT INTO calificaciones (estrellas, comentario, fecha_calificacion, servicios_contratados_id_servicio) VALUES (5, 'Excelente acabado', DATE_ADD('2026-11-08 08:30:00', INTERVAL 1 DAY), LAST_INSERT_ID());
-- Cambio de guarda
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Cambio de guarda', 'Cambio de guarda. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 70000, '2026-11-12', '16:00:00', DATE_SUB('2026-11-12 16:00:00', INTERVAL 1 DAY), '2026-11-12 16:00:00', 3, 7, 4, 4);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (70000, 'Puedo atender este servicio', DATE_SUB('2026-11-12 16:00:00', INTERVAL 12 HOUR), @solicitud, 3, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (4, 3, 70000, 70000, '2026-11-12 16:00:00', '2026-11-12 16:00:00', DATE_ADD('2026-11-12 16:00:00', INTERVAL 2 HOUR), 3, @postulacion);
INSERT INTO calificaciones (estrellas, comentario, fecha_calificacion, servicios_contratados_id_servicio) VALUES (4, NULL, DATE_ADD('2026-11-12 16:00:00', INTERVAL 1 DAY), LAST_INSERT_ID());
-- Estufa no prende
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Estufa no prende', 'Estufa no prende. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 95000, '2026-11-18', '09:00:00', DATE_SUB('2026-11-18 09:00:00', INTERVAL 1 DAY), '2026-11-18 09:00:00', 6, 13, 1, 1);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (95000, 'Puedo atender este servicio', DATE_SUB('2026-11-18 09:00:00', INTERVAL 12 HOUR), @solicitud, 5, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (1, 5, 95000, NULL, '2026-11-18 09:00:00', NULL, NULL, 4, @postulacion);
-- Mantenimiento de nevera
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Mantenimiento de nevera', 'Mantenimiento de nevera. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 130000, '2026-11-24', '13:00:00', DATE_SUB('2026-11-24 13:00:00', INTERVAL 1 DAY), '2026-11-24 13:00:00', 7, 14, 2, 2);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (130000, 'Puedo atender este servicio', DATE_SUB('2026-11-24 13:00:00', INTERVAL 12 HOUR), @solicitud, 5, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (2, 5, 130000, 130000, '2026-11-24 13:00:00', '2026-11-24 13:00:00', DATE_ADD('2026-11-24 13:00:00', INTERVAL 2 HOUR), 3, @postulacion);
INSERT INTO calificaciones (estrellas, comentario, fecha_calificacion, servicios_contratados_id_servicio) VALUES (5, 'Muy profesional', DATE_ADD('2026-11-24 13:00:00', INTERVAL 1 DAY), LAST_INSERT_ID());
-- Cambio de grifería del baño
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Cambio de grifería del baño', 'Cambio de grifería del baño. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 140000, '2026-12-02', '10:30:00', DATE_SUB('2026-12-02 10:30:00', INTERVAL 1 DAY), '2026-12-02 10:30:00', 1, 3, 3, 3);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (140000, 'Puedo atender este servicio', DATE_SUB('2026-12-02 10:30:00', INTERVAL 12 HOUR), @solicitud, 1, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (3, 1, 140000, NULL, '2026-12-02 10:30:00', '2026-12-02 10:30:00', NULL, 2, @postulacion);
-- Instalar lámparas LED
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Instalar lámparas LED', 'Instalar lámparas LED. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 100000, '2026-12-09', '15:00:00', DATE_SUB('2026-12-09 15:00:00', INTERVAL 1 DAY), '2026-12-09 15:00:00', 2, 4, 4, 4);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (100000, 'Puedo atender este servicio', DATE_SUB('2026-12-09 15:00:00', INTERVAL 12 HOUR), @solicitud, 2, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (4, 2, 100000, NULL, '2026-12-09 15:00:00', NULL, NULL, 1, @postulacion);
-- Resane de humedad en techo
INSERT INTO solicitudes (id_estado_solicitud, titulo, descripcion, detalles_adicionales, precio_inicial, fecha_preferida, hora_preferida_inicio, fecha_creacion, fecha_actualizacion, categorias_servicios_id_categoria, especialidades_id_especialidad, direcciones_cliente_id_direccion, clientes_id_cliente) VALUES (1, 'Resane de humedad en techo', 'Resane de humedad en techo. Solicitud de demostración.', 'Urgencia: normal. Pago: efectivo.', 180000, '2026-12-12', '09:00:00', DATE_SUB('2026-12-12 09:00:00', INTERVAL 1 DAY), '2026-12-12 09:00:00', 4, 9, 1, 1);
SET @solicitud = LAST_INSERT_ID();
INSERT INTO postulaciones (precio_propuesto, mensaje, fecha_postulacion, solicitudes_id_solicitud, tecnicos_id_tecnico, estados_postulacion_id_estado_postulacion) VALUES (180000, 'Puedo atender este servicio', DATE_SUB('2026-12-12 09:00:00', INTERVAL 12 HOUR), @solicitud, 4, 2);
SET @postulacion = LAST_INSERT_ID();
INSERT INTO servicios_contratados (id_cliente, id_tecnico, precio_acordado, precio_final, fecha_contratacion, fecha_inicio, fecha_finalizacion, estados_servicio_id_estado_servicio, postulaciones_id_postulacion) VALUES (1, 4, 180000, NULL, '2026-12-12 09:00:00', NULL, NULL, 1, @postulacion);
COMMIT;
-- Fin de datos de demostracion para los reportes
