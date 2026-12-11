<?php
declare(strict_types=1);
// Hora de Colombia para las fechas que genera PHP (reportes, registros)
date_default_timezone_set('America/Bogota');

spl_autoload_register(static function (string $clase): void {
    $prefijo = 'Aplicacion\\';
    if (strncmp($clase, $prefijo, strlen($prefijo)) !== 0) {
        return;
    }
    $relativa = substr($clase, strlen($prefijo));
    // Aplicacion\Controladores\ClienteControlador -> aplicacion/Controladores/ClienteControlador.php
    $archivoClase = __DIR__ . '/aplicacion/' . str_replace('\\', '/', $relativa) . '.php';
    if (is_file($archivoClase)) {
        require $archivoClase;
    }
});

function url(string $rutaPedida = 'ingreso'): string
{
    return 'index.php?r=' . $rutaPedida;
}

function recurso(string $rutaRecurso): string
{
    $ruta = 'recursos/' . ltrim($rutaRecurso, '/');
    // A los CSS y JS se les agrega ?v=fecha-de-cambio: cuando editas el archivo, el navegador
    // descarga la version nueva en vez de usar la copia vieja que tenia guardada.
    $archivo = __DIR__ . '/publico/' . $ruta;
    if (preg_match('/\.(css|js)$/', $ruta) && is_file($archivo)) {
        $ruta .= '?v=' . filemtime($archivo);
    }
    return $ruta;
}

function escapar(mixed $valorTexto): string
{
    return htmlspecialchars((string) $valorTexto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
