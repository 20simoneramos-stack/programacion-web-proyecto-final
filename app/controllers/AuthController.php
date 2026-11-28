<?php
/**
 * Autenticación: registro, inicio de sesión y cierre de sesión.
 * Incluye validación en servidor, token CSRF y regeneración del id de sesión.
 */
class AuthController extends Controller
{
    public function login(): void
    {
        if (isset($_SESSION['usuario'])) {
            if (!$this->usuarioSesionExiste()) {
                $this->cerrarSesionCaducada();
            }
            $this->redirigir($_SESSION['usuario']['rol'] === 'admin' ? 'admin' : 'producto',
                $_SESSION['usuario']['rol'] === 'admin' ? 'index' : 'listar');
        }

        $error = null;
        if ($this->esPost()) {
            if (!$this->validarCsrf()) {
                $error = 'Token de seguridad inválido. Recarga la página e inténtalo de nuevo.';
            } else {
                $correo = trim($_POST['correo'] ?? '');
                $pass = (string) ($_POST['password'] ?? '');

                if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $pass === '') {
                    $error = 'Introduce un correo y una contraseña válidos.';
                } else {
                    $u = (new Usuario())->buscarPorCorreo($correo);
                    if ($u && password_verify($pass, $u['password_hash'])) {
                        // Regeneramos el id para evitar fijación de sesión.
                        session_regenerate_id(true);
                        $_SESSION['usuario'] = [
                            'id' => (int) $u['id'],
                            'nombre' => $u['nombre'],
                            'rol' => $u['rol'],
                        ];
                        flash('¡Hola, ' . $u['nombre'] . '! Sesión iniciada.', 'success');
                        $this->redirigir($u['rol'] === 'admin' ? 'admin' : 'producto',
                            $u['rol'] === 'admin' ? 'index' : 'listar');
                    }
                    $error = 'Correo o contraseña incorrectos.';
                }
            }
        }
        $this->vista('auth/login', ['error' => $error, 'titulo' => 'Iniciar sesión']);
    }

    public function registro(): void
    {
        if (isset($_SESSION['usuario'])) {
            if (!$this->usuarioSesionExiste()) {
                $this->cerrarSesionCaducada();
            }
            $this->redirigir('producto', 'listar');
        }

        $error = null;
        $valores = ['nombre' => '', 'correo' => ''];

        if ($this->esPost()) {
            if (!$this->validarCsrf()) {
                $error = 'Token de seguridad inválido. Recarga la página e inténtalo de nuevo.';
            } else {
                $valores['nombre'] = trim(strip_tags($_POST['nombre'] ?? ''));
                $valores['correo'] = trim($_POST['correo'] ?? '');
                $pass = (string) ($_POST['password'] ?? '');
                $modelo = new Usuario();

                if (mb_strlen($valores['nombre']) < 2 || mb_strlen($valores['nombre']) > 100) {
                    $error = 'El nombre debe tener entre 2 y 100 caracteres.';
                } elseif (!filter_var($valores['correo'], FILTER_VALIDATE_EMAIL)) {
                    $error = 'El correo no es válido.';
                } elseif (mb_strlen($pass) < 6) {
                    $error = 'La contraseña debe tener al menos 6 caracteres.';
                } elseif ($modelo->buscarPorCorreo($valores['correo'])) {
                    $error = 'Ese correo ya está registrado.';
                } else {
                    $modelo->registrar($valores['nombre'], $valores['correo'], $pass);
                    flash('Cuenta creada. Ya puedes iniciar sesión.', 'success');
                    $this->redirigir('auth', 'login');
                }
            }
        }
        $this->vista('auth/registro', ['error' => $error, 'valores' => $valores, 'titulo' => 'Crear cuenta']);
    }

    public function logout(): void
    {
        // Si llegara por GET por un enlace antiguo, también cerramos sesión.
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'],
                $params['secure'], $params['httponly']);
        }
        session_destroy();
        $this->redirigir('producto', 'listar');
    }
}
