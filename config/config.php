<?php
/**
 * Configuración global del proyecto "Estilo León".
 * Se incluye desde el front controller y desde los web services.
 */

// BASE ya la define public/index.php. Si se llama a este archivo desde /api la definimos aquí.
if (!defined('BASE')) {
    define('BASE', '/tienda_ropa/public/index.php');
}

define('URL_PUBLICA', '/tienda_ropa/public/');   // URL pública de la carpeta public
define('URL_IMGS', URL_PUBLICA . 'img/');        // URL pública de las imágenes
define('RUTA_IMGS', dirname(__DIR__) . '/public/img/'); // Ruta física para subir archivos

// Datos de conexión a MySQL (XAMPP: usuario root sin contraseña).
define('DB_HOST', '127.0.0.1');
define('DB_NOMBRE', 'tienda_ropa');
define('DB_USUARIO', 'root');
define('DB_CLAVE', '');

/**
 * Escapa cualquier salida hacia HTML. Úsalo siempre en las vistas.
 */
function h(mixed $valor): string
{
    return htmlspecialchars($valor === null ? '' : (string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Devuelve (y crea si hace falta) el token CSRF de la sesión actual.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Imprime el campo oculto con el token CSRF para los formularios POST.
 */
function csrf_input(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
}

/**
 * Guarda un mensaje flash (se muestra una sola vez en la siguiente página).
 */
function flash(string $mensaje, string $tipo = 'success'): void
{
    $tipos = ['success', 'danger', 'warning', 'info'];
    $_SESSION['flash'] = [
        'mensaje' => $mensaje,
        'tipo' => in_array($tipo, $tipos, true) ? $tipo : 'info',
    ];
}

/**
 * Lee y borra el mensaje flash actual.
 */
function flash_tomar(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $mensaje = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $mensaje;
}
