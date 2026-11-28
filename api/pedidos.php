<?php
/**
 * Web service propio #2: pedidos en JSON (requiere sesión iniciada).
 * GET /tienda_ropa/api/pedidos.php            -> pedidos del cliente
 * GET /tienda_ropa/api/pedidos.php?estado=enviado
 * El administrador ve TODOS los pedidos; un cliente solo los suyos.
 */
declare(strict_types=1);

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/models/Conexion.php';
require __DIR__ . '/../app/models/Pedido.php';

$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => $https,
]);
session_start();

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Access-Control-Allow-Origin: *');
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

if (!isset($_SESSION['usuario'])) {
    responder(401, ['ok' => false, 'error' => 'Debes iniciar sesión para consultar pedidos.']);
}

try {
    $modelo = new Pedido();
    $admin = ($_SESSION['usuario']['rol'] ?? '') === 'admin';
    $estado = trim((string) ($_GET['estado'] ?? ''));
    $estado = in_array($estado, Pedido::ESTADOS, true) ? $estado : null;

    $pedidos = $admin ? $modelo->todos($estado) : $modelo->porUsuario((int) $_SESSION['usuario']['id']);

    // Cada pedido incluye sus líneas para que el cliente externo pueda mostrarlo completo.
    foreach ($pedidos as &$pedido) {
        $pedido['items'] = $modelo->detalles((int) $pedido['id']);
    }
    unset($pedido);

    responder(200, [
        'ok' => true,
        'rol' => $admin ? 'admin' : 'cliente',
        'total' => count($pedidos),
        'pedidos' => $pedidos,
    ]);
} catch (Throwable $e) {
    responder(500, ['ok' => false, 'error' => 'Error interno del servicio']);
}
