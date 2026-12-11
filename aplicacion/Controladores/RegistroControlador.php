<?php
declare(strict_types=1);

namespace Aplicacion\Controladores;

use Aplicacion\Nucleo\Controlador;
use Aplicacion\Nucleo\Seguridad;
use Aplicacion\Nucleo\ValidarCuenta;
use Aplicacion\Modelos\RegistroModelo;

// Inicio de controlador de registro
//   index.php?r=registro                      -> formulario (publico, sin sesion)
//   index.php?r=api.localidades               -> (JSON) localidades de Bogota
//   index.php?r=api.barrios&localidad=2       -> (JSON) barrios de esa localidad
//   index.php?r=api.registro  (POST)          -> (JSON) crea la persona como cliente
//   index.php?r=registro.tecnico              -> formulario de tecnico (publico)
//   index.php?r=api.registro.tecnico (POST)   -> (JSON) crea la persona como tecnico
final class RegistroControlador extends Controlador
{
    public function __construct(private RegistroModelo $registro) {}

    public function formulario(): void
    {
        if (!empty($_SESSION['id_usuario'])) {
            $this->redirigir('panel');
        }
        $this->mostrarVista('Acceso/registro', ['csrf' => Seguridad::generarToken()]);
    }

    public function localidades(): void
    {
        $this->responderJson(['ok' => true, 'datos' => $this->registro->localidades()]);
    }

    public function barrios(): void
    {
        $this->responderJson(['ok' => true, 'datos' => $this->registro->barrios((int) ($_GET['localidad'] ?? 0))]);
    }

    public function registrar(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !Seguridad::verificarToken($_POST['_csrf'] ?? null)) {
            $this->responderJson(['ok' => false, 'mensaje' => 'El formulario expiró. Recarga la página e intenta otra vez.'], 419);
        }
        // Inicio de validacion en el servidor (no basta con la del JS)
        $nombreCompleto = preg_replace('/\s+/u', ' ', trim((string) ($_POST['nombre'] ?? '')));
        $palabras = $nombreCompleto === '' ? [] : explode(' ', $nombreCompleto);
        $documento = preg_replace('/\D/', '', (string) ($_POST['documento'] ?? ''));
        $correo = mb_strtolower(trim((string) ($_POST['correo'] ?? '')));
        $telefono = preg_replace('/\D/', '', (string) ($_POST['telefono'] ?? ''));
        $direccion = trim((string) ($_POST['direccion'] ?? ''));
        $barrio = (int) ($_POST['barrio'] ?? 0);
        $clave = (string) ($_POST['clave'] ?? '');
        $errores = [];
        if (count($palabras) < 2) $errores['nombre'] = 'Escribe tu nombre y tu apellido';
        if (strlen($documento) < 6 || strlen($documento) > 12) $errores['documento'] = 'Documento no válido';
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo) > 150) $errores['correo'] = 'Correo no válido';
        if (strlen($telefono) !== 10) $errores['telefono'] = 'Deben ser 10 dígitos';
        if (mb_strlen($direccion) < 5 || mb_strlen($direccion) > 200) $errores['direccion'] = 'Escribe tu dirección';
        if ($barrio <= 0) $errores['barrio'] = 'Selecciona tu barrio';
        if (strlen($clave) < 8) $errores['clave'] = 'Mínimo 8 caracteres';
        if ($errores) {
            $campo = array_key_first($errores);
            $this->responderJson(['ok' => false, 'campo' => $campo, 'mensaje' => $errores[$campo]]);
        }
        // Fin de validacion en el servidor
        // Nombre completo -> nombres y apellidos (2 palabras: 1+1, 3: 1+2, 4 o mas: 2 + el resto)
        $cuantosNombres = count($palabras) >= 4 ? 2 : 1;
        $nombres = implode(' ', array_slice($palabras, 0, $cuantosNombres));
        $apellidos = implode(' ', array_slice($palabras, $cuantosNombres));
        // Si uso el boton de ubicacion, la direccion trae "(latitud, longitud)" y se guardan aparte
        $latitud = null;
        $longitud = null;
        if (preg_match('/\((-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)\)/', $direccion, $m)) {
            $latitud = round((float) $m[1], 6);
            $longitud = round((float) $m[2], 6);
        }
        $resultado = $this->registro->registrarCliente([
            'nombres' => mb_substr($nombres, 0, 80),
            'apellidos' => mb_substr($apellidos, 0, 80),
            'tipo_documento' => 'CC',
            'documento' => $documento,
            'correo' => $correo,
            'telefono' => $telefono,
            'direccion' => $direccion,
            'latitud' => $latitud,
            'longitud' => $longitud,
            'barrio' => $barrio,
            'clave' => $clave,
        ]);
        if ($resultado['ok']) {
            // El login muestra el aviso verde y deja el correo escrito
            $_SESSION['_flash_exito'] = $resultado['mensaje'];
            $_SESSION['_correo_registrado'] = $correo;
        }
        $this->responderJson($resultado);
    }

    // Inicio de registro de tecnico
    public function formularioTecnico(): void
    {
        if (!empty($_SESSION['id_usuario'])) {
            $this->redirigir('panel');
        }
        $this->mostrarVista('Acceso/registro-tecnico', ['csrf' => Seguridad::generarToken()]);
    }

    public function registrarTecnico(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !Seguridad::verificarToken($_POST['_csrf'] ?? null)) {
            $this->responderJson(['ok' => false, 'mensaje' => 'El formulario expiró. Recarga la página e intenta otra vez.'], 419);
        }
        [$datos, $errores] = ValidarCuenta::comunes($_POST, [
            'nombres' => 'nombres', 'apellidos' => 'apellidos', 'tipo_documento' => 'tipoDocumento',
            'documento' => 'numeroDocumento', 'correo' => 'correo', 'telefono' => 'telefono', 'clave' => 'clave',
        ]);
        $categoria = trim((string) ($_POST['especialidad'] ?? ''));
        if ($categoria === '') {
            $errores['especialidad'] = 'Selecciona tu especialidad';
        }
        if ($errores) {
            $campo = array_key_first($errores);
            $this->responderJson(['ok' => false, 'campo' => $campo, 'mensaje' => $errores[$campo]]);
        }
        $resultado = $this->registro->registrarTecnico($datos + [
            'categoria' => $categoria,
            'experiencia' => ValidarCuenta::anios((string) ($_POST['experiencia'] ?? '')),
            'radio' => ValidarCuenta::radio((string) ($_POST['radio'] ?? '')),
            'descripcion' => mb_substr(trim((string) ($_POST['descripcion'] ?? '')), 0, 300),
            'verificado' => false,
        ]);
        if ($resultado['ok']) {
            $_SESSION['_flash_exito'] = $resultado['mensaje'];
            $_SESSION['_correo_registrado'] = $datos['correo'];
        }
        $this->responderJson($resultado);
    }
    // Fin de registro de tecnico

    private function responderJson(array $datos, int $codigo = 200): never
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
// Fin de controlador de registro
