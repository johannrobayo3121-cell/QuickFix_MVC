<?php
declare(strict_types=1);
namespace Aplicacion\Nucleo;
// Inicio de generador de Excel
// Crea un archivo .xlsx de verdad (varias hojas) sin librerias externas.
// Un .xlsx es un .zip con archivos XML adentro; esta clase arma esos XML y el .zip.
// Uso: ExcelSimple::descargar('reporte.xlsx', [['nombre' => 'Hoja', 'titulo' => '...', 'subtitulo' => '...', 'encabezados' => [...], 'filas' => [[...]], 'anchos' => [...], 'dinero' => [indices]]]);
final class ExcelSimple
{
    // Inicio de descargar
    public static function descargar(string $nombreArchivo, array $hojas): never
    {
        $contenido = self::crear($hojas);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        header('Content-Length: ' . strlen($contenido));
        header('Cache-Control: no-store');
        echo $contenido;
        exit;
    }
    // Fin de descargar
    // Inicio de crear el libro
    public static function crear(array $hojas): string
    {
        $archivos = [];
        $tiposHojas = '';
        $listaHojas = '';
        $relaciones = '';
        foreach (array_values($hojas) as $posicion => $hoja) {
            $numero = $posicion + 1;
            $archivos["xl/worksheets/sheet{$numero}.xml"] = self::hojaXml($hoja);
            $tiposHojas .= '<Override PartName="/xl/worksheets/sheet' . $numero . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $listaHojas .= '<sheet name="' . self::texto(mb_substr($hoja['nombre'], 0, 31)) . '" sheetId="' . $numero . '" r:id="rId' . $numero . '"/>';
            $relaciones .= '<Relationship Id="rId' . $numero . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $numero . '.xml"/>';
        }
        $idEstilos = count($hojas) + 1;
        $archivos['[Content_Types].xml'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' . $tiposHojas . '</Types>';
        $archivos['_rels/.rels'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>';
        $archivos['xl/workbook.xml'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>' . $listaHojas . '</sheets></workbook>';
        $archivos['xl/_rels/workbook.xml.rels'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $relaciones . '<Relationship Id="rId' . $idEstilos . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>';
        $archivos['xl/styles.xml'] = self::estilosXml();
        return self::comprimir($archivos);
    }
    // Fin de crear el libro
    // Inicio de armar una hoja
    // Estilos: 0 normal, 1 encabezado verde, 2 titulo, 3 subtitulo gris, 4 dinero, 5 total en negrita, 6 total dinero
    private static function hojaXml(array $hoja): string
    {
        $dinero = $hoja['dinero'] ?? [];
        $filasXml = '';
        $numeroFila = 0;
        $agregarFila = static function (array $celdas, ?int $estiloFijo = null, bool $esTotal = false) use (&$filasXml, &$numeroFila, $dinero): void {
            $numeroFila++;
            $filasXml .= '<row r="' . $numeroFila . '">';
            foreach (array_values($celdas) as $columna => $valor) {
                $referencia = self::letraColumna($columna) . $numeroFila;
                $estilo = $estiloFijo ?? 0;
                if ($estiloFijo === null && in_array($columna, $dinero, true) && is_numeric($valor)) {
                    $estilo = $esTotal ? 6 : 4;
                } elseif ($estiloFijo === null && $esTotal) {
                    $estilo = 5;
                }
                if ($valor === null || $valor === '') {
                    $filasXml .= '<c r="' . $referencia . '" s="' . $estilo . '"/>';
                } elseif (is_int($valor) || is_float($valor)) {
                    $filasXml .= '<c r="' . $referencia . '" s="' . $estilo . '"><v>' . $valor . '</v></c>';
                } else {
                    $filasXml .= '<c r="' . $referencia . '" s="' . $estilo . '" t="inlineStr"><is><t xml:space="preserve">' . self::texto((string) $valor) . '</t></is></c>';
                }
            }
            $filasXml .= '</row>';
        };
        $agregarFila([$hoja['titulo'] ?? $hoja['nombre']], 2);
        $agregarFila([$hoja['subtitulo'] ?? ''], 3);
        $numeroFila++;
        $agregarFila($hoja['encabezados'], 1);
        $primeraFilaDatos = $numeroFila + 1;
        foreach ($hoja['filas'] as $fila) {
            $agregarFila($fila);
        }
        if (!empty($hoja['total'])) {
            $agregarFila($hoja['total'], null, true);
        }
        $columnasXml = '';
        foreach (($hoja['anchos'] ?? []) as $columna => $ancho) {
            $columnasXml .= '<col min="' . ($columna + 1) . '" max="' . ($columna + 1) . '" width="' . $ancho . '" customWidth="1"/>';
        }
        $ultimaColumna = self::letraColumna(max(0, count($hoja['encabezados']) - 1));
        $filtro = $hoja['filas'] ? '<autoFilter ref="A' . ($primeraFilaDatos - 1) . ':' . $ultimaColumna . ($primeraFilaDatos - 1 + count($hoja['filas'])) . '"/>' : '';
        // La fila de encabezados queda fija al bajar
        $congelar = '<sheetViews><sheetView workbookViewId="0"><pane ySplit="' . ($primeraFilaDatos - 1) . '" topLeftCell="A' . $primeraFilaDatos . '" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>';
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . $congelar . ($columnasXml ? '<cols>' . $columnasXml . '</cols>' : '') . '<sheetData>' . $filasXml . '</sheetData>' . $filtro . '</worksheet>';
    }
    // Fin de armar una hoja
    // Inicio de estilos
    private static function estilosXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1"><numFmt numFmtId="164" formatCode="&quot;$&quot;#,##0"/></numFmts>'
            . '<fonts count="5"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font><font><b/><sz val="15"/><color rgb="FF0F766E"/><name val="Calibri"/></font><font><i/><sz val="10"/><color rgb="FF5F7A78"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF0F766E"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFE6FAF7"/><bgColor indexed="64"/></patternFill></fill></fills>'
            . '<borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border><border><left/><right/><top style="thin"><color rgb="FF0F766E"/></top><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="7">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="164" fontId="4" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '</cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    }
    // Fin de estilos
    // Inicio de ayudas
    // 0 -> A, 1 -> B ... 26 -> AA
    private static function letraColumna(int $indice): string
    {
        $letras = '';
        for ($i = $indice + 1; $i > 0; $i = intdiv($i - 1, 26)) {
            $letras = chr(65 + ($i - 1) % 26) . $letras;
        }
        return $letras;
    }
    private static function texto(string $valor): string
    {
        // Quita caracteres que Excel no acepta y escapa < > & "
        $valor = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $valor) ?? '';
        return htmlspecialchars($valor, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
    // Fin de ayudas
    // Inicio de armar el zip
    // Formato zip basico: por cada archivo un encabezado + datos, y al final el directorio central
    private static function comprimir(array $archivos): string
    {
        $datosZip = '';
        $directorio = '';
        $hora = (int) ((date('H') << 11) | (date('i') << 5) | intdiv((int) date('s'), 2));
        $fecha = (int) (((date('Y') - 1980) << 9) | (date('n') << 5) | date('j'));
        $comprimir = function_exists('gzdeflate');
        foreach ($archivos as $nombre => $contenido) {
            $crc = crc32($contenido);
            $datos = $comprimir ? gzdeflate($contenido, 6) : $contenido;
            $metodo = $comprimir ? 8 : 0;
            $posicion = strlen($datosZip);
            $datosZip .= pack('VvvvvvVVVvv', 0x04034b50, 20, 0, $metodo, $hora, $fecha, $crc, strlen($datos), strlen($contenido), strlen($nombre), 0) . $nombre . $datos;
            $directorio .= pack('VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0, $metodo, $hora, $fecha, $crc, strlen($datos), strlen($contenido), strlen($nombre), 0, 0, 0, 0, 0, $posicion) . $nombre;
        }
        return $datosZip . $directorio . pack('VvvvvVVv', 0x06054b50, 0, 0, count($archivos), count($archivos), strlen($directorio), strlen($datosZip), 0);
    }
    // Fin de armar el zip
}
// Fin de generador de Excel
