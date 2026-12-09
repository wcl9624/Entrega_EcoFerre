<?php

require_once __DIR__ . '/../models/Usuario.php';

/**
 * Controlador encargado de administrar los usuarios y sus credenciales.
 *
 * Permite registrar, consultar, modificar y eliminar usuarios.
 * También administra la asignación de credenciales y el estado de las cuentas.
 * Todas las operaciones administrativas requieren permisos de administrador.
 */
class UsuariosController
{
    /**
     * Verifica que el usuario autenticado tenga permisos de administrador.
     *
     * Si no existe una sesión activa, la inicia. Si el usuario no tiene
     * el rol de administrador, finaliza la solicitud con código HTTP 403.
     *
     * @return void
     */
    private function verificarAdministrador()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (
            !isset($_SESSION['usuario']) ||
            ($_SESSION['usuario']['rol'] ?? '') !== 'administrador'
        ) {
            http_response_code(403);
            exit('Acceso denegado. No tienes permisos para administrar usuarios.');
        }
    }

    /**
     * Verifica que el token CSRF enviado coincida con el de la sesión.
     *
     * Si el token no es válido, rechaza la solicitud con código HTTP 403.
     *
     * @return void
     */
    private function verificarTokenCSRF()
    {
        $tokenSesion = $_SESSION['csrf_token'] ?? '';
        $tokenFormulario = $_POST['csrf_token'] ?? '';

        if (
            !is_string($tokenFormulario) ||
            $tokenSesion === '' ||
            !hash_equals($tokenSesion, $tokenFormulario)
        ) {
            http_response_code(403);
            exit('Solicitud rechazada. El token de seguridad no es válido.');
        }
    }

    /**
     * Valida los datos personales de un usuario.
     *
     * Comprueba que los nombres y apellidos no estén vacíos y que
     * el teléfono contenga exactamente ocho dígitos.
     *
     * @param string $nombres Nombres del usuario.
     * @param string $apellidos Apellidos del usuario.
     * @param string $telefono Número telefónico del usuario.
     * @return bool True si los datos son válidos; false en caso contrario.
     */
    private function datosPersonalesValidos(
        string $nombres,
        string $apellidos,
        string $telefono
    ): bool {
        return
            $nombres !== '' &&
            $apellidos !== '' &&
            preg_match('/^[0-9]{8}$/', $telefono) === 1;
    }

    /**
     * Comprueba que un identificador sea un entero positivo.
     *
     * @param mixed $id Identificador que se desea validar.
     * @return bool True si el identificador es válido; false en caso contrario.
     */
    private function identificadorValido($id): bool
    {
        return
            filter_var($id, FILTER_VALIDATE_INT) !== false &&
            (int) $id > 0;
    }

    /**
     * Valida el formato y la longitud del nombre de usuario.
     *
     * Admite letras, números, guiones, guiones bajos y puntos,
     * con una longitud de entre 4 y 50 caracteres.
     *
     * @param string $nombreUsuario Nombre de usuario que se desea validar.
     * @return bool True si el nombre cumple el formato; false en caso contrario.
     */
    private function nombreUsuarioValido(string $nombreUsuario): bool
    {
        return preg_match(
            '/^[A-Za-z0-9_.-]{4,50}$/',
            $nombreUsuario
        ) === 1;
    }

    /**
     * Comprueba la longitud y coincidencia de las contraseñas.
     *
     * @param string $contrasena Contraseña ingresada.
     * @param string $confirmarContrasena Confirmación de la contraseña.
     * @return string Código del error o cadena vacía si son válidas.
     */
    private function validarContrasenas(
        string $contrasena,
        string $confirmarContrasena
    ): string {
        if (strlen($contrasena) < 8) {
            return 'password_corto';
        }

        if ($contrasena !== $confirmarContrasena) {
            return 'password_no_coincide';
        }

        return '';
    }

    /**
     * Muestra el listado de usuarios registrados.
     *
     * Verifica los permisos administrativos, obtiene los usuarios
     * y carga la vista correspondiente.
     *
     * @return void
     */
    public function index()
    {
        $this->verificarAdministrador();

        $modelo = new Usuario();
        $usuarios = $modelo->obtenerTodos();

        require_once 'app/views/usuarios/index.php';
    }

    /**
     * Muestra el formulario para registrar un usuario.
     *
     * @return void
     */
    public function agregar()
    {
        $this->verificarAdministrador();

        require_once 'app/views/usuarios/agregarUsuarios.php';
    }

    /**
     * Guarda los datos personales de un nuevo usuario.
     *
     * Verifica el método de solicitud, el token CSRF y los datos
     * personales antes de realizar el registro.
     *
     * @return void
     */
    public function guardar()
    {
        $this->verificarAdministrador();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }

        $this->verificarTokenCSRF();

        $nombres = trim($_POST['nombres'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if (!$this->datosPersonalesValidos($nombres, $apellidos, $telefono)) {
            header('Location: index.php?page=agregar_usuario&mensaje=campos_vacios');
            exit;
        }

        $modelo = new Usuario();
        $resultado = $modelo->insertar(
            $nombres,
            $apellidos,
            $telefono
        );

        if ($resultado) {
            header('Location: index.php?page=usuarios&mensaje=ok');
        } else {
            header('Location: index.php?page=usuarios&mensaje=error');
        }

        exit;
    }

    /**
     * Muestra el formulario para editar los datos de un usuario.
     *
     * Comprueba el identificador y verifica que el usuario exista
     * antes de cargar el formulario de edición.
     *
     * @return void
     */
    public function editar()
    {
        $this->verificarAdministrador();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$this->identificadorValido($id)) {
            header('Location: index.php?page=usuarios&mensaje=error');
            exit;
        }

        $modelo = new Usuario();
        $usuario = $modelo->obtenerPorId($id);

        if (!$usuario) {
            header('Location: index.php?page=usuarios&mensaje=error');
            exit;
        }

        require_once 'app/views/usuarios/editarUsuarios.php';
    }

    /**
     * Actualiza los datos personales de un usuario existente.
     *
     * Verifica el método POST, el token CSRF, el identificador
     * y los datos personales antes de ejecutar la actualización.
     *
     * @return void
     */
    public function actualizar()
    {
        $this->verificarAdministrador();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }

        $this->verificarTokenCSRF();

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $nombres = trim($_POST['nombres'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if (
            !$this->identificadorValido($id) ||
            !$this->datosPersonalesValidos($nombres, $apellidos, $telefono)
        ) {
            header('Location: index.php?page=usuarios&mensaje=error');
            exit;
        }

        $modelo = new Usuario();

        $resultado = $modelo->actualizar(
            $id,
            $nombres,
            $apellidos,
            $telefono
        );

        if ($resultado) {
            header('Location: index.php?page=usuarios&mensaje=actualizado');
        } else {
            header('Location: index.php?page=usuarios&mensaje=error');
        }

        exit;
    }

    /**
     * Elimina un usuario registrado.
     *
     * Verifica los permisos, el método POST, el token CSRF
     * y el identificador antes de solicitar la eliminación.
     *
     * @return void
     */
    public function eliminar()
    {
        $this->verificarAdministrador();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }

        $this->verificarTokenCSRF();

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$this->identificadorValido($id)) {
            header('Location: index.php?page=usuarios&mensaje=error');
            exit;
        }

        $modelo = new Usuario();
        $resultado = $modelo->eliminar($id);

        if ($resultado) {
            header('Location: index.php?page=usuarios&mensaje=eliminado');
        } else {
            header('Location: index.php?page=usuarios&mensaje=error');
        }

        exit;
    }

    /**
     * Muestra el formulario para asignar credenciales a un usuario.
     *
     * Verifica que el usuario exista y que todavía no tenga credenciales
     * asignadas antes de mostrar el formulario.
     *
     * @return void
     */
    public function asignarAcceso()
    {
        $this->verificarAdministrador();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$this->identificadorValido($id)) {
            header('Location: index.php?page=usuarios&mensaje=error');
            exit;
        }

        $modelo = new Usuario();
        $usuario = $modelo->obtenerPorId($id);

        if (!$usuario) {
            header('Location: index.php?page=usuarios&mensaje=error');
            exit;
        }

        $credenciales = $modelo->obtenerCredenciales($id);

        if ($credenciales) {
            header('Location: index.php?page=usuarios&mensaje=acceso_existente');
            exit;
        }

        require_once 'app/views/usuarios/asignarAcceso.php';
    }

    /**
     * Crea las credenciales de acceso para un usuario existente.
     *
     * Valida los datos recibidos, el nombre de usuario, la contraseña
     * y la disponibilidad del nombre antes de asignar las credenciales.
     *
     * @return void
     */
    public function guardarAcceso()
    {
        $this->verificarAdministrador();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }

        $this->verificarTokenCSRF();

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $nombreUsuario = trim($_POST['nombre_usuario'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';
        $confirmarContrasena = $_POST['confirmar_contrasena'] ?? '';

        if (
            !$this->identificadorValido($id) ||
            $nombreUsuario === '' ||
            $contrasena === '' ||
            $confirmarContrasena === ''
        ) {
            header('Location: index.php?page=asignar_acceso&id=' . (int) $id . '&mensaje=campos_vacios');
            exit;
        }

        if (!$this->nombreUsuarioValido($nombreUsuario)) {
            header('Location: index.php?page=asignar_acceso&id=' . $id . '&mensaje=usuario_invalido');
            exit;
        }

        $errorContrasena = $this->validarContrasenas(
            $contrasena,
            $confirmarContrasena
        );

        if ($errorContrasena !== '') {
            header('Location: index.php?page=asignar_acceso&id=' . $id . '&mensaje=' . $errorContrasena);
            exit;
        }

        $modelo = new Usuario();

        if ($modelo->existeNombreUsuario($nombreUsuario)) {
            header('Location: index.php?page=asignar_acceso&id=' . $id . '&mensaje=usuario_existente');
            exit;
        }

        $resultado = $modelo->asignarCredenciales(
            $id,
            $nombreUsuario,
            $contrasena
        );

        if ($resultado) {
            header('Location: index.php?page=usuarios&mensaje=acceso_creado');
        } else {
            header('Location: index.php?page=usuarios&mensaje=error');
        }

        exit;
    }

    /**
     * Desactiva la cuenta de acceso de un usuario.
     *
     * Comprueba que exista una cuenta asociada y cambia su estado
     * a rechazado.
     *
     * @return void
     */
    public function desactivarCuenta()
    {
        $this->verificarAdministrador();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }

        $this->verificarTokenCSRF();

        $usuarioId = filter_var(
            $_POST['usuario_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$this->identificadorValido($usuarioId)) {
            header('Location: index.php?page=usuarios&mensaje=error');
            exit;
        }

        $modelo = new Usuario();
        $credenciales = $modelo->obtenerCredenciales($usuarioId);

        if (!$credenciales) {
            header('Location: index.php?page=usuarios&mensaje=error');
            exit;
        }

        $resultado = $modelo->cambiarEstadoCuenta(
            $usuarioId,
            'rechazado'
        );

        if ($resultado) {
            header('Location: index.php?page=usuarios&mensaje=cuenta_desactivada');
        } else {
            header('Location: index.php?page=usuarios&mensaje=error');
        }

        exit;
    }

    /**
     * Reactiva la cuenta de acceso de un usuario.
     *
     * Comprueba que exista una cuenta asociada y cambia su estado
     * a activo.
     *
     * @return void
     */
    public function reactivarCuenta()
    {
        $this->verificarAdministrador();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }

        $this->verificarTokenCSRF();

        $usuarioId = filter_var(
            $_POST['usuario_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$this->identificadorValido($usuarioId)) {
            header('Location: index.php?page=usuarios&mensaje=error');
            exit;
        }

        $modelo = new Usuario();
        $credenciales = $modelo->obtenerCredenciales($usuarioId);

        if (!$credenciales) {
            header('Location: index.php?page=usuarios&mensaje=error');
            exit;
        }

        $resultado = $modelo->cambiarEstadoCuenta(
            $usuarioId,
            'activo'
        );

        if ($resultado) {
            header('Location: index.php?page=usuarios&mensaje=cuenta_reactivada');
        } else {
            header('Location: index.php?page=usuarios&mensaje=error');
        }

        exit;
    }
}

?>