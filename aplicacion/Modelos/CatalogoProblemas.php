<?php
declare(strict_types=1);
namespace Aplicacion\Modelos;
// Inicio de catalogo de problemas
// Las problematicas (categorias) y los problemas concretos de cada una.
// Los usa la pagina de seleccion multiple del cliente (index.php?r=cliente.seleccion).
// Para agregar un problema: copia una linea ['nombre' => ..., 'icono' => ..., 'imagen' => ...] en su categoria.
// La imagen va en publico/recursos/imagenes/ (si no existe, la tarjeta se ve igual pero sin foto).
final class CatalogoProblemas
{
    public static function todas(): array
    {
        return [
        [
            'nombre' => 'Plomería',
            'icono' => 'fa-faucet-drip',
            'color' => 'azul',
            'texto' => '¿Qué problema tienes? Selecciona la opción que mejor describe tu situación.',
            'problemas' => [
                ['nombre' => 'Fuga de agua', 'icono' => 'fa-droplet', 'imagen' => 'imagenes/1.jpg'],
                ['nombre' => 'Tubería rota', 'icono' => 'fa-burst', 'imagen' => 'imagenes/2.jpg'],
                ['nombre' => 'Tubería tapada', 'icono' => 'fa-filter', 'imagen' => 'imagenes/3.jpg'],
                ['nombre' => 'Problema con sanitario', 'icono' => 'fa-toilet', 'imagen' => 'imagenes/4.jpg'],
                ['nombre' => 'Problema con lavamanos', 'icono' => 'fa-sink', 'imagen' => 'imagenes/5.jpg'],
                ['nombre' => 'Problema con ducha', 'icono' => 'fa-shower', 'imagen' => 'imagenes/6.jpg'],
                ['nombre' => 'Instalación de grifería', 'icono' => 'fa-wrench', 'imagen' => 'imagenes/7.jpg'],
                ['nombre' => 'Instalación de sanitario', 'icono' => 'fa-screwdriver-wrench', 'imagen' => 'imagenes/8.jpg'],
                ['nombre' => 'Baja presión de agua', 'icono' => 'fa-gauge', 'imagen' => 'imagenes/9.jpg'],
            ],
        ],
        [
            'nombre' => 'Cerrajería',
            'icono' => 'fa-lock',
            'color' => 'verde',
            'texto' => '¿Qué problema tienes? Selecciona la opción que mejor describe tu situación.',
            'problemas' => [
                ['nombre' => 'Pérdida de llaves', 'icono' => 'fa-key', 'imagen' => 'imagenes/perdida-llaves.jpg'],
                ['nombre' => 'Llave rota en la cerradura', 'icono' => 'fa-link-slash', 'imagen' => 'imagenes/llave-rota.jpg'],
                ['nombre' => 'Cerradura atascada', 'icono' => 'fa-gears', 'imagen' => 'imagenes/cerradura-atascada.jpg'],
                ['nombre' => 'Puerta bloqueada', 'icono' => 'fa-door-closed', 'imagen' => 'imagenes/puerta-bloqueada.jpg'],
                ['nombre' => 'Cerradura dañada', 'icono' => 'fa-triangle-exclamation', 'imagen' => 'imagenes/cerradura-danada.jpg'],
                ['nombre' => 'Desalineación de puerta y cerradura', 'icono' => 'fa-arrows-left-right', 'imagen' => 'imagenes/desalineacion.jpg'],
                ['nombre' => 'Cerradura forzada por intento de robo', 'icono' => 'fa-user-secret', 'imagen' => 'imagenes/cerradura-forzada.jpg'],
                ['nombre' => 'Problemas con cerraduras electrónicas', 'icono' => 'fa-fingerprint', 'imagen' => 'imagenes/cerradura-electronica.jpg'],
                ['nombre' => 'Cambio de cerradura por seguridad', 'icono' => 'fa-user-shield', 'imagen' => 'imagenes/cambio-cerradura.jpg'],
            ],
        ],
        [
            'nombre' => 'Electricidad',
            'icono' => 'fa-bolt',
            'color' => 'amarillo',
            'texto' => '¿Qué problema tienes? Selecciona la opción que mejor describe tu situación.',
            'problemas' => [
                ['nombre' => 'Cortocircuito en la instalación eléctrica', 'icono' => 'fa-bolt', 'imagen' => 'imagenes/cortocircuito.jpg'],
                ['nombre' => 'Apagones frecuentes en una zona de la vivienda', 'icono' => 'fa-power-off', 'imagen' => 'imagenes/apagones.jpg'],
                ['nombre' => 'Enchufes que no funcionan', 'icono' => 'fa-plug', 'imagen' => 'imagenes/enchufes.jpg'],
                ['nombre' => 'Interruptores dañados', 'icono' => 'fa-toggle-off', 'imagen' => 'imagenes/interruptores.jpg'],
                ['nombre' => 'Sobrecarga eléctrica', 'icono' => 'fa-gauge-high', 'imagen' => 'imagenes/sobrecarga.jpg'],
                ['nombre' => 'Luces parpadeantes', 'icono' => 'fa-lightbulb', 'imagen' => 'imagenes/luces-parpadeantes.jpg'],
                ['nombre' => 'Cableado deteriorado o expuesto', 'icono' => 'fa-plug-circle-exclamation', 'imagen' => 'imagenes/cableado.jpg'],
                ['nombre' => 'Fugas de corriente eléctrica', 'icono' => 'fa-bolt-lightning', 'imagen' => 'imagenes/fugas-corriente.jpg'],
                ['nombre' => 'Instalación de luminarias o tomacorrientes defectuosa', 'icono' => 'fa-screwdriver-wrench', 'imagen' => 'imagenes/instalacion-luminarias.jpg'],
            ],
        ],
        [
            'nombre' => 'Infraestructura',
            'icono' => 'fa-trowel-bricks',
            'color' => 'naranja',
            'texto' => '¿Qué problema tienes? Selecciona la opción que mejor describe tu situación.',
            'problemas' => [
                ['nombre' => 'Grietas en paredes o techos', 'icono' => 'fa-house-crack', 'imagen' => 'imagenes/grietas.jpg'],
                ['nombre' => 'Humedades y filtraciones de agua', 'icono' => 'fa-droplet', 'imagen' => 'imagenes/humedades.jpg'],
                ['nombre' => 'Desprendimiento de pintura', 'icono' => 'fa-paint-roller', 'imagen' => 'imagenes/pintura.jpg'],
                ['nombre' => 'Hundimiento de pisos', 'icono' => 'fa-arrows-down-to-line', 'imagen' => 'imagenes/hundimiento-pisos.jpg'],
                ['nombre' => 'Daños en el techo o cubierta', 'icono' => 'fa-house-chimney-crack', 'imagen' => 'imagenes/techo.jpg'],
                ['nombre' => 'Puertas y ventanas desajustadas', 'icono' => 'fa-door-open', 'imagen' => 'imagenes/puertas-ventanas.jpg'],
                ['nombre' => 'Deterioro de fachadas', 'icono' => 'fa-building', 'imagen' => 'imagenes/fachadas.jpg'],
                ['nombre' => 'Fisuras en columnas o vigas', 'icono' => 'fa-building-columns', 'imagen' => 'imagenes/columnas-vigas.jpg'],
                ['nombre' => 'Baldosas o revestimientos desprendidos', 'icono' => 'fa-border-all', 'imagen' => 'imagenes/baldosas.jpg'],
            ],
        ],
        [
            'nombre' => 'Electrodomésticos',
            'icono' => 'fa-jug-detergent',
            'color' => 'rosa',
            'texto' => '¿Qué problema tienes? Selecciona la opción que mejor describe tu situación.',
            'problemas' => [
                ['nombre' => 'Nevera que no enfría', 'icono' => 'fa-temperature-low', 'imagen' => 'imagenes/nevera.jpg'],
                ['nombre' => 'Lavadora que no enciende', 'icono' => 'fa-soap', 'imagen' => 'imagenes/lavadora.jpg'],
                ['nombre' => 'Microondas que no calienta', 'icono' => 'fa-bowl-food', 'imagen' => 'imagenes/microondas.jpg'],
                ['nombre' => 'Aire acondicionado con bajo rendimiento', 'icono' => 'fa-snowflake', 'imagen' => 'imagenes/aire-acondicionado.jpg'],
                ['nombre' => 'Secadora que no seca la ropa', 'icono' => 'fa-shirt', 'imagen' => 'imagenes/secadora.jpg'],
                ['nombre' => 'Estufa eléctrica o de gas defectuosa', 'icono' => 'fa-fire-burner', 'imagen' => 'imagenes/estufa.jpg'],
                ['nombre' => 'Lavavajillas con fugas de agua', 'icono' => 'fa-faucet-drip', 'imagen' => 'imagenes/lavavajillas.jpg'],
                ['nombre' => 'Ventilador que no funciona correctamente', 'icono' => 'fa-fan', 'imagen' => 'imagenes/ventilador.jpg'],
                ['nombre' => 'Congelador que acumula exceso de hielo', 'icono' => 'fa-icicles', 'imagen' => 'imagenes/congelador.jpg'],
            ],
        ],
        [
            'nombre' => 'Tecnología',
            'icono' => 'fa-laptop',
            'color' => 'indigo',
            'texto' => '¿Qué problema tienes? Selecciona la opción que mejor describe tu situación.',
            'problemas' => [
                ['nombre' => 'Computador que no enciende', 'icono' => 'fa-power-off', 'imagen' => 'imagenes/computador.jpg'],
                ['nombre' => 'Conexión a internet inestable', 'icono' => 'fa-globe', 'imagen' => 'imagenes/internet.jpg'],
                ['nombre' => 'Impresora que no imprime', 'icono' => 'fa-print', 'imagen' => 'imagenes/impresora.jpg'],
                ['nombre' => 'Pantalla dañada o con fallos', 'icono' => 'fa-display', 'imagen' => 'imagenes/pantalla.jpg'],
                ['nombre' => 'Virus o malware en dispositivos', 'icono' => 'fa-bug', 'imagen' => 'imagenes/virus.jpg'],
                ['nombre' => 'Problemas de configuración de software', 'icono' => 'fa-gear', 'imagen' => 'imagenes/software.jpg'],
                ['nombre' => 'Fallas en redes WiFi domésticas', 'icono' => 'fa-wifi', 'imagen' => 'imagenes/wifi.jpg'],
                ['nombre' => 'Recuperación de datos perdidos', 'icono' => 'fa-database', 'imagen' => 'imagenes/recuperacion-datos.jpg'],
                ['nombre' => 'Lentitud excesiva en computadores o portátiles', 'icono' => 'fa-hourglass-half', 'imagen' => 'imagenes/lentitud.jpg'],
            ],
        ],
        [
            'nombre' => 'Carpintería',
            'icono' => 'fa-hammer',
            'color' => 'cafe',
            'texto' => '¿Qué problema tienes? Selecciona la opción que mejor describe tu situación.',
            'problemas' => [
                ['nombre' => 'Puertas de madera dañadas', 'icono' => 'fa-door-closed', 'imagen' => 'imagenes/puertas-madera.jpg'],
                ['nombre' => 'Bisagras sueltas o rotas', 'icono' => 'fa-screwdriver', 'imagen' => 'imagenes/bisagras.jpg'],
                ['nombre' => 'Muebles con estructuras deterioradas', 'icono' => 'fa-couch', 'imagen' => 'imagenes/muebles-deteriorados.jpg'],
                ['nombre' => 'Cajones atascados o desajustados', 'icono' => 'fa-box-archive', 'imagen' => 'imagenes/cajones.jpg'],
                ['nombre' => 'Marcos de puertas o ventanas dañados', 'icono' => 'fa-vector-square', 'imagen' => 'imagenes/marcos.jpg'],
                ['nombre' => 'Humedad que afecta la madera', 'icono' => 'fa-droplet', 'imagen' => 'imagenes/humedad-madera.jpg'],
                ['nombre' => 'Estanterías inestables', 'icono' => 'fa-layer-group', 'imagen' => 'imagenes/estanterias.jpg'],
                ['nombre' => 'Reparación de muebles de madera', 'icono' => 'fa-chair', 'imagen' => 'imagenes/reparacion-muebles.jpg'],
                ['nombre' => 'Instalación de muebles a medida', 'icono' => 'fa-ruler-combined', 'imagen' => 'imagenes/muebles-medida.jpg'],
            ],
        ],
        [
            'nombre' => 'Servicio largo',
            'icono' => 'fa-paint-roller',
            'color' => 'morado',
            'texto' => '¿Qué problema tienes? Selecciona la opción que mejor describe tu situación.',
            'problemas' => [
                ['nombre' => 'Remodelación de cocina', 'icono' => 'fa-kitchen-set', 'imagen' => 'imagenes/remodelacion-cocina.jpg'],
                ['nombre' => 'Remodelación de baño', 'icono' => 'fa-bath', 'imagen' => 'imagenes/remodelacion-bano.jpg'],
                ['nombre' => 'Construcción de divisiones internas', 'icono' => 'fa-table-columns', 'imagen' => 'imagenes/divisiones.jpg'],
                ['nombre' => 'Instalación completa de red eléctrica residencial', 'icono' => 'fa-plug', 'imagen' => 'imagenes/red-electrica.jpg'],
                ['nombre' => 'Renovación de sistema de iluminación', 'icono' => 'fa-lightbulb', 'imagen' => 'imagenes/iluminacion.jpg'],
                ['nombre' => 'Fabricación de muebles a medida', 'icono' => 'fa-ruler-combined', 'imagen' => 'imagenes/fabricacion-muebles.jpg'],
                ['nombre' => 'Instalación de puertas y ventanas', 'icono' => 'fa-door-open', 'imagen' => 'imagenes/instalacion-puertas.jpg'],
                ['nombre' => 'Impermeabilización de techos y terrazas', 'icono' => 'fa-umbrella', 'imagen' => 'imagenes/impermeabilizacion.jpg'],
                ['nombre' => 'Pintura integral de vivienda', 'icono' => 'fa-brush', 'imagen' => 'imagenes/pintura-vivienda.jpg'],
            ],
        ],
        ];
    }
    // Devuelve solo las categorias pedidas (por nombre), en el mismo orden del catalogo
    public static function elegidas(array $nombres): array
    {
        $nombres = array_map(static fn ($n) => mb_strtolower(trim((string) $n)), $nombres);
        return array_values(array_filter(self::todas(), static fn ($c) => in_array(mb_strtolower($c['nombre']), $nombres, true)));
    }
}
// Fin de catalogo de problemas
