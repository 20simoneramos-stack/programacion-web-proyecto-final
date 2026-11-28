<?php
/**
 * Web service propio #1: catálogo de productos en JSON.
 * GET /tienda_ropa/api/productos.php
 * GET /tienda_ropa/api/productos.php?categoria=Playeras
 * GET /tienda_ropa/api/productos.php?categoria=1
 * GET /tienda_ropa/api/productos.php?id=3
 */
declare(strict_types=1);

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/models/Conexion.php';
require __DIR__ . '/../app/repositories/ProductoRepository.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Access-Control-Allow-Origin: *'); // interoperabilidad con otros clientes
header('Access-Control-Allow-Methods: GET, OPTIONS');

function responder(int $codigo, array $datos): void
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    exit;
}

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($metodo === 'OPTIONS') {
    responder(204, []);
}
if ($metodo !== 'GET') {
    responder(405, ['ok' => false, 'error' => 'Método no permitido. Usa GET.']);
}

try {
    $repositorio = new ProductoRepository();
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    $categoria = trim((string) ($_GET['categoria'] ?? ''));

    if ($id !== false && $id > 0) {
        $producto = $repositorio->porId((int) $id);
        responder($producto ? 200 : 404, [
            'ok' => (bool) $producto,
            'producto' => $producto,
            'error' => $producto ? null : 'Producto no encontrado',
        ]);
    }

    if (ctype_digit($categoria)) {
        $productos = $repositorio->todos((int) $categoria);
    } elseif ($categoria !== '') {
        $productos = $repositorio->todos(null, $categoria);
    } else {
        $productos = $repositorio->todos();
    }

    responder(200, [
        'ok' => true,
        'total' => count($productos),
        'filtro' => $categoria !== '' ? $categoria : null,
        'productos' => $productos,
    ]);
} catch (Throwable $e) {
    responder(500, ['ok' => false, 'error' => 'Error interno del servicio']);
}
