<?php

require_once 'app/models/Producto.php';

/**
 * Controlador encargado de administrar el carrito de compras.
 *
 * Permite consultar, agregar, actualizar, eliminar y vaciar
 * los productos almacenados en el carrito de la sesión.
 *
 * @package EcoFerre
 */
class CarritoController
{
    /**
     * Muestra el contenido del carrito de compras.
     *
     * Recupera los productos de la sesión, calcula sus subtotales
     * y obtiene el total de la compra.
     *
     * @return void
     */
    public function index()
    {
        $productoModel = new Producto();

        // Crear el carrito si todavía no existe.
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        $productosCarrito = [];
        $total = 0;

        // Recuperar los productos guardados en la sesión.
        foreach ($_SESSION['carrito'] as $id => $cantidad) {

            $producto = $productoModel->obtenerPorId($id);

            // Comprobar que el producto todavía existe.
            if ($producto) {

                $subtotal = $producto['precio_venta'] * $cantidad;

                $producto['cantidad'] = $cantidad;
                $producto['subtotal'] = $subtotal;

                $productosCarrito[] = $producto;

                $total += $subtotal;
            }
        }

        require_once 'app/views/carrito/index.php';
    }

    /**
     * Agrega un producto al carrito de compras.
     *
     * Valida el token CSRF, el identificador del producto,
     * la cantidad solicitada y las existencias disponibles.
     *
     * @return void
     */
    public function agregar()
    {
        verificarTokenCSRF();

        $id = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
        $cantidad = $_POST['cantidad'] ?? 1;

        if (!$id || !is_numeric($cantidad) || $cantidad <= 0) {
            header('Location: index.php?page=catalogo');
            exit;
        }

        $productoModel = new Producto();
        $producto = $productoModel->obtenerPorId($id);

        // Verificar que el producto exista y tenga existencias.
        if (!$producto || $producto['stock'] <= 0) {
            header('Location: index.php?page=catalogo');
            exit;
        }

        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        $cantidadActual = $_SESSION['carrito'][$id] ?? 0;
        $nuevaCantidad = $cantidadActual + (float) $cantidad;

        // Evitar agregar más unidades de las disponibles.
        if ($nuevaCantidad <= $producto['stock']) {
            $_SESSION['carrito'][$id] = $nuevaCantidad;
        }

        header('Location: index.php?page=carrito');
        exit;
    }

    /**
     * Actualiza las cantidades de los productos del carrito.
     *
     * Comprueba las cantidades recibidas y las existencias
     * disponibles antes de actualizar cada producto.
     *
     * @return void
     */
    public function actualizar()
    {
        verificarTokenCSRF();

        $productoModel = new Producto();

        $cantidades = $_POST['cantidades'] ?? [];

        foreach ($cantidades as $id => $cantidad) {

            $id = filter_var($id, FILTER_VALIDATE_INT);

            if (!$id || !is_numeric($cantidad)) {
                continue;
            }

            $cantidad = (float) $cantidad;

            // Eliminar el producto si la cantidad es cero o negativa.
            if ($cantidad <= 0) {
                unset($_SESSION['carrito'][$id]);
                continue;
            }

            $producto = $productoModel->obtenerPorId($id);

            // Actualizar solamente si hay existencias suficientes.
            if ($producto && $cantidad <= $producto['stock']) {
                $_SESSION['carrito'][$id] = $cantidad;
            }
        }

        header('Location: index.php?page=carrito');
        exit;
    }

    /**
     * Elimina un producto específico del carrito.
     *
     * Valida el token CSRF y el identificador del producto
     * antes de retirarlo de la sesión.
     *
     * @return void
     */
    public function eliminar()
    {
        verificarTokenCSRF();

        $id = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);

        if ($id && isset($_SESSION['carrito'][$id])) {
            unset($_SESSION['carrito'][$id]);
        }

        header('Location: index.php?page=carrito');
        exit;
    }

    /**
     * Vacía completamente el carrito de compras.
     *
     * Valida el token CSRF y elimina todos los productos
     * almacenados en el carrito de la sesión.
     *
     * @return void
     */
    public function vaciar()
    {
        verificarTokenCSRF();

        $_SESSION['carrito'] = [];

        header('Location: index.php?page=carrito');
        exit;
    }
}