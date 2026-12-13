# Quick Fix

Plataforma web para conectar clientes con técnicos (plomería, electricidad, cerrajería, etc.) en Bogotá.
Proyecto del Tecnólogo en Análisis y Desarrollo de Software — SENA, Centro de Servicios Financieros.

## Tecnologías
- PHP 8 con patrón MVC (Modelos, Vistas, Controladores)
- MySQL / MariaDB (base de datos `quickfix_db2`)
- HTML, CSS y JavaScript
- App móvil en Flutter

## Cómo correrlo en XAMPP
1. Copiar la carpeta `QuickFix_MVC` dentro de `C:\xampp\htdocs\`.
2. Encender Apache y MySQL en XAMPP.
3. En phpMyAdmin importar el archivo `QUICKFIX.sql`.
4. Abrir `http://localhost/QuickFix_MVC/`.
5. Contraseña de las cuentas de prueba: `QuickFix$111` (si no sirve, ejecutar `base_de_datos/establecer_usuarios_demo.sql`).

## Usuarios (panel del administrador)

En **Usuarios** (`index.php?r=administrador.usuarios`) el administrador puede crear cuentas, activar/desactivar, verificar técnicos y **eliminar** usuarios:

- **Desactivar / Activar:** la cuenta no puede iniciar sesión, pero el administrador la puede volver a activar desde la página.
- **Eliminar:** la cuenta no se borra de la base de datos; queda desactivada y con `fecha_eliminacion` llena. Desaparece de la lista y ya no se puede activar desde la página. Para recuperarla se usa `base_de_datos/reactivar_usuario.sql` en phpMyAdmin.

No se puede desactivar ni eliminar la propia cuenta ni el último administrador activo.

## Reportes (panel del administrador)

En el menú del administrador está la opción **Reportes** (`index.php?r=administrador.reportes`). Muestra:

- **Servicios:** código, fecha, cliente, técnico, categoría, estado, precios y calificación, con totales.
- **Técnicos:** servicios hechos, finalizados, cancelados, calificación promedio y ganancias.
- **Usuarios:** rol, estado, intentos fallidos, cuentas bloqueadas y último acceso.

Se puede filtrar por fechas y por estado del servicio. Con un solo botón se descarga el reporte completo:

- **Descargar Excel:** archivo `.xlsx` con 4 hojas (Resumen, Servicios, Técnicos, Usuarios). Se genera con PHP puro (`aplicacion/Nucleo/ExcelSimple.php`), sin librerías.
- **Descargar PDF:** abre la versión para imprimir; se elige "Guardar como PDF".

Para tener datos de ejemplo se puede ejecutar `base_de_datos/datos_demo_reportes.sql` después de importar `QUICKFIX.sql`.


