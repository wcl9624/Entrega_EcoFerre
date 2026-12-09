<?php

require_once 'app/models/Factura.php';
require_once 'app/models/Producto.php';
require_once 'app/models/Cliente.php';

/**
 * Controlador encargado de gestionar el proceso de facturación.
 *
 * Administra el formulario de facturación, la búsqueda de clientes
 * por NIT, la confirmación de compras y la presentación
 * de los datos de la factura generada.
 *
 * @package EcoFerre
 */
class FacturacionController
{
    /**
     * Muestra el formulario de facturación.
     *
     * Verifica que el carrito contenga productos antes
     * de permitir continuar con el proceso de facturación.
     *
     * @return void
     */
    public function index()
    {
        if (empty($_SESSION['carrito'])) {
            header('Location: index.php?page=carrito');
            exit;
        }

        require_once 'app/views/facturacion/index.php';
    }

    /**
     * Busca un cliente mediante su NIT.
     *
     * Valida el token CSRF y el formato del NIT. Devuelve
     * una respuesta JSON con los datos del cliente encontrado
     * o un mensaje cuando no es posible realizar la consulta.
     *
     * @return void
     */
    public function buscarClienteNit()
    {
        verificarTokenCSRF();

        header('Content-Type: application/json; charset=utf-8');

        $nit = strtoupper(trim($_POST['nit'] ?? ''));

        if (
            $nit === '' ||
            strlen($nit) > 15 ||
            !preg_match('/^[A-Z0-9-]+$/', $nit)
        ) {
            http_response_code(400);

            echo json_encode([
                'encontrado' => false,
                'mensaje' => 'El NIT ingresado no es válido.'
            ]);

            exit;
        }

        try {

            $clienteModel = new Cliente();
            $cliente = $clienteModel->obtenerPorNit($nit);

            if (!$cliente) {

                echo json_encode([
                    'encontrado' => false,
                    'mensaje' => 'Cliente no registrado.'
                ]);

                exit;
            }

            $nombreCompleto = trim(
                ($cliente['nombres'] ?? '') . ' ' .
                ($cliente['apellidos'] ?? '')
            );

            echo json_encode([
                'encontrado' => true,
                'nombre' => $nombreCompleto,
                'telefono' => $cliente['telefono'] ?? ''
            ], JSON_UNESCAPED_UNICODE);

            exit;

        } catch (Throwable $e) {

            error_log(
                'Error al buscar cliente por NIT: ' . $e->getMessage()
            );

            http_response_code(500);

            echo json_encode([
                'encontrado' => false,
                'mensaje' => 'No fue posible consultar el cliente.'
            ]);

            exit;
        }
    }

    /**
     * Procesa y registra una compra.
     *
     * Valida los datos de facturación, registra la compra
     * mediante el modelo Factura y guarda los datos necesarios
     * para mostrar la confirmación de la operación.
     *
     * @return void
     */
    public function confirmar()
    {
        verificarTokenCSRF();

        if (empty($_SESSION['carrito'])) {
            header('Location: index.php?page=carrito');
            exit;
        }

        $nit = strtoupper(trim($_POST['nit'] ?? ''));
        $nombre = trim($_POST['nombre'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        // Validar el NIT o CF.
        if (
            $nit === '' ||
            strlen($nit) > 15 ||
            !preg_match('/^[A-Z0-9-]+$/', $nit)
        ) {
            $_SESSION['error_facturacion'] = 'El NIT o CF ingresado no es válido.';
            header('Location: index.php?page=facturacion');
            exit;
        }

        // Validar el nombre o razón social.
        if (
            $nombre === '' ||
            mb_strlen($nombre, 'UTF-8') > 210
        ) {
            $_SESSION['error_facturacion'] = 'Ingresa un nombre o razón social válido.';
            header('Location: index.php?page=facturacion');
            exit;
        }

        // Validar el teléfono opcional.
        if (
            $telefono !== '' &&
            !preg_match('/^[0-9]{8}$/', $telefono)
        ) {
            $_SESSION['error_facturacion'] = 'El teléfono debe contener 8 dígitos.';
            header('Location: index.php?page=facturacion');
            exit;
        }

        $datos = [
            'nit' => $nit,
            'nombre' => $nombre,
            'telefono' => $telefono
        ];

        try {

            $facturaModel = new Factura();

            $resultado = $facturaModel->registrarCompra(
                $datos,
                $_SESSION['carrito']
            );

            // Vaciar el carrito después de registrar correctamente.
            $_SESSION['carrito'] = [];

            // Guardar los datos de la factura para mostrar la confirmación.
            $_SESSION['factura_generada'] = $resultado;

            header('Location: index.php?page=compraExitosa');
            exit;

        } catch (Throwable $e) {

            error_log('Error al registrar compra: ' . $e->getMessage());

            $_SESSION['error_facturacion'] =
                'No fue posible completar la compra. Verifica las existencias e intenta nuevamente.';

            header('Location: index.php?page=facturacion');
            exit;
        }
    }

    /**
     * Muestra la confirmación de una compra realizada.
     *
     * Recupera los datos de la factura almacenados en la sesión,
     * muestra la vista de confirmación y elimina esos datos
     * de la sesión después de presentar la información.
     *
     * @return void
     */
    public function exitosa()
    {
        if (empty($_SESSION['factura_generada'])) {
            header('Location: index.php?page=tienda');
            exit;
        }

        $factura = $_SESSION['factura_generada'];

        require_once 'app/views/facturacion/exitosa.php';

        unset($_SESSION['factura_generada']);
    }
}