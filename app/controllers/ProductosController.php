<?php

require_once 'app/models/Producto.php';
require_once 'app/models/Categoria.php';

/**
 * Controlador encargado de gestionar los productos de EcoFerre.
 *
 * Administra la consulta, creación, edición, actualización
 * y eliminación de productos, así como la validación de sus datos.
 *
 * @package EcoFerre
 */
class ProductosController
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
     * Valida el token de seguridad CSRF.
     *
     * Compara el token recibido mediante POST con el almacenado
     * en la sesión. Si no coinciden, rechaza la solicitud.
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
     * Valida los datos de un producto y calcula su precio de venta.
     *
     * Comprueba los campos recibidos, los valores numéricos,
     * las existencias y la categoría seleccionada. Calcula
     * el precio de venta aplicando el porcentaje de recargo.
     *
     * @return array|false Datos validados del producto o false
     *                     si alguno de los valores no es válido.
     */
    private function validarDatosProducto()
    {
        $codigo = trim($_POST['codigo'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $precioCompra = $_POST['precio_compra'] ?? '';
        $stock = $_POST['stock'] ?? '';
        $unidadMedida = trim($_POST['unidad_medida'] ?? '');
        $categoriaId = filter_var(
            $_POST['categoria_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $codigo === '' ||
            strlen($codigo) > 30 ||
            $nombre === '' ||
            strlen($nombre) > 150 ||
            $unidadMedida === '' ||
            strlen($unidadMedida) > 30 ||
            !$categoriaId ||
            $categoriaId < 1
        ) {
            return false;
        }

        if (
            !is_numeric($precioCompra) ||
            !is_numeric($stock)
        ) {
            return false;
        }

        $precioCompra = (float) $precioCompra;
        $stock = (float) $stock;

        if (
            !is_finite($precioCompra) ||
            !is_finite($stock) ||
            $precioCompra < 0 ||
            $stock < 0
        ) {
            return false;
        }

        // Consultar la categoría seleccionada.
        $modeloCategoria = new Categoria();
        $categoria = $modeloCategoria->obtenerPorId($categoriaId);

        if (!$categoria) {
            return false;
        }

        $recargo = (float) $categoria['porcentaje_recargo'];

        if (!is_finite($recargo) || $recargo < 0) {
            return false;
        }

        // Calcular el precio de venta según el recargo.
        $precioVenta = round(
            $precioCompra * (1 + ($recargo / 100)),
            2
        );

        return [
            'codigo' => $codigo,
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'precio_compra' => round($precioCompra, 2),
            'precio_venta' => $precioVenta,
            'stock' => round($stock, 2),
            'unidad_medida' => $unidadMedida,
            'categoria_id' => $categoriaId
        ];
    }

    /**
     * Muestra el listado de productos registrados.
     *
     * Obtiene los productos y calcula las existencias actuales
     * para presentar la información en la vista correspondiente.
     *
     * @return void
     */
    public function index()
    {
        $this->verificarAcceso();

        $modelo = new Producto();

        $productos = $modelo->obtenerTodos();

        // Calcular las existencias actuales de todos los productos.
        $totalExistencias = 0;

        foreach ($productos as $producto) {
            $totalExistencias += (float) $producto['stock'];
        }

        require_once 'app/views/productos/index.php';
    }

    /**
     * Muestra el formulario para agregar productos.
     *
     * Obtiene las categorías disponibles para permitir
     * seleccionar la categoría del nuevo producto.
     *
     * @return void
     */
    public function agregar()
    {
        $this->verificarAcceso();

        $modeloCategoria = new Categoria();
        $categorias = $modeloCategoria->obtenerTodos();

        require_once 'app/views/productos/agregarProductos.php';
    }

    /**
     * Guarda un producto nuevo en la base de datos.
     *
     * Verifica el acceso, el método de solicitud y el token CSRF.
     * Valida los datos, comprueba que el código no esté duplicado
     * y solicita el registro al modelo Producto.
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

        $datos = $this->validarDatosProducto();

        if ($datos === false) {
            header('Location: index.php?page=productos&mensaje=campos_invalidos');
            exit;
        }

        $modelo = new Producto();

        if ($modelo->codigoExiste($datos['codigo'])) {
            header('Location: index.php?page=productos&mensaje=codigo_duplicado');
            exit;
        }

        try {
            $resultado = $modelo->insertar($datos);

            if ($resultado) {
                header('Location: index.php?page=productos&mensaje=ok');
            } else {
                header('Location: index.php?page=productos&mensaje=error');
            }
        } catch (PDOException $e) {
            header('Location: index.php?page=productos&mensaje=error');
        }

        exit;
    }

    /**
     * Busca un producto y muestra el formulario de edición.
     *
     * Valida el identificador recibido y recupera los datos
     * del producto y las categorías disponibles.
     *
     * @return void
     */
    public function editar()
    {
        $this->verificarAcceso();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            header('Location: index.php?page=productos&mensaje=error');
            exit;
        }

        $modelo = new Producto();
        $producto = $modelo->obtenerPorId($id);

        if (!$producto) {
            header('Location: index.php?page=productos&mensaje=error');
            exit;
        }

        $modeloCategoria = new Categoria();
        $categorias = $modeloCategoria->obtenerTodos();

        require_once 'app/views/productos/editarProductos.php';
    }

    /**
     * Actualiza los datos de un producto existente.
     *
     * Valida el acceso, el método POST, el token CSRF,
     * el identificador y los datos del producto. También
     * comprueba que el código no esté duplicado.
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

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            header('Location: index.php?page=productos&mensaje=error');
            exit;
        }

        $datos = $this->validarDatosProducto();

        if ($datos === false) {
            header('Location: index.php?page=productos&mensaje=campos_invalidos');
            exit;
        }

        $modelo = new Producto();

        if ($modelo->codigoExiste($datos['codigo'], $id)) {
            header('Location: index.php?page=productos&mensaje=codigo_duplicado');
            exit;
        }

        try {
            $resultado = $modelo->actualizar($id, $datos);

            if ($resultado) {
                header('Location: index.php?page=productos&mensaje=actualizado');
            } else {
                header('Location: index.php?page=productos&mensaje=error');
            }
        } catch (PDOException $e) {
            header('Location: index.php?page=productos&mensaje=error');
        }

        exit;
    }

    /**
     * Elimina un producto mediante una solicitud POST.
     *
     * Valida el acceso, el método de solicitud, el token CSRF
     * y el identificador antes de solicitar la eliminación.
     * Si el producto está asociado a una factura, informa
     * que no puede eliminarse.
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

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            header('Location: index.php?page=productos&mensaje=error');
            exit;
        }

        $modelo = new Producto();

        try {
            $resultado = $modelo->eliminar($id);

            if ($resultado) {
                header('Location: index.php?page=productos&mensaje=eliminado');
            } else {
                header('Location: index.php?page=productos&mensaje=error');
            }
        } catch (PDOException $e) {
            // Puede existir una factura que utilice este producto.
            header('Location: index.php?page=productos&mensaje=producto_facturado');
        }

        exit;
    }
}
?>