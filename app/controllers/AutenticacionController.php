<?php

require_once __DIR__ . '/../models/Autenticacion.php';

/**
 * Controlador encargado de gestionar la autenticación de usuarios.
 *
 * Administra el inicio de sesión, la validación de credenciales
 * y el cierre de sesión de los usuarios.
 *
 * @package EcoFerre
 */
class AutenticacionController
{
    /**
     * Muestra el formulario de inicio de sesión.
     *
     * Si el usuario ya tiene una sesión activa, lo redirige
     * a la página principal del sistema.
     *
     * @return void
     */
    public function login()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Si ya inició sesión, regresar al inicio.
        if (isset($_SESSION['usuario'])) {
            header('Location: index.php?page=home');
            exit;
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Procesa las credenciales ingresadas por el usuario.
     *
     * Verifica el método de envío, valida el token CSRF,
     * comprueba las credenciales y establece los datos de sesión.
     *
     * @return void
     */
    public function autenticar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Verificar el token CSRF del formulario.
        verificarTokenCSRF();

        $nombreUsuario = trim($_POST['nombre_usuario'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';

        if ($nombreUsuario === '' || $contrasena === '') {
            header('Location: index.php?page=login&error=campos');
            exit;
        }

        $modelo = new Autenticacion();

        $cuenta = $modelo->verificarCredenciales(
            $nombreUsuario,
            $contrasena
        );

        if ($cuenta === false) {
            header('Location: index.php?page=login&error=credenciales');
            exit;
        }

        // Cambiar el identificador de sesión al iniciar sesión.
        session_regenerate_id(true);

        // Guardar solamente los datos necesarios de la cuenta.
        $_SESSION['usuario'] = [
            'id' => $cuenta['id'],
            'usuario_id' => $cuenta['usuario_id'],
            'nombre_usuario' => $cuenta['nombre_usuario'],
            'rol' => $cuenta['rol']
        ];

        // Registrar la hora de inicio de la actividad.
        $_SESSION['ultima_actividad'] = time();

        header('Location: index.php?page=home');
        exit;
    }

    /**
     * Cierra la sesión actual del usuario.
     *
     * Limpia los datos de sesión, elimina la cookie correspondiente
     * y redirige al formulario de inicio de sesión.
     *
     * @return void
     */
    public function logout()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $parametros = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parametros['path'],
                $parametros['domain'],
                $parametros['secure'],
                $parametros['httponly']
            );
        }

        session_destroy();

        header('Location: index.php?page=login');
        exit;
    }
}