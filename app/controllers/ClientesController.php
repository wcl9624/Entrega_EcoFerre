<?php

require_once 'app/models/Cliente.php';

/**
 * Controlador encargado de gestionar los clientes de EcoFerre.
 *
 * Administra la consulta, creación, edición, actualización
 * y eliminación de los registros de clientes.
 *
 * @package EcoFerre
 */
class ClientesController
{
    /**
     * Verifica que exista una sesión iniciada.
     *
     * Si el usuario no está autenticado, lo redirige
     * al formulario de inicio de sesión.
     *
     * @return void
     */
    private function verificarAcceso()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    /**
     * Verifica que el formulario tenga un token CSRF válido.
     *
     * Compara el token recibido con el almacenado en la sesión.
     * Si no coinciden, rechaza la solicitud.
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
     * Comprueba que los campos obligatorios tengan información.
     *
     * @param array $campos Valores que deben validarse.
     * @return bool True si todos los campos son válidos.
     */
    private function camposObligatoriosCompletos(array $campos): bool
    {
        foreach ($campos as $valor) {
            if (!is_string($valor) || trim($valor) === '') {
                return false;
            }
        }

        return true;
    }

    /**
     * Muestra la lista de clientes registrados.
     *
     * Verifica el acceso del usuario y obtiene los clientes
     * mediante el modelo Cliente.
     *
     * @return void
     */
    public function index()
    {
        $this->verificarAcceso();

        $modelo = new Cliente();
        $clientes = $modelo->obtenerTodos();

        require_once 'app/views/clientes/index.php';
    }

    /**
     * Muestra el formulario para agregar un cliente.
     *
     * @return void
     */
    public function agregar()
    {
        $this->verificarAcceso();

        require_once 'app/views/clientes/agregarClientes.php';
    }

    /**
     * Guarda un nuevo cliente en la base de datos.
     *
     * Verifica el acceso, el método de solicitud, el token CSRF
     * y que los campos obligatorios estén completos.
     *
     * @return void
     */
    public function guardar()
    {
        $this->verificarAcceso();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }

        $this->verificarTokenCSRF();

        $nit = trim($_POST['nit'] ?? '');
        $nombres = trim($_POST['nombres'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        // Verificar los campos obligatorios.
        if (!$this->camposObligatoriosCompletos([
            $nit,
            $nombres,
            $apellidos,
            $telefono
        ])) {
            header('Location: index.php?page=agregar_cliente&mensaje=campos_vacios');
            exit;
        }

        $modelo = new Cliente();

        $resultado = $modelo->insertar(
            $nit,
            $nombres,
            $apellidos,
            $telefono
        );

        if ($resultado) {
            header('Location: index.php?page=clientes&mensaje=ok');
        } else {
            header('Location: index.php?page=clientes&mensaje=error');
        }

        exit;
    }

    /**
     * Busca un cliente y muestra el formulario de edición.
     *
     * Utiliza el NIT recibido por GET para recuperar
     * los datos del cliente seleccionado.
     *
     * @return void
     */
    public function editar()
    {
        $this->verificarAcceso();

        $nit = trim($_GET['nit'] ?? '');

        if ($nit === '') {
            header('Location: index.php?page=clientes&mensaje=error');
            exit;
        }

        $modelo = new Cliente();
        $cliente = $modelo->obtenerPorNit($nit);

        if (!$cliente) {
            header('Location: index.php?page=clientes&mensaje=error');
            exit;
        }

        require_once 'app/views/clientes/editarClientes.php';
    }

    /**
     * Actualiza los datos de un cliente existente.
     *
     * Valida el acceso, el método POST, el token CSRF
     * y los campos obligatorios antes de actualizar.
     *
     * @return void
     */
    public function actualizar()
    {
        $this->verificarAcceso();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }

        $this->verificarTokenCSRF();

        $nitOriginal = trim($_POST['nit_original'] ?? '');
        $nit = trim($_POST['nit'] ?? '');
        $nombres = trim($_POST['nombres'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        // Verificar los campos obligatorios.
        if (!$this->camposObligatoriosCompletos([
            $nitOriginal,
            $nit,
            $nombres,
            $apellidos,
            $telefono
        ])) {
            header('Location: index.php?page=clientes&mensaje=error');
            exit;
        }

        $modelo = new Cliente();

        $resultado = $modelo->actualizar(
            $nitOriginal,
            $nit,
            $nombres,
            $apellidos,
            $telefono
        );

        if ($resultado) {
            header('Location: index.php?page=clientes&mensaje=actualizado');
        } else {
            header('Location: index.php?page=clientes&mensaje=error');
        }

        exit;
    }

    /**
     * Elimina un cliente mediante una solicitud POST.
     *
     * Verifica el acceso, el método de solicitud y el token CSRF
     * antes de solicitar la eliminación al modelo.
     *
     * @return void
     */
    public function eliminar()
    {
        $this->verificarAcceso();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }

        $this->verificarTokenCSRF();

        $nit = trim($_POST['nit'] ?? '');

        if (!$this->camposObligatoriosCompletos([$nit])) {
            header('Location: index.php?page=clientes&mensaje=error');
            exit;
        }

        $modelo = new Cliente();
        $resultado = $modelo->eliminar($nit);

        if ($resultado) {
            header('Location: index.php?page=clientes&mensaje=eliminado');
        } else {
            header('Location: index.php?page=clientes&mensaje=error');
        }

        exit;
    }
}
?>