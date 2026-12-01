<?php

namespace App\Http\Controllers\Tesoreria;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class TesoreriaController extends Controller
{
    protected $url;
    public function __construct()
    {
         $this->url = 'https://jetvan.mx/jetvan.mx/jetvan/';
    }
    public function listadofacturas()
    {
        return view('tesoreria.listado-facturas');
    }
    public function obtenerFolios()
    {
        try {
            $urlBase = $this->url;
            $usuario = config('services.sistema_externo.user');
            $clave = config('services.sistema_externo.password');
            // Cliente que conserva las cookies
            $cookieJar = new \GuzzleHttp\Cookie\CookieJar();
            $client = new \GuzzleHttp\Client([
                'cookies' => $cookieJar,
                'timeout' => 30,
                'allow_redirects' => false,
                'http_errors' => false,
            ]);
            // Login
            $loginPage = $client->get(
                $urlBase . 'login.php'
            );
            if ($loginPage->getStatusCode() !== 200) {
                throw new \Exception('No se pudo acceder al login.');
            }
            // Autenticación
            $login = $client->post(
                $urlBase . 'app/index_sesion2.php',
                [
                    'form_params' => [
                        'usuario' => $usuario,
                        'clave' => $clave,
                    ],
                    'headers' => [
                        'Referer' => $urlBase . 'login.php',
                    ],
                ]
            );
            if ($login->getStatusCode() >= 400) {
                throw new \Exception('Error al iniciar sesión.');
            }
            // Tabla de pagos
            $response = $client->get(
                $urlBase . 'app/pagosResTodo.php',
                [
                    'headers' => [
                        'Referer' => $urlBase . 'app/index.php',
                    ],
                ]
            );
            if ($response->getStatusCode() !== 200) {
                throw new \Exception('No se pudo consultar la tabla de pagos.');
            }
            $html = (string) $response->getBody();
            // 4. Procesar HTML
            libxml_use_internal_errors(true);
            $dom = new \DOMDocument();
            $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
            $xpath = new \DOMXPath($dom);
            // Buscar la fila que contiene el encabezado FOLIO
            $filas = $xpath->query('//table//tr');
            $indiceFolio = null;
            $tablaEncontrada = null;
            $filaEncabezado = null;
            foreach ($filas as $fila) {
                $celdas = $xpath->query('./th | ./td', $fila);
                foreach ($celdas as $indice => $celda) {
                    $texto = strtoupper(trim($celda->textContent));
                    if ($texto === 'FOLIO') {
                        $indiceFolio = $indice;
                        $tablaEncontrada = $fila->parentNode;
                        while (
                            $tablaEncontrada &&
                            strtolower($tablaEncontrada->nodeName) !== 'table'
                        ) {
                            $tablaEncontrada = $tablaEncontrada->parentNode;
                        }
                        $filaEncabezado = $fila;
                        break 2;
                    }
                }
            }
            if (!$tablaEncontrada || $indiceFolio === null) {
                return response()->json([
                    'url' => $urlBase . 'app/pagosResTodo.php',
                    'status' => $response->getStatusCode(),
                    'titulo' => $xpath->query('//title')->length
                        ? trim($xpath->query('//title')->item(0)->textContent)
                        : null,
                    'contiene_folio' => stripos($html, 'FOLIO') !== false,
                    'contiene_login' => stripos($html, 'name="clave"') !== false,
                    'html_inicio' => substr($html, 0, 1000),
                ]);
            }
            // 5. Extraer únicamente los folios
            $folios = [];
            $filasTabla = $xpath->query('.//tr', $tablaEncontrada);
            $encontradoEncabezado = false;
            foreach ($filasTabla as $fila) {
                if ($fila->isSameNode($filaEncabezado)) {
                    $encontradoEncabezado = true;
                    continue;
                }
                if (!$encontradoEncabezado) {
                    continue;
                }
                $celdas = $xpath->query('./th | ./td', $fila);
                if ($celdas->length <= $indiceFolio) {
                    continue;
                }
                $folio = trim($celdas->item($indiceFolio)->textContent);
                if ($folio !== '') {
                    $folios[] = $folio;
                }
            }
            libxml_clear_errors();
            libxml_use_internal_errors(false);
            // 6. Devolver resultados
            return response()->json([
                'success' => true,
                'total' => count($folios),
                'folios' => $folios
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'mensaje' => 'No fue posible obtener los folios.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
