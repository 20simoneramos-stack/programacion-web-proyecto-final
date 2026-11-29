<?php
/**
 * Controlador base. Todos los controladores heredan de él.
 * Centraliza: renderizado de vistas, redirecciones, control de acceso,
 * validación CSRF y subida segura de imágenes.
 */
class Controller
{
    /** Renderiza una vista dentro del layout común (header + vista + footer). */
    protected function vista(string $ruta, array $variables = []): void
    {
        // El parámetro se llama $variables para poder pasar una variable $datos en las vistas.
        extract($variables, EXTR_SKIP);
        $titulo = $titulo ?? 'Estilo León';
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . "/../views/$ruta.php";
        require __DIR__ . '/../views/layout/footer.php';
    }

    /** Redirige a otra acción del front controller. */
    protected function redirigir(string $c, string $a, array $params = []): void
    {
        $url = BASE . '?' . http_build_query(array_merge(['c' => $c, 'a' => $a], $params));
        header('Location: ' . $url);
        exit;
    }

    /** Comprueba que el usuario guardado en la sesión siga existiendo en la BD. */
    protected function usuarioSesionExiste(): bool
    {
        $id = filter_var($_SESSION['usuario']['id'] ?? null, FILTER_VALIDATE_INT);
        return $id > 0 && (new Usuario())->porId((int) $id) !== null;
    }

    /** Destruye una sesión caducada (su usuario ya no existe) y avisa al visitante. */
    protected function cerrarSesionCaducada(): void
    {
        $_SESSION = [];
        session_regenerate_id(true); // descarta el id anterior y su datos
        flash('Tu sesión expiró, inicia sesión de nuevo.', 'warning');
        $this->redirigir('auth', 'login');
    }

    /** Solo permite el acceso si hay sesión y su usuario sigue en la base de datos. */
    protected function requiereLogin(): void
    {
        if (!isset($_SESSION['usuario'])) {
            flash('Inicia sesión para continuar.', 'warning');
            $this->redirigir('auth', 'login');
        }
        if (!$this->usuarioSesionExiste()) {
            $this->cerrarSesionCaducada();
        }
    }

    /** Solo permite el acceso al rol administrador. */
    protected function requiereAdmin(): void
    {
        $this->requiereLogin();
        if (($_SESSION['usuario']['rol'] ?? '') !== 'admin') {
            flash('No tienes permiso para entrar al panel de administración.', 'danger');
            $this->redirigir('producto', 'listar');
        }
    }

    /** Carrito y pedidos son solo de clientes; el admin vuelve a su panel. */
    protected function requiereCliente(): void
    {
        $this->requiereLogin();
        if (($_SESSION['usuario']['rol'] ?? '') !== 'cliente') {
            flash('El administrador no puede realizar compras, usa una cuenta de cliente.', 'warning');
            $this->redirigir('admin', 'index');
        }
    }

    /** Comprueba que la petición sea POST. */
    protected function esPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    /** Compara el token CSRF recibido con el de la sesión (comparación segura). */
    protected function validarCsrf(): bool
    {
        $recibido = $_POST['csrf_token'] ?? '';
        return is_string($recibido)
            && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $recibido);
    }

    /**
     * Valida y mueve una imagen subida a public/img.
     * Devuelve el nombre de archivo guardado o null si no se subió nada.
     */
    protected function subirImagen(array $archivo, string &$error): ?string
    {
        $error = '';
        if (empty($archivo) || ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($archivo['error'] ?? -1) !== UPLOAD_ERR_OK) {
            $error = 'Error al subir la imagen.';
            return null;
        }
        if (($archivo['size'] ?? 0) > 2 * 1024 * 1024) {
            $error = 'La imagen debe pesar menos de 2 MB.';
            return null;
        }

        // getimagesize valida que realmente sea una imagen y no un script disfrazado.
        $info = @getimagesize($archivo['tmp_name'] ?? '');
        $mimes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];
        if (!$info || empty($info['mime']) || !isset($mimes[$info['mime']])) {
            $error = 'Formato no permitido. Usa JPG, PNG, WEBP o GIF.';
            return null;
        }

        // Nombre aleatorio: nunca usamos el nombre original del usuario.
        $nombre = bin2hex(random_bytes(8)) . '.' . $mimes[$info['mime']];
        if (!move_uploaded_file($archivo['tmp_name'], RUTA_IMGS . $nombre)) {
            $error = 'No se pudo guardar la imagen en el servidor.';
            return null;
        }
        return $nombre;
    }
}
