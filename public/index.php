<?php
/**
 * FRONT CONTROLLER (tercer patrón de diseño):
 * todas las peticiones pasan por aquí: ?c=controlador&a=accion
 */
declare(strict_types=1);

// Cookies de sesión más seguras.
$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => $https,
]);
session_start();

require __DIR__ . '/../config/config.php';

// Carga automática de controladores, modelos y repositorios.
spl_autoload_register(function (string $clase): void {
    foreach (['controllers', 'models', 'repositories'] as $dir) {
        $ruta = __DIR__ . "/../app/$dir/$clase.php";
        if (is_file($ruta)) {
            require $ruta;
            return;
        }
    }
});

// Cabeceras básicas de seguridad en todas las respuestas.
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Solo letras: evita que un parámetro GET cargue archivos arbitrarios.
$controlador = ucfirst(preg_replace('/[^a-zA-Z]/', '', $_GET['c'] ?? 'producto')) . 'Controller';
$accion = preg_replace('/[^a-zA-Z]/', '', $_GET['a'] ?? 'listar');

if ($controlador === 'Controller' || !class_exists($controlador)
    || $accion === '' || !method_exists($controlador, $accion)) {
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>404 | Estilo León</title>'
        . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">'
        . '<link href="' . h(URL_PUBLICA . 'css/estilo.css') . '" rel="stylesheet"></head>'
        . '<body class="text-center p-5"><h1 class="display-4">404</h1>'
        . '<p>La página que buscas no existe.</p>'
        . '<a class="btn btn-dark" href="' . h(BASE) . '">Volver al inicio</a></body></html>';
    exit;
}

(new $controlador())->$accion();
